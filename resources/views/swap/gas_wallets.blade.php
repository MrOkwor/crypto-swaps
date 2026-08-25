@extends('layouts.app')

@section('title', 'Hot Gas Wallets & Master Cold Vaults — NexSwap Multi-Chain Transparency')
@section('meta_description', 'Inspect automated fee sponsorship gas wallets and cold storage vault addresses across 17 supported networks with real-time balance feeds.')
@section('meta_keywords', 'crypto gas wallet, master vault, automated gas dispenser, crypto sweep, multi chain gas sponsorship')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-1">
    
    <!-- Top Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 sm:gap-6 pb-6 sm:pb-8 border-b border-white/[0.08] mb-6 sm:mb-8">
        <div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/25 text-amber-400 text-xs font-mono font-semibold mb-3 shadow-[0_0_15px_-3px_rgba(245,158,11,0.2)]">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                Automated Gas Sponsorship & Vault Consolidation
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-4xl text-white tracking-tight">
                Hot Gas Wallets & <span class="text-amber-400">Cold Vaults</span>
            </h1>
            <p class="mt-1 text-slate-300 text-xs sm:text-sm max-w-2xl">
                Inspect, monitor, and fund your master cold vaults and automated gas sponsor wallets across 17 supported multi-chain networks.
            </p>
        </div>

        <!-- Header Actions -->
        <div class="flex flex-wrap items-center gap-3">
            <a 
                href="{{ route('admin.withdraw') }}"
                class="px-4 py-2.5 rounded-xl bg-purple-500 hover:bg-purple-600 text-white text-xs font-heading font-black flex items-center gap-2 transition-all shadow-[0_0_15px_-3px_rgba(168,85,247,0.4)]"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Withdraw Vault Tokens</span>
            </a>
            <button 
                type="button" 
                id="refresh-all-btn"
                onclick="refreshAllBalances()"
                class="px-4 py-2.5 rounded-xl bg-[#00E599]/10 hover:bg-[#00E599]/20 border border-[#00E599]/30 text-[#00E599] text-xs font-mono font-bold flex items-center gap-2 transition-all shadow-[0_0_15px_-3px_rgba(0,229,153,0.25)]"
            >
                <svg id="global-refresh-icon" class="w-4 h-4 text-[#00E599]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span>Check All Live Balances</span>
            </button>
        </div>
    </div>

    <!-- Search & Filter Controls (Enforcing text-base for iOS Safari No-Zoom) -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-6">
        <div class="w-full sm:max-w-md">
            <input 
                type="text" 
                id="search-networks" 
                oninput="filterCards()" 
                placeholder="Search network (e.g. Base, Tron, Solana, Ethereum)..." 
                class="w-full glass-input rounded-xl px-4 py-2.5 text-base font-mono text-white placeholder-slate-500 focus:outline-none"
            >
        </div>

        <div class="flex items-center gap-2 text-xs font-mono text-slate-400">
            <span>Total Configured Networks: <strong class="text-white">{{ count($wallets) }}</strong></span>
        </div>
    </div>

    <!-- WALLET CARDS GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="wallets-container">
        @foreach($wallets as $wallet)
        <div 
            class="wallet-card glass-card rounded-3xl p-6 border border-white/[0.08] hover:border-[#00E599]/30 transition-all flex flex-col justify-between"
            data-network="{{ strtolower($wallet['network']) }}"
            data-currency="{{ strtolower($wallet['currency']) }}"
        >
            <div>
                <!-- Card Header -->
                <div class="flex items-center justify-between pb-4 border-b border-white/[0.06] mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white/[0.04] border border-white/[0.08] flex items-center justify-center font-heading font-black text-sm text-[#00E599]">
                            {{ substr($wallet['network_name'], 0, 3) }}
                        </div>
                        <div>
                            <h3 class="font-heading font-bold text-white text-base leading-tight">
                                {{ $wallet['network_name'] }}
                            </h3>
                            <span class="text-[10px] font-mono text-slate-400 uppercase">
                                Native: <strong class="text-slate-200">{{ $wallet['currency'] }}</strong> • {{ strtoupper($wallet['type']) }}
                            </span>
                        </div>
                    </div>

                    <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold uppercase bg-[#00E599]/10 text-[#00E599] border border-[#00E599]/20">
                        {{ strtoupper($wallet['type']) }}
                    </span>
                </div>

                <!-- 1. HOT GAS WALLET (FEE SPONSOR) -->
                <div class="space-y-2 mb-4 p-4 rounded-2xl bg-black/40 border border-white/[0.05]">
                    <div class="flex items-center justify-between text-[11px] font-mono">
                        <span class="text-amber-400 font-bold flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                            Hot Gas Wallet (Fee Dispenser)
                        </span>
                        
                        <!-- Gas Key Indicator -->
                        @if($wallet['has_gas_key'])
                            <span class="text-[9px] text-[#00E599] bg-[#00E599]/10 px-1.5 py-0.5 rounded border border-[#00E599]/20 font-bold">
                                Key Ready
                            </span>
                        @else
                            <span class="text-[9px] text-rose-400 bg-rose-500/10 px-1.5 py-0.5 rounded border border-rose-500/20">
                                Missing Key
                            </span>
                        @endif
                    </div>

                    <!-- Address Box -->
                    <div class="p-2 rounded-xl bg-white/[0.02] border border-white/[0.06] flex items-center justify-between gap-2 font-mono">
                        <span class="text-xs text-slate-300 break-all select-all font-normal">
                            {{ $wallet['gas_wallet_address'] ?: 'Not configured in .env' }}
                        </span>
                        @if($wallet['gas_wallet_address'])
                        <div class="flex items-center gap-1 flex-shrink-0">
                            <button 
                                type="button" 
                                onclick="copyToClipboard('{{ $wallet['gas_wallet_address'] }}', 'Gas address copied!')" 
                                class="p-1.5 rounded-lg bg-white/[0.06] hover:bg-white/[0.12] text-slate-300 hover:text-white transition-all"
                                title="Copy Address"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            </button>
                            <button 
                                type="button" 
                                onclick="openQrModal('{{ $wallet['network_name'] }} Gas Wallet', '{{ $wallet['gas_wallet_address'] }}')" 
                                class="p-1.5 rounded-lg bg-white/[0.06] hover:bg-white/[0.12] text-slate-300 hover:text-white transition-all"
                                title="Show QR Code"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                </svg>
                            </button>
                        </div>
                        @endif
                    </div>

                    <!-- Live Balance Row -->
                    <div class="flex items-center justify-between text-xs font-mono pt-1">
                        <span class="text-slate-400 text-[11px]">On-Chain Fuel Balance:</span>
                        <div class="flex items-center gap-2">
                            <span 
                                id="balance-{{ $wallet['network'] }}" 
                                class="font-black text-white"
                            >
                                -- {{ $wallet['currency'] }}
                            </span>
                            @if($wallet['gas_wallet_address'])
                            <button 
                                type="button" 
                                onclick="fetchSingleBalance('{{ $wallet['network'] }}', '{{ $wallet['gas_wallet_address'] }}')" 
                                class="text-[#00E599] hover:text-[#00C27F]"
                                title="Check Live Balance"
                            >
                                <svg id="spin-{{ $wallet['network'] }}" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                            </button>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 2. MASTER COLD VAULT WALLET -->
                <div class="space-y-2 p-4 rounded-2xl bg-white/[0.02] border border-white/[0.04]">
                    <div class="flex items-center justify-between text-[11px] font-mono">
                        <span class="text-[#38BDF8] font-bold flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#38BDF8]"></span>
                            Master Cold Vault (Sweep Destination)
                        </span>
                        @if($wallet['master_vault_explorer'])
                            <a href="{{ $wallet['master_vault_explorer'] }}" target="_blank" class="text-[10px] text-slate-400 hover:text-[#38BDF8] underline">
                                Explorer ↗
                            </a>
                        @endif
                    </div>

                    <div class="p-2 rounded-xl bg-black/40 border border-white/[0.06] flex items-center justify-between gap-2 font-mono">
                        <span class="text-xs text-slate-300 break-all select-all font-normal">
                            {{ $wallet['master_vault_address'] ?: 'Not configured in .env' }}
                        </span>
                        @if($wallet['master_vault_address'])
                        <button 
                            type="button" 
                            onclick="copyToClipboard('{{ $wallet['master_vault_address'] }}', 'Master Vault address copied!')" 
                            class="p-1.5 rounded-lg bg-white/[0.06] hover:bg-white/[0.12] text-slate-300 hover:text-white transition-all flex-shrink-0"
                            title="Copy Address"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                        </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Footer / Links -->
            <div class="mt-4 pt-3 border-t border-white/[0.06] flex items-center justify-between text-[11px] font-mono text-slate-500">
                @if($wallet['gas_wallet_explorer'])
                    <a href="{{ $wallet['gas_wallet_explorer'] }}" target="_blank" class="hover:text-[#00E599] transition-colors">
                        View Gas Wallet on Explorer ↗
                    </a>
                @else
                    <span>Explorer: N/A</span>
                @endif

                <span class="text-[10px] text-slate-600 uppercase">{{ $wallet['network'] }}</span>
            </div>
        </div>
        @endforeach
    </div>

</div>

<!-- QR CODE MODAL -->
<div id="qr-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/85 backdrop-blur-md hidden opacity-0 transition-opacity duration-300">
    <div class="glass-card w-full max-w-sm rounded-3xl p-6 shadow-2xl border border-white/[0.1] text-center relative transform scale-95 transition-transform duration-300 bg-[#0E1422]" id="qr-modal-content">
        <div class="flex items-center justify-between pb-3 border-b border-white/[0.08] mb-4">
            <h3 class="font-heading font-bold text-base text-white" id="qr-modal-title">Deposit Address</h3>
            <button type="button" onclick="closeQrModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-white/[0.06] transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-4 bg-white rounded-2xl inline-block shadow-lg mb-4">
            <img id="qr-modal-img" src="" class="w-48 h-48 mx-auto" alt="Address QR">
        </div>

        <div class="p-3 rounded-xl bg-black/50 border border-white/[0.08] text-xs font-mono text-[#00E599] break-all select-all mb-4" id="qr-modal-address"></div>

        <button 
            type="button" 
            onclick="copyToClipboard(document.getElementById('qr-modal-address').innerText, 'Address copied!')"
            class="w-full py-3 rounded-xl bg-[#00E599] hover:bg-[#00C27F] text-black font-bold text-xs font-mono shadow-[0_0_15px_-3px_rgba(0,229,153,0.35)] transition-all"
        >
            Copy Address
        </button>
    </div>
</div>

@push('scripts')
<script>
    const wallets = @json($wallets);

    function filterCards() {
        const query = document.getElementById('search-networks').value.toLowerCase().trim();
        const cards = document.querySelectorAll('.wallet-card');

        cards.forEach(card => {
            const net = card.getAttribute('data-network');
            const cur = card.getAttribute('data-currency');
            if (net.includes(query) || cur.includes(query)) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    function openQrModal(title, address) {
        document.getElementById('qr-modal-title').innerText = title;
        document.getElementById('qr-modal-address').innerText = address;
        document.getElementById('qr-modal-img').src = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodeURIComponent(address)}`;

        const modal = document.getElementById('qr-modal');
        const content = document.getElementById('qr-modal-content');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            content.classList.remove('scale-95');
        }, 10);
    }

    function closeQrModal() {
        const modal = document.getElementById('qr-modal');
        const content = document.getElementById('qr-modal-content');
        modal.classList.add('opacity-0');
        content.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    async function fetchSingleBalance(network, address) {
        if (!address) return;
        const spinner = document.getElementById(`spin-${network}`);
        const label = document.getElementById(`balance-${network}`);
        if (spinner) spinner.classList.add('animate-spin');

        try {
            const response = await fetch('{{ route("swap.gas-wallets.balance") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ network, address })
            });

            const res = await response.json();
            if (res.status === 'success') {
                const bal = parseFloat(res.balance_formatted) || 0;
                label.innerText = `${res.balance_formatted} ${res.symbol}`;
                if (bal > 0) {
                    label.className = 'font-black text-[#00E599]';
                } else {
                    label.className = 'font-black text-slate-400';
                }
            } else {
                label.innerText = `0.00`;
            }
        } catch (e) {
            console.error(`Balance error for ${network}:`, e);
        } finally {
            if (spinner) spinner.classList.remove('animate-spin');
        }
    }

    async function refreshAllBalances() {
        const globalBtn = document.getElementById('refresh-all-btn');
        const globalIcon = document.getElementById('global-refresh-icon');
        globalIcon.classList.add('animate-spin');
        globalBtn.disabled = true;

        const promises = wallets.map(w => {
            if (w.gas_wallet_address) {
                return fetchSingleBalance(w.network, w.gas_wallet_address);
            }
            return Promise.resolve();
        });

        await Promise.allSettled(promises);

        globalIcon.classList.remove('animate-spin');
        globalBtn.disabled = false;
        showToast('All on-chain balances updated!', 'success');
    }

    document.addEventListener('DOMContentLoaded', () => {
        wallets.forEach((w, idx) => {
            if (w.gas_wallet_address) {
                setTimeout(() => {
                    fetchSingleBalance(w.network, w.gas_wallet_address);
                }, idx * 150);
            }
        });
    });
</script>
@endpush
@endsection
