<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PriceFeedService
{
    /**
     * Fallback USD prices if external ticker APIs are unreachable.
     */
    protected static array $fallbackUsdPrices = [
        'BTC'   => 95000.00,
        'ETH'   => 3400.00,
        'SOL'   => 195.00,
        'BNB'   => 620.00,
        'TRX'   => 0.24,
        'MATIC' => 0.65,
        'POL'   => 0.65,
        'AVAX'  => 36.00,
        'LINK'  => 18.50,
        'ARB'   => 0.85,
        'OP'    => 1.90,
        'USDT'  => 1.00,
        'USDC'  => 1.00,
        'FDUSD' => 1.00,
        'WBTC'  => 95000.00,
        'CAKE'  => 2.40,
    ];

    /**
     * Get list of all supported tokens and their network configurations.
     */
    public static function getSupportedTokens(): array
    {
        return [
            // Tron
            [
                'symbol'    => 'USDT',
                'name'      => 'Tether USD (TRC-20)',
                'network'   => 'tron',
                'network_name' => 'TRON Network',
                'contract'  => 'TR7NHqjeKQxGTCi8q8ZY4pL8otSzgjLj6t',
                'decimals'  => 6,
                'is_native' => false,
                'min_amount'=> 5.0,
                'max_amount'=> 50000.0,
                'icon'      => 'https://cryptologos.cc/logos/tether-usdt-logo.svg?v=035',
                'color'     => '#26A17B',
            ],
            [
                'symbol'    => 'TRX',
                'name'      => 'TRON (Native)',
                'network'   => 'tron',
                'network_name' => 'TRON Network',
                'contract'  => null,
                'decimals'  => 6,
                'is_native' => true,
                'min_amount'=> 20.0,
                'max_amount'=> 200000.0,
                'icon'      => 'https://cryptologos.cc/logos/tron-trx-logo.svg?v=035',
                'color'     => '#FF060A',
            ],

            // BSC
            [
                'symbol'    => 'USDT',
                'name'      => 'Tether USD (BEP-20)',
                'network'   => 'bsc',
                'network_name' => 'BNB Smart Chain',
                'contract'  => '0x55d398326f99059fF775485246999027B3197955',
                'decimals'  => 18,
                'is_native' => false,
                'min_amount'=> 5.0,
                'max_amount'=> 50000.0,
                'icon'      => 'https://cryptologos.cc/logos/tether-usdt-logo.svg?v=035',
                'color'     => '#26A17B',
            ],
            [
                'symbol'    => 'USDC',
                'name'      => 'USD Coin (BEP-20)',
                'network'   => 'bsc',
                'network_name' => 'BNB Smart Chain',
                'contract'  => '0x8AC76a51cc950d9822D68b83fE1Ad97B32Cd580d',
                'decimals'  => 18,
                'is_native' => false,
                'min_amount'=> 5.0,
                'max_amount'=> 50000.0,
                'icon'      => 'https://cryptologos.cc/logos/usd-coin-usdc-logo.svg?v=035',
                'color'     => '#2775CA',
            ],
            [
                'symbol'    => 'BNB',
                'name'      => 'BNB (Native)',
                'network'   => 'bsc',
                'network_name' => 'BNB Smart Chain',
                'contract'  => null,
                'decimals'  => 18,
                'is_native' => true,
                'min_amount'=> 0.01,
                'max_amount'=> 100.0,
                'icon'      => 'https://cryptologos.cc/logos/bnb-bnb-logo.svg?v=035',
                'color'     => '#F0B90B',
            ],

            // Solana
            [
                'symbol'    => 'SOL',
                'name'      => 'Solana (Native)',
                'network'   => 'solana',
                'network_name' => 'Solana',
                'contract'  => null,
                'decimals'  => 9,
                'is_native' => true,
                'min_amount'=> 0.05,
                'max_amount'=> 250.0,
                'icon'      => 'https://cryptologos.cc/logos/solana-sol-logo.svg?v=035',
                'color'     => '#14F195',
            ],
            [
                'symbol'    => 'USDT',
                'name'      => 'Tether USD (SPL)',
                'network'   => 'solana',
                'network_name' => 'Solana',
                'contract'  => 'Es9vMFrzaCERmJfrF4H2FYD4KCoNkY11McCe8BenwNYB',
                'decimals'  => 6,
                'is_native' => false,
                'min_amount'=> 5.0,
                'max_amount'=> 50000.0,
                'icon'      => 'https://cryptologos.cc/logos/tether-usdt-logo.svg?v=035',
                'color'     => '#26A17B',
            ],
            [
                'symbol'    => 'USDC',
                'name'      => 'USD Coin (SPL)',
                'network'   => 'solana',
                'network_name' => 'Solana',
                'contract'  => 'EPjFWdd5AufqSSqeM2qN1xzybapC8G4wEGGkZwyTDt1v',
                'decimals'  => 6,
                'is_native' => false,
                'min_amount'=> 5.0,
                'max_amount'=> 50000.0,
                'icon'      => 'https://cryptologos.cc/logos/usd-coin-usdc-logo.svg?v=035',
                'color'     => '#2775CA',
            ],

            // Base
            [
                'symbol'    => 'USDC',
                'name'      => 'USD Coin (Base Native)',
                'network'   => 'base',
                'network_name' => 'Base Network',
                'contract'  => '0x833589fCD6eDb6E08f4c7C32D4f71b54bdA02913',
                'decimals'  => 6,
                'is_native' => false,
                'min_amount'=> 5.0,
                'max_amount'=> 50000.0,
                'icon'      => 'https://cryptologos.cc/logos/usd-coin-usdc-logo.svg?v=035',
                'color'     => '#0052FF',
            ],
            [
                'symbol'    => 'ETH',
                'name'      => 'Ethereum (Base)',
                'network'   => 'base',
                'network_name' => 'Base Network',
                'contract'  => null,
                'decimals'  => 18,
                'is_native' => true,
                'min_amount'=> 0.002,
                'max_amount'=> 20.0,
                'icon'      => 'https://cryptologos.cc/logos/ethereum-eth-logo.svg?v=035',
                'color'     => '#0052FF',
            ],

            // Ethereum Mainnet
            [
                'symbol'    => 'ETH',
                'name'      => 'Ethereum (Mainnet)',
                'network'   => 'ethereum',
                'network_name' => 'Ethereum',
                'contract'  => null,
                'decimals'  => 18,
                'is_native' => true,
                'min_amount'=> 0.005,
                'max_amount'=> 30.0,
                'icon'      => 'https://cryptologos.cc/logos/ethereum-eth-logo.svg?v=035',
                'color'     => '#627EEA',
            ],
            [
                'symbol'    => 'USDT',
                'name'      => 'Tether USD (ERC-20)',
                'network'   => 'ethereum',
                'network_name' => 'Ethereum',
                'contract'  => '0xdAC17F958D2ee523a2206206994597C13D831ec7',
                'decimals'  => 6,
                'is_native' => false,
                'min_amount'=> 15.0,
                'max_amount'=> 50000.0,
                'icon'      => 'https://cryptologos.cc/logos/tether-usdt-logo.svg?v=035',
                'color'     => '#26A17B',
            ],
            [
                'symbol'    => 'USDC',
                'name'      => 'USD Coin (ERC-20)',
                'network'   => 'ethereum',
                'network_name' => 'Ethereum',
                'contract'  => '0xA0b86991c6218b36c1d19D4a2e9Eb0cE3606eB48',
                'decimals'  => 6,
                'is_native' => false,
                'min_amount'=> 15.0,
                'max_amount'=> 50000.0,
                'icon'      => 'https://cryptologos.cc/logos/usd-coin-usdc-logo.svg?v=035',
                'color'     => '#2775CA',
            ],

            // Polygon
            [
                'symbol'    => 'MATIC',
                'name'      => 'Polygon (POL/MATIC)',
                'network'   => 'polygon',
                'network_name' => 'Polygon',
                'contract'  => null,
                'decimals'  => 18,
                'is_native' => true,
                'min_amount'=> 5.0,
                'max_amount'=> 20000.0,
                'icon'      => 'https://cryptologos.cc/logos/polygon-matic-logo.svg?v=035',
                'color'     => '#8247E5',
            ],
            [
                'symbol'    => 'USDT',
                'name'      => 'Tether USD (Polygon)',
                'network'   => 'polygon',
                'network_name' => 'Polygon',
                'contract'  => '0xc2132D05D31c914a87C6611C10748AEb04B58e8F',
                'decimals'  => 6,
                'is_native' => false,
                'min_amount'=> 5.0,
                'max_amount'=> 50000.0,
                'icon'      => 'https://cryptologos.cc/logos/tether-usdt-logo.svg?v=035',
                'color'     => '#26A17B',
            ],

            // Bitcoin
            [
                'symbol'    => 'BTC',
                'name'      => 'Bitcoin (Native)',
                'network'   => 'bitcoin',
                'network_name' => 'Bitcoin',
                'contract'  => null,
                'decimals'  => 8,
                'is_native' => true,
                'min_amount'=> 0.0003,
                'max_amount'=> 2.0,
                'icon'      => 'https://cryptologos.cc/logos/bitcoin-btc-logo.svg?v=035',
                'color'     => '#F7931A',
            ],
        ];
    }

    /**
     * Get USD price for a token symbol.
     */
    /**
     * Fetch and cache all USD token prices in a single batch request.
     */
    public static function getAllPrices(): array
    {
        return Cache::remember("crypto_all_usd_prices", 60, function () {
            $prices = self::$fallbackUsdPrices;
            try {
                $response = Http::timeout(3)->get("https://api.binance.com/api/v3/ticker/price");
                if ($response->successful()) {
                    $tickers = $response->json();
                    foreach ($tickers as $t) {
                        $sym = $t['symbol'] ?? '';
                        if (str_ends_with($sym, 'USDT')) {
                            $base = substr($sym, 0, -4);
                            $prices[$base] = (float) $t['price'];
                        }
                    }
                }
            } catch (\Throwable $e) {
                // Fallback to static pricing table
            }

            return $prices;
        });
    }

    /**
     * Get live USD price for a single crypto symbol.
     */
    public function getUsdPrice(string $symbol): float
    {
        $symbol = strtoupper($symbol);

        if (in_array($symbol, ['USDT', 'USDC', 'FDUSD', 'BUSD', 'DAI', 'CUSD', 'USDD'])) {
            return 1.0;
        }

        $allPrices = self::getAllPrices();
        return $allPrices[$symbol] ?? (self::$fallbackUsdPrices[$symbol] ?? 1.0);
    }

    /**
     * Calculate swap quote between two tokens.
     */
    public function calculateQuote(
        string $fromSymbol,
        string $fromNetwork,
        string $toSymbol,
        string $toNetwork,
        float $fromAmount,
        float $serviceFeePercent = 0.5
    ): array {
        $fromUsdPrice = $this->getUsdPrice($fromSymbol);
        $toUsdPrice   = $this->getUsdPrice($toSymbol);

        // Calculate gross value in USD
        $grossUsdValue = $fromAmount * $fromUsdPrice;

        // Apply service fee percentage (e.g. 0.5%)
        $serviceFeeUsd = $grossUsdValue * ($serviceFeePercent / 100);
        $netUsdValue   = max(0, $grossUsdValue - $serviceFeeUsd);

        // Calculate destination token quantity
        $estimatedToAmount = $toUsdPrice > 0 ? ($netUsdValue / $toUsdPrice) : 0;

        // Exchange rate (1 FromToken = X ToToken)
        $exchangeRate = ($fromUsdPrice / max($toUsdPrice, 0.00000001)) * (1 - ($serviceFeePercent / 100));

        // Network transfer fee estimate in destination token
        $networkFeeEstimate = match (strtolower($toNetwork)) {
            'ethereum' => 0.0015,
            'bitcoin'  => 0.00005,
            'solana'   => 0.00001,
            'tron'     => 0.1,
            'bsc'      => 0.0005,
            'base'     => 0.0001,
            'polygon'  => 0.01,
            default    => 0.0001,
        };

        return [
            'from_symbol'          => strtoupper($fromSymbol),
            'from_network'         => $fromNetwork,
            'from_amount'          => $fromAmount,
            'from_usd_price'       => $fromUsdPrice,
            'to_symbol'            => strtoupper($toSymbol),
            'to_network'           => $toNetwork,
            'to_usd_price'         => $toUsdPrice,
            'estimated_to_amount'  => round($estimatedToAmount, 8),
            'exchange_rate'        => round($exchangeRate, 8),
            'service_fee_percent'  => $serviceFeePercent,
            'service_fee_usd'      => round($serviceFeeUsd, 4),
            'network_fee_estimate' => $networkFeeEstimate,
            'gross_usd_value'      => round($grossUsdValue, 2),
        ];
    }
}
