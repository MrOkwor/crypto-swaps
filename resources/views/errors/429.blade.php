@extends('layouts.app')

@section('title', '429 — Rate Limit Exceeded | NexSwap')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 flex-1 flex flex-col justify-center items-center text-center w-full">
    
    <!-- Ambient Error Aura Blob -->
    <div class="fixed top-1/3 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[350px] sm:w-[500px] h-[350px] sm:h-[500px] bg-indigo-500/10 blur-[130px] rounded-full pointer-events-none -z-10"></div>

    <!-- Double-Bezel Error Stage Container -->
    <div class="w-full max-w-xl double-bezel-outer p-1.5 sm:p-2.5 rounded-3xl sm:rounded-[2.5rem]">
        <div class="double-bezel-inner rounded-[1.4rem] sm:rounded-[2rem] p-6 sm:p-10 text-center relative overflow-hidden">
            
            <!-- Radial Pulse Badge -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-indigo-500/10 border border-indigo-500/30 text-indigo-400 text-xs font-mono font-bold mb-6 shadow-[0_0_15px_-3px_rgba(99,102,241,0.25)]">
                <span class="w-2 h-2 rounded-full bg-indigo-400 animate-pulse"></span>
                <span>Error 429 • Node Rate Threshold</span>
            </div>

            <!-- Big Glowing Error Code -->
            <div class="font-heading font-black text-7xl sm:text-9xl text-white tracking-tight leading-none mb-4 select-none">
                4<span class="text-indigo-400">2</span>9
            </div>

            <!-- Error Headline -->
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-white tracking-tight mb-3">
                Rate Limit Exceeded
            </h1>

            <p class="text-xs sm:text-sm text-slate-300 max-w-md mx-auto leading-relaxed mb-8">
                You have sent too many requests in a short interval. Our decentralized RPC load balancers temporarily throttle excessive traffic to ensure network stability.
            </p>

            <!-- Action CTAs -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <button 
                    onclick="setTimeout(() => window.location.reload(), 2000)" 
                    class="w-full sm:w-auto px-6 py-3 rounded-2xl bg-[#00E599] hover:bg-[#00C27F] text-black font-heading font-black text-xs sm:text-sm shadow-[0_0_20px_-3px_rgba(0,229,153,0.4)] flex items-center justify-center gap-2 transition-all"
                >
                    <svg class="w-4 h-4 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Wait & Retry (2s)</span>
                </button>

                <a 
                    href="{{ route('swap.index') }}" 
                    class="w-full sm:w-auto px-6 py-3 rounded-2xl bg-white/[0.05] hover:bg-white/[0.1] border border-white/[0.08] text-white font-mono font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition-all"
                >
                    <span>Instant Exchange</span>
                </a>
            </div>

            <!-- Footnote -->
            <div class="mt-8 pt-5 border-t border-white/[0.06] text-[11px] font-mono text-slate-500">
                Automated rate limiting resets every 60 seconds per IP session.
            </div>

        </div>
    </div>

</div>
@endsection
