<?php

namespace App\Http\Controllers;

use App\Models\CryptoSwap;
use App\Services\PriceFeedService;
use BlockchainSdk\Laravel\Facades\Blockchain;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WithdrawalController extends Controller
{
    protected PriceFeedService $priceFeedService;

    public function __construct(PriceFeedService $priceFeedService)
    {
        $this->priceFeedService = $priceFeedService;
    }

    /**
     * Display the Master Wallets & Token Withdrawal management console.
     */
    public function index()
    {
        $networksConfig = config('blockchainsdk.networks', []);
        $wallets = [];
        $supportedTokensByNetwork = [];
        $prices = [];

        // Build token list by network from config and PriceFeedService
        $supportedTokensList = PriceFeedService::getSupportedTokens();
        foreach ($supportedTokensList as $token) {
            $net = strtolower($token['network']);
            $supportedTokensByNetwork[$net][] = $token;
            $sym = strtoupper($token['symbol']);
            if (!isset($prices[$sym])) {
                $prices[$sym] = $this->priceFeedService->getUsdPrice($sym);
            }
        }

        foreach ($networksConfig as $netKey => $netConfig) {
            $currency = $netConfig['currency'] ?? 'ETH';
            if (!isset($prices[$currency])) {
                $prices[$currency] = $this->priceFeedService->getUsdPrice($currency);
            }

            $masterVaultAddress = config("blockchainsdk.master_wallets.{$netKey}");
            $hasPrivateKey = !empty(config("blockchainsdk.master_gas_wallets.{$netKey}.private_key"));

            // Get tokens configured for this network in blockchainsdk config
            $configuredTokens = [];
            if (!empty($netConfig['tokens'])) {
                foreach ($netConfig['tokens'] as $sym => $tData) {
                    $symUpper = strtoupper($sym);
                    $price = $this->priceFeedService->getUsdPrice($symUpper);
                    $prices[$symUpper] = $price;
                    $configuredTokens[] = [
                        'symbol'        => $symUpper,
                        'name'          => $tData['name'] ?? $symUpper,
                        'contract'      => $tData['contract'] ?? null,
                        'decimals'      => $tData['decimals'] ?? 18,
                        'usd_price'     => $price,
                        'is_native'     => false,
                    ];
                }
            }

            $wallets[] = [
                'network'               => $netKey,
                'network_name'          => ucfirst($netKey),
                'type'                  => $netConfig['type'] ?? 'evm',
                'currency'              => $currency,
                'native_usd_price'      => $prices[$currency] ?? 0.0,
                'master_vault_address'  => $masterVaultAddress,
                'master_vault_explorer' => CryptoSwap::getExplorerAddressUrl($netKey, $masterVaultAddress),
                'has_private_key'       => $hasPrivateKey,
                'tokens'                => $configuredTokens,
            ];
        }

        return view('admin.withdraw', compact('wallets', 'prices'));
    }

    /**
     * Query live on-chain balance and USD value for a wallet and specific token (or native).
     */
    public function getBalance(Request $request): JsonResponse
    {
        $network = strtolower((string) $request->input('network'));
        $address = (string) $request->input('address');
        $tokenContract = $request->input('token_contract') ?: null;
        $symbol = strtoupper((string) $request->input('symbol', ''));

        if (empty($network) || empty($address)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Network and address are required.',
            ], 422);
        }

        try {
            $driver = Blockchain::driver($network);
            $tokenBalance = $driver->getBalance($address, $tokenContract);

            $resolvedSymbol = $symbol ?: $tokenBalance->symbol;
            $usdPrice = $this->priceFeedService->getUsdPrice($resolvedSymbol);
            $usdValue = (float) $tokenBalance->balanceFormatted * $usdPrice;

            $estimatedFee = match ($network) {
                'ethereum'  => 0.001,
                'bsc'       => 0.0005,
                'polygon'   => 0.01,
                'arbitrum', 'optimism', 'base', 'linea', 'scroll', 'zksync' => 0.0001,
                'avalanche' => 0.005,
                'fantom'    => 0.05,
                'cronos'    => 0.5,
                'celo'      => 0.01,
                'mantle'    => 0.01,
                'solana'    => 0.00001,
                'tron'      => 1.5,
                'bitcoin'   => 0.00003,
                default     => 0.0005,
            };

            $balFloat = (float) $tokenBalance->balanceFormatted;
            $maxSweepable = empty($tokenContract) ? max(0, $balFloat - $estimatedFee) : $balFloat;

            return response()->json([
                'status'              => 'success',
                'network'             => $network,
                'address'             => $address,
                'symbol'              => $resolvedSymbol,
                'token_contract'      => $tokenContract,
                'balance_formatted'   => $tokenBalance->balanceFormatted,
                'balance_raw'         => $tokenBalance->balanceRaw,
                'decimals'            => $tokenBalance->decimals,
                'usd_price'           => $usdPrice,
                'usd_value'           => round($usdValue, 2),
                'usd_value_formatted' => '$' . number_format($usdValue, 2),
                'estimated_fee'       => $estimatedFee,
                'max_sweepable'       => $maxSweepable,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'              => 'error',
                'message'             => $e->getMessage(),
                'balance_formatted'   => '0.00',
                'usd_value'           => 0.0,
                'usd_value_formatted' => '$0.00',
                'max_sweepable'       => 0.0,
            ], 500);
        }
    }

    /**
     * Execute an on-chain withdrawal from the master vault to a recipient wallet.
     */
    public function withdraw(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'network'           => 'required|string|max:32',
            'recipient_address' => 'required|string|max:128',
            'amount'            => 'required|numeric|min:0.00000001',
            'symbol'            => 'required|string|max:16',
            'token_contract'    => 'nullable|string|max:128',
            'decimals'          => 'nullable|integer|min:0|max:36',
        ]);

        $network = strtolower($validated['network']);
        $recipient = trim($validated['recipient_address']);
        $amount = (string) $validated['amount'];
        $tokenContract = !empty($validated['token_contract']) ? trim($validated['token_contract']) : null;
        $symbol = strtoupper($validated['symbol']);
        $decimals = (int) ($validated['decimals'] ?? 18);

        // 1. Validate recipient address format using BlockchainSdk driver
        if (!Blockchain::validateAddress($network, $recipient)) {
            return response()->json([
                'status'  => 'error',
                'message' => "Invalid {$network} destination address: {$recipient}",
            ], 422);
        }

        // 2. Retrieve master private key for this network
        $privateKey = Blockchain::getMasterGasKey($network);
        if (empty($privateKey)) {
            return response()->json([
                'status'  => 'error',
                'message' => "No private key configured for network [{$network}]. Set BLOCKCHAIN_GAS_KEY_" . strtoupper($network) . " in .env.",
            ], 422);
        }

        try {
            $driver = Blockchain::driver($network);

            // 3. For native coin transfers (no token contract), automatically handle gas reservation
            if (empty($tokenContract)) {
                $masterAddress = config("blockchainsdk.master_wallets.{$network}")
                    ?: config("blockchainsdk.master_gas_wallets.{$network}.address");

                if ($masterAddress) {
                    $nativeBal = $driver->getBalance($masterAddress);
                    $availNative = (float) $nativeBal->balanceFormatted;
                    $reqAmount = (float) $amount;

                    $estimatedFee = match ($network) {
                        'ethereum'  => 0.001,
                        'bsc'       => 0.0005,
                        'polygon'   => 0.01,
                        'arbitrum', 'optimism', 'base', 'linea', 'scroll', 'zksync' => 0.0001,
                        'avalanche' => 0.005,
                        'fantom'    => 0.05,
                        'cronos'    => 0.5,
                        'celo'      => 0.01,
                        'mantle'    => 0.01,
                        'solana'    => 0.00001,
                        'tron'      => 1.5,
                        'bitcoin'   => 0.00003,
                        default     => 0.0005,
                    };

                    // Check if total balance cannot cover the gas fee alone
                    if ($availNative <= $estimatedFee) {
                        return response()->json([
                            'status'  => 'error',
                            'message' => "Insufficient {$symbol} to cover transaction gas fee. Available: {$availNative} {$symbol}, Minimum Gas: ~{$estimatedFee} {$symbol}.",
                        ], 422);
                    }

                    // If user is attempting to sweep all or amount exceeds max possible after fee:
                    if ($reqAmount + $estimatedFee > $availNative || $reqAmount >= ($availNative * 0.95)) {
                        // Use native driver sweep method which calculates exact gas on-chain
                        $sweepRes = $driver->sweep($privateKey, $recipient);
                        if ($sweepRes->success && $sweepRes->txHash) {
                            $explorerUrl = CryptoSwap::getExplorerTxUrl($network, $sweepRes->txHash);

                            Log::info("Master wallet sweep withdrawal successful", [
                                'network'      => $network,
                                'recipient'    => $recipient,
                                'symbol'       => $symbol,
                                'tx_hash'      => $sweepRes->txHash,
                                'explorer_url' => $explorerUrl,
                            ]);

                            return response()->json([
                                'status'       => 'success',
                                'message'      => "Successfully swept full {$symbol} balance (gas fee automatically deducted)!",
                                'tx_hash'      => $sweepRes->txHash,
                                'explorer_url' => $explorerUrl,
                                'network'      => $network,
                                'recipient'    => $recipient,
                                'amount'       => (string)max(0, $availNative - $estimatedFee),
                                'symbol'       => $symbol,
                            ]);
                        } elseif (!$sweepRes->success && !empty($sweepRes->errorMessage)) {
                            // If sweep failed, provide detailed error
                            return response()->json([
                                'status'  => 'error',
                                'message' => $sweepRes->errorMessage,
                            ], 422);
                        }
                    }
                }
            }

            Log::info("Initiating master wallet withdrawal", [
                'network'        => $network,
                'recipient'      => $recipient,
                'amount'         => $amount,
                'symbol'         => $symbol,
                'token_contract' => $tokenContract,
            ]);

            // Execute on-chain transaction
            $result = $driver->sendTransaction([
                'from_private_key' => $privateKey,
                'private_key'      => $privateKey,
                'to'               => $recipient,
                'amount'           => $amount,
                'token_contract'   => $tokenContract,
                'decimals'         => $decimals,
            ]);

            if ($result->success && $result->txHash) {
                $explorerUrl = CryptoSwap::getExplorerTxUrl($network, $result->txHash);

                Log::info("Master wallet withdrawal successful", [
                    'network'      => $network,
                    'recipient'    => $recipient,
                    'amount'       => $amount,
                    'symbol'       => $symbol,
                    'tx_hash'      => $result->txHash,
                    'explorer_url' => $explorerUrl,
                ]);

                return response()->json([
                    'status'       => 'success',
                    'message'      => "Successfully broadcasted withdrawal of {$amount} {$symbol}!",
                    'tx_hash'      => $result->txHash,
                    'explorer_url' => $explorerUrl,
                    'network'      => $network,
                    'recipient'    => $recipient,
                    'amount'       => $amount,
                    'symbol'       => $symbol,
                ]);
            }

            return response()->json([
                'status'  => 'error',
                'message' => $result->errorMessage ?? 'Transaction broadcast rejected on-chain.',
            ], 500);
        } catch (\Throwable $e) {
            Log::error("Master wallet withdrawal failed: " . $e->getMessage(), [
                'network'   => $network,
                'recipient' => $recipient,
                'amount'    => $amount,
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
