@extends('layouts.app')

@section('title', 'Public Swaps Explorer & On-Chain Ledger — NexSwap')
@section('meta_description', 'Live multi-chain public ledger. Inspect non-custodial swaps, automated sweeps, and verifiable destination payout transactions in real-time across 17+ block explorers.')
@section('meta_keywords', 'swaps explorer, public crypto ledger, blockchain transaction explorer, on-chain swaps, multi chain transactions, auditable swaps')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-1 flex flex-col">
    
    <!-- Top Header & Actions -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 sm:mb-8">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#00E599]/10 border border-[#00E599]/25 text-[#00E599] text-xs font-mono font-semibold mb-2 shadow-[0_0_15px_-3px_rgba(0,229,153,0.2)]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#00E599] animate-pulse"></span>
                Public Multi-Chain Ledger
            </div>
            <h1 class="font-heading font-black text-2xl sm:text-4xl text-white tracking-tight">
                Swaps <span class="text-[#00E599]">Explorer</span>
            </h1>
            <p class="text-slate-300 text-xs sm:text-sm mt-1">
                Real-time non-custodial swaps, automated sweeps, and verifiable on-chain payouts.
            </p>
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
            <a href="{{ route('swap.index') }}" class="px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-2xl bg-[#00E599] hover:bg-[#00C27F] text-black font-heading font-black text-xs sm:text-sm shadow-[0_0_20px_-3px_rgba(0,229,153,0.4)] flex items-center gap-1.5 sm:gap-2 transition-all">
                <svg class="w-4 h-4 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                <span>New Swap</span>
            </a>
            <button onclick="window.location.reload()" class="p-2 sm:p-2.5 rounded-2xl bg-white/[0.05] hover:bg-white/[0.1] border border-white/[0.08] text-slate-300 hover:text-white transition-all" title="Refresh Swaps">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
            </button>
        </div>
    </div>

    <!-- METRICS SUMMARY CARDS -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <!-- Card 1: Total Swaps -->
        <div class="glass-card rounded-2xl p-5 border border-white/[0.06] relative overflow-hidden">
            <div class="flex items-center justify-between">
                <span class="text-xs font-mono text-slate-400">Total Swaps</span>
                <div class="w-8 h-8 rounded-xl bg-[#00E599]/10 border border-[#00E599]/20 flex items-center justify-center text-[#00E599]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-2xl sm:text-3xl font-black font-heading text-white">{{ number_format($stats['total']) }}</span>
            </div>
            <div class="text-[11px] font-mono text-slate-500 mt-1">All recorded orders</div>
        </div>

        <!-- Card 2: Completed Swaps -->
        <div class="glass-card rounded-2xl p-5 border border-white/[0.06] relative overflow-hidden">
            <div class="flex items-center justify-between">
                <span class="text-xs font-mono text-slate-400">Completed</span>
                <div class="w-8 h-8 rounded-xl bg-[#00E599]/10 border border-[#00E599]/20 flex items-center justify-center text-[#00E599]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-2xl sm:text-3xl font-black font-heading text-[#00E599]">{{ number_format($stats['completed']) }}</span>
            </div>
            <div class="text-[11px] font-mono text-slate-500 mt-1">
                @if($stats['total'] > 0)
                    {{ round(($stats['completed'] / $stats['total']) * 100, 1) }}% success rate
                @else
                    100% success rate
                @endif
            </div>
        </div>

        <!-- Card 3: Active / In Progress -->
        <div class="glass-card rounded-2xl p-5 border border-white/[0.06] relative overflow-hidden">
            <div class="flex items-center justify-between">
                <span class="text-xs font-mono text-slate-400">Active / Pending</span>
                <div class="w-8 h-8 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-2xl sm:text-3xl font-black font-heading text-amber-400">{{ number_format($stats['pending']) }}</span>
            </div>
            <div class="text-[11px] font-mono text-slate-500 mt-1">Awaiting confirmation or payout</div>
        </div>

        <!-- Card 4: Last 24 Hours Activity -->
        <div class="glass-card rounded-2xl p-5 border border-white/[0.06] relative overflow-hidden">
            <div class="flex items-center justify-between">
                <span class="text-xs font-mono text-slate-400">24h Orders</span>
                <div class="w-8 h-8 rounded-xl bg-[#38BDF8]/10 border border-[#38BDF8]/20 flex items-center justify-center text-[#38BDF8]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-2xl sm:text-3xl font-black font-heading text-[#38BDF8]">{{ number_format($stats['active_24h']) }}</span>
            </div>
            <div class="text-[11px] font-mono text-slate-500 mt-1">Recent session creations</div>
        </div>
    </div>

    <!-- FILTER & SEARCH BAR (Enforcing iOS No-Zoom with text-base / text-[16px]) -->
    <div class="glass-card rounded-2xl p-5 mb-6">
        <form method="GET" action="{{ route('swap.list') }}" class="flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
            
            <!-- Search Query (UUID, Address, TxHash) -->
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Search by Order ID, deposit/payout address, or Tx hash..." 
                    class="w-full pl-10 pr-4 py-2.5 bg-black/50 border border-white/[0.08] focus:border-[#00E599]/50 rounded-xl text-base font-mono text-white placeholder-slate-500 focus:outline-none transition-colors"
                >
            </div>

            <!-- Status Filter -->
            <div class="w-full sm:w-auto">
                <select name="status" class="w-full sm:w-auto px-3.5 py-2.5 bg-[#0E1422] border border-white/[0.08] focus:border-[#00E599]/50 rounded-xl text-base font-mono text-slate-200 focus:outline-none transition-colors cursor-pointer">
                    <option value="all" {{ request('status') === 'all' || !request('status') ? 'selected' : '' }}>All Statuses</option>
                    <option value="pending_deposit" {{ request('status') === 'pending_deposit' ? 'selected' : '' }}>Awaiting Deposit</option>
                    <option value="deposit_detected" {{ request('status') === 'deposit_detected' ? 'selected' : '' }}>Deposit Detected</option>
                    <option value="confirming" {{ request('status') === 'confirming' ? 'selected' : '' }}>Confirming</option>
                    <option value="sweeping" {{ request('status') === 'sweeping' ? 'selected' : '' }}>Sweeping</option>
                    <option value="sending_payout" {{ request('status') === 'sending_payout' ? 'selected' : '' }}>Sending Payout</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
            </div>

            <!-- Network Filter -->
            <div class="w-full sm:w-auto">
                <select name="network" class="w-full sm:w-auto px-3.5 py-2.5 bg-[#0E1422] border border-white/[0.08] focus:border-[#00E599]/50 rounded-xl text-base font-mono text-slate-200 focus:outline-none transition-colors cursor-pointer">
                    <option value="all" {{ request('network') === 'all' || !request('network') ? 'selected' : '' }}>All Networks</option>
                    @foreach($availableNetworks as $net)
                        <option value="{{ $net }}" {{ request('network') === $net ? 'selected' : '' }}>{{ ucfirst($net) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Currency Filter -->
            <div class="w-full sm:w-auto">
                <select name="currency" class="w-full sm:w-auto px-3.5 py-2.5 bg-[#0E1422] border border-white/[0.08] focus:border-[#00E599]/50 rounded-xl text-base font-mono text-slate-200 focus:outline-none transition-colors cursor-pointer">
                    <option value="all" {{ request('currency') === 'all' || !request('currency') ? 'selected' : '' }}>All Tokens</option>
                    @foreach($availableCurrencies as $curr)
                        <option value="{{ $curr }}" {{ request('currency') === $curr ? 'selected' : '' }}>{{ $curr }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Per Page Selector -->
            <div class="w-full sm:w-auto">
                <select name="per_page" class="w-full sm:w-auto px-3 py-2.5 bg-[#0E1422] border border-white/[0.08] focus:border-[#00E599]/50 rounded-xl text-base font-mono text-slate-200 focus:outline-none transition-colors cursor-pointer">
                    <option value="10" {{ request('per_page') == '10' ? 'selected' : '' }}>10 / page</option>
                    <option value="15" {{ request('per_page', 15) == '15' ? 'selected' : '' }}>15 / page</option>
                    <option value="25" {{ request('per_page') == '25' ? 'selected' : '' }}>25 / page</option>
                    <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50 / page</option>
                </select>
            </div>

            <!-- Submit Button & Reset -->
            <div class="flex items-center gap-2">
                <button type="submit" class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-[#00E599]/15 hover:bg-[#00E599]/25 border border-[#00E599]/35 text-[#00E599] text-xs font-mono font-bold transition-all flex items-center justify-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span>Filter</span>
                </button>

                @if(request()->hasAny(['search', 'status', 'network', 'currency', 'per_page']))
                    <a href="{{ route('swap.list') }}" class="px-3 py-2.5 rounded-xl bg-white/[0.04] hover:bg-white/[0.08] border border-white/[0.08] text-slate-400 hover:text-white text-xs font-mono transition-colors" title="Reset Filters">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- SWAPS TABLE / CONTAINER -->
    <div class="glass-card rounded-2xl border border-white/[0.06] overflow-hidden shadow-2xl flex-1 flex flex-col justify-between">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-white/[0.06] bg-black/40 text-[11px] font-mono uppercase tracking-wider text-slate-400">
                        <th class="py-4 px-5">Order ID & Date</th>
                        <th class="py-4 px-5">Swap Route</th>
                        <th class="py-4 px-5">Send Amount</th>
                        <th class="py-4 px-5">Receive Amount</th>
                        <th class="py-4 px-5">Status</th>
                        <th class="py-4 px-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.04] text-xs font-mono">
                    @forelse($swaps as $swap)
                        <tr class="hover:bg-white/[0.02] transition-colors group">
                            
                            <!-- 1. Order ID & Creation Time -->
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('swap.show', $swap->uuid) }}" class="font-bold text-white hover:text-[#00E599] transition-colors">
                                        {{ $swap->uuid }}
                                    </a>
                                    <button onclick="copyToClipboard('{{ $swap->uuid }}', 'Order ID copied!')" class="text-slate-500 hover:text-white transition-colors" title="Copy ID">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="text-[11px] text-slate-500 mt-0.5" title="{{ $swap->created_at->toDayDateTimeString() }}">
                                    {{ $swap->created_at->diffForHumans() }}
                                </div>
                            </td>

                            <!-- 2. Swap Pair Route -->
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-2">
                                    <!-- From Token & Network -->
                                    <div class="flex items-center gap-1.5 px-2 py-1 rounded-lg bg-white/[0.04] border border-white/[0.06]">
                                        <span class="font-bold text-white">{{ $swap->from_currency }}</span>
                                        <span class="text-[10px] text-slate-400 uppercase bg-black/40 px-1 py-0.5 rounded">
                                            {{ $swap->from_network }}
                                        </span>
                                    </div>

                                    <!-- Arrow Icon -->
                                    <svg class="w-3.5 h-3.5 text-[#00E599] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>

                                    <!-- To Token & Network -->
                                    <div class="flex items-center gap-1.5 px-2 py-1 rounded-lg bg-white/[0.04] border border-white/[0.06]">
                                        <span class="font-bold text-white">{{ $swap->to_currency }}</span>
                                        <span class="text-[10px] text-slate-400 uppercase bg-black/40 px-1 py-0.5 rounded">
                                            {{ $swap->to_network }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <!-- 3. Send Amount -->
                            <td class="py-4 px-5">
                                <div class="font-bold text-white">
                                    {{ rtrim(rtrim(sprintf('%.8f', $swap->from_amount), '0'), '.') }} {{ $swap->from_currency }}
                                </div>
                                <div class="text-[10px] text-slate-500 truncate max-w-[150px]" title="Deposit: {{ $swap->deposit_address }}">
                                    Dep: {{ substr($swap->deposit_address, 0, 6) }}...{{ substr($swap->deposit_address, -4) }}
                                </div>
                            </td>

                            <!-- 4. Receive Amount -->
                            <td class="py-4 px-5">
                                <div class="font-bold text-[#00E599]">
                                    {{ rtrim(rtrim(sprintf('%.8f', $swap->actual_to_amount ?? $swap->estimated_to_amount), '0'), '.') }} {{ $swap->to_currency }}
                                </div>
                                <div class="text-[10px] text-slate-500 truncate max-w-[150px]" title="Payout: {{ $swap->payout_address }}">
                                    Pay: {{ substr($swap->payout_address, 0, 6) }}...{{ substr($swap->payout_address, -4) }}
                                </div>
                            </td>

                            <!-- 5. Status Badge -->
                            <td class="py-4 px-5">
                                {!! $swap->status_badge_html !!}
                            </td>

                            <!-- 6. Actions -->
                            <td class="py-4 px-5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('swap.show', $swap->uuid) }}" class="px-3 py-1.5 rounded-xl bg-[#00E599]/10 hover:bg-[#00E599]/20 border border-[#00E599]/30 text-[#00E599] text-xs font-semibold transition-all flex items-center gap-1">
                                        <span>Track</span>
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>

                                    @if($swap->payout_tx_hash)
                                        <a href="{{ $swap->payout_tx_explorer_url }}" target="_blank" rel="noopener noreferrer" class="p-1.5 rounded-xl bg-white/[0.04] hover:bg-white/[0.08] text-slate-400 hover:text-white border border-white/[0.06] transition-colors" title="View Payout Transaction on Explorer">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                            </svg>
                                        </a>
                                    @elseif($swap->deposit_tx_hash)
                                        <a href="{{ $swap->deposit_tx_explorer_url }}" target="_blank" rel="noopener noreferrer" class="p-1.5 rounded-xl bg-white/[0.04] hover:bg-white/[0.08] text-slate-400 hover:text-white border border-white/[0.06] transition-colors" title="View Deposit Transaction on Explorer">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-16 text-center">
                                <div class="w-14 h-14 rounded-2xl bg-white/[0.03] border border-white/[0.06] mx-auto flex items-center justify-center text-slate-500 mb-4">
                                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <h3 class="font-heading font-bold text-lg text-white mb-1">No Swaps Found</h3>
                                <p class="text-xs text-slate-400 max-w-sm mx-auto mb-6">
                                    @if(request()->hasAny(['search', 'status', 'network', 'currency']))
                                        No swap orders match your active filter criteria. Try adjusting or clearing filters.
                                    @else
                                        There are no swap orders generated yet. Start your first non-custodial exchange!
                                    @endif
                                </p>
                                @if(request()->hasAny(['search', 'status', 'network', 'currency']))
                                    <a href="{{ route('swap.list') }}" class="px-4 py-2 rounded-xl bg-white/[0.05] hover:bg-white/[0.1] border border-white/[0.1] text-xs font-mono font-medium text-slate-300 transition-colors inline-block">
                                        Clear All Filters
                                    </a>
                                @else
                                    <a href="{{ route('swap.index') }}" class="px-5 py-2.5 rounded-xl bg-[#00E599] hover:bg-[#00C27F] text-black text-xs font-heading font-black shadow-[0_0_20px_-3px_rgba(0,229,153,0.4)] transition-all inline-block">
                                        Create Swap Now
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION BAR -->
        @if($swaps->hasPages())
            <div class="px-6 py-4 border-t border-white/[0.06] bg-black/20">
                {{ $swaps->links('partials.pagination') }}
            </div>
        @endif
    </div>

</div>
@endsection
