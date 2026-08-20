@extends('layouts.app')

@section('title', '500 — Protocol Execution Error | NexSwap')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 flex-1 flex flex-col justify-center items-center text-center w-full">
    
    <!-- Ambient Error Aura Blob -->
    <div class="fixed top-1/3 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[350px] sm:w-[500px] h-[350px] sm:h-[500px] bg-rose-600/10 blur-[140px] rounded-full pointer-events-none -z-10"></div>

    <!-- Double-Bezel Error Stage Container -->
    <div class="w-full max-w-xl double-bezel-outer p-1.5 sm:p-2.5 rounded-3xl sm:rounded-[2.5rem]">
        <div class="double-bezel-inner rounded-[1.4rem] sm:rounded-[2rem] p-6 sm:p-10 text-center relative overflow-hidden">
            
            <!-- Radial Pulse Badge -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs font-mono font-bold mb-6 shadow-[0_0_15px_-3px_rgba(244,63,94,0.25)]">
                <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                <span>Error 500 • Internal RPC Interruption</span>
            </div>

            <!-- Big Glowing Error Code -->
            <div class="font-heading font-black text-7xl sm:text-9xl text-white tracking-tight leading-none mb-4 select-none">
                5<span class="text-rose-400">0</span>0
            </div>

            <!-- Error Headline -->
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-white tracking-tight mb-3">
                Protocol Execution Interrupted
            </h1>

            <p class="text-xs sm:text-sm text-slate-300 max-w-md mx-auto leading-relaxed mb-8">
                An unexpected condition was encountered during RPC node execution. Your funds and ephemeral sessions remain safe on-chain.
            </p>

            <!-- Action CTAs -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <button 
                    onclick="window.location.reload()" 
                    class="w-full sm:w-auto px-6 py-3 rounded-2xl bg-[#00E599] hover:bg-[#00C27F] text-black font-heading font-black text-xs sm:text-sm shadow-[0_0_20px_-3px_rgba(0,229,153,0.4)] flex items-center justify-center gap-2 transition-all"
                >
                    <svg class="w-4 h-4 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span>Retry Execution</span>
                </button>

                <a 
                    href="{{ route('swap.index') }}" 
                    class="w-full sm:w-auto px-6 py-3 rounded-2xl bg-white/[0.05] hover:bg-white/[0.1] border border-white/[0.08] text-white font-mono font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition-all"
                >
                    <span>Return to Exchange</span>
                </a>
            </div>

            <!-- Helpful Explorer Diagnostic Footnote -->
            <div class="mt-8 pt-5 border-t border-white/[0.06] text-[11px] font-mono text-slate-500">
                Automated multi-node failover is engaged. If this persists, verify your network status.
            </div>

        </div>
    </div>

</div>
@endsection
