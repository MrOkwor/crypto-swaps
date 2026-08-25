<?php

namespace App\Console\Commands;

use App\Models\CryptoSwap;
use App\Services\SwapService;
use Illuminate\Console\Command;

class FillDepositHashCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'swap:fill-deposit-hash 
                            {--uuid= : Specific swap UUID} 
                            {--tx= : Manually provided transaction hash to assign}
                            {--api-key= : Optional BscScan/Etherscan API key to use for lookup}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Back-fill missing deposit transaction hashes for completed or active swaps';

    /**
     * Execute the console command.
     */
    public function handle(SwapService $swapService): int
    {
        $specificUuid = $this->option('uuid');
        $manualTx = $this->option('tx');
        $apiKey = $this->option('api-key');

        $this->info('====================================================');
        $this->info('     NexSwap — Deposit Hash Back-Filler             ');
        $this->info('====================================================');

        if ($specificUuid && $manualTx) {
            $swap = CryptoSwap::where('uuid', $specificUuid)->first();
            if (!$swap) {
                $this->error("Swap [{$specificUuid}] not found.");
                return Command::FAILURE;
            }

            $swap->update(['deposit_tx_hash' => $manualTx]);
            $this->info("Assigned Deposit TX Hash [{$manualTx}] to [{$swap->uuid}].");
            return Command::SUCCESS;
        }

        $query = CryptoSwap::query()->whereNull('deposit_tx_hash');

        if ($specificUuid) {
            $query->where('uuid', $specificUuid);
        } else {
            $query->whereNotNull('deposit_detected_at');
        }

        $swaps = $query->latest()->get();

        if ($swaps->isEmpty()) {
            $this->info('No swaps with missing deposit hashes found.');
            return Command::SUCCESS;
        }

        $this->info("Found {$swaps->count()} swap(s) to resolve deposit hashes...\n");

        $tableRows = [];

        foreach ($swaps as $swap) {
            $this->line("Checking [{$swap->uuid}] on {$swap->from_network} (Deposit: {$swap->deposit_address})...");

            $depositTx = $swapService->fetchDepositTransaction($swap);
            $txHash = $depositTx['tx_hash'] ?? null;
            $fromAddress = $depositTx['from_address'] ?? null;

            // If an API key was passed via CLI for EVM chains as fallback
            if (!$txHash && $apiKey && in_array(strtolower($swap->from_network), ['bsc', 'ethereum', 'polygon', 'base', 'arbitrum', 'optimism'])) {
                $network = strtolower($swap->from_network);
                $endpoints = [
                    'bsc'      => 'https://api.bscscan.com/api',
                    'ethereum' => 'https://api.etherscan.io/api',
                    'polygon'  => 'https://api.polygonscan.com/api',
                    'base'     => 'https://api.basescan.org/api',
                    'arbitrum' => 'https://api.arbiscan.io/api',
                    'optimism' => 'https://api-optimistic.etherscan.io/api',
                ];

                if (isset($endpoints[$network])) {
                    try {
                        $client = new \GuzzleHttp\Client(['timeout' => 5]);
                        $apiUrl = "{$endpoints[$network]}?module=account&action=txlist&address={$swap->deposit_address}&apikey={$apiKey}&sort=desc";
                        $res = $client->get($apiUrl);
                        $data = json_decode($res->getBody()->getContents(), true);
                        if (!empty($data['result']) && is_array($data['result'])) {
                            foreach ($data['result'] as $tx) {
                                if (strtolower($tx['to'] ?? '') === strtolower($swap->deposit_address)) {
                                    $txHash = $tx['hash'];
                                    $fromAddress = $tx['from'] ?? $fromAddress;
                                    break;
                                }
                            }
                            if (!$txHash && !empty($data['result'][0]['hash'])) {
                                $txHash = $data['result'][0]['hash'];
                                $fromAddress = $data['result'][0]['from'] ?? $fromAddress;
                            }
                        }
                    } catch (\Throwable $e) {
                        // ignore
                    }
                }
            }

            if ($txHash) {
                $updateData = ['deposit_tx_hash' => $txHash];
                if ($fromAddress) {
                    $meta = $swap->meta ?? [];
                    $meta['deposit_from_address'] = $fromAddress;
                    $updateData['meta'] = $meta;
                }
                $swap->update($updateData);
                $this->info("   -> Discovered & Saved TX: {$txHash}" . ($fromAddress ? " (From: {$fromAddress})" : ''));
                $tableRows[] = [
                    $swap->uuid,
                    $swap->from_network,
                    $swap->deposit_address,
                    'SUCCESS',
                    $txHash,
                ];
            } else {
                $this->warn("   -> Could not automatically discover deposit hash for {$swap->from_network}.");
                $tableRows[] = [
                    $swap->uuid,
                    $swap->from_network,
                    $swap->deposit_address,
                    'NOT FOUND',
                    'Provide via --tx=<hash> or add API key',
                ];
            }
        }

        $this->newLine();
        $this->table(['Swap UUID', 'Network', 'Deposit Address', 'Status', 'Deposit TX Hash'], $tableRows);
        return Command::SUCCESS;
    }
}
