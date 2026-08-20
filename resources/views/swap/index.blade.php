@extends('layouts.app')

@section('title', 'NexSwap - Instant & Anonymous Crypto Exchange')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-1 flex flex-col justify-center">
    
    <!-- Hero Title -->
    <div class="text-center max-w-3xl mx-auto mb-10">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-cyan-500/10 border border-cyan-500/20 text-cyan-400 text-xs font-mono font-medium mb-4">
            <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-ping"></span>
            Non-Custodial • Zero KYC • Instant Settlement
        </div>
        <h1 class="font-heading font-black text-4xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-tight">
            Swap Crypto <span class="gradient-text">Anonymously</span> Across Blockchains
        </h1>
        <p class="mt-4 text-slate-400 text-base sm:text-lg max-w-xl mx-auto">
            Exchange your assets directly with automated sub-wallet generation, resilient multi-RPC routing, and instant payout.
        </p>
    </div>

    <!-- Swap Widget Container -->
    <div class="max-w-xl w-full mx-auto">
        <div class="glass-card rounded-3xl p-6 sm:p-8 shadow-2xl relative overflow-hidden">
            
            <!-- Top Subtle Border Glow -->
            <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-cyan-500 to-transparent"></div>

            <form id="swap-form" action="{{ route('swap.store') }}" method="POST">
                @csrf

                <!-- Hidden Selected Token Fields -->
                <input type="hidden" name="from_currency" id="from_currency" value="USDT">
                <input type="hidden" name="from_network" id="from_network" value="tron">
                <input type="hidden" name="to_currency" id="to_currency" value="USDC">
                <input type="hidden" name="to_network" id="to_network" value="base">

                <!-- 1. YOU SEND SECTION -->
                <div class="space-y-2 mb-3">
                    <div class="flex items-center justify-between text-xs font-medium text-slate-400 px-1">
                        <span>You Send</span>
                        <span id="from-usd-label" class="font-mono text-slate-400">≈ $100.00 USD</span>
                    </div>

                    <div class="glass-input rounded-2xl p-4 flex items-center justify-between gap-4 transition-all">
                        <div class="flex-1">
                            <input 
                                type="number" 
                                step="any" 
                                name="from_amount" 
                                id="from_amount" 
                                value="100" 
                                class="w-full bg-transparent text-2xl sm:text-3xl font-black text-white font-mono placeholder-slate-600 focus:outline-none"
                                placeholder="0.0"
                                required
                            >
                            <div id="min-max-hint" class="text-[11px] text-slate-500 font-mono mt-1">
                                Min: 5 USDT • Max: 50,000 USDT
                            </div>
                        </div>

                        <!-- Source Token Selector Button -->
                        <button 
                            type="button" 
                            id="from-token-btn" 
                            onclick="openTokenModal('from')"
                            class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-white/[0.06] hover:bg-white/[0.12] border border-white/[0.08] transition-all flex-shrink-0"
                        >
                            <img id="from-token-icon" src="https://cryptologos.cc/logos/tether-usdt-logo.svg?v=035" class="w-7 h-7 rounded-full" alt="USDT">
                            <div class="text-left">
                                <div id="from-token-symbol" class="font-black text-white text-base leading-none">USDT</div>
                                <div id="from-token-network" class="text-[10px] text-emerald-400 font-mono uppercase tracking-wider mt-0.5">TRON (TRC20)</div>
                            </div>
                            <svg class="w-4 h-4 text-slate-400 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- FLIP BUTTON -->
                <div class="flex justify-center -my-2 relative z-10">
                    <button 
                        type="button" 
                        id="flip-pair-btn"
                        onclick="flipTokens()"
                        class="w-10 h-10 rounded-full bg-[#0d111b] border border-white/[0.15] hover:border-cyan-500/50 flex items-center justify-center text-slate-400 hover:text-cyan-400 shadow-lg hover:rotate-180 transition-all duration-300"
                        title="Switch currencies"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                        </svg>
                    </button>
                </div>

                <!-- 2. YOU RECEIVE SECTION -->
                <div class="space-y-2 mb-5">
                    <div class="flex items-center justify-between text-xs font-medium text-slate-400 px-1">
                        <span>You Receive (Estimated)</span>
                        <span id="to-usd-label" class="font-mono text-slate-400">≈ $99.50 USD</span>
                    </div>

                    <div class="glass-input rounded-2xl p-4 flex items-center justify-between gap-4 transition-all">
                        <div class="flex-1">
                            <input 
                                type="text" 
                                id="to_amount" 
                                readonly 
                                class="w-full bg-transparent text-2xl sm:text-3xl font-black text-cyan-400 font-mono placeholder-slate-600 focus:outline-none cursor-default"
                                placeholder="Calculating..."
                            >
                            <div id="rate-hint" class="text-[11px] text-slate-500 font-mono mt-1">
                                1 USDT ≈ 0.995 USDC
                            </div>
                        </div>

                        <!-- Target Token Selector Button -->
                        <button 
                            type="button" 
                            id="to-token-btn" 
                            onclick="openTokenModal('to')"
                            class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-white/[0.06] hover:bg-white/[0.12] border border-white/[0.08] transition-all flex-shrink-0"
                        >
                            <img id="to-token-icon" src="https://cryptologos.cc/logos/usd-coin-usdc-logo.svg?v=035" class="w-7 h-7 rounded-full" alt="USDC">
                            <div class="text-left">
                                <div id="to-token-symbol" class="font-black text-white text-base leading-none">USDC</div>
                                <div id="to-token-network" class="text-[10px] text-indigo-400 font-mono uppercase tracking-wider mt-0.5">BASE</div>
                            </div>
                            <svg class="w-4 h-4 text-slate-400 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- 3. RECIPIENT WALLET ADDRESS -->
                <div class="space-y-2 mb-5">
                    <div class="flex items-center justify-between text-xs font-medium text-slate-400 px-1">
                        <label for="payout_address">Recipient Wallet Address</label>
                        <span id="recipient-network-tag" class="text-[10px] font-mono text-cyan-400 bg-cyan-500/10 px-2 py-0.5 rounded-md border border-cyan-500/20">Base Network Address</span>
                    </div>

                    <div class="relative">
                        <input 
                            type="text" 
                            name="payout_address" 
                            id="payout_address" 
                            required
                            placeholder="Enter your destination wallet address..."
                            class="w-full glass-input rounded-2xl px-4 py-3.5 text-sm font-mono text-white placeholder-slate-600 focus:outline-none pr-16 transition-colors"
                        >
                        <div class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-1.5">
                            <span id="address-status-icon" class="hidden">
                                <!-- Check or Cross SVG will be injected here -->
                            </span>
                            <button 
                                type="button" 
                                onclick="pasteAddress()"
                                class="px-2 py-1 rounded-lg bg-white/[0.06] hover:bg-white/[0.12] text-xs font-mono text-slate-300 transition-all"
                                title="Paste from clipboard"
                            >
                                PASTE
                            </button>
                        </div>
                    </div>
                    <div id="address-validation-message" class="text-[11px] font-mono px-1 min-h-[16px] text-slate-500"></div>
                </div>

                <!-- 4. OPTIONAL REFUND ADDRESS (COLLAPSIBLE) -->
                <div class="mb-6">
                    <details class="group">
                        <summary class="flex items-center justify-between text-xs font-medium text-slate-400 cursor-pointer list-none hover:text-slate-200 px-1">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400 group-open:rotate-90 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                                Optional Refund Address
                            </span>
                            <span class="text-[10px] text-slate-500 font-mono">In case of unexpected issue</span>
                        </summary>
                        <div class="mt-2 pt-2">
                            <input 
                                type="text" 
                                name="refund_address" 
                                id="refund_address" 
                                placeholder="Your source refund address (optional)..."
                                class="w-full glass-input rounded-xl px-3.5 py-2.5 text-xs font-mono text-white placeholder-slate-600 focus:outline-none"
                            >
                        </div>
                    </details>
                </div>

                <!-- 5. EXCHANGE DETAILS BREAKDOWN -->
                <div class="rounded-2xl bg-white/[0.02] border border-white/[0.06] p-4 mb-6 space-y-2 text-xs font-mono text-slate-400">
                    <div class="flex items-center justify-between">
                        <span>Platform Service Fee</span>
                        <span class="text-white font-medium">0.5% (Included)</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Est. Network Transfer Fee</span>
                        <span id="est-network-fee" class="text-white font-medium">≈ 0.0001 ETH</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Routing Execution</span>
                        <span class="text-emerald-400 font-medium">Non-Custodial Auto-Sweep</span>
                    </div>
                </div>

                <!-- 6. SUBMIT BUTTON -->
                <button 
                    type="submit" 
                    id="submit-swap-btn"
                    class="w-full py-4 rounded-2xl bg-gradient-to-r from-cyan-500 via-brand-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 text-white font-heading font-black text-lg tracking-wide shadow-neon transition-all duration-300 transform active:scale-[0.99] flex items-center justify-center gap-2"
                >
                    <span id="btn-text">Initiate Anonymous Swap</span>
                    <svg id="btn-icon" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <!-- FEATURE HIGHLIGHTS -->
    <div class="max-w-4xl mx-auto mt-16 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="glass-card rounded-2xl p-5 border border-white/[0.06] hover:border-cyan-500/30 transition-all">
            <div class="w-10 h-10 rounded-xl bg-cyan-500/10 border border-cyan-500/20 text-cyan-400 flex items-center justify-center mb-3">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h3 class="font-heading font-bold text-white text-base">Anonymous & No KYC</h3>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                No accounts, emails, or personal identification required. All swaps execute non-custodially.
            </p>
        </div>

        <div class="glass-card rounded-2xl p-5 border border-white/[0.06] hover:border-cyan-500/30 transition-all">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center mb-3">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <h3 class="font-heading font-bold text-white text-base">Automated Token Sweeping</h3>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                Deposits are verified on-chain and swept directly into master vaults with automated gas sponsorship.
            </p>
        </div>

        <div class="glass-card rounded-2xl p-5 border border-white/[0.06] hover:border-cyan-500/30 transition-all">
            <div class="w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 flex items-center justify-center mb-3">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064" />
                </svg>
            </div>
            <h3 class="font-heading font-bold text-white text-base">Multi-Chain Routing</h3>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                Seamlessly bridges across TRON, Solana, Bitcoin, Base, BSC, Ethereum, and Polygon.
            </p>
        </div>
    </div>
</div>

<!-- ================= TOKEN SELECTOR MODAL ================= -->
<div id="token-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md hidden opacity-0 transition-opacity duration-300">
    <div class="glass-card w-full max-w-md rounded-3xl p-6 shadow-2xl border border-white/[0.1] relative transform scale-95 transition-transform duration-300" id="token-modal-content">
        
        <!-- Header -->
        <div class="flex items-center justify-between pb-4 border-b border-white/[0.08]">
            <h3 class="font-heading font-bold text-lg text-white" id="token-modal-title">Select Token</h3>
            <button type="button" onclick="closeTokenModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-white/[0.06]">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Search Input -->
        <div class="mt-4 mb-3">
            <input 
                type="text" 
                id="token-search" 
                oninput="filterTokens()" 
                placeholder="Search token name, symbol, or network..." 
                class="w-full glass-input rounded-xl px-4 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none"
            >
        </div>

        <!-- Token List Container -->
        <div class="max-h-72 overflow-y-auto space-y-1.5 pr-1 mt-2 font-mono" id="token-list">
            @foreach($supportedTokens as $token)
            <button 
                type="button" 
                onclick="selectToken('{{ $token['symbol'] }}', '{{ $token['network'] }}', '{{ $token['network_name'] }}', '{{ $token['icon'] }}', {{ $token['min_amount'] }}, {{ $token['max_amount'] }})"
                data-symbol="{{ $token['symbol'] }}"
                data-network="{{ $token['network'] }}"
                data-name="{{ $token['name'] }}"
                class="token-item w-full flex items-center justify-between p-3 rounded-2xl bg-white/[0.02] hover:bg-white/[0.08] border border-white/[0.04] hover:border-cyan-500/30 transition-all text-left group"
            >
                <div class="flex items-center gap-3">
                    <img src="{{ $token['icon'] }}" class="w-8 h-8 rounded-full" alt="{{ $token['symbol'] }}">
                    <div>
                        <div class="font-bold text-white text-sm group-hover:text-cyan-400 transition-colors flex items-center gap-2">
                            <span>{{ $token['symbol'] }}</span>
                            <span class="text-[10px] font-normal text-slate-400">{{ $token['name'] }}</span>
                        </div>
                        <div class="text-[10px] text-slate-400 uppercase tracking-wider mt-0.5">
                            {{ $token['network_name'] }}
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase bg-white/[0.05] text-slate-300 border border-white/[0.05]">
                        {{ strtoupper($token['network']) }}
                    </span>
                </div>
            </button>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
    const supportedTokens = @json($supportedTokens);
    let modalMode = 'from'; // 'from' or 'to'
    let quoteTimeout = null;
    let addressValidationTimeout = null;
    let isAddressValid = false;

    function openTokenModal(mode) {
        modalMode = mode;
        document.getElementById('token-modal-title').innerText = mode === 'from' ? 'Select Token to Send' : 'Select Token to Receive';
        document.getElementById('token-search').value = '';
        filterTokens();

        const modal = document.getElementById('token-modal');
        const content = document.getElementById('token-modal-content');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            content.classList.remove('scale-95');
        }, 10);
    }

    function closeTokenModal() {
        const modal = document.getElementById('token-modal');
        const content = document.getElementById('token-modal-content');
        modal.classList.add('opacity-0');
        content.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    function filterTokens() {
        const query = document.getElementById('token-search').value.toLowerCase();
        const items = document.querySelectorAll('.token-item');
        items.forEach(item => {
            const symbol = item.getAttribute('data-symbol').toLowerCase();
            const network = item.getAttribute('data-network').toLowerCase();
            const name = item.getAttribute('data-name').toLowerCase();
            if (symbol.includes(query) || network.includes(query) || name.includes(query)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    }

    function selectToken(symbol, network, networkName, icon, minAmount, maxAmount) {
        if (modalMode === 'from') {
            document.getElementById('from_currency').value = symbol;
            document.getElementById('from_network').value = network;
            document.getElementById('from-token-symbol').innerText = symbol;
            document.getElementById('from-token-network').innerText = networkName;
            document.getElementById('from-token-icon').src = icon;
            document.getElementById('min-max-hint').innerText = `Min: ${minAmount} ${symbol} • Max: ${maxAmount.toLocaleString()} ${symbol}`;
        } else {
            document.getElementById('to_currency').value = symbol;
            document.getElementById('to_network').value = network;
            document.getElementById('to-token-symbol').innerText = symbol;
            document.getElementById('to-token-network').innerText = networkName;
            document.getElementById('to-token-icon').src = icon;
            document.getElementById('recipient-network-tag').innerText = `${networkName} Address`;
            // Revalidate address if user changed destination network
            validateRecipientAddress();
        }

        closeTokenModal();
        fetchQuote();
    }

    function flipTokens() {
        const fromCur = document.getElementById('from_currency').value;
        const fromNet = document.getElementById('from_network').value;
        const toCur = document.getElementById('to_currency').value;
        const toNet = document.getElementById('to_network').value;

        const fromToken = supportedTokens.find(t => t.symbol === toCur && t.network === toNet) || supportedTokens[0];
        const toToken = supportedTokens.find(t => t.symbol === fromCur && t.network === fromNet) || supportedTokens[1];

        // Select for from
        document.getElementById('from_currency').value = fromToken.symbol;
        document.getElementById('from_network').value = fromToken.network;
        document.getElementById('from-token-symbol').innerText = fromToken.symbol;
        document.getElementById('from-token-network').innerText = fromToken.network_name;
        document.getElementById('from-token-icon').src = fromToken.icon;
        document.getElementById('min-max-hint').innerText = `Min: ${fromToken.min_amount} ${fromToken.symbol} • Max: ${fromToken.max_amount.toLocaleString()} ${fromToken.symbol}`;

        // Select for to
        document.getElementById('to_currency').value = toToken.symbol;
        document.getElementById('to_network').value = toToken.network;
        document.getElementById('to-token-symbol').innerText = toToken.symbol;
        document.getElementById('to-token-network').innerText = toToken.network_name;
        document.getElementById('to-token-icon').src = toToken.icon;
        document.getElementById('recipient-network-tag').innerText = `${toToken.network_name} Address`;

        fetchQuote();
        validateRecipientAddress();
    }

    async function fetchQuote() {
        const fromCurrency = document.getElementById('from_currency').value;
        const fromNetwork = document.getElementById('from_network').value;
        const toCurrency = document.getElementById('to_currency').value;
        const toNetwork = document.getElementById('to_network').value;
        const fromAmount = parseFloat(document.getElementById('from_amount').value) || 0;

        if (fromAmount <= 0) {
            document.getElementById('to_amount').value = '0.0';
            return;
        }

        try {
            const response = await fetch('{{ route("swap.quote") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    from_currency: fromCurrency,
                    from_network: fromNetwork,
                    to_currency: toCurrency,
                    to_network: toNetwork,
                    from_amount: fromAmount
                })
            });

            const res = await response.json();
            if (res.status === 'success') {
                const data = res.data;
                document.getElementById('to_amount').value = data.estimated_to_amount;
                document.getElementById('from-usd-label').innerText = `≈ $${data.gross_usd_value.toLocaleString()} USD`;
                document.getElementById('to-usd-label').innerText = `≈ $${(data.gross_usd_value - data.service_fee_usd).toLocaleString()} USD`;
                document.getElementById('rate-hint').innerText = `1 ${data.from_symbol} ≈ ${data.exchange_rate} ${data.to_symbol}`;
                document.getElementById('est-network-fee').innerText = `≈ ${data.network_fee_estimate} ${data.to_symbol}`;
            }
        } catch (e) {
            console.error('Quote fetch failed:', e);
        }
    }

    // Client & Server Address Validation
    function validateClientAddress(network, address) {
        address = address.trim();
        if (!address) return false;
        network = network.toLowerCase();

        if (['ethereum', 'bsc', 'polygon', 'arbitrum', 'optimism', 'base', 'avalanche', 'fantom', 'cronos', 'linea', 'scroll', 'zksync', 'celo', 'mantle'].includes(network)) {
            return /^0x[a-fA-F0-9]{40}$/.test(address);
        }
        if (network === 'tron') {
            return address.startsWith('T') && address.length === 34 && /^[1-9A-HJ-NP-Za-km-z]+$/.test(address);
        }
        if (network === 'solana') {
            return address.length >= 32 && address.length <= 44 && /^[1-9A-HJ-NP-Za-km-z]+$/.test(address);
        }
        if (network === 'bitcoin') {
            return /^(1|3|bc1)[a-zA-HJ-NP-Z0-9]{25,62}$/.test(address);
        }
        return true;
    }

    async function validateRecipientAddress() {
        const addressInput = document.getElementById('payout_address');
        const address = addressInput.value.trim();
        const network = document.getElementById('to_network').value;
        const msgEl = document.getElementById('address-validation-message');
        const iconEl = document.getElementById('address-status-icon');

        if (!address) {
            msgEl.innerText = '';
            msgEl.className = 'text-[11px] font-mono px-1 min-h-[16px] text-slate-500';
            addressInput.classList.remove('border-rose-500/60', 'border-emerald-500/60');
            iconEl.classList.add('hidden');
            isAddressValid = false;
            return false;
        }

        // Fast Client-side check
        const clientValid = validateClientAddress(network, address);

        if (!clientValid) {
            isAddressValid = false;
            addressInput.classList.add('border-rose-500/60');
            addressInput.classList.remove('border-emerald-500/60');
            msgEl.innerText = `✕ Invalid ${network.toUpperCase()} address format`;
            msgEl.className = 'text-[11px] font-mono px-1 min-h-[16px] text-rose-400';
            iconEl.classList.remove('hidden');
            iconEl.innerHTML = `<svg class="w-4 h-4 text-rose-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>`;
            return false;
        }

        // Server-side Check
        try {
            const response = await fetch('{{ route("swap.validate-address") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    network: network,
                    address: address
                })
            });

            const res = await response.json();
            if (res.is_valid) {
                isAddressValid = true;
                addressInput.classList.add('border-emerald-500/60');
                addressInput.classList.remove('border-rose-500/60');
                msgEl.innerText = `✓ Valid ${network.toUpperCase()} recipient address`;
                msgEl.className = 'text-[11px] font-mono px-1 min-h-[16px] text-emerald-400';
                iconEl.classList.remove('hidden');
                iconEl.innerHTML = `<svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>`;
                return true;
            } else {
                isAddressValid = false;
                addressInput.classList.add('border-rose-500/60');
                addressInput.classList.remove('border-emerald-500/60');
                msgEl.innerText = `✕ Invalid ${network.toUpperCase()} address format`;
                msgEl.className = 'text-[11px] font-mono px-1 min-h-[16px] text-rose-400';
                iconEl.classList.remove('hidden');
                iconEl.innerHTML = `<svg class="w-4 h-4 text-rose-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>`;
                return false;
            }
        } catch (e) {
            return clientValid;
        }
    }

    document.getElementById('payout_address').addEventListener('input', function() {
        clearTimeout(addressValidationTimeout);
        addressValidationTimeout = setTimeout(validateRecipientAddress, 300);
    });

    document.getElementById('from_amount').addEventListener('input', function() {
        clearTimeout(quoteTimeout);
        quoteTimeout = setTimeout(fetchQuote, 400);
    });

    async function pasteAddress() {
        try {
            const text = await navigator.clipboard.readText();
            document.getElementById('payout_address').value = text.trim();
            showToast('Address pasted!', 'success');
            validateRecipientAddress();
        } catch (err) {
            showToast('Unable to read clipboard', 'error');
        }
    }

    // Form Submission Interception
    document.getElementById('swap-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        const address = document.getElementById('payout_address').value.trim();
        const network = document.getElementById('to_network').value;

        if (!address) {
            showToast('Please enter recipient wallet address', 'error');
            document.getElementById('payout_address').focus();
            return;
        }

        const valid = await validateRecipientAddress();
        if (!valid) {
            showToast(`The entered address is NOT a valid ${network.toUpperCase()} address!`, 'error');
            document.getElementById('payout_address').focus();
            return;
        }

        const btn = document.getElementById('submit-swap-btn');
        const btnText = document.getElementById('btn-text');
        btn.disabled = true;
        btnText.innerText = 'Creating Ephemeral Wallet...';

        try {
            const formData = new FormData(this);
            const response = await fetch(this.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            });

            const res = await response.json();
            if (res.status === 'success' && res.redirect_url) {
                window.location.href = res.redirect_url;
            } else {
                showToast(res.message || 'Failed to initiate swap', 'error');
                btn.disabled = false;
                btnText.innerText = 'Initiate Anonymous Swap';
            }
        } catch (err) {
            showToast('Failed to create swap order', 'error');
            btn.disabled = false;
            btnText.innerText = 'Initiate Anonymous Swap';
        }
    });

    // Auto fetch initial quote on load
    document.addEventListener('DOMContentLoaded', () => {
        fetchQuote();
    });
</script>
@endpush
@endsection
