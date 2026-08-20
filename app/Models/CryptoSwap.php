<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CryptoSwap extends Model
{
    use HasFactory;

    protected $table = 'crypto_swaps';

    protected $guarded = [];

    protected $casts = [
        'deposit_private_key' => 'encrypted',
        'from_amount'         => 'decimal:8',
        'estimated_to_amount' => 'decimal:8',
        'actual_to_amount'    => 'decimal:8',
        'detected_amount'     => 'decimal:8',
        'exchange_rate'       => 'decimal:8',
        'service_fee_percent' => 'decimal:3',
        'network_fee'         => 'decimal:8',
        'meta'                => 'array',
        'deposit_detected_at' => 'datetime',
        'deposit_confirmed_at'=> 'datetime',
        'swept_at'            => 'datetime',
        'paid_out_at'         => 'datetime',
        'expires_at'          => 'datetime',
    ];

    /**
     * Determine if the swap order is expired.
     */
    public function isExpired(): bool
    {
        return in_array($this->status, ['pending_deposit']) && $this->expires_at->isPast();
    }

    /**
     * Get explorer URL for a given network and transaction hash.
     */
    public static function getExplorerTxUrl(string $network, ?string $txHash): ?string
    {
        if (!$txHash) {
            return null;
        }

        return match (strtolower($network)) {
            'ethereum'  => "https://etherscan.io/tx/{$txHash}",
            'bsc'       => "https://bscscan.com/tx/{$txHash}",
            'polygon'   => "https://polygonscan.com/tx/{$txHash}",
            'arbitrum'  => "https://arbiscan.io/tx/{$txHash}",
            'optimism'  => "https://optimistic.etherscan.io/tx/{$txHash}",
            'base'      => "https://basescan.org/tx/{$txHash}",
            'avalanche' => "https://snowtrace.io/tx/{$txHash}",
            'solana'    => "https://solscan.io/tx/{$txHash}",
            'tron'      => "https://tronscan.org/#/transaction/{$txHash}",
            'bitcoin'   => "https://mempool.space/tx/{$txHash}",
            default     => "https://blockscan.com/tx/{$txHash}",
        };
    }

    /**
     * Get explorer URL for a given address.
     */
    public static function getExplorerAddressUrl(string $network, ?string $address): ?string
    {
        if (!$address) {
            return null;
        }

        return match (strtolower($network)) {
            'ethereum'  => "https://etherscan.io/address/{$address}",
            'bsc'       => "https://bscscan.com/address/{$address}",
            'polygon'   => "https://polygonscan.com/address/{$address}",
            'arbitrum'  => "https://arbiscan.io/address/{$address}",
            'optimism'  => "https://optimistic.etherscan.io/address/{$address}",
            'base'      => "https://basescan.org/address/{$address}",
            'avalanche' => "https://snowtrace.io/address/{$address}",
            'solana'    => "https://solscan.io/account/{$address}",
            'tron'      => "https://tronscan.org/#/address/{$address}",
            'bitcoin'   => "https://mempool.space/address/{$address}",
            default     => "https://blockscan.com/address/{$address}",
        };
    }

    /**
     * Step index (1 to 5) for UI progress bar.
     */
    public function getStepIndexAttribute(): int
    {
        return match ($this->status) {
            'pending_deposit'                  => 1,
            'deposit_detected', 'confirming'   => 2,
            'sweeping'                         => 3,
            'sending_payout'                   => 4,
            'completed'                        => 5,
            'failed', 'expired', 'refunded'    => -1,
            default                            => 1,
        };
    }

    /**
     * Human readable status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending_deposit'  => 'Awaiting Deposit',
            'deposit_detected' => 'Deposit Detected',
            'confirming'       => 'Confirming On-Chain',
            'sweeping'         => 'Consolidating Vault',
            'sending_payout'   => 'Sending Payout',
            'completed'        => 'Swap Completed',
            'failed'           => 'Swap Failed',
            'expired'          => 'Order Expired',
            'refunded'         => 'Refunded',
            default            => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function getDepositExplorerUrlAttribute(): ?string
    {
        return self::getExplorerAddressUrl($this->from_network, $this->deposit_address);
    }

    public function getDepositTxExplorerUrlAttribute(): ?string
    {
        return self::getExplorerTxUrl($this->from_network, $this->deposit_tx_hash);
    }

    public function getSweepTxExplorerUrlAttribute(): ?string
    {
        return self::getExplorerTxUrl($this->from_network, $this->sweep_tx_hash);
    }

    public function getPayoutTxExplorerUrlAttribute(): ?string
    {
        return self::getExplorerTxUrl($this->to_network, $this->payout_tx_hash);
    }
}
