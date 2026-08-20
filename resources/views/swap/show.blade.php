@extends('layouts.app')

@section('title', "Swap Order #{$swap->uuid} — NexSwap Live Settlement Tracker")
@section('meta_description', "Live non-custodial settlement tracker for {$swap->from_amount} {$swap->from_currency} ({$swap->from_network}) to {$swap->to_currency} ({$swap->to_network}). Track on-chain deposit, sweep, and payout confirmations.")
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-5xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-10 flex-1 flex flex-col justify-center w-full">
    
    <!-- Top Breadcrumb / Navigation -->
    <div class="flex items-center justify-between mb-4 sm:mb-6">
        <a href="{{ route('swap.index') }}" class="inline-flex items-center gap-1.5 sm:gap-2 text-xs font-mono font-medium text-slate-400 hover:text-[#00E599] transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Back to Exchange</span>
        </a>

        <div class="flex items-center gap-2 sm:gap-3">
            <span class="text-xs font-mono text-slate-500 hidden sm:inline">Order ID:</span>
            <span class="px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-xl bg-white/[0.05] border border-white/[0.08] text-[11px] sm:text-xs font-mono font-bold text-white tracking-wider flex items-center gap-1.5 sm:gap-2">
                {{ substr($swap->uuid, 0, 8) }}...{{ substr($swap->uuid, -4) }}
                <button onclick="copyToClipboard('{{ $swap->uuid }}', 'Order ID copied!')" class="text-slate-400 hover:text-[#00E599] transition-colors" title="Copy Order ID">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                </button>
            </span>
        </div>
    </div>

    <!-- MAIN TRACKING CARD -->
    <div class="glass-card rounded-2xl sm:rounded-3xl p-4 sm:p-8 shadow-2xl relative overflow-hidden mb-6 w-full">
        
        <!-- Header & Live Status Badge -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 pb-4 sm:pb-6 border-b border-white/[0.08]">
            <div>
                <h1 class="font-heading font-black text-xl sm:text-3xl text-white tracking-tight flex items-center gap-2 sm:gap-3">
                    <span>Swap Order</span>
                    <span class="text-[#00E599] text-sm sm:text-lg font-mono font-normal">#{{ substr($swap->uuid, 0, 8) }}</span>
                </h1>
                <div class="text-[11px] sm:text-xs font-mono text-slate-400 mt-0.5 sm:mt-1">
                    Created {{ $swap->created_at->diffForHumans() }} • Non-Custodial
                </div>
            </div>

            <!-- Dynamic Status Badge -->
            <div id="status-badge-container">
                {!! $swap->status_badge_html !!}
            </div>
        </div>

        <!-- 5-STEP INTERACTIVE PROGRESS STEPPER -->
        <div class="py-5 sm:py-8 overflow-x-auto">
            <div class="grid grid-cols-5 gap-1.5 sm:gap-2 min-w-[320px] relative">
                
                <!-- Step 1: Awaiting Deposit -->
                <div class="flex flex-col items-center text-center step-item" id="step-node-1">
                    <div class="step-circle w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center font-mono font-bold text-xs transition-all duration-500 mb-1.5 sm:mb-2 {{ $swap->step_index >= 1 ? 'bg-[#00E599] text-black shadow-[0_0_15px_-3px_rgba(0,229,153,0.4)] ring-2 sm:ring-4 ring-[#00E599]/20 font-black' : 'bg-white/[0.05] text-slate-500' }}">
                        @if($swap->step_index > 1)
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                        @else
                            1
                        @endif
                    </div>
                    <span class="text-[10px] sm:text-[11px] font-bold text-white">Deposit</span>
                    <span class="text-[9px] text-slate-400 hidden sm:block">Awaiting funds</span>
                </div>

                <!-- Step 2: Confirming -->
                <div class="flex flex-col items-center text-center step-item" id="step-node-2">
                    <div class="step-circle w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center font-mono font-bold text-xs transition-all duration-500 mb-1.5 sm:mb-2 {{ $swap->step_index >= 2 ? 'bg-[#00E599] text-black shadow-[0_0_15px_-3px_rgba(0,229,153,0.4)] ring-2 sm:ring-4 ring-[#00E599]/20 font-black' : 'bg-white/[0.05] text-slate-500' }}">
                        @if($swap->step_index > 2)
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                        @else
                            2
                        @endif
                    </div>
                    <span class="text-[10px] sm:text-[11px] font-bold {{ $swap->step_index >= 2 ? 'text-white' : 'text-slate-500' }}">Confirming</span>
                    <span class="text-[9px] text-slate-400 hidden sm:block">On-chain block</span>
                </div>

                <!-- Step 3: Sweeping -->
                <div class="flex flex-col items-center text-center step-item" id="step-node-3">
                    <div class="step-circle w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center font-mono font-bold text-xs transition-all duration-500 mb-1.5 sm:mb-2 {{ $swap->step_index >= 3 ? 'bg-[#00E599] text-black shadow-[0_0_15px_-3px_rgba(0,229,153,0.4)] ring-2 sm:ring-4 ring-[#00E599]/20 font-black' : 'bg-white/[0.05] text-slate-500' }}">
                        @if($swap->step_index > 3)
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                        @else
                            3
                        @endif
                    </div>
                    <span class="text-[10px] sm:text-[11px] font-bold {{ $swap->step_index >= 3 ? 'text-white' : 'text-slate-500' }}">Sweeping</span>
                    <span class="text-[9px] text-slate-400 hidden sm:block">Master vault</span>
                </div>

                <!-- Step 4: Payout -->
                <div class="flex flex-col items-center text-center step-item" id="step-node-4">
                    <div class="step-circle w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center font-mono font-bold text-xs transition-all duration-500 mb-1.5 sm:mb-2 {{ $swap->step_index >= 4 ? 'bg-[#00E599] text-black shadow-[0_0_15px_-3px_rgba(0,229,153,0.4)] ring-2 sm:ring-4 ring-[#00E599]/20 font-black' : 'bg-white/[0.05] text-slate-500' }}">
                        @if($swap->step_index > 4)
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                        @else
                            4
                        @endif
                    </div>
                    <span class="text-[10px] sm:text-[11px] font-bold {{ $swap->step_index >= 4 ? 'text-white' : 'text-slate-500' }}">Payout</span>
                    <span class="text-[9px] text-slate-400 hidden sm:block">Sending tokens</span>
                </div>

                <!-- Step 5: Completed -->
                <div class="flex flex-col items-center text-center step-item" id="step-node-5">
                    <div class="step-circle w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center font-mono font-bold text-xs transition-all duration-500 mb-1.5 sm:mb-2 {{ $swap->step_index >= 5 ? 'bg-[#00E599] text-black shadow-[0_0_15px_-3px_rgba(0,229,153,0.4)] ring-2 sm:ring-4 ring-[#00E599]/20 font-black' : 'bg-white/[0.05] text-slate-500' }}">
                        @if($swap->step_index >= 5)
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                        @else
                            5
                        @endif
                    </div>
                    <span class="text-[10px] sm:text-[11px] font-bold {{ $swap->step_index >= 5 ? 'text-[#00E599]' : 'text-slate-500' }}">Completed</span>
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
                            <span class="text-xs font-mono font-bold uppercase tracking-wider text-[#00E599]">Order Completed</span>
                            <div class="flex items-center gap-1.5 text-xs font-mono text-[#00E599] bg-[#00E599]/10 px-2.5 py-1 rounded-lg border border-[#00E599]/20">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Fulfilled</span>
                            </div>
                        </div>

                        <!-- Completion Summary Card -->
                        <div class="p-4 rounded-xl bg-[#00E599]/[0.05] border border-[#00E599]/20 mb-4 space-y-3 font-mono text-xs">
                            <div>
                                <div class="text-[11px] text-slate-400">Actual Deposit Received:</div>
                                <div class="text-xl font-bold text-white mt-0.5">
                                    {{ $swap->detected_amount ? number_format((float)$swap->detected_amount, 8, '.', '') : $swap->from_amount }} <span class="text-[#00E599]">{{ $swap->from_currency }}</span>
                                </div>
                            </div>

                            <div class="pt-2 border-t border-white/[0.06]">
                                <div class="text-[11px] text-slate-400">Final Payout Delivered:</div>
                                <div class="text-2xl font-black text-[#00E599] mt-0.5">
                                    {{ $swap->actual_to_amount ?? $swap->estimated_to_amount }} <span class="text-white">{{ $swap->to_currency }}</span>
                                </div>
                            </div>

                            @if($swap->detected_amount && abs((float)$swap->detected_amount - (float)$swap->from_amount) > 0.00000001)
                                <div class="p-2.5 rounded-lg bg-[#38BDF8]/10 border border-[#38BDF8]/20 text-[#38BDF8] text-[11px] leading-relaxed">
                                    ℹ️ <strong>Dynamic Fair Rate Applied:</strong> Received deposit differed from original quote and was automatically recalculated at live market rates.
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
                                <span>Destination Chain:</span>
                                <span class="text-slate-300 uppercase font-bold">{{ $swap->to_network }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4">
                        <a href="{{ route('swap.index') }}" class="w-full py-3.5 px-4 rounded-xl bg-[#00E599] hover:bg-[#00C27F] text-black font-mono font-bold text-xs flex items-center justify-center gap-2 shadow-[0_0_20px_-3px_rgba(0,229,153,0.35)] transition-all">
                            <span>Start Another Swap</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                @else
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-mono font-bold uppercase tracking-wider text-slate-400">Deposit Instructions</span>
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
                                <span>{{ $swap->from_amount }} <span class="text-[#00E599]">{{ $swap->from_currency }}</span></span>
                                <button onclick="copyToClipboard('{{ $swap->from_amount }}', 'Amount copied!')" class="text-slate-400 hover:text-white text-xs font-mono px-2 py-1 rounded bg-white/[0.05] transition-colors">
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
                                <div class="w-full p-2.5 rounded-xl bg-black/50 border border-white/[0.08] flex items-center justify-between gap-2">
                                    <span class="text-xs font-mono text-slate-200 break-all leading-tight select-all">
                                        {{ $swap->deposit_address }}
                                    </span>
                                    <button onclick="copyToClipboard('{{ $swap->deposit_address }}', 'Deposit address copied!')" class="p-2 rounded-lg bg-[#00E599]/15 hover:bg-[#00E599]/25 text-[#00E599] flex-shrink-0 transition-colors" title="Copy Address">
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
                            class="w-full py-3 px-4 rounded-xl bg-white/[0.06] hover:bg-white/[0.12] border border-white/[0.1] text-xs font-mono font-bold text-slate-300 hover:text-white flex items-center justify-center gap-2 transition-all"
                        >
                            <svg id="refresh-spinner" class="w-4 h-4 text-[#00E599]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                        <span class="font-black text-[#00E599] text-sm" id="spec-actual-to-amount">
                            {{ $swap->actual_to_amount ?? $swap->estimated_to_amount }} {{ $swap->to_currency }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Guaranteed Rate:</span>
                        <span class="text-slate-300">1 {{ $swap->from_currency }} ≈ {{ $swap->exchange_rate }} {{ $swap->to_currency }}</span>
                    </div>

                    <div class="pt-2 border-t border-white/[0.06]">
                        <span class="text-slate-400 block mb-1">Destination Wallet Address:</span>
                        <div class="p-2.5 rounded-lg bg-black/50 text-slate-300 text-[11px] break-all border border-white/[0.04] flex items-center justify-between">
                            <span>{{ $swap->payout_address }}</span>
                            @if($swap->payout_address)
                                <a href="{{ \App\Models\CryptoSwap::getExplorerAddressUrl($swap->to_network, $swap->payout_address) }}" target="_blank" class="text-[#38BDF8] hover:underline text-[10px] ml-2 flex-shrink-0">
                                    VIEW ↗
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
                        <div class="p-2.5 rounded-lg bg-black/50 text-[11px] border border-white/[0.04]">
                            @if($swap->deposit_tx_hash)
                                <a href="{{ $swap->deposit_tx_explorer_url }}" target="_blank" class="text-[#00E599] hover:underline break-all">
                                    {{ $swap->deposit_tx_hash }} ↗
                                </a>
                            @else
                                <span class="text-slate-500 italic" id="receipt-deposit-tx">Awaiting transaction broadcast...</span>
                            @endif
                        </div>
                    </div>

                    <!-- Sweep Hash -->
                    <div>
                        <span class="text-slate-400 block mb-1">Vault Sweep Tx Hash:</span>
                        <div class="p-2.5 rounded-lg bg-black/50 text-[11px] border border-white/[0.04]">
                            @if($swap->sweep_tx_hash)
                                <a href="{{ $swap->sweep_tx_explorer_url }}" target="_blank" class="text-[#38BDF8] hover:underline break-all">
                                    {{ $swap->sweep_tx_hash }} ↗
                                </a>
                            @else
                                <span class="text-slate-500 italic" id="receipt-sweep-tx">Awaiting sweep consolidation...</span>
                            @endif
                        </div>
                    </div>

                    <!-- Payout Hash -->
                    <div>
                        <span class="text-slate-400 block mb-1">Payout Tx Hash:</span>
                        <div class="p-2.5 rounded-lg bg-black/50 text-[11px] border border-white/[0.04]">
                            @if($swap->payout_tx_hash)
                                <a href="{{ $swap->payout_tx_explorer_url }}" target="_blank" class="text-[#00E599] font-bold hover:underline break-all">
                                    {{ $swap->payout_tx_hash }} ↗
                                </a>
                            @else
                                <span class="text-slate-500 italic" id="receipt-payout-tx">Awaiting destination payout dispatch...</span>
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
    let pollInterval = null;
    let countdownInterval = null;

    function updateCountdown() {
        const timerEl = document.getElementById('countdown-timer');
        if (!timerEl) return;

        const now = new Date().getTime();
        const distance = expiresAt - now;

        if (distance < 0) {
            timerEl.innerText = '00:00 (Expired)';
            clearInterval(countdownInterval);
            return;
        }

        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        timerEl.innerText = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    }

    async function pollSwapStatus() {
        try {
            const response = await fetch(`/api/swaps/${swapUuid}/status`);
            const res = await response.json();

            if (res.status === 'success') {
                updateUIState(res);

                // Stop polling if completed or failed
                if (['completed', 'failed', 'expired', 'refunded'].includes(res.swap_status)) {
                    clearInterval(pollInterval);
                    if (res.swap_status === 'completed') {
                        setTimeout(() => window.location.reload(), 1500);
                    }
                }
            }
        } catch (e) {
            console.error('Status poll error:', e);
        }
    }

    function updateUIState(data) {
        const badgeContainer = document.getElementById('status-badge-container');
        if (badgeContainer && data.status_badge_html) {
            badgeContainer.innerHTML = data.status_badge_html;
        }

        // Update step circles
        const stepIndex = data.step_index;
        for (let i = 1; i <= 5; i++) {
            const node = document.getElementById(`step-node-${i}`);
            if (!node) continue;
            const circle = node.querySelector('.step-circle');
            
            if (i <= stepIndex) {
                circle.className = 'step-circle w-10 h-10 rounded-full flex items-center justify-center font-mono font-black text-xs bg-[#00E599] text-black shadow-[0_0_15px_-3px_rgba(0,229,153,0.4)] ring-4 ring-[#00E599]/20 transition-all duration-500 mb-2';
                circle.innerHTML = i < stepIndex || stepIndex === 5 ? `<svg class="w-5 h-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>` : i;
            }
        }

        // Update Hashes
        if (data.deposit_tx_hash) {
            const depEl = document.getElementById('receipt-deposit-tx');
            if (depEl && depEl.tagName === 'SPAN') {
                depEl.outerHTML = `<a href="${data.deposit_tx_explorer_url}" target="_blank" class="text-[#00E599] hover:underline break-all">${data.deposit_tx_hash} ↗</a>`;
            }
        }
        if (data.sweep_tx_hash) {
            const sweepEl = document.getElementById('receipt-sweep-tx');
            if (sweepEl && sweepEl.tagName === 'SPAN') {
                sweepEl.outerHTML = `<a href="${data.sweep_tx_explorer_url}" target="_blank" class="text-[#38BDF8] hover:underline break-all">${data.sweep_tx_hash} ↗</a>`;
            }
        }
        if (data.payout_tx_hash) {
            const payEl = document.getElementById('receipt-payout-tx');
            if (payEl && payEl.tagName === 'SPAN') {
                payEl.outerHTML = `<a href="${data.payout_tx_explorer_url}" target="_blank" class="text-[#00E599] font-bold hover:underline break-all">${data.payout_tx_hash} ↗</a>`;
            }
        }

        // Update amounts
        if (data.detected_amount > 0) {
            const detEl = document.getElementById('spec-detected-amount');
            if (detEl) detEl.innerText = `${data.detected_amount} ${data.from_currency}`;
        }
        if (data.to_amount > 0) {
            const actualEl = document.getElementById('spec-actual-to-amount');
            if (actualEl) actualEl.innerText = `${data.to_amount} ${data.to_currency}`;
        }
    }

    async function triggerLiveCheck() {
        const spinner = document.getElementById('refresh-spinner');
        const btn = document.getElementById('check-balance-btn');
        if (spinner) spinner.classList.add('animate-spin');
        if (btn) btn.disabled = true;

        try {
            const response = await fetch(`/api/swaps/${swapUuid}/check`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            const res = await response.json();
            showToast('Checked on-chain balance!', 'success');
            pollSwapStatus();
        } catch (e) {
            showToast('Error checking on-chain balance', 'error');
        } finally {
            setTimeout(() => {
                if (spinner) spinner.classList.remove('animate-spin');
                if (btn) btn.disabled = false;
            }, 1000);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateCountdown();
        countdownInterval = setInterval(updateCountdown, 1000);

        const isFinal = {{ in_array($swap->status, ['completed', 'failed', 'expired', 'refunded']) ? 'true' : 'false' }};
        if (!isFinal) {
            pollInterval = setInterval(pollSwapStatus, 3500);
        }
    });
</script>
@endpush
@endsection
