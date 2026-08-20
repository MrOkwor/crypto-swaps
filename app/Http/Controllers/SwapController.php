<?php

namespace App\Http\Controllers;

use App\Models\CryptoSwap;
use App\Rules\ValidCryptoAddress;
use App\Services\PriceFeedService;
use App\Services\SwapService;
use BlockchainSdk\Laravel\Facades\Blockchain;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SwapController extends Controller
{
    public function __construct(
        protected SwapService $swapService,
        protected PriceFeedService $priceFeedService
    ) {}

    /**
     * Display the anonymous crypto swap exchange interface.
     */
    public function index(): View
    {
        $supportedTokens = PriceFeedService::getSupportedTokens();
        $recentSwaps = CryptoSwap::latest()->take(6)->get();

        return view('swap.index', compact('supportedTokens', 'recentSwaps'));
    }

    /**
     * Display a paginated explorer / index of all swaps with filters and statistics.
     */
    public function list(Request $request): View
    {
        $query = CryptoSwap::query()->latest();

        // Search by UUID, Deposit Address, Payout Address, Tx Hash
        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('uuid', 'like', "%{$search}%")
                  ->orWhere('deposit_address', 'like', "%{$search}%")
                  ->orWhere('payout_address', 'like', "%{$search}%")
                  ->orWhere('deposit_tx_hash', 'like', "%{$search}%")
                  ->orWhere('payout_tx_hash', 'like', "%{$search}%")
                  ->orWhere('sweep_tx_hash', 'like', "%{$search}%");
            });
        }

        // Filter by Status
        if ($status = $request->input('status')) {
            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        // Filter by Network (from or to)
        if ($network = $request->input('network')) {
            if ($network !== 'all') {
                $query->where(function ($q) use ($network) {
                    $q->where('from_network', $network)
                      ->orWhere('to_network', $network);
                });
            }
        }

        // Filter by Currency (from or to)
        if ($currency = $request->input('currency')) {
            if ($currency !== 'all') {
                $query->where(function ($q) use ($currency) {
                    $q->where('from_currency', $currency)
                      ->orWhere('to_currency', $currency);
                });
            }
        }

        $perPage = min(max((int) $request->input('per_page', 15), 5), 50);
        $swaps = $query->paginate($perPage)->withQueryString();

        // Aggregate statistics
        $stats = [
            'total'       => CryptoSwap::count(),
            'completed'   => CryptoSwap::where('status', 'completed')->count(),
            'pending'     => CryptoSwap::whereIn('status', ['pending_deposit', 'deposit_detected', 'confirming', 'sweeping', 'sending_payout'])->count(),
            'active_24h'  => CryptoSwap::where('created_at', '>=', now()->subDay())->count(),
        ];

        $networksConfig = config('blockchainsdk.networks', []);
        $availableNetworks = !empty($networksConfig) ? array_keys($networksConfig) : ['tron', 'ethereum', 'bsc', 'polygon', 'arbitrum', 'optimism', 'base', 'avalanche', 'solana', 'bitcoin'];
        $availableCurrencies = ['USDT', 'USDC', 'BTC', 'ETH', 'SOL', 'TRX', 'BNB', 'POL', 'AVAX'];

        return view('swap.list', compact('swaps', 'stats', 'availableNetworks', 'availableCurrencies'));
    }

    /**
     * Get live price quote between two selected tokens.
     */
    public function quote(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'from_currency' => 'required|string|max:16',
            'from_network'  => 'required|string|max:32',
            'to_currency'   => 'required|string|max:16',
            'to_network'    => 'required|string|max:32',
            'from_amount'   => 'required|numeric|min:0.00000001',
        ]);

        $quote = $this->priceFeedService->calculateQuote(
            $validated['from_currency'],
            $validated['from_network'],
            $validated['to_currency'],
            $validated['to_network'],
            (float) $validated['from_amount']
        );

        return response()->json([
            'status' => 'success',
            'data'   => $quote,
        ]);
    }

    /**
     * Real-time address validation endpoint using Blockchain SDK package.
     */
    public function validateAddress(Request $request): JsonResponse
    {
        $network = (string) $request->input('network', '');
        $address = (string) $request->input('address', '');

        $isValid = Blockchain::validateAddress($network, $address);

        return response()->json([
            'status'   => 'success',
            'is_valid' => $isValid,
            'network'  => $network,
            'address'  => $address,
            'message'  => $isValid ? 'Valid address' : 'Invalid address for selected network',
        ]);
    }

    /**
     * Create a new anonymous swap order.
     */
    public function store(Request $request)
    {
        $toNetwork   = (string) $request->input('to_network', 'ethereum');
        $fromNetwork = (string) $request->input('from_network', 'tron');

        $validated = $request->validate([
            'from_currency'  => 'required|string|max:16',
            'from_network'   => 'required|string|max:32',
            'to_currency'    => 'required|string|max:16',
            'to_network'     => 'required|string|max:32',
            'from_amount'    => 'required|numeric|min:0.00000001',
            'payout_address' => ['required', 'string', 'min:10', 'max:128', new ValidCryptoAddress($toNetwork)],
            'refund_address' => ['nullable', 'string', 'min:10', 'max:128', new ValidCryptoAddress($fromNetwork)],
        ]);

        $swap = $this->swapService->createSwap($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'status'       => 'success',
                'uuid'         => $swap->uuid,
                'redirect_url' => route('swap.show', $swap->uuid),
            ]);
        }

        return redirect()->route('swap.show', $swap->uuid);
    }

    /**
     * Display live tracking page for a swap order.
     */
    public function show(string $uuid): View
    {
        $swap = CryptoSwap::where('uuid', $uuid)->firstOrFail();

        return view('swap.show', compact('swap'));
    }

    /**
     * Real-time polling API endpoint for swap status and live on-chain deposit checking.
     */
    public function status(string $uuid): JsonResponse
    {
        $swap = CryptoSwap::where('uuid', $uuid)->firstOrFail();

        // Perform live check and advance state if pending
        if (in_array($swap->status, ['pending_deposit', 'deposit_detected'])) {
            $this->swapService->checkDeposit($swap);
            $swap->refresh();
        }

        return response()->json([
            'status'                 => 'success',
            'uuid'                   => $swap->uuid,
            'swap_status'            => $swap->status,
            'status_label'           => $swap->status_label,
            'status_badge_html'      => $swap->status_badge_html,
            'step_index'             => $swap->step_index,
            'detected_amount'        => (float) $swap->detected_amount,
            'from_amount'            => (float) $swap->from_amount,
            'from_currency'          => $swap->from_currency,
            'from_network'           => $swap->from_network,
            'to_amount'              => (float) ($swap->actual_to_amount ?? $swap->estimated_to_amount),
            'to_currency'            => $swap->to_currency,
            'to_network'             => $swap->to_network,
            'deposit_address'        => $swap->deposit_address,
            'payout_address'         => $swap->payout_address,
            'is_expired'             => $swap->isExpired(),
            'expires_at'             => $swap->expires_at->toIso8601String(),
            'deposit_tx_hash'        => $swap->deposit_tx_hash,
            'sweep_tx_hash'          => $swap->sweep_tx_hash,
            'payout_tx_hash'         => $swap->payout_tx_hash,
            'deposit_explorer_url'   => $swap->deposit_explorer_url,
            'deposit_tx_explorer_url'=> $swap->deposit_tx_explorer_url,
            'sweep_tx_explorer_url'  => $swap->sweep_tx_explorer_url,
            'payout_tx_explorer_url' => $swap->payout_tx_explorer_url,
        ]);
    }

    /**
     * Trigger manual / automated background check and advancement.
     */
    public function checkNow(string $uuid): JsonResponse
    {
        $swap = CryptoSwap::where('uuid', $uuid)->firstOrFail();
        $this->swapService->processSwapLifecycle($swap);
        $swap->refresh();

        return response()->json([
            'status'      => 'success',
            'swap_status' => $swap->status,
            'step_index'  => $swap->step_index,
            'is_swept'    => !empty($swap->sweep_tx_hash),
            'is_paid_out' => !empty($swap->payout_tx_hash),
        ]);
    }

    /**
     * Display temporary dashboard for viewing configured master cold vaults and hot gas wallets.
     */
    public function gasWallets(): View
    {
        $networksConfig = config('blockchainsdk.networks', []);
        $wallets = [];

        foreach ($networksConfig as $netKey => $netConfig) {
            $currency = $netConfig['currency'] ?? 'ETH';
            $masterVaultAddress = config("blockchainsdk.master_wallets.{$netKey}");
            $gasWalletAddress = config("blockchainsdk.master_gas_wallets.{$netKey}.address");
            $hasGasPrivateKey = !empty(config("blockchainsdk.master_gas_wallets.{$netKey}.private_key"));

            $wallets[] = [
                'network'               => $netKey,
                'network_name'          => ucfirst($netKey),
                'type'                  => $netConfig['type'] ?? 'evm',
                'currency'              => $currency,
                'master_vault_address'  => $masterVaultAddress,
                'master_vault_explorer' => CryptoSwap::getExplorerAddressUrl($netKey, $masterVaultAddress),
                'gas_wallet_address'    => $gasWalletAddress,
                'gas_wallet_explorer'   => CryptoSwap::getExplorerAddressUrl($netKey, $gasWalletAddress),
                'has_gas_key'           => $hasGasPrivateKey,
            ];
        }

        return view('swap.gas_wallets', compact('wallets'));
    }

    /**
     * Query live on-chain balance for a gas / master wallet address.
     */
    public function gasWalletBalance(Request $request): JsonResponse
    {
        $network = (string) $request->input('network');
        $address = (string) $request->input('address');

        if (empty($network) || empty($address)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Network and address are required.',
            ], 422);
        }

        try {
            $driver = Blockchain::driver($network);
            $tokenBalance = $driver->getBalance($address);

            return response()->json([
                'status'            => 'success',
                'network'           => $network,
                'address'           => $address,
                'symbol'            => $tokenBalance->symbol,
                'balance_formatted' => $tokenBalance->balanceFormatted,
                'balance_raw'       => $tokenBalance->balanceRaw,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
                'balance_formatted' => '0.00',
            ], 500);
        }
    }
}
