<?php

namespace App\Services;

use App\Models\CryptoSwap;
use BlockchainSdk\Laravel\Facades\Blockchain;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SwapService
{
    public function __construct(
        protected PriceFeedService $priceFeedService
    ) {}

    /**
     * Create a new anonymous crypto swap order.
     */
    public function createSwap(array $data): CryptoSwap
    {
        $fromNetwork  = strtolower($data['from_network']);
        $fromSymbol   = strtoupper($data['from_currency']);
        $toNetwork    = strtolower($data['to_network']);
        $toSymbol     = strtoupper($data['to_currency']);
        $fromAmount   = (float) $data['from_amount'];
        $payoutAddress= trim($data['payout_address']);
        $refundAddress= isset($data['refund_address']) ? trim($data['refund_address']) : null;

        // Calculate accurate quote & rates
        $quote = $this->priceFeedService->calculateQuote(
            $fromSymbol,
            $fromNetwork,
            $toSymbol,
            $toNetwork,
            $fromAmount
        );

        // Find token contract addresses if applicable
        $fromTokenContract = null;
        $toTokenContract   = null;

        $supportedTokens = PriceFeedService::getSupportedTokens();
        foreach ($supportedTokens as $token) {
            if (strtoupper($token['symbol']) === $fromSymbol && strtolower($token['network']) === $fromNetwork) {
                $fromTokenContract = $token['contract'];
            }
            if (strtoupper($token['symbol']) === $toSymbol && strtolower($token['network']) === $toNetwork) {
                $toTokenContract = $token['contract'];
            }
        }

        // Generate non-custodial ephemeral sub-wallet for this swap via Blockchain SDK
        $driver = Blockchain::driver($fromNetwork);
        $keypair = $driver->generateWallet();

        // Unique order identifier
        $uuid = 'SWAP-' . strtoupper(Str::random(8));

        return CryptoSwap::create([
            'uuid'                => $uuid,
            'from_network'        => $fromNetwork,
            'from_currency'       => $fromSymbol,
            'from_token_contract' => $fromTokenContract,
            'from_amount'         => $fromAmount,
            'to_network'          => $toNetwork,
            'to_currency'         => $toSymbol,
            'to_token_contract'   => $toTokenContract,
            'estimated_to_amount' => $quote['estimated_to_amount'],
            'exchange_rate'       => $quote['exchange_rate'],
            'service_fee_percent' => $quote['service_fee_percent'],
            'network_fee'         => $quote['network_fee_estimate'],
            'deposit_address'     => $keypair->address,
            'deposit_private_key' => $keypair->privateKey,
            'payout_address'      => $payoutAddress,
            'refund_address'      => $refundAddress,
            'status'              => 'pending_deposit',
            'expires_at'          => now()->addMinutes(60),
            'meta'                => [
                'from_usd_price' => $quote['from_usd_price'],
                'to_usd_price'   => $quote['to_usd_price'],
                'gross_usd'      => $quote['gross_usd_value'],
                'service_fee_usd'=> $quote['service_fee_usd'],
            ],
        ]);
    }

    /**
     * Check live blockchain balance for the swap's deposit address.
     */
    public function checkDeposit(CryptoSwap $swap): array
    {
        if (in_array($swap->status, ['completed', 'expired', 'failed', 'refunded'])) {
            return [
                'detected' => false,
                'status'   => $swap->status,
                'balance'  => (float) $swap->detected_amount,
            ];
        }

        try {
            $driver = Blockchain::driver($swap->from_network);
            $tokenBalance = $driver->getBalance($swap->deposit_address, $swap->from_token_contract);
            $balance = (float) $tokenBalance->balanceFormatted;

            Log::info("Deposit check for {$swap->uuid} on {$swap->from_network} address {$swap->deposit_address}: {$balance} {$swap->from_currency}");

            // Check if funds have arrived (minimum viable deposit > 0)
            if ($balance > 0) {
                $depositTx = $this->fetchDepositTransaction($swap);
                $depositTxHash = $depositTx['tx_hash'] ?? $swap->deposit_tx_hash;

                $meta = $swap->meta ?? [];
                if (!empty($depositTx['from_address'])) {
                    $meta['deposit_from_address'] = $depositTx['from_address'];
                }
                if (!empty($depositTx['block_number'])) {
                    $meta['deposit_block_number'] = $depositTx['block_number'];
                }
                if (isset($depositTx['log_index'])) {
                    $meta['deposit_log_index'] = $depositTx['log_index'];
                }

                // Recalculate target payout amount dynamically based on actual deposited funds
                if (abs($balance - (float) $swap->from_amount) > 0.00000001) {
                    $recalculatedQuote = $this->priceFeedService->calculateQuote(
                        $swap->from_currency,
                        $swap->from_network,
                        $swap->to_currency,
                        $swap->to_network,
                        $balance
                    );
                    $quoteAmount = (float)$recalculatedQuote['estimated_to_amount'];
                    $actualToAmount = rtrim(rtrim(sprintf('%.8F', $quoteAmount), '0'), '.');
                } else {
                    $actualToAmount = (string)$swap->estimated_to_amount;
                }

                if ($swap->status === 'pending_deposit') {
                    $swap->update([
                        'status'              => 'deposit_detected',
                        'detected_amount'     => $balance,
                        'actual_to_amount'    => $actualToAmount,
                        'deposit_tx_hash'     => $depositTxHash,
                        'deposit_detected_at' => now(),
                        'meta'                => $meta,
                    ]);
                } else {
                    $swap->update([
                        'detected_amount'  => $balance,
                        'actual_to_amount' => $actualToAmount,
                        'deposit_tx_hash'  => $depositTxHash ?? $swap->deposit_tx_hash,
                        'meta'             => $meta,
                    ]);
                }

                return [
                    'detected' => true,
                    'status'   => $swap->status,
                    'balance'  => $balance,
                ];
            }

            return [
                'detected' => false,
                'status'   => $swap->status,
                'balance'  => $balance,
            ];
        } catch (\Throwable $e) {
            Log::error("Failed to check deposit balance for {$swap->uuid}: " . $e->getMessage());
            return [
                'detected' => false,
                'status'   => $swap->status,
                'balance'  => 0,
                'error'    => $e->getMessage(),
            ];
        }
    }

    /**
     * Attempt to discover incoming transaction details (hash, sender, block, raw amount) for the deposit address.
     */
    public function fetchDepositTransaction(CryptoSwap $swap): ?array
    {
        try {
            $driver = Blockchain::driver($swap->from_network);

            if (method_exists($driver, 'getLatestIncomingTransaction')) {
                $decimals = 18;
                $supportedTokens = PriceFeedService::getSupportedTokens();
                foreach ($supportedTokens as $token) {
                    if (strtoupper($token['symbol']) === $swap->from_currency && strtolower($token['network']) === $swap->from_network) {
                        $decimals = (int) ($token['decimals'] ?? 18);
                        break;
                    }
                }

                $tx = $driver->getLatestIncomingTransaction($swap->deposit_address, $swap->from_token_contract, $decimals);
                if ($tx) {
                    return $tx;
                }
            }

            if (method_exists($driver, 'getLatestIncomingTxHash')) {
                $hash = $driver->getLatestIncomingTxHash($swap->deposit_address, $swap->from_token_contract);
                if ($hash) {
                    return [
                        'tx_hash'      => $hash,
                        'from_address' => null,
                    ];
                }
            }

            return null;
        } catch (\Throwable $e) {
            Log::warning("Could not fetch deposit transaction for {$swap->uuid}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Attempt to discover incoming transaction hash for the deposit address.
     */
    public function fetchDepositTxHash(CryptoSwap $swap): ?string
    {
        $tx = $this->fetchDepositTransaction($swap);
        return $tx['tx_hash'] ?? null;
    }

    /**
     * Sweep deposited funds from temporary deposit sub-wallet to master vault.
     */
    public function sweepDeposit(CryptoSwap $swap): array
    {
        $fromNetwork = $swap->from_network;
        $driver = Blockchain::driver($fromNetwork);
        $masterVault = Blockchain::getMasterWallet($fromNetwork);
        $gasKey = Blockchain::getMasterGasKey($fromNetwork);

        if (!$masterVault) {
            Log::warning("No master wallet configured for network {$fromNetwork}. Skipping on-chain sweep broadcast.");
            return [
                'success' => false,
                'message' => "No master wallet address configured for network {$fromNetwork}.",
            ];
        }

        try {
            $swap->update(['status' => 'sweeping']);

            if ($swap->from_token_contract && $gasKey) {
                // Token sweep with automated gas fueling sponsorship
                $result = $driver->sweepTokenWithGasSponsorship(
                    $swap->deposit_private_key,
                    $gasKey,
                    $masterVault,
                    $swap->from_token_contract
                );
            } else {
                // Native coin sweep
                $result = $driver->sweep(
                    $swap->deposit_private_key,
                    $masterVault,
                    $swap->from_token_contract
                );
            }

            if ($result->success && $result->txHash) {
                $status = !empty($swap->payout_tx_hash) ? 'completed' : 'sweeping';
                $swap->update([
                    'status'        => $status,
                    'sweep_tx_hash' => $result->txHash,
                    'swept_at'      => now(),
                ]);

                return [
                    'success' => true,
                    'tx_hash' => $result->txHash,
                ];
            }

            return [
                'success' => false,
                'error'   => $result->errorMessage,
            ];
        } catch (\Throwable $e) {
            Log::error("Sweep error for swap {$swap->uuid}: " . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Send swapped target tokens from platform liquidity/hot wallet to user payout address.
     */
    public function executePayout(CryptoSwap $swap): array
    {
        $toNetwork = $swap->to_network;
        $driver = Blockchain::driver($toNetwork);
        $payoutKey = Blockchain::getMasterGasKey($toNetwork);

        if (!$payoutKey) {
            Log::warning("No payout private key configured for network {$toNetwork}.");
            return [
                'success' => false,
                'message' => "No hot payout wallet configured for {$toNetwork}.",
            ];
        }

        try {
            $swap->update(['status' => 'sending_payout']);

            $amountToSend = (string) ($swap->actual_to_amount ?? $swap->estimated_to_amount);
            if (stripos($amountToSend, 'e') !== false) {
                $amountToSend = rtrim(rtrim(sprintf('%.8F', (float)$amountToSend), '0'), '.');
            }

            $decimals = 18;
            $supportedTokens = PriceFeedService::getSupportedTokens();
            foreach ($supportedTokens as $token) {
                if (strtoupper($token['symbol']) === $swap->to_currency && strtolower($token['network']) === $toNetwork) {
                    $decimals = (int) $token['decimals'];
                    break;
                }
            }

            $result = $driver->sendTransaction([
                'from_private_key' => $payoutKey,
                'private_key'      => $payoutKey,
                'to'               => $swap->payout_address,
                'amount'           => $amountToSend,
                'token_contract'   => $swap->to_token_contract,
                'decimals'         => $decimals,
            ]);

            if ($result->success && $result->txHash) {
                $swap->update([
                    'status'         => 'sending_payout',
                    'payout_tx_hash' => $result->txHash,
                ]);

                return [
                    'success' => true,
                    'tx_hash' => $result->txHash,
                ];
            }

            return [
                'success' => false,
                'error'   => $result->errorMessage,
            ];
        } catch (\Throwable $e) {
            Log::error("Payout error for swap {$swap->uuid}: " . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Verify on-chain transaction confirmation status.
     * Returns: true (confirmed success), false (confirmed reverted/failed), null (still pending in mempool).
     */
    public function verifyTransactionSuccess(string $network, string $txHash): ?bool
    {
        $network = strtolower($network);

        try {
            $driver = Blockchain::driver($network);

            // Solana
            if ($network === 'solana') {
                $res = $driver->getRpc()->call('getSignatureStatuses', [[$txHash], ['searchTransactionHistory' => true]]);
                $status = $res['result']['value'][0] ?? null;
                if ($status === null) {
                    return null; // still pending
                }
                if (!empty($status['err'])) {
                    return false; // reverted
                }
                $conf = $status['confirmationStatus'] ?? '';
                return in_array($conf, ['confirmed', 'finalized']);
            }

            // TRON
            if ($network === 'tron') {
                $res = $driver->getRpc()->post('wallet/gettransactionbyid', ['value' => $txHash]);
                if (empty($res['ret'])) {
                    return null; // pending
                }
                $code = $res['ret'][0]['contractRet'] ?? '';
                if ($code === 'SUCCESS') return true;
                if ($code === 'REVERT' || $code === 'OUT_OF_TIME') return false;
                return null;
            }

            // Bitcoin
            if ($network === 'bitcoin') {
                $client = new \GuzzleHttp\Client(['timeout' => 5, 'verify' => false, 'http_errors' => false]);
                $endpoints = [
                    "https://blockstream.info/api/tx/{$txHash}/status",
                    "https://mempool.space/api/tx/{$txHash}/status",
                ];
                foreach ($endpoints as $url) {
                    try {
                        $res = $client->get($url);
                        if ($res->getStatusCode() === 200) {
                            $data = json_decode($res->getBody()->getContents(), true);
                            if (!empty($data['confirmed'])) {
                                return true;
                            }
                            return null; // found, but still unconfirmed in mempool
                        }
                    } catch (\Throwable $e) {
                        // try next
                    }
                }
                return null;
            }

            // EVM Networks
            if (method_exists($driver, 'getTransactionReceipt')) {
                $receipt = $driver->getTransactionReceipt($txHash);
                if ($receipt === null) {
                    return null; // still in mempool
                }
                $status = $receipt['status'] ?? null;
                if ($status === '0x1' || $status === 1 || $status === '1') {
                    return true;
                }
                if ($status === '0x0' || $status === 0 || $status === '0') {
                    return false;
                }
            }
        } catch (\Throwable $e) {
            Log::warning("Could not verify on-chain status for TX {$txHash} on {$network}: " . $e->getMessage());
        }

        return null;
    }

    /**
     * Advance the swap order lifecycle automatically with resilient retry handling.
     */
    public function processSwapLifecycle(CryptoSwap $swap): void
    {
        // Check on-chain confirmations if payout is in-flight
        if (!empty($swap->payout_tx_hash)) {
            $verified = $this->verifyTransactionSuccess($swap->to_network, $swap->payout_tx_hash);
            if ($verified === true) {
                if ($swap->status !== 'completed') {
                    $swap->update([
                        'status'      => 'completed',
                        'paid_out_at' => $swap->paid_out_at ?? now(),
                    ]);
                }
                return;
            } elseif ($verified === false) {
                Log::error("Payout transaction {$swap->payout_tx_hash} reverted on-chain for {$swap->uuid}. Re-queueing payout...");
                $meta = $swap->meta ?? [];
                $meta['last_payout_error'] = "Transaction {$swap->payout_tx_hash} reverted on-chain.";
                $swap->update([
                    'status'         => 'payout_failed',
                    'payout_tx_hash' => null,
                    'meta'           => $meta,
                ]);
            } else {
                // Still pending in mempool, wait for next block
                return;
            }
        }

        // Check on-chain confirmations if sweep is in-flight
        if (!empty($swap->sweep_tx_hash)) {
            $verified = $this->verifyTransactionSuccess($swap->from_network, $swap->sweep_tx_hash);
            if ($verified === false) {
                Log::error("Sweep transaction {$swap->sweep_tx_hash} reverted on-chain for {$swap->uuid}. Re-queueing sweep...");
                $meta = $swap->meta ?? [];
                $meta['last_sweep_error'] = "Transaction {$swap->sweep_tx_hash} reverted on-chain.";
                $swap->update([
                    'status'        => 'sweep_failed',
                    'sweep_tx_hash' => null,
                    'meta'          => $meta,
                ]);
            } elseif ($verified === null) {
                // Still pending sweep confirmation
                return;
            }
        }

        // Don't process final states
        if (in_array($swap->status, ['completed', 'refunded'])) {
            return;
        }

        // If swap has expired and no deposit was detected, mark as expired
        if ($swap->isExpired() && empty($swap->deposit_detected_at) && $swap->status === 'pending_deposit') {
            $swap->update(['status' => 'expired']);
            return;
        }

        // Step 1: Check deposit if pending
        if ($swap->status === 'pending_deposit') {
            $check = $this->checkDeposit($swap);
            if (!$check['detected']) {
                return;
            }
        }

        // Step 2: Confirm deposit
        if ($swap->status === 'deposit_detected') {
            $swap->update([
                'status'               => 'confirming',
                'deposit_confirmed_at' => $swap->deposit_confirmed_at ?? now(),
            ]);
        }

        // Step 3: Sweep deposit to master vault (if not already swept)
        if (empty($swap->sweep_tx_hash) && !in_array($swap->status, ['pending_deposit', 'expired', 'failed', 'refunded'])) {
            $sweepRes = $this->sweepDeposit($swap);
            if (!$sweepRes['success']) {
                Log::warning("Sweep attempt for {$swap->uuid} pending/retrying: " . ($sweepRes['error'] ?? 'Unknown error'));
                $meta = $swap->meta ?? [];
                $meta['last_sweep_error'] = $sweepRes['error'] ?? 'Sweep failed';
                $swap->update([
                    'status' => 'sweeping',
                    'meta'   => $meta,
                ]);
                return; // Wait for deposit to be swept before sending payout!
            }
        }

        // Step 4: Execute payout to user (only after deposit is swept)
        if (empty($swap->payout_tx_hash) && !in_array($swap->status, ['pending_deposit', 'expired', 'failed', 'refunded'])) {
            $payoutRes = $this->executePayout($swap);
            if (!$payoutRes['success']) {
                Log::warning("Payout attempt for {$swap->uuid} pending/retrying: " . ($payoutRes['error'] ?? 'Unknown error'));
                $meta = $swap->meta ?? [];
                $meta['last_payout_error'] = $payoutRes['error'] ?? 'Payout failed';
                $swap->update([
                    'status' => 'sending_payout',
                    'meta'   => $meta,
                ]);
            }
        }
    }

    /**
     * Back-sweep completed swaps that still hold unswept deposits.
     */
    public function backSweepDeposit(CryptoSwap $swap): array
    {
        if (!empty($swap->sweep_tx_hash)) {
            return [
                'success' => true,
                'message' => 'Already swept',
                'tx_hash' => $swap->sweep_tx_hash,
            ];
        }

        try {
            $driver = Blockchain::driver($swap->from_network);
            $tokenBalance = $driver->getBalance($swap->deposit_address, $swap->from_token_contract);
            $balance = (float) $tokenBalance->balanceFormatted;

            // Also ensure deposit_tx_hash is filled if missing
            if (empty($swap->deposit_tx_hash)) {
                $depositTxHash = $this->fetchDepositTxHash($swap);
                if ($depositTxHash) {
                    $swap->update(['deposit_tx_hash' => $depositTxHash]);
                }
            }

            if ($balance <= 0) {
                return [
                    'success' => false,
                    'message' => "Deposit address {$swap->deposit_address} has 0.00 balance on-chain.",
                ];
            }

            // Execute sweep to master vault
            return $this->sweepDeposit($swap);
        } catch (\Throwable $e) {
            Log::error("Back-sweep error for {$swap->uuid}: " . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }
}
