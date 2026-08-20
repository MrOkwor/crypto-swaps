@extends('layouts.app')

@section('title', "Swap {$swap->uuid} - NexSwap Live Tracker")

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-1 flex flex-col justify-center">
    
    <!-- Top Breadcrumb / Navigation -->
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('swap.index') }}" class="inline-flex items-center gap-2 text-xs font-mono text-slate-400 hover:text-cyan-400 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Back to Exchange</span>
        </a>

        <div class="flex items-center gap-3">
            <span class="text-xs font-mono text-slate-500">Order ID:</span>
            <span class="px-2.5 py-1 rounded-lg bg-white/[0.05] border border-white/[0.08] text-xs font-mono font-bold text-white tracking-wider flex items-center gap-2">
                {{ $swap->uuid }}
                <button onclick="copyToClipboard('{{ $swap->uuid }}', 'Order ID copied!')" class="text-slate-400 hover:text-white" title="Copy Order ID">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                </button>
            </span>
        </div>
    </div>

    <!-- MAIN TRACKING CARD -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 shadow-2xl relative overflow-hidden mb-6">
        
        <!-- Header & Live Status Badge -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-white/[0.08]">
            <div>
                <h1 class="font-heading font-black text-2xl sm:text-3xl text-white tracking-tight flex items-center gap-3">
                    <span>Swap Order</span>
                    <span class="text-cyan-400 text-lg font-mono font-normal">#{{ $swap->uuid }}</span>
                </h1>
                <div class="text-xs font-mono text-slate-400 mt-1">
                    Created {{ $swap->created_at->diffForHumans() }} • Non-Custodial Session
                </div>
            </div>

            <!-- Dynamic Status Badge -->
            <div id="status-badge-container">
                @if($swap->status === 'completed')
                    <span class="px-4 py-2 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-mono font-bold uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        Swap Completed
                    </span>
                @elseif($swap->status === 'failed' || $swap->isExpired())
                    <span class="px-4 py-2 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs font-mono font-bold uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-rose-400"></span>
                        {{ $swap->isExpired() ? 'Order Expired' : 'Swap Failed' }}
                    </span>
                @else
                    <span class="px-4 py-2 rounded-xl bg-cyan-500/10 border border-cyan-500/30 text-cyan-400 text-xs font-mono font-bold uppercase tracking-widest flex items-center gap-2 shadow-neon">
                        <span class="w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span>
                        <span id="live-status-text">{{ $swap->status_label }}</span>
                    </span>
                @endif
            </div>
        </div>

        <!-- 5-STEP INTERACTIVE PROGRESS STEPPER -->
        <div class="py-8">
            <div class="grid grid-cols-5 gap-2 relative">
                
                <!-- Step 1: Awaiting Deposit -->
                <div class="flex flex-col items-center text-center step-item" id="step-node-1">
                    <div class="step-circle w-10 h-10 rounded-full flex items-center justify-center font-mono font-bold text-xs transition-all duration-500 mb-2 {{ $swap->step_index >= 1 ? 'bg-cyan-500 text-black shadow-neon ring-4 ring-cyan-500/20 font-black' : 'bg-white/[0.05] text-slate-500' }}">
                        @if($swap->step_index > 1)
                            <svg class="w-5 h-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                        @else
                            1
                        @endif
                    </div>
                    <span class="text-[11px] font-bold text-white">Deposit</span>
                    <span class="text-[9px] text-slate-400 hidden sm:block">Awaiting funds</span>
                </div>

                <!-- Step 2: Confirming -->
                <div class="flex flex-col items-center text-center step-item" id="step-node-2">
                    <div class="step-circle w-10 h-10 rounded-full flex items-center justify-center font-mono font-bold text-xs transition-all duration-500 mb-2 {{ $swap->step_index >= 2 ? 'bg-cyan-500 text-black shadow-neon ring-4 ring-cyan-500/20 font-black' : 'bg-white/[0.05] text-slate-500' }}">
                        @if($swap->step_index > 2)
                            <svg class="w-5 h-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                        @else
                            2
                        @endif
                    </div>
                    <span class="text-[11px] font-bold {{ $swap->step_index >= 2 ? 'text-white' : 'text-slate-500' }}">Confirming</span>
                    <span class="text-[9px] text-slate-400 hidden sm:block">On-chain block</span>
                </div>

                <!-- Step 3: Sweeping -->
                <div class="flex flex-col items-center text-center step-item" id="step-node-3">
                    <div class="step-circle w-10 h-10 rounded-full flex items-center justify-center font-mono font-bold text-xs transition-all duration-500 mb-2 {{ $swap->step_index >= 3 ? 'bg-cyan-500 text-black shadow-neon ring-4 ring-cyan-500/20 font-black' : 'bg-white/[0.05] text-slate-500' }}">
                        @if($swap->step_index > 3)
                            <svg class="w-5 h-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                        @else
                            3
                        @endif
                    </div>
                    <span class="text-[11px] font-bold {{ $swap->step_index >= 3 ? 'text-white' : 'text-slate-500' }}">Sweeping</span>
                    <span class="text-[9px] text-slate-400 hidden sm:block">Master vault</span>
                </div>

                <!-- Step 4: Payout -->
                <div class="flex flex-col items-center text-center step-item" id="step-node-4">
                    <div class="step-circle w-10 h-10 rounded-full flex items-center justify-center font-mono font-bold text-xs transition-all duration-500 mb-2 {{ $swap->step_index >= 4 ? 'bg-cyan-500 text-black shadow-neon ring-4 ring-cyan-500/20 font-black' : 'bg-white/[0.05] text-slate-500' }}">
                        @if($swap->step_index > 4)
                            <svg class="w-5 h-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                        @else
                            4
                        @endif
                    </div>
                    <span class="text-[11px] font-bold {{ $swap->step_index >= 4 ? 'text-white' : 'text-slate-500' }}">Payout</span>
                    <span class="text-[9px] text-slate-400 hidden sm:block">Sending tokens</span>
                </div>

                <!-- Step 5: Completed -->
                <div class="flex flex-col items-center text-center step-item" id="step-node-5">
                    <div class="step-circle w-10 h-10 rounded-full flex items-center justify-center font-mono font-bold text-xs transition-all duration-500 mb-2 {{ $swap->step_index >= 5 ? 'bg-emerald-400 text-black shadow-neon ring-4 ring-emerald-500/20 font-black' : 'bg-white/[0.05] text-slate-500' }}">
                        @if($swap->step_index >= 5)
                            <svg class="w-5 h-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                        @else
                            5
                        @endif
                    </div>
                    <span class="text-[11px] font-bold {{ $swap->step_index >= 5 ? 'text-emerald-400' : 'text-slate-500' }}">Completed</span>
                    <span class="text-[9px] text-slate-400 hidden sm:block">Finalized</span>
                </div>

            </div>
        </div>

        <!-- TWO COLUMN DETAILS & DEPOSIT CARD -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 pt-4">
            
            <!-- LEFT: DEPOSIT ACTION / COMPLETION PANEL -->
            <div class="lg:col-span-6 glass-input rounded-2xl p-6 border border-white/[0.08] flex flex-col justify-between" id="left-action-panel">
                @if($swap->status === 'completed')
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-mono font-bold uppercase tracking-wider text-emerald-400">Order Completed</span>
                            <div class="flex items-center gap-1.5 text-xs font-mono text-emerald-400 bg-emerald-500/10 px-2.5 py-1 rounded-lg border border-emerald-500/20">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Fulfilled</span>
                            </div>
                        </div>

                        <!-- Completion Summary Card -->
                        <div class="p-4 rounded-xl bg-emerald-500/[0.04] border border-emerald-500/20 mb-4 space-y-3 font-mono text-xs">
                            <div>
                                <div class="text-[11px] text-slate-400">Actual Deposit Received:</div>
                                <div class="text-xl font-bold text-white mt-0.5">
                                    {{ $swap->detected_amount ? number_format((float)$swap->detected_amount, 8, '.', '') : $swap->from_amount }} <span class="text-cyan-400">{{ $swap->from_currency }}</span>
                                </div>
                            </div>

                            <div class="pt-2 border-t border-white/[0.06]">
                                <div class="text-[11px] text-slate-400">Final Payout Delivered:</div>
                                <div class="text-2xl font-black text-emerald-400 mt-0.5">
                                    {{ $swap->actual_to_amount ?? $swap->estimated_to_amount }} <span class="text-emerald-300">{{ $swap->to_currency }}</span>
                                </div>
                            </div>

                            @if($swap->detected_amount && abs((float)$swap->detected_amount - (float)$swap->from_amount) > 0.00000001)
                                <div class="p-2 rounded-lg bg-cyan-500/10 border border-cyan-500/20 text-cyan-300 text-[11px] leading-relaxed">
                                    ℹ️ <strong>Dynamic Rate Applied:</strong> Received deposit amount differed from the initial quote and was recalculated fairly at market exchange rate.
                                </div>
                            @endif
                        </div>

                        <!-- Receipt confirmation -->
                        <div class="p-4 rounded-xl bg-white/[0.02] border border-white/[0.06] text-xs font-mono text-slate-400 space-y-2">
                            <div class="flex items-center justify-between">
                                <span>Completed At:</span>
                                <span class="text-white">{{ $swap->paid_out_at?->toFormattedDateString() ?? 'Just now' }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Destination:</span>
                                <span class="text-slate-300 uppercase font-bold">{{ $swap->to_network }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4">
                        <a href="{{ route('swap.index') }}" class="w-full py-3 px-4 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-black font-mono font-bold text-xs flex items-center justify-center gap-2 shadow-neon transition-all">
                            <span>Start Another Swap</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                @else
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-mono font-bold uppercase tracking-wider text-slate-400">Deposit Information</span>
                            <div class="flex items-center gap-1.5 text-xs font-mono text-amber-400 bg-amber-400/10 px-2.5 py-1 rounded-lg border border-amber-400/20">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span id="countdown-timer">59:59</span>
                            </div>
                        </div>

                        <!-- Amount to Send -->
                        <div class="p-4 rounded-xl bg-white/[0.03] border border-white/[0.06] mb-4">
                            <div class="text-[11px] text-slate-400 font-mono">You need to send:</div>
                            <div class="text-2xl font-black text-white font-mono mt-0.5 flex items-center justify-between">
                                <span>{{ $swap->from_amount }} <span class="text-cyan-400">{{ $swap->from_currency }}</span></span>
                                <button onclick="copyToClipboard('{{ $swap->from_amount }}', 'Amount copied!')" class="text-slate-400 hover:text-white text-xs font-mono px-2 py-1 rounded bg-white/[0.05]">
                                    COPY
                                </button>
                            </div>
                            <div class="text-[11px] text-slate-400 font-mono mt-1">
                                Network: <strong class="text-white uppercase">{{ $swap->from_network }}</strong>
                            </div>
                        </div>

                        <!-- QR Code & Address Display -->
                        <div class="flex flex-col items-center justify-center p-4 bg-white/[0.02] rounded-2xl border border-white/[0.06] mb-4">
                            <div class="p-2.5 bg-white rounded-xl shadow-lg mb-3">
                                <img 
                                    src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ urlencode($swap->deposit_address) }}" 
                                    class="w-36 h-36" 
                                    alt="Deposit Address QR"
                                >
                            </div>

                            <div class="w-full">
                                <div class="text-[10px] text-slate-500 font-mono text-center mb-1 uppercase tracking-wider">Generated Ephemeral Deposit Address</div>
                                <div class="w-full p-2.5 rounded-xl bg-black/40 border border-white/[0.08] flex items-center justify-between gap-2">
                                    <span class="text-xs font-mono text-cyan-300 break-all leading-tight select-all">
                                        {{ $swap->deposit_address }}
                                    </span>
                                    <button onclick="copyToClipboard('{{ $swap->deposit_address }}', 'Deposit address copied!')" class="p-2 rounded-lg bg-cyan-500/20 hover:bg-cyan-500/30 text-cyan-400 flex-shrink-0 transition-colors" title="Copy Address">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Live RPC Polling / Manual Check Button -->
                    <div class="pt-2">
                        <button 
                            type="button" 
                            id="check-balance-btn"
                            onclick="triggerLiveCheck()"
                            class="w-full py-2.5 px-4 rounded-xl bg-white/[0.06] hover:bg-white/[0.12] border border-white/[0.1] text-xs font-mono font-bold text-slate-300 hover:text-white flex items-center justify-center gap-2 transition-all"
                        >
                            <svg id="refresh-spinner" class="w-4 h-4 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span>Check On-Chain Balance</span>
                        </button>
                    </div>
                @endif
            </div>

            <!-- RIGHT: SWAP OVERVIEW & ON-CHAIN RECEIPTS -->
            <div class="lg:col-span-6 space-y-4">
                
                <!-- Pair Summary Card -->
                <div class="glass-input rounded-2xl p-5 border border-white/[0.08] space-y-3 font-mono text-xs">
                    <div class="text-slate-400 font-bold uppercase tracking-wider text-[11px] pb-2 border-b border-white/[0.06]">
                        Swap Specifications
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Source Network:</span>
                        <span class="font-bold text-white uppercase">{{ $swap->from_network }}</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Destination Network:</span>
                        <span class="font-bold text-white uppercase">{{ $swap->to_network }}</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Detected Deposit:</span>
                        <span class="font-bold text-white" id="spec-detected-amount">
                            {{ $swap->detected_amount ? number_format((float)$swap->detected_amount, 8, '.', '') : $swap->from_amount }} {{ $swap->from_currency }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">{{ $swap->status === 'completed' ? 'Final Payout Delivered:' : 'Estimated Payout:' }}</span>
                        <span class="font-black text-cyan-400 text-sm" id="spec-actual-to-amount">
                            {{ $swap->actual_to_amount ?? $swap->estimated_to_amount }} {{ $swap->to_currency }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Fixed Rate:</span>
                        <span class="text-slate-300">1 {{ $swap->from_currency }} ≈ {{ $swap->exchange_rate }} {{ $swap->to_currency }}</span>
                    </div>

                    <div class="pt-2 border-t border-white/[0.06]">
                        <span class="text-slate-400 block mb-1">Recipient Destination Address:</span>
                        <div class="p-2 rounded-lg bg-black/40 text-slate-300 text-[11px] break-all border border-white/[0.04] flex items-center justify-between">
                            <span>{{ $swap->payout_address }}</span>
                            @if($swap->payout_address)
                                <a href="{{ \App\Models\CryptoSwap::getExplorerAddressUrl($swap->to_network, $swap->payout_address) }}" target="_blank" class="text-cyan-400 hover:underline text-[10px] ml-2 flex-shrink-0">
                                    VIEW
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Blockchain Transaction Receipts -->
                <div class="glass-input rounded-2xl p-5 border border-white/[0.08] space-y-3 font-mono text-xs">
                    <div class="text-slate-400 font-bold uppercase tracking-wider text-[11px] pb-2 border-b border-white/[0.06]">
                        On-Chain Receipts & Hashes
                    </div>

                    <!-- Deposit Hash -->
                    <div>
                        <span class="text-slate-400 block mb-1">Deposit Tx Hash:</span>
                        <div class="p-2 rounded-lg bg-black/40 text-[11px] border border-white/[0.04]">
                            @if($swap->deposit_tx_hash)
                                <a href="{{ $swap->deposit_tx_explorer_url }}" target="_blank" class="text-cyan-400 hover:underline break-all">
                                    {{ $swap->deposit_tx_hash }} ↗
                                </a>
                            @else
                                <span class="text-slate-500 italic" id="receipt-deposit-tx">Awaiting transaction broadcast...</span>
                            @endif
                        </div>
                    </div>

                    <!-- Sweep Hash -->
                    <div>
                        <span class="text-slate-400 block mb-1">Vault Sweep Hash:</span>
                        <div class="p-2 rounded-lg bg-black/40 text-[11px] border border-white/[0.04]">
                            @if($swap->sweep_tx_hash)
                                <a href="{{ $swap->sweep_tx_explorer_url }}" target="_blank" class="text-emerald-400 hover:underline break-all">
                                    {{ $swap->sweep_tx_hash }} ↗
                                </a>
                            @else
                                <span class="text-slate-500 italic" id="receipt-sweep-tx">Awaiting deposit confirmation...</span>
                            @endif
                        </div>
                    </div>

                    <!-- Payout Hash -->
                    <div>
                        <span class="text-slate-400 block mb-1">Payout Tx Hash:</span>
                        <div class="p-2 rounded-lg bg-black/40 text-[11px] border border-white/[0.04]">
                            @if($swap->payout_tx_hash)
                                <a href="{{ $swap->payout_tx_explorer_url }}" target="_blank" class="text-indigo-400 hover:underline break-all font-bold">
                                    {{ $swap->payout_tx_hash }} ↗
                                </a>
                            @else
                                <span class="text-slate-500 italic" id="receipt-payout-tx">Pending swap fulfillment...</span>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
    const swapUuid = '{{ $swap->uuid }}';
    const expiresAt = new Date('{{ $swap->expires_at->toIso8601String() }}').getTime();
    let currentStatus = '{{ $swap->status }}';
    let pollingInterval = null;

    // Countdown Timer
    function updateCountdown() {
        const now = new Date().getTime();
        const distance = expiresAt - now;

        if (distance <= 0) {
            document.getElementById('countdown-timer').innerText = 'EXPIRED';
            document.getElementById('countdown-timer').classList.add('text-rose-400', 'bg-rose-500/10', 'border-rose-500/20');
            return;
        }

        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        document.getElementById('countdown-timer').innerText = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();

    // Live Status Polling
    async function pollStatus() {
        if (currentStatus === 'completed' || currentStatus === 'expired' || currentStatus === 'failed') {
            return;
        }

        try {
            const response = await fetch(`/api/swaps/${swapUuid}/status`);
            const res = await response.json();

            if (res.status === 'success') {
                updateUIState(res);
            }
        } catch (e) {
            console.error('Polling error:', e);
        }
    }

    function updateUIState(data) {
        currentStatus = data.swap_status;
        const liveText = document.getElementById('live-status-text');
        if (liveText) {
            liveText.innerText = data.status_label;
        }

        // Update Step circles
        const stepIndex = data.step_index;
        for (let i = 1; i <= 5; i++) {
            const node = document.getElementById(`step-node-${i}`);
            if (!node) continue;
            const circle = node.querySelector('.step-circle');
            
            if (i < stepIndex) {
                circle.className = 'step-circle w-10 h-10 rounded-full flex items-center justify-center font-mono font-bold text-xs bg-cyan-500 text-black mb-2';
                circle.innerHTML = `<svg class="w-5 h-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>`;
            } else if (i === stepIndex) {
                const colorBg = i === 5 ? 'bg-emerald-400' : 'bg-cyan-500';
                circle.className = `step-circle w-10 h-10 rounded-full flex items-center justify-center font-mono font-bold text-xs ${colorBg} text-black shadow-neon ring-4 ring-cyan-500/20 font-black mb-2`;
                if (i === 5) {
                    circle.innerHTML = `<svg class="w-5 h-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>`;
                } else {
                    circle.innerText = i;
                }
            } else {
                circle.className = 'step-circle w-10 h-10 rounded-full flex items-center justify-center font-mono font-bold text-xs bg-white/[0.05] text-slate-500 mb-2';
                circle.innerText = i;
            }
        }

        // Update receipt hashes if arrived
        if (data.deposit_tx_hash && data.deposit_tx_explorer_url) {
            const el = document.getElementById('receipt-deposit-tx');
            if (el) el.outerHTML = `<a href="${data.deposit_tx_explorer_url}" target="_blank" class="text-cyan-400 hover:underline break-all">${data.deposit_tx_hash} ↗</a>`;
        }
        if (data.sweep_tx_hash && data.sweep_tx_explorer_url) {
            const el = document.getElementById('receipt-sweep-tx');
            if (el) el.outerHTML = `<a href="${data.sweep_tx_explorer_url}" target="_blank" class="text-emerald-400 hover:underline break-all">${data.sweep_tx_hash} ↗</a>`;
        }
        if (data.payout_tx_hash && data.payout_tx_explorer_url) {
            const el = document.getElementById('receipt-payout-tx');
            if (el) el.outerHTML = `<a href="${data.payout_tx_explorer_url}" target="_blank" class="text-indigo-400 hover:underline break-all font-bold">${data.payout_tx_hash} ↗</a>`;
        }

        // Update amounts
        if (data.detected_amount > 0) {
            const specDep = document.getElementById('spec-detected-amount');
            if (specDep) {
                specDep.innerText = `${data.detected_amount.toFixed(8).replace(/\.?0+$/, '')} ${data.from_currency}`;
            }
        }
        if (data.to_amount > 0) {
            const specTo = document.getElementById('spec-actual-to-amount');
            if (specTo) {
                specTo.innerText = `${data.to_amount.toFixed(8).replace(/\.?0+$/, '')} ${data.to_currency}`;
            }
        }

        // If completed, reload to show clean state
        if (data.swap_status === 'completed' && document.getElementById('check-balance-btn')) {
            showToast('Swap Completed Successfully!', 'success');
            setTimeout(() => {
                window.location.reload();
            }, 1200);
        }
    }

    async function triggerLiveCheck() {
        const btn = document.getElementById('check-balance-btn');
        const spinner = document.getElementById('refresh-spinner');
        spinner.classList.add('animate-spin');
        btn.disabled = true;

        try {
            const response = await fetch(`/api/swaps/${swapUuid}/check`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const res = await response.json();
            if (res.status === 'success') {
                if (res.check.detected) {
                    showToast(`Deposit Detected! ${res.check.balance} detected on-chain.`, 'success');
                } else {
                    showToast(`Balance checked: ${res.check.balance || 0} received so far.`, 'success');
                }
                pollStatus();
            }
        } catch (e) {
            showToast('Failed to check balance', 'error');
        } finally {
            spinner.classList.remove('animate-spin');
            btn.disabled = false;
        }
    }

    // Start Polling every 4 seconds
    document.addEventListener('DOMContentLoaded', () => {
        pollingInterval = setInterval(pollStatus, 4000);
    });
</script>
@endpush
@endsection
