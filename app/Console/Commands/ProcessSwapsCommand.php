<?php

namespace App\Console\Commands;

use App\Models\CryptoSwap;
use App\Services\SwapService;
use Illuminate\Console\Command;

class ProcessSwapsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'swap:process {--uuid= : Specific swap UUID to process} {--daemon : Keep running in a loop} {--interval=10 : Sleep seconds between loops}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Monitor pending blockchain swap deposits, sweep to master vault, and send payouts';

    /**
     * Execute the console command.
     */
    public function handle(SwapService $swapService): int
    {
        $specificUuid = $this->option('uuid');
        $isDaemon     = $this->option('daemon');
        $interval     = (int) $this->option('interval');

        $this->info('Starting Crypto Swap Processing Engine...');

        do {
            $query = CryptoSwap::query()
                ->whereNotIn('status', ['completed', 'refunded']);

            // If not processing a specific UUID, only query active pending/processing states
            if ($specificUuid) {
                $query->where('uuid', $specificUuid);
            } else {
                $query->where(function ($q) {
                    $q->whereIn('status', [
                        'pending_deposit',
                        'deposit_detected',
                        'confirming',
                        'sweeping',
                        'sending_payout',
                        'sweep_failed',
                        'payout_failed',
                    ])->orWhere(function ($sub) {
                        // Also include any swap that has a detected deposit even if marked expired previously
                        $sub->whereNotNull('deposit_detected_at')
                            ->whereNull('payout_tx_hash');
                    });
                });
            }

            // 1. Process active in-flight swaps
            $activeSwaps = $query->latest()->get();

            // 2. Query completed swaps with missing sweep_tx_hash (back-sweep recovery)
            $unsweptCompletedSwaps = CryptoSwap::query()
                ->where('status', 'completed')
                ->whereNull('sweep_tx_hash')
                ->latest()
                ->get();

            $missingDepositHashSwaps = CryptoSwap::query()
                ->whereNull('deposit_tx_hash')
                ->whereIn('status', ['pending_deposit', 'deposit_detected', 'confirming', 'sweeping', 'sending_payout'])
                ->latest()
                ->get();

            $totalWork = $activeSwaps->count() + $unsweptCompletedSwaps->count() + $missingDepositHashSwaps->count();

            if ($totalWork === 0) {
                $this->line('[' . now()->toTimeString() . '] No active or unswept swaps pending processing.');
            } else {
                $this->info('[' . now()->toTimeString() . "] Processing {$activeSwaps->count()} active swap(s), {$unsweptCompletedSwaps->count()} unswept swap(s), and {$missingDepositHashSwaps->count()} missing deposit hash(es)...");

                // Process active swaps
                foreach ($activeSwaps as $swap) {
                    $this->line("-> [{$swap->uuid}] {$swap->from_amount} {$swap->from_currency} ({$swap->from_network}) => {$swap->estimated_to_amount} {$swap->to_currency} ({$swap->to_network}) | Status: {$swap->status}");
                    
                    try {
                        $swapService->processSwapLifecycle($swap);
                        $swap->refresh();
                        $this->info("   Updated status: {$swap->status}");
                    } catch (\Throwable $e) {
                        $this->error("   Error processing {$swap->uuid}: " . $e->getMessage());
                    }
                }

                // Process back-sweeps for completed swaps
                foreach ($unsweptCompletedSwaps as $swap) {
                    $this->line("-> [BACK-SWEEP] [{$swap->uuid}] Checking unswept deposit on {$swap->from_network} ({$swap->deposit_address})...");
                    try {
                        $sweepRes = $swapService->backSweepDeposit($swap);
                        $swap->refresh();
                        if ($sweepRes['success'] && !empty($swap->sweep_tx_hash)) {
                            $this->info("   -> Back-sweep Success! Sweep TX: {$swap->sweep_tx_hash}");
                        } elseif (!empty($sweepRes['message'])) {
                            $this->line("   -> " . $sweepRes['message']);
                        } else {
                            $this->warn("   -> " . ($sweepRes['error'] ?? 'Sweep pending / failed'));
                        }
                    } catch (\Throwable $e) {
                        $this->error("   Error back-sweeping {$swap->uuid}: " . $e->getMessage());
                    }
                }

                // Auto-resolve any missing deposit_tx_hash
                foreach ($missingDepositHashSwaps as $swap) {
                    $txHash = $swapService->fetchDepositTxHash($swap);
                    if ($txHash) {
                        $swap->update(['deposit_tx_hash' => $txHash]);
                        $this->info("   -> Discovered Deposit TX Hash for [{$swap->uuid}]: {$txHash}");
                    }
                }
            }

            if ($isDaemon) {
                sleep($interval);
            }
        } while ($isDaemon);

        $this->info('Swap processing cycle complete.');
        return Command::SUCCESS;
    }
}
