<?php

namespace App\Console\Commands;

use App\Models\CryptoSwap;
use App\Services\SwapService;
use BlockchainSdk\Laravel\Facades\Blockchain;
use Illuminate\Console\Command;

class SweepUnsweptSwapsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'swap:sweep-unswept 
                            {--uuid= : Specific swap UUID to sweep} 
                            {--all : Check all completed or active swaps without a sweep_tx_hash}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Back-sweep unswept customer deposits into master cold vaults for completed or historical swaps';

    /**
     * Execute the console command.
     */
    public function handle(SwapService $swapService): int
    {
        $specificUuid = $this->option('uuid');

        $this->info('====================================================');
        $this->info('     NexSwap — Unswept Vault Sweep Recovery         ');
        $this->info('====================================================');

        $query = CryptoSwap::query()->whereNull('sweep_tx_hash');

        if ($specificUuid) {
            $query->where('uuid', $specificUuid);
        } else {
            // Find any completed, confirming, or active swap with detected funds that haven't been swept
            $query->where(function ($q) {
                $q->where('status', 'completed')
                  ->orWhereNotNull('deposit_detected_at');
            });
        }

        $swaps = $query->latest()->get();

        if ($swaps->isEmpty()) {
            $this->info('No unswept swaps found.');
            return Command::SUCCESS;
        }

        $this->info("Found {$swaps->count()} swap(s) to inspect for sweeping...\n");

        $tableRows = [];

        foreach ($swaps as $swap) {
            $this->line("Checking [{$swap->uuid}] on {$swap->from_network} (Deposit Addr: {$swap->deposit_address})...");

            try {
                // 1. Check live balance on deposit address first
                $driver = Blockchain::driver($swap->from_network);
                $bal = $driver->getBalance($swap->deposit_address, $swap->from_token_contract);
                $liveBal = (float) $bal->balanceFormatted;

                if ($liveBal <= 0) {
                    $this->warn("   -> Balance is 0.00 {$swap->from_currency}. Already empty or swept.");
                    $tableRows[] = [
                        $swap->uuid,
                        $swap->from_network,
                        "0.00 {$swap->from_currency}",
                        'Already Empty / Swept',
                        'N/A',
                    ];
                    continue;
                }

                $this->info("   -> Live balance detected: {$liveBal} {$swap->from_currency}. Broadcasting sweep to vault...");

                // 2. Execute sweep
                $sweepRes = $swapService->sweepDeposit($swap);

                if ($sweepRes['success'] && !empty($sweepRes['tx_hash'])) {
                    $swap->refresh();
                    $this->info("   -> Sweep Broadcasted! TX: {$sweepRes['tx_hash']}");

                    $tableRows[] = [
                        $swap->uuid,
                        $swap->from_network,
                        "{$liveBal} {$swap->from_currency}",
                        'SUCCESS',
                        $sweepRes['tx_hash'],
                    ];
                } else {
                    $this->error("   -> Sweep Failed: " . ($sweepRes['error'] ?? 'Unknown error'));
                    $tableRows[] = [
                        $swap->uuid,
                        $swap->from_network,
                        "{$liveBal} {$swap->from_currency}",
                        'FAILED',
                        $sweepRes['error'] ?? 'Unknown error',
                    ];
                }
            } catch (\Throwable $e) {
                $this->error("   -> Error: " . $e->getMessage());
                $tableRows[] = [
                    $swap->uuid,
                    $swap->from_network,
                    'Error',
                    'ERROR',
                    $e->getMessage(),
                ];
            }
        }

        $this->newLine();
        $this->table(['Swap UUID', 'Network', 'Detected Balance', 'Status', 'Sweep TX / Details'], $tableRows);
        $this->info('Back-sweep execution completed.');

        return Command::SUCCESS;
    }
}
