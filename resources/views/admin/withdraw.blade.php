@extends('layouts.app')

@section('title', 'Master Vaults & Token Withdrawals | NexSwap Protocol')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 flex-1 w-full">
    
    <!-- Ambient Bioluminescent Aura Blob -->
    <div class="fixed top-1/4 left-1/2 -translate-x-1/2 w-[550px] sm:w-[800px] h-[350px] sm:h-[450px] bg-[#00E599]/10 blur-[150px] rounded-full pointer-events-none -z-10"></div>

    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-8 sm:mb-12">
        <div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#00E599]/10 border border-[#00E599]/30 text-[#00E599] text-xs font-mono font-bold mb-3 shadow-[0_0_15px_-3px_rgba(0,229,153,0.3)]">
                <span class="w-2 h-2 rounded-full bg-[#00E599] animate-pulse"></span>
                <span>Master Cold Vault & Token Treasury Console</span>
            </div>
            <h1 class="font-heading font-black text-3xl sm:text-4xl lg:text-5xl text-white tracking-tight">
                Vault Reserves & <span class="text-[#00E599]">Withdrawals</span>
            </h1>
            <p class="mt-2 text-xs sm:text-sm text-slate-400 max-w-2xl leading-relaxed font-sans">
                Real-time on-chain inspection of central master vault balances across 17+ blockchains. Directly withdraw native coins and supported tokens with automated cryptographic signing.
            </p>
        </div>

        <!-- Global Portfolio Value Card & Action Button -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
            <div class="double-bezel-outer p-1 rounded-2xl sm:rounded-3xl">
                <div class="double-bezel-inner rounded-[1.1rem] sm:rounded-[1.4rem] px-5 py-3.5 flex items-center justify-between gap-6 bg-[#0C111F]">
                    <div>
                        <div class="text-[10px] font-mono uppercase tracking-widest text-slate-400 font-semibold">Total Vault Portfolio</div>
                        <div id="total-vault-usd" class="font-heading font-black text-xl sm:text-2xl text-white tracking-tight flex items-center gap-2">
                            <span class="text-[#00E599]">$0.00</span>
                            <span class="text-xs text-slate-500 font-mono font-normal">USD</span>
                        </div>
                    </div>
                    <button 
                        id="refresh-all-btn"
                        onclick="refreshAllBalances()"
                        class="px-4 py-2.5 rounded-xl bg-[#00E599] hover:bg-[#00C27F] text-black font-heading font-black text-xs shadow-[0_0_15px_-3px_rgba(0,229,153,0.4)] flex items-center gap-2 transition-all active:scale-95"
                    >
                        <svg id="refresh-icon" class="w-4 h-4 text-black transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Refresh Balances</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Live Crypto Price Ticker Pills Bar -->
    <div class="mb-8 overflow-x-auto scrollbar-thin py-2">
        <div class="flex items-center gap-3 min-w-max">
            <span class="text-[10px] font-mono uppercase tracking-wider text-slate-500 font-bold px-1">Live Feeds:</span>
            @foreach(['BTC', 'ETH', 'SOL', 'TRX', 'BNB', 'POL', 'AVAX', 'USDT', 'USDC', 'WBTC', 'LINK'] as $pSym)
                @if(isset($prices[$pSym]))
                    <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/[0.03] border border-white/[0.06] text-xs font-mono">
                        <span class="text-white font-bold">{{ $pSym }}</span>
                        <span class="text-[#00E599] font-medium">${{ number_format($prices[$pSym], $prices[$pSym] < 1 ? 4 : 2) }}</span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>

    <!-- Master Vaults Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">
        @foreach($wallets as $w)
            @php
                $net = $w['network'];
                $curr = $w['currency'];
                $hasKey = $w['has_private_key'];
                $vaultAddr = $w['master_vault_address'];
            @endphp
            <div 
                class="double-bezel-outer p-1 sm:p-1.5 rounded-3xl transition-all duration-300 hover:border-[#00E599]/30 group"
                data-network="{{ $net }}"
                data-address="{{ $vaultAddr }}"
                data-currency="{{ $curr }}"
                data-native-price="{{ $w['native_usd_price'] }}"
            >
                <div class="double-bezel-inner rounded-[1.3rem] sm:rounded-[1.6rem] p-5 sm:p-6 bg-[#080D1A]/95 flex flex-col justify-between h-full">
                    
                    <!-- Network Card Header -->
                    <div>
                        <div class="flex items-center justify-between pb-4 border-b border-white/[0.08] gap-2">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-white/[0.05] border border-white/[0.1] flex items-center justify-center font-heading font-black text-white text-base shadow-inner">
                                    {{ strtoupper(substr($w['network_name'], 0, 3)) }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-heading font-bold text-lg text-white tracking-tight">{{ $w['network_name'] }}</h3>
                                        <span class="px-2 py-0.5 rounded-md bg-white/[0.05] text-[10px] font-mono uppercase text-slate-400 border border-white/[0.06]">
                                            {{ strtoupper($w['type']) }}
                                        </span>
                                    </div>
                                    <div class="text-[11px] font-mono text-slate-400">
                                        Native Asset: <span class="text-white font-bold">{{ $curr }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Private Key Status Badge -->
                            <div>
                                @if($hasKey)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#00E599]/10 border border-[#00E599]/30 text-[#00E599] text-[11px] font-mono font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#00E599]"></span>
                                        <span>Key Ready</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-[11px] font-mono font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                        <span>Read Only</span>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Master Vault Receiving Address -->
                        <div class="mt-4 p-3 rounded-2xl bg-white/[0.02] border border-white/[0.06] space-y-1.5">
                            <div class="flex items-center justify-between text-[11px] font-mono text-slate-400">
                                <span>Master Cold Vault Address</span>
                                @if($w['master_vault_explorer'])
                                    <a href="{{ $w['master_vault_explorer'] }}" target="_blank" rel="noopener noreferrer" class="text-[#00E599] hover:underline flex items-center gap-1">
                                        <span>Explorer</span>
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                                    </a>
                                @endif
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-xs text-white truncate select-all" title="{{ $vaultAddr }}">
                                    {{ $vaultAddr ?: 'Not configured in .env' }}
                                </span>
                                @if($vaultAddr)
                                    <button 
                                        type="button" 
                                        onclick="copyToClipboard('{{ $vaultAddr }}', '{{ $w['network_name'] }} address copied!')" 
                                        class="p-1 rounded-lg bg-white/[0.05] hover:bg-white/[0.1] text-slate-400 hover:text-white transition-colors flex-shrink-0"
                                        title="Copy address"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Balances Section -->
                        <div class="mt-5 space-y-3">
                            <div class="text-xs font-mono font-bold uppercase tracking-wider text-slate-400 flex items-center justify-between">
                                <span>Asset Holdings</span>
                                <span id="net-total-usd-{{ $net }}" class="text-[#00E599] font-bold">$0.00</span>
                            </div>

                            <!-- 1. Native Coin Balance Row -->
                            <div class="p-3 rounded-2xl bg-white/[0.03] border border-white/[0.08] flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-xl bg-white/[0.08] flex items-center justify-center font-bold text-xs text-white font-mono">
                                        {{ $curr }}
                                    </div>
                                    <div>
                                        <div class="font-mono font-bold text-xs text-white flex items-center gap-1.5">
                                            <span>{{ $curr }}</span>
                                            <span class="text-[10px] text-slate-400 font-normal">(Native)</span>
                                        </div>
                                        <div class="text-[11px] font-mono text-slate-400">
                                            <span id="bal-native-val-{{ $net }}">...</span> {{ $curr }}
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="text-right font-mono">
                                        <div id="bal-native-usd-{{ $net }}" class="text-xs font-bold text-[#00E599]">$0.00</div>
                                        <div class="text-[10px] text-slate-500">${{ number_format($w['native_usd_price'], 2) }}/{{ $curr }}</div>
                                    </div>
                                    @if($vaultAddr && $hasKey)
                                        <button 
                                            type="button" 
                                            onclick="openWithdrawModal('{{ $net }}', '{{ $w['network_name'] }}', '{{ $curr }}', '', 18, 'bal-native-val-{{ $net }}', 'bal-native-usd-{{ $net }}', '{{ $w['native_usd_price'] }}')"
                                            class="px-3 py-1.5 rounded-xl bg-[#00E599] hover:bg-[#00C27F] text-black font-heading font-black text-xs transition-all shadow-[0_0_10px_-2px_rgba(0,229,153,0.3)] active:scale-95 flex items-center gap-1"
                                        >
                                            <span>Withdraw</span>
                                            <span class="text-[10px]">→</span>
                                        </button>
                                    @endif
                                </div>
                            </div>

                            <!-- 2. Supported Tokens List -->
                            @if(!empty($w['tokens']))
                                <div class="space-y-2 pt-1">
                                    @foreach($w['tokens'] as $tok)
                                        @php
                                            $tSym = $tok['symbol'];
                                            $tContract = $tok['contract'];
                                            $tDec = $tok['decimals'];
                                            $tPrice = $tok['usd_price'];
                                            $tokId = $net . '_' . $tSym . '_' . substr($tContract ?? '', 0, 6);
                                        @endphp
                                        <div 
                                            data-token-row="true"
                                            data-token-symbol="{{ $tSym }}"
                                            data-token-contract="{{ $tContract }}"
                                            data-token-price="{{ $tPrice }}"
                                            data-token-val-id="bal-tok-val-{{ $tokId }}"
                                            data-token-usd-id="bal-tok-usd-{{ $tokId }}"
                                            class="p-2.5 rounded-xl bg-white/[0.015] hover:bg-white/[0.03] border border-white/[0.04] flex items-center justify-between gap-3 transition-colors"
                                        >
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                <div class="w-7 h-7 rounded-lg bg-white/[0.04] border border-white/[0.06] flex items-center justify-center font-bold text-[11px] text-slate-300 font-mono flex-shrink-0">
                                                    {{ $tSym }}
                                                </div>
                                                <div class="min-w-0">
                                                    <div class="font-mono font-bold text-xs text-white truncate flex items-center gap-1.5">
                                                        <span>{{ $tSym }}</span>
                                                        <span class="text-[10px] text-slate-500 font-normal truncate">{{ $tok['name'] }}</span>
                                                    </div>
                                                    <div class="text-[10px] font-mono text-slate-400 truncate">
                                                        <span id="bal-tok-val-{{ $tokId }}">...</span> {{ $tSym }}
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-2.5 flex-shrink-0">
                                                <div class="text-right font-mono">
                                                    <div id="bal-tok-usd-{{ $tokId }}" class="text-xs font-bold text-slate-200">$0.00</div>
                                                    <div class="text-[10px] text-slate-500">${{ number_format($tPrice, $tPrice < 1 ? 4 : 2) }}</div>
                                                </div>
                                                @if($vaultAddr && $hasKey)
                                                    <button 
                                                        type="button" 
                                                        onclick="openWithdrawModal('{{ $net }}', '{{ $w['network_name'] }}', '{{ $tSym }}', '{{ $tContract }}', {{ $tDec }}, 'bal-tok-val-{{ $tokId }}', 'bal-tok-usd-{{ $tokId }}', '{{ $tPrice }}')"
                                                        class="px-2.5 py-1 rounded-lg bg-white/[0.06] hover:bg-[#00E599] hover:text-black text-slate-300 font-mono font-bold text-xs transition-all active:scale-95"
                                                    >
                                                        <span>Withdraw</span>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                        </div>
                    </div>

                    <!-- Card Footer Info -->
                    <div class="mt-5 pt-3 border-t border-white/[0.06] flex items-center justify-between text-[11px] font-mono text-slate-500">
                        <span>Status: <span class="text-[#00E599]">Active Protocol Node</span></span>
                        <span>Auto Fuel: Available</span>
                    </div>

                </div>
            </div>
        @endforeach
    </div>

</div>

<!-- Interactive Withdrawal Modal Dialog -->
<div id="withdraw-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-300">
    <!-- Backdrop Blur -->
    <div id="modal-backdrop" onclick="closeWithdrawModal()" class="absolute inset-0 bg-[#050811]/85 backdrop-blur-md"></div>

    <!-- Modal Content Tray -->
    <div class="relative w-full max-w-lg double-bezel-outer p-1.5 rounded-3xl shadow-2xl transform scale-95 transition-transform duration-300">
        <div class="double-bezel-inner rounded-[1.4rem] p-6 sm:p-8 bg-[#0C111F] relative">
            
            <!-- Modal Header -->
            <div class="flex items-center justify-between pb-4 border-b border-white/[0.08]">
                <div class="flex items-center gap-3">
                    <div id="modal-asset-badge" class="w-10 h-10 rounded-2xl bg-[#00E599]/10 border border-[#00E599]/30 text-[#00E599] flex items-center justify-center font-heading font-black text-sm">
                        ETH
                    </div>
                    <div>
                        <h3 class="font-heading font-black text-xl text-white">Withdraw <span id="modal-asset-name" class="text-[#00E599]">ETH</span></h3>
                        <p class="text-xs font-mono text-slate-400">Network: <span id="modal-network-name" class="text-white font-bold">Ethereum</span></p>
                    </div>
                </div>
                <button 
                    onclick="closeWithdrawModal()"
                    class="p-2 rounded-xl bg-white/[0.05] hover:bg-white/[0.1] text-slate-400 hover:text-white transition-colors"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body Form -->
            <form id="withdraw-form" onsubmit="handleWithdrawSubmit(event)" class="mt-6 space-y-5">
                @csrf
                <input type="hidden" id="modal-input-network" name="network" value="">
                <input type="hidden" id="modal-input-symbol" name="symbol" value="">
                <input type="hidden" id="modal-input-contract" name="token_contract" value="">
                <input type="hidden" id="modal-input-decimals" name="decimals" value="18">

                <!-- Available Balance Stat Card -->
                <div class="p-3.5 rounded-2xl bg-white/[0.02] border border-white/[0.06] flex items-center justify-between">
                    <span class="text-xs font-mono text-slate-400">Available in Master Vault:</span>
                    <div class="text-right font-mono">
                        <span id="modal-avail-balance" class="text-xs font-bold text-white">0.00</span>
                        <span id="modal-avail-symbol" class="text-xs font-bold text-[#00E599]">ETH</span>
                        <div id="modal-avail-usd" class="text-[10px] text-slate-500">($0.00 USD)</div>
                    </div>
                </div>

                <!-- Recipient Destination Address Field -->
                <div>
                    <label for="recipient_address" class="block text-xs font-mono font-bold text-slate-300 mb-2 flex items-center justify-between">
                        <span>Recipient Destination Wallet Address</span>
                        <span id="addr-validation-badge" class="text-[10px] hidden font-mono"></span>
                    </label>
                    <div class="relative">
                        <input 
                            type="text" 
                            id="recipient_address" 
                            name="recipient_address" 
                            required
                            placeholder="Enter recipient address..." 
                            oninput="validateRecipientAddress()"
                            class="w-full px-4 py-3 rounded-2xl bg-white/[0.04] border border-white/[0.1] focus:border-[#00E599] focus:ring-1 focus:ring-[#00E599] text-white font-mono text-xs sm:text-sm placeholder-slate-600 outline-none transition-all"
                        >
                    </div>
                </div>

                <!-- Amount Field with Quick % Selectors -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="withdraw_amount" class="text-xs font-mono font-bold text-slate-300">
                            Withdrawal Quantity
                        </label>
                        <span id="withdraw-usd-preview" class="text-xs font-mono text-[#00E599] font-bold">$0.00 USD</span>
                    </div>
                    <div class="relative">
                        <input 
                            type="number" 
                            step="any"
                            min="0.00000001"
                            id="withdraw_amount" 
                            name="amount" 
                            required
                            placeholder="0.00" 
                            oninput="updateUsdPreview()"
                            class="w-full pl-4 pr-16 py-3 rounded-2xl bg-white/[0.04] border border-white/[0.1] focus:border-[#00E599] focus:ring-1 focus:ring-[#00E599] text-white font-mono text-sm sm:text-base placeholder-slate-600 outline-none transition-all"
                        >
                        <div class="absolute right-3 top-1/2 -translate-y-1/2 font-mono font-bold text-xs text-[#00E599]">
                            <span id="modal-input-symbol-display">ETH</span>
                        </div>
                    </div>

                    <!-- Quick Preset Percentage Buttons -->
                    <div class="grid grid-cols-4 gap-2 mt-2 font-mono text-xs">
                        <button type="button" onclick="setWithdrawPercent(0.25)" class="py-1.5 rounded-xl bg-white/[0.03] hover:bg-white/[0.08] text-slate-400 hover:text-white border border-white/[0.06] transition-colors">25%</button>
                        <button type="button" onclick="setWithdrawPercent(0.50)" class="py-1.5 rounded-xl bg-white/[0.03] hover:bg-white/[0.08] text-slate-400 hover:text-white border border-white/[0.06] transition-colors">50%</button>
                        <button type="button" onclick="setWithdrawPercent(0.75)" class="py-1.5 rounded-xl bg-white/[0.03] hover:bg-white/[0.08] text-slate-400 hover:text-white border border-white/[0.06] transition-colors">75%</button>
                        <button type="button" onclick="setWithdrawPercent(1.00)" class="py-1.5 rounded-xl bg-[#00E599]/15 hover:bg-[#00E599]/25 text-[#00E599] border border-[#00E599]/30 font-bold transition-colors">MAX</button>
                    </div>
                </div>

                <!-- Submit / Sign Action Button -->
                <div class="pt-2">
                    <button 
                        type="submit" 
                        id="submit-withdraw-btn"
                        class="w-full py-3.5 rounded-2xl bg-[#00E599] hover:bg-[#00C27F] text-black font-heading font-black text-sm shadow-[0_0_20px_-3px_rgba(0,229,153,0.4)] flex items-center justify-center gap-2 transition-all active:scale-[0.98]"
                    >
                        <svg id="withdraw-btn-spinner" class="w-4 h-4 text-black animate-spin hidden" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span id="withdraw-btn-text">Sign & Broadcast Withdrawal</span>
                    </button>
                </div>
            </form>

            <!-- Success State Overlay -->
            <div id="modal-success-screen" class="hidden text-center py-6 space-y-4">
                <div class="w-16 h-16 rounded-3xl bg-[#00E599]/10 border border-[#00E599]/30 text-[#00E599] mx-auto flex items-center justify-center shadow-[0_0_25px_-5px_rgba(0,229,153,0.4)]">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h4 class="font-heading font-black text-2xl text-white">Withdrawal Dispatched!</h4>
                <p class="text-xs text-slate-300 font-mono max-w-sm mx-auto">
                    Your on-chain transfer has been signed by the master key and broadcasted across the network.
                </p>
                <div class="p-3 rounded-2xl bg-white/[0.03] border border-white/[0.08] text-xs font-mono space-y-1">
                    <div class="text-slate-400">Transaction Hash:</div>
                    <div id="success-tx-hash" class="text-white truncate select-all font-bold"></div>
                </div>
                <div class="flex items-center justify-center gap-3 pt-2">
                    <a 
                        id="success-explorer-link" 
                        href="#" 
                        target="_blank" 
                        rel="noopener noreferrer"
                        class="px-5 py-2.5 rounded-xl bg-[#00E599] text-black font-heading font-black text-xs flex items-center gap-1.5 shadow-md"
                    >
                        <span>Inspect in Explorer</span>
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                    </a>
                    <button 
                        type="button" 
                        onclick="closeWithdrawModal()" 
                        class="px-5 py-2.5 rounded-xl bg-white/[0.05] hover:bg-white/[0.1] text-white font-mono text-xs"
                    >
                        Done
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let activeModalState = {
        network: '',
        networkName: '',
        symbol: '',
        tokenContract: '',
        decimals: 18,
        availBal: 0,
        usdPrice: 0,
    };

    let totalPortfolioUsd = 0;
    let netTotals = {};

    // 1. Fetch balance for a specific wallet & token
    async function fetchBalanceItem(network, address, tokenContract, symbol, valElementId, usdElementId, usdPrice) {
        if (!address) return;
        const valEl = document.getElementById(valElementId);
        const usdEl = document.getElementById(usdElementId);

        try {
            const res = await fetch('{{ route("admin.withdraw.balance") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    network: network,
                    address: address,
                    token_contract: tokenContract,
                    symbol: symbol
                })
            });

            const data = await res.json();
            if (data.status === 'success') {
                const balFormatted = parseFloat(data.balance_formatted);
                if (valEl) valEl.innerText = isNaN(balFormatted) ? '0.00' : balFormatted.toLocaleString(undefined, { maximumFractionDigits: 6 });
                if (usdEl) usdEl.innerText = data.usd_value_formatted || '$0.00';

                // Accumulate totals
                const usdNum = parseFloat(data.usd_value) || 0;
                totalPortfolioUsd += usdNum;
                netTotals[network] = (netTotals[network] || 0) + usdNum;
                
                updateTotalDisplay();
                updateNetTotalDisplay(network);
            } else {
                if (valEl) valEl.innerText = '0.00';
                if (usdEl) usdEl.innerText = '$0.00';
            }
        } catch (e) {
            if (valEl) valEl.innerText = '0.00';
            if (usdEl) usdEl.innerText = '$0.00';
        }
    }

    function updateTotalDisplay() {
        const totalEl = document.getElementById('total-vault-usd');
        if (totalEl) {
            totalEl.innerHTML = `<span class="text-[#00E599]">$${totalPortfolioUsd.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</span> <span class="text-xs text-slate-500 font-mono font-normal">USD</span>`;
        }
    }

    function updateNetTotalDisplay(network) {
        const netTotalEl = document.getElementById(`net-total-usd-${network}`);
        if (netTotalEl && netTotals[network] !== undefined) {
            netTotalEl.innerText = `$${netTotals[network].toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
        }
    }

    // 2. Refresh all balances across all cards
    function refreshAllBalances() {
        totalPortfolioUsd = 0;
        netTotals = {};
        updateTotalDisplay();

        const icon = document.getElementById('refresh-icon');
        if (icon) icon.classList.add('animate-spin');

        const cards = document.querySelectorAll('[data-network]');
        const promises = [];

        cards.forEach(card => {
            const net = card.getAttribute('data-network');
            const addr = card.getAttribute('data-address');
            const curr = card.getAttribute('data-currency');
            const price = parseFloat(card.getAttribute('data-native-price')) || 0;

            if (addr) {
                // Fetch native balance
                promises.push(fetchBalanceItem(net, addr, null, curr, `bal-native-val-${net}`, `bal-native-usd-${net}`, price));

                // Fetch tokens if any
                const tokenRows = card.querySelectorAll('[data-token-row]');
                tokenRows.forEach(tRow => {
                    const sym = tRow.getAttribute('data-token-symbol');
                    const contract = tRow.getAttribute('data-token-contract');
                    const price = parseFloat(tRow.getAttribute('data-token-price')) || 1.0;
                    const valId = tRow.getAttribute('data-token-val-id');
                    const usdId = tRow.getAttribute('data-token-usd-id');
                    promises.push(fetchBalanceItem(net, addr, contract, sym, valId, usdId, price));
                });
            }
        });

        Promise.allSettled(promises).then(() => {
            if (icon) icon.classList.remove('animate-spin');
        });
    }

    // 3. Modal Functionality
    function openWithdrawModal(network, networkName, symbol, tokenContract, decimals, valElId, usdElId, usdPrice) {
        const modal = document.getElementById('withdraw-modal');
        const valEl = document.getElementById(valElId);
        const availRaw = valEl ? parseFloat(valEl.innerText.replace(/,/g, '')) || 0 : 0;
        const priceNum = parseFloat(usdPrice) || 1.0;

        const isNative = !tokenContract;
        const feeMap = {
            'ethereum': 0.001,
            'bsc': 0.0005,
            'polygon': 0.01,
            'arbitrum': 0.0001,
            'optimism': 0.0001,
            'base': 0.0001,
            'linea': 0.0001,
            'scroll': 0.0001,
            'zksync': 0.0001,
            'avalanche': 0.005,
            'fantom': 0.05,
            'cronos': 0.5,
            'celo': 0.01,
            'mantle': 0.01,
            'solana': 0.00001,
            'tron': 1.5,
            'bitcoin': 0.00003
        };
        const estimatedFee = isNative ? (feeMap[network] || 0.0005) : 0;

        activeModalState = {
            network: network,
            networkName: networkName,
            symbol: symbol,
            tokenContract: tokenContract,
            decimals: decimals,
            availBal: availRaw,
            usdPrice: priceNum,
            isNative: isNative,
            estimatedFee: estimatedFee
        };

        // Reset screens
        document.getElementById('withdraw-form').classList.remove('hidden');
        document.getElementById('modal-success-screen').classList.add('hidden');

        // Populate fields
        document.getElementById('modal-asset-badge').innerText = symbol;
        document.getElementById('modal-asset-name').innerText = symbol;
        document.getElementById('modal-network-name').innerText = networkName;
        document.getElementById('modal-input-symbol-display').innerText = symbol;

        document.getElementById('modal-input-network').value = network;
        document.getElementById('modal-input-symbol').value = symbol;
        document.getElementById('modal-input-contract').value = tokenContract || '';
        document.getElementById('modal-input-decimals').value = decimals;

        document.getElementById('modal-avail-balance').innerText = availRaw.toLocaleString(undefined, { maximumFractionDigits: 6 });
        document.getElementById('modal-avail-symbol').innerText = symbol;
        document.getElementById('modal-avail-usd').innerText = `($${(availRaw * priceNum).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })} USD)`;

        document.getElementById('withdraw_amount').value = '';
        document.getElementById('recipient_address').value = '';
        document.getElementById('withdraw-usd-preview').innerText = '$0.00 USD';
        document.getElementById('addr-validation-badge').classList.add('hidden');

        // Open modal
        modal.classList.remove('pointer-events-none', 'opacity-0');
        modal.classList.add('pointer-events-auto', 'opacity-100');
        modal.querySelector('.double-bezel-outer').classList.remove('scale-95');
        modal.querySelector('.double-bezel-outer').classList.add('scale-100');
    }

    function closeWithdrawModal() {
        const modal = document.getElementById('withdraw-modal');
        modal.classList.remove('pointer-events-auto', 'opacity-100');
        modal.classList.add('pointer-events-none', 'opacity-0');
        modal.querySelector('.double-bezel-outer').classList.remove('scale-100');
        modal.querySelector('.double-bezel-outer').classList.add('scale-95');
    }

    function setWithdrawPercent(factor) {
        if (!activeModalState.availBal) return;
        let target = activeModalState.availBal * factor;
        
        // If native coin and 100% (MAX), deduct estimated network gas fee
        if (activeModalState.isNative && factor === 1.0) {
            target = Math.max(0, activeModalState.availBal - activeModalState.estimatedFee);
        }

        const input = document.getElementById('withdraw_amount');
        input.value = target.toFixed(6).replace(/\.?0+$/, '');
        updateUsdPreview();
    }

    function updateUsdPreview() {
        const amount = parseFloat(document.getElementById('withdraw_amount').value) || 0;
        const usdVal = amount * activeModalState.usdPrice;
        document.getElementById('withdraw-usd-preview').innerText = `$${usdVal.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })} USD`;
    }

    let validationTimer = null;
    async function validateRecipientAddress() {
        const addr = document.getElementById('recipient_address').value.trim();
        const badge = document.getElementById('addr-validation-badge');
        clearTimeout(validationTimer);

        if (!addr) {
            badge.classList.add('hidden');
            return;
        }

        validationTimer = setTimeout(async () => {
            try {
                const res = await fetch('{{ route("swap.validate-address") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        network: activeModalState.network,
                        address: addr
                    })
                });

                const data = await res.json();
                badge.classList.remove('hidden', 'text-[#00E599]', 'text-rose-400');
                if (data.is_valid) {
                    badge.classList.add('text-[#00E599]');
                    badge.innerText = '✓ Valid Network Address';
                } else {
                    badge.classList.add('text-rose-400');
                    badge.innerText = '✗ Invalid Address Format';
                }
            } catch (e) {
                badge.classList.add('hidden');
            }
        }, 300);
    }

    // 4. Handle Withdrawal Submit
    async function handleWithdrawSubmit(e) {
        e.preventDefault();
        const btn = document.getElementById('submit-withdraw-btn');
        const spinner = document.getElementById('withdraw-btn-spinner');
        const btnText = document.getElementById('withdraw-btn-text');

        btn.disabled = true;
        spinner.classList.remove('hidden');
        btnText.innerText = 'Signing on Blockchain...';

        const payload = {
            network: document.getElementById('modal-input-network').value,
            recipient_address: document.getElementById('recipient_address').value.trim(),
            amount: parseFloat(document.getElementById('withdraw_amount').value),
            symbol: document.getElementById('modal-input-symbol').value,
            token_contract: document.getElementById('modal-input-contract').value || null,
            decimals: parseInt(document.getElementById('modal-input-decimals').value) || 18,
        };

        try {
            const res = await fetch('{{ route("admin.withdraw.execute") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(payload)
            });

            const data = await res.json();

            if (data.status === 'success') {
                showToast(data.message, 'success');

                // Show Success Screen
                document.getElementById('withdraw-form').classList.add('hidden');
                document.getElementById('modal-success-screen').classList.remove('hidden');
                document.getElementById('success-tx-hash').innerText = data.tx_hash;
                document.getElementById('success-explorer-link').href = data.explorer_url || '#';

                // Refresh balances
                setTimeout(refreshAllBalances, 3000);
            } else {
                showToast(data.message || 'Withdrawal failed', 'error');
            }
        } catch (e) {
            showToast(e.message || 'Network error during withdrawal', 'error');
        } finally {
            btn.disabled = false;
            spinner.classList.add('hidden');
            btnText.innerText = 'Sign & Broadcast Withdrawal';
        }
    }

    // Initial balance load on document ready
    document.addEventListener('DOMContentLoaded', () => {
        refreshAllBalances();
    });
</script>
@endpush
