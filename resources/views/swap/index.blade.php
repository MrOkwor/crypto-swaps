@extends('layouts.app')

@section('title', 'NexSwap — Instant Non-Custodial Multi-Chain Crypto Exchange | $0 KYC')
@section('meta_description', 'Swap crypto instantly across 17+ blockchains including Bitcoin, Ethereum, Solana, TRON, and BSC. $0 KYC, non-custodial direct-to-wallet settlement in ~90s.')
@section('meta_keywords', 'crypto exchange, instant swap, non-custodial crypto, bitcoin to ethereum, solana swap, usdt tron exchange, zero kyc crypto, cross chain bridge')

@section('content')
<div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-14 flex-1 flex flex-col justify-center w-full">
    
    <!-- ================= 1. HERO GRAND STAGE (EDITORIAL SPLIT) ================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center mb-14 sm:mb-24">
        
        <!-- LEFT COLUMN: HIGH-TRUST COPY & STATS -->
        <div class="lg:col-span-6 space-y-4 sm:space-y-6 text-left">
            
            <!-- Live Radar Status Pill -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#0C111F] border border-white/[0.1] text-xs font-mono font-semibold shadow-lg">
                <span class="relative flex h-2 w-2 sm:h-2.5 sm:w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#00E599] opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 sm:h-2.5 sm:w-2.5 bg-[#00E599]"></span>
                </span>
                <span class="text-white text-[11px] sm:text-xs">100% Non-Custodial</span>
                <span class="text-slate-600">•</span>
                <span class="text-[#00E599] text-[11px] sm:text-xs">17 Chains Live</span>
            </div>

            <!-- Main Heading (Solid High-Contrast Typography, NO Gradients) -->
            <h1 class="font-heading font-black text-3xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-[1.1]">
                Limitless Crypto Swaps with <span class="text-[#00E599]">Zero Custodial Risk.</span>
            </h1>

            <!-- Subtitle -->
            <p class="text-slate-300 text-sm sm:text-base lg:text-lg leading-relaxed max-w-xl font-normal">
                Exchange digital assets instantly across Bitcoin, Solana, TRON, Ethereum, Base, and 12+ EVM chains. No accounts, zero KYC friction, and direct-to-wallet on-chain settlement.
            </p>

            <!-- Quick Pair Selector Chips -->
            <div class="pt-1">
                <div class="text-[10px] sm:text-[11px] font-mono uppercase tracking-widest text-slate-400 mb-2 font-semibold flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-[#00E599]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    Popular Instant Routes:
                </div>
                <div class="flex flex-wrap gap-1.5 sm:gap-2">
                    <button type="button" onclick="setPresetPair('USDT', 'tron', 'SOL', 'solana')" class="px-2.5 sm:px-3 py-1.5 rounded-xl bg-white/[0.04] hover:bg-[#00E599]/15 border border-white/[0.08] hover:border-[#00E599]/40 text-[11px] sm:text-xs font-mono font-medium text-slate-300 hover:text-white transition-all">
                        USDT <span class="text-slate-500">(TRON)</span> ➔ SOL
                    </button>
                    <button type="button" onclick="setPresetPair('SOL', 'solana', 'USDC', 'base')" class="px-2.5 sm:px-3 py-1.5 rounded-xl bg-white/[0.04] hover:bg-[#00E599]/15 border border-white/[0.08] hover:border-[#00E599]/40 text-[11px] sm:text-xs font-mono font-medium text-slate-300 hover:text-white transition-all">
                        SOL ➔ USDC <span class="text-slate-500">(Base)</span>
                    </button>
                    <button type="button" onclick="setPresetPair('BTC', 'bitcoin', 'ETH', 'base')" class="px-2.5 sm:px-3 py-1.5 rounded-xl bg-white/[0.04] hover:bg-[#00E599]/15 border border-white/[0.08] hover:border-[#00E599]/40 text-[11px] sm:text-xs font-mono font-medium text-slate-300 hover:text-white transition-all">
                        BTC ➔ ETH
                    </button>
                    <button type="button" onclick="setPresetPair('USDT', 'tron', 'USDC', 'polygon')" class="px-2.5 sm:px-3 py-1.5 rounded-xl bg-white/[0.04] hover:bg-[#00E599]/15 border border-white/[0.08] hover:border-[#00E599]/40 text-[11px] sm:text-xs font-mono font-medium text-slate-300 hover:text-white transition-all">
                        USDT ➔ USDC <span class="text-slate-500">(Polygon)</span>
                    </button>
                </div>
            </div>

            <!-- Stats Bento Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3 pt-3 sm:pt-4 border-t border-white/[0.08]">
                <div class="p-2.5 sm:p-3 rounded-2xl bg-white/[0.02] border border-white/[0.05]">
                    <div class="text-lg sm:text-2xl font-black font-mono text-white">$0</div>
                    <div class="text-[10px] font-mono text-slate-400 mt-0.5">KYC Required</div>
                </div>
                <div class="p-2.5 sm:p-3 rounded-2xl bg-white/[0.02] border border-white/[0.05]">
                    <div class="text-lg sm:text-2xl font-black font-mono text-[#00E599]">17+</div>
                    <div class="text-[10px] font-mono text-slate-400 mt-0.5">Native Chains</div>
                </div>
                <div class="p-2.5 sm:p-3 rounded-2xl bg-white/[0.02] border border-white/[0.05]">
                    <div class="text-lg sm:text-2xl font-black font-mono text-[#38BDF8]">0.5%</div>
                    <div class="text-[10px] font-mono text-slate-400 mt-0.5">Platform Fee</div>
                </div>
                <div class="p-2.5 sm:p-3 rounded-2xl bg-white/[0.02] border border-white/[0.05]">
                    <div class="text-lg sm:text-2xl font-black font-mono text-amber-400">~90s</div>
                    <div class="text-[10px] font-mono text-slate-400 mt-0.5">Avg. Settlement</div>
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN: THE DOUBLE-BEZEL EXCHANGE WIDGET -->
        <div class="lg:col-span-6 w-full">
            <div class="double-bezel-outer rounded-3xl sm:rounded-[2.5rem] p-1.5 sm:p-3 relative w-full">
                
                <!-- Atmospheric Jade Glow behind widget -->
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-[#00E599]/15 blur-3xl rounded-full pointer-events-none"></div>
                <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-[#2563EB]/15 blur-3xl rounded-full pointer-events-none"></div>

                <div class="double-bezel-inner rounded-[1.4rem] sm:rounded-[2rem] p-4 sm:p-7 relative w-full">
                    
                    <!-- Top Widget Header & Rate Mode -->
                    <div class="flex items-center justify-between pb-4 border-b border-white/[0.07] mb-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#00E599] animate-pulse"></span>
                            <span class="font-heading font-black text-base sm:text-lg text-white">Instant Swap</span>
                        </div>
                        <div class="flex items-center gap-1 bg-[#060913] p-1 rounded-xl border border-white/[0.07]">
                            <span class="px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-lg bg-[#00E599]/15 text-[#00E599] text-[9px] sm:text-[10px] font-mono font-bold uppercase tracking-wider">
                                Floating Rate
                            </span>
                            <span class="px-2 py-0.5 text-slate-400 text-[9px] sm:text-[10px] font-mono font-medium hidden sm:inline">
                                Fair Market
                            </span>
                        </div>
                    </div>

                    <form id="swap-form" action="{{ route('swap.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Hidden Form Fields -->
                        <input type="hidden" name="from_currency" id="from_currency" value="USDT">
                        <input type="hidden" name="from_network" id="from_network" value="tron">
                        <input type="hidden" name="to_currency" id="to_currency" value="USDC">
                        <input type="hidden" name="to_network" id="to_network" value="base">

                        <!-- 1. YOU SEND WELL -->
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs font-medium text-slate-400 px-1">
                                <span>You Send</span>
                                <span id="from-usd-label" class="font-mono text-slate-400">≈ $100.00 USD</span>
                            </div>

                            <div class="glass-input-well rounded-2xl p-3 sm:p-4 flex items-center justify-between gap-3">
                                <div class="flex-1 min-w-0">
                                    <input 
                                        type="number" 
                                        step="any" 
                                        name="from_amount" 
                                        id="from_amount" 
                                        value="100" 
                                        class="w-full bg-transparent text-xl sm:text-3xl font-black text-white font-mono placeholder-slate-600 focus:outline-none"
                                        placeholder="0.0"
                                        required
                                    >
                                    <div id="min-max-hint" class="text-[10px] sm:text-[11px] text-slate-400 font-mono mt-0.5 truncate">
                                        Min: 5 USDT • Max: 50,000 USDT
                                    </div>
                                </div>

                                <!-- Source Token Selector Button -->
                                <button 
                                    type="button" 
                                    id="from-token-btn" 
                                    onclick="openTokenModal('from')"
                                    class="flex items-center gap-2 sm:gap-2.5 px-2.5 sm:px-3.5 py-2 sm:py-2.5 rounded-xl bg-white/[0.05] hover:bg-white/[0.12] border border-white/[0.08] hover:border-[#00E599]/40 transition-all flex-shrink-0"
                                >
                                    <img id="from-token-icon" src="https://cryptologos.cc/logos/tether-usdt-logo.svg?v=035" class="w-6 h-6 sm:w-7 sm:h-7 rounded-full shadow flex-shrink-0" alt="USDT">
                                    <div class="text-left">
                                        <div id="from-token-symbol" class="font-black text-white text-sm sm:text-base leading-none">USDT</div>
                                        <div id="from-token-network" class="text-[9px] sm:text-[10px] text-[#00E599] font-mono uppercase tracking-wider mt-0.5 truncate max-w-[70px] sm:max-w-none">TRON</div>
                                    </div>
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-slate-400 ml-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                                class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#131B2E] border border-white/[0.15] hover:border-[#00E599] flex items-center justify-center text-slate-300 hover:text-black hover:bg-[#00E599] shadow-xl hover:rotate-180 transition-all duration-300"
                                title="Switch currencies"
                            >
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                                </svg>
                            </button>
                        </div>

                        <!-- 2. YOU RECEIVE WELL -->
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs font-medium text-slate-400 px-1">
                                <span>You Receive (Estimated)</span>
                                <span id="to-usd-label" class="font-mono text-slate-400">≈ $99.50 USD</span>
                            </div>

                            <div class="glass-input-well rounded-2xl p-3 sm:p-4 flex items-center justify-between gap-3">
                                <div class="flex-1 min-w-0">
                                    <input 
                                        type="text" 
                                        id="to_amount" 
                                        readonly 
                                        class="w-full bg-transparent text-xl sm:text-3xl font-black text-[#00E599] font-mono placeholder-slate-600 focus:outline-none cursor-default"
                                        placeholder="Calculating..."
                                    >
                                    <div id="rate-hint" class="text-[10px] sm:text-[11px] text-slate-400 font-mono mt-0.5 truncate">
                                        1 USDT ≈ 0.995 USDC
                                    </div>
                                </div>

                                <!-- Target Token Selector Button -->
                                <button 
                                    type="button" 
                                    id="to-token-btn" 
                                    onclick="openTokenModal('to')"
                                    class="flex items-center gap-2 sm:gap-2.5 px-2.5 sm:px-3.5 py-2 sm:py-2.5 rounded-xl bg-white/[0.05] hover:bg-white/[0.12] border border-white/[0.08] hover:border-[#38BDF8]/40 transition-all flex-shrink-0"
                                >
                                    <img id="to-token-icon" src="https://cryptologos.cc/logos/usd-coin-usdc-logo.svg?v=035" class="w-6 h-6 sm:w-7 sm:h-7 rounded-full shadow flex-shrink-0" alt="USDC">
                                    <div class="text-left">
                                        <div id="to-token-symbol" class="font-black text-white text-sm sm:text-base leading-none">USDC</div>
                                        <div id="to-token-network" class="text-[9px] sm:text-[10px] text-[#38BDF8] font-mono uppercase tracking-wider mt-0.5 truncate max-w-[70px] sm:max-w-none">BASE</div>
                                    </div>
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-slate-400 ml-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- 3. DESTINATION WALLET ADDRESS (iOS Safari No-Zoom: text-base) -->
                        <div class="space-y-1.5 pt-1">
                            <div class="flex items-center justify-between text-xs font-medium text-slate-400 px-1">
                                <label for="payout_address">Destination Wallet Address</label>
                                <span id="recipient-network-tag" class="text-[9px] sm:text-[10px] font-mono text-[#38BDF8] bg-[#38BDF8]/10 px-2 py-0.5 rounded-md border border-[#38BDF8]/25 font-bold">Base Network</span>
                            </div>

                            <div class="relative">
                                <input 
                                    type="text" 
                                    name="payout_address" 
                                    id="payout_address" 
                                    required
                                    placeholder="Enter your destination address..."
                                    class="w-full glass-input-well rounded-2xl px-3.5 sm:px-4 py-3 sm:py-3.5 text-base font-mono text-white placeholder-slate-600 focus:outline-none pr-16 sm:pr-20"
                                >
                                <div class="absolute right-2.5 sm:right-3 top-1/2 -translate-y-1/2 flex items-center gap-1">
                                    <span id="address-status-icon" class="hidden"></span>
                                    <button 
                                        type="button" 
                                        onclick="pasteAddress()"
                                        class="px-2 py-1 rounded-lg bg-white/[0.08] hover:bg-white/[0.15] text-[11px] font-mono font-bold text-slate-200 hover:text-white transition-all"
                                        title="Paste from clipboard"
                                    >
                                        PASTE
                                    </button>
                                </div>
                            </div>
                            <div id="address-validation-message" class="text-[11px] font-mono px-1 min-h-[14px] text-slate-500"></div>
                        </div>

                        <!-- 4. OPTIONAL REFUND ADDRESS -->
                        <div>
                            <details class="group">
                                <summary class="flex items-center justify-between text-xs font-medium text-slate-400 cursor-pointer list-none hover:text-slate-200 px-1">
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-slate-400 group-open:rotate-90 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                        Optional Refund Address
                                    </span>
                                    <span class="text-[9px] sm:text-[10px] text-slate-500 font-mono">Source address for safety</span>
                                </summary>
                                <div class="mt-2 pt-1">
                                    <input 
                                        type="text" 
                                        name="refund_address" 
                                        id="refund_address" 
                                        placeholder="Your source refund address (optional)..."
                                        class="w-full glass-input-well rounded-xl px-3.5 py-2.5 text-base font-mono text-white placeholder-slate-600 focus:outline-none"
                                    >
                                </div>
                            </details>
                        </div>

                        <!-- 5. TRANSPARENT FEE MATRIX -->
                        <div class="rounded-2xl bg-white/[0.02] border border-white/[0.06] p-3 sm:p-4 space-y-1.5 text-xs font-mono text-slate-400">
                            <div class="flex items-center justify-between">
                                <span>Platform Service Fee</span>
                                <span class="text-white font-semibold">0.5% (Transparent)</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Est. Network Fee</span>
                                <span id="est-network-fee" class="text-white font-semibold">≈ 0.0001 ETH</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Execution Protocol</span>
                                <span class="text-[#00E599] font-semibold flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#00E599]"></span>
                                    Non-Custodial Auto-Sweep
                                </span>
                            </div>
                        </div>

                        <!-- 6. PRIMARY CTA BUTTON -->
                        <button 
                            type="submit" 
                            id="submit-swap-btn"
                            class="group w-full py-3.5 sm:py-4 px-5 sm:px-6 rounded-full bg-[#00E599] hover:bg-[#00C27F] text-black font-heading font-black text-base sm:text-lg tracking-wide shadow-[0_0_25px_-5px_rgba(0,229,153,0.5)] transition-all duration-300 transform active:scale-[0.98] flex items-center justify-between"
                        >
                            <span id="btn-text" class="text-left font-black">Initiate Instant Swap</span>
                            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-black/15 flex items-center justify-center group-hover:translate-x-1 transition-transform flex-shrink-0">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </div>
                        </button>
                    </form>

                </div>
            </div>
        </div>

    </div>

    <!-- ================= 2. LIVE MULTI-CHAIN SWAPS TICKER (MARQUEE) ================= -->
    <div class="mb-16 sm:mb-24 overflow-hidden py-3 sm:py-4 border-y border-white/[0.06] bg-black/30 backdrop-blur-md w-full">
        <div class="flex items-center gap-4 sm:gap-6 animate-marquee whitespace-nowrap font-mono text-[11px] sm:text-xs text-slate-300">
            <span class="flex items-center gap-2 text-[#00E599] font-bold"><span class="w-2 h-2 rounded-full bg-[#00E599] animate-pulse"></span> LIVE SETTLEMENTS:</span>
            <span class="px-3 py-1 rounded-full bg-white/[0.04] border border-white/[0.06]">1.25 BTC ➔ 38.4 ETH (Base) • <strong class="text-[#00E599]">Completed</strong></span>
            <span class="px-3 py-1 rounded-full bg-white/[0.04] border border-white/[0.06]">5,400 USDT (TRON) ➔ 32.1 SOL • <strong class="text-[#00E599]">Completed</strong></span>
            <span class="px-3 py-1 rounded-full bg-white/[0.04] border border-white/[0.06]">0.85 ETH ➔ 2,850 USDC (Polygon) • <strong class="text-[#00E599]">Completed</strong></span>
            <span class="px-3 py-1 rounded-full bg-white/[0.04] border border-white/[0.06]">45.2 SOL ➔ 8,920 USDT (Arbitrum) • <strong class="text-[#00E599]">Completed</strong></span>
            <span class="px-3 py-1 rounded-full bg-white/[0.04] border border-white/[0.06]">12,500 USDC ➔ 0.14 BTC • <strong class="text-[#00E599]">Completed</strong></span>
            <!-- Duplicates for continuous loop -->
            <span class="px-3 py-1 rounded-full bg-white/[0.04] border border-white/[0.06]">1.25 BTC ➔ 38.4 ETH (Base) • <strong class="text-[#00E599]">Completed</strong></span>
            <span class="px-3 py-1 rounded-full bg-white/[0.04] border border-white/[0.06]">5,400 USDT (TRON) ➔ 32.1 SOL • <strong class="text-[#00E599]">Completed</strong></span>
        </div>
    </div>

    <!-- ================= 3. PILLARS OF NON-CUSTODIAL TRUST ================= -->
    <div class="mb-16 sm:mb-24">
        <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-14">
            <div class="text-xs font-mono text-[#00E599] uppercase tracking-widest mb-2 font-bold">Cryptographic Sovereignty</div>
            <h2 class="font-heading font-black text-2xl sm:text-4xl text-white tracking-tight">
                Engineered for Complete Financial Privacy & Safety
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-8">
            <!-- Card 1 -->
            <div class="double-bezel-outer rounded-3xl sm:rounded-[2rem] p-1.5 sm:p-2 hover:border-[#00E599]/40 transition-all">
                <div class="double-bezel-inner rounded-[calc(1.5rem-0.25rem)] sm:rounded-[calc(2rem-0.5rem)] p-5 sm:p-7 h-full flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-[#00E599]/10 border border-[#00E599]/20 text-[#00E599] flex items-center justify-center mb-4 sm:mb-5">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <h3 class="font-heading font-bold text-white text-lg sm:text-xl">Zero-Custody Architecture</h3>
                        <p class="text-xs sm:text-sm text-slate-300 mt-2 leading-relaxed">
                            Each order generates a single-use, dedicated ephemeral sub-wallet with AES-256 encrypted keys. Your funds never sit in pooled custodial accounts.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-white/[0.06] mt-5 flex items-center gap-2 text-xs font-mono text-[#00E599]">
                        <span>● Ephemeral Keys Disposed</span>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="double-bezel-outer rounded-3xl sm:rounded-[2rem] p-1.5 sm:p-2 hover:border-[#38BDF8]/40 transition-all">
                <div class="double-bezel-inner rounded-[calc(1.5rem-0.25rem)] sm:rounded-[calc(2rem-0.5rem)] p-5 sm:p-7 h-full flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-[#38BDF8]/10 border border-[#38BDF8]/20 text-[#38BDF8] flex items-center justify-center mb-4 sm:mb-5">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h3 class="font-heading font-bold text-white text-lg sm:text-xl">Automated Gas Sponsorship</h3>
                        <p class="text-xs sm:text-sm text-slate-300 mt-2 leading-relaxed">
                            Swapping ERC20, SPL, or TRC20 tokens without native gas? Our automated gas dispenser fuels sub-wallets instantly to complete the sweep.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-white/[0.06] mt-5 flex items-center gap-2 text-xs font-mono text-[#38BDF8]">
                        <span>● Zero Gas Hassle</span>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="double-bezel-outer rounded-3xl sm:rounded-[2rem] p-1.5 sm:p-2 hover:border-[#6366F1]/40 transition-all">
                <div class="double-bezel-inner rounded-[calc(1.5rem-0.25rem)] sm:rounded-[calc(2rem-0.5rem)] p-5 sm:p-7 h-full flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-[#6366F1]/10 border border-[#6366F1]/20 text-[#6366F1] flex items-center justify-center mb-4 sm:mb-5">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="font-heading font-bold text-white text-lg sm:text-xl">On-Chain Verification</h3>
                        <p class="text-xs sm:text-sm text-slate-300 mt-2 leading-relaxed">
                            Every transaction is publicly auditable on native block explorers. View your deposit confirmation, vault sweep, and payout hashes in real time.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-white/[0.06] mt-5 flex items-center gap-2 text-xs font-mono text-[#6366F1]">
                        <span>● Public Ledger Receipts</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= 4. COMPARISON MATRIX: NEXSWAP VS CEX & BRIDGES ================= -->
    <div class="mb-16 sm:mb-24">
        <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-12">
            <div class="text-xs font-mono text-[#00E599] uppercase tracking-widest mb-2 font-bold">Why Trade With NexSwap</div>
            <h2 class="font-heading font-black text-2xl sm:text-4xl text-white tracking-tight">
                NexSwap vs Centralized Exchanges & Legacy Bridges
            </h2>
        </div>

        <div class="glass-card rounded-2xl sm:rounded-3xl overflow-hidden border border-white/[0.08]">
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse font-mono text-xs min-w-[550px]">
                    <thead>
                        <tr class="border-b border-white/[0.08] bg-black/40 text-slate-400 uppercase tracking-wider text-[10px] sm:text-[11px]">
                            <th class="p-4 sm:p-5 font-bold">Feature</th>
                            <th class="p-4 sm:p-5 font-bold text-[#00E599] bg-[#00E599]/10">NexSwap Non-Custodial</th>
                            <th class="p-4 sm:p-5 font-bold text-slate-400">Centralized (CEX)</th>
                            <th class="p-4 sm:p-5 font-bold text-slate-400">Legacy Bridges</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/[0.05]">
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="p-4 sm:p-5 font-bold text-white">KYC Verification</td>
                            <td class="p-4 sm:p-5 text-[#00E599] font-bold bg-[#00E599]/5">
                                ✓ None. $0 KYC Limit.
                            </td>
                            <td class="p-4 sm:p-5 text-rose-400">❌ Mandatory ID & Selfie</td>
                            <td class="p-4 sm:p-5 text-slate-300">⚠️ Often restricted</td>
                        </tr>
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="p-4 sm:p-5 font-bold text-white">Custody of Funds</td>
                            <td class="p-4 sm:p-5 text-[#00E599] font-bold bg-[#00E599]/5">
                                ✓ Non-Custodial Direct
                            </td>
                            <td class="p-4 sm:p-5 text-rose-400">❌ Full Custody (Risk)</td>
                            <td class="p-4 sm:p-5 text-amber-400">⚠️ Smart contract lock</td>
                        </tr>
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="p-4 sm:p-5 font-bold text-white">Account Registration</td>
                            <td class="p-4 sm:p-5 text-[#00E599] font-bold bg-[#00E599]/5">
                                ✓ No Email / Password
                            </td>
                            <td class="p-4 sm:p-5 text-rose-400">❌ Mandatory Sign Up</td>
                            <td class="p-4 sm:p-5 text-slate-300">Signature required</td>
                        </tr>
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="p-4 sm:p-5 font-bold text-white">Gas Fee Requirement</td>
                            <td class="p-4 sm:p-5 text-[#00E599] font-bold bg-[#00E599]/5">
                                ✓ Automated Gas Wallet
                            </td>
                            <td class="p-4 sm:p-5 text-slate-300">Internal balance</td>
                            <td class="p-4 sm:p-5 text-rose-400">❌ Must own native gas</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ================= 5. 4-STEP PROTOCOL FLOW ================= -->
    <div class="mb-16 sm:mb-24">
        <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-14">
            <div class="text-xs font-mono text-[#00E599] uppercase tracking-widest mb-2 font-bold">Execution Workflow</div>
            <h2 class="font-heading font-black text-2xl sm:text-4xl text-white tracking-tight">
                How Non-Custodial Swapping Works
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <div class="double-bezel-outer rounded-2xl sm:rounded-3xl p-1.5">
                <div class="double-bezel-inner rounded-[calc(1rem-0.25rem)] sm:rounded-[calc(1.5rem-0.375rem)] p-5 sm:p-6 h-full">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#00E599]/15 border border-[#00E599]/30 text-[#00E599] font-mono font-bold text-xs sm:text-sm flex items-center justify-center mb-3 sm:mb-4">
                        1
                    </div>
                    <h4 class="font-heading font-bold text-white text-base">Select Route & Quote</h4>
                    <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                        Pick your source and target assets across 17+ blockchains and enter your destination address.
                    </p>
                </div>
            </div>

            <div class="double-bezel-outer rounded-2xl sm:rounded-3xl p-1.5">
                <div class="double-bezel-inner rounded-[calc(1rem-0.25rem)] sm:rounded-[calc(1.5rem-0.375rem)] p-5 sm:p-6 h-full">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#00E599]/15 border border-[#00E599]/30 text-[#00E599] font-mono font-bold text-xs sm:text-sm flex items-center justify-center mb-3 sm:mb-4">
                        2
                    </div>
                    <h4 class="font-heading font-bold text-white text-base">Send Deposit</h4>
                    <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                        Transfer crypto to the dedicated single-use ephemeral address or scan the high-res QR code.
                    </p>
                </div>
            </div>

            <div class="double-bezel-outer rounded-2xl sm:rounded-3xl p-1.5">
                <div class="double-bezel-inner rounded-[calc(1rem-0.25rem)] sm:rounded-[calc(1.5rem-0.375rem)] p-5 sm:p-6 h-full">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#00E599]/15 border border-[#00E599]/30 text-[#00E599] font-mono font-bold text-xs sm:text-sm flex items-center justify-center mb-3 sm:mb-4">
                        3
                    </div>
                    <h4 class="font-heading font-bold text-white text-base">Automated Sweep</h4>
                    <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                        Our multi-RPC engine confirms your deposit, sponsors gas if required, and routes through vaults.
                    </p>
                </div>
            </div>

            <div class="double-bezel-outer rounded-2xl sm:rounded-3xl p-1.5">
                <div class="double-bezel-inner rounded-[calc(1rem-0.25rem)] sm:rounded-[calc(1.5rem-0.375rem)] p-5 sm:p-6 h-full">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#00E599]/15 border border-[#00E599]/30 text-[#00E599] font-mono font-bold text-xs sm:text-sm flex items-center justify-center mb-3 sm:mb-4">
                        4
                    </div>
                    <h4 class="font-heading font-bold text-white text-base">Direct Payout</h4>
                    <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                        Your converted assets are broadcasted straight to your destination wallet with public TX receipts.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= 6. FREQUENTLY ASKED QUESTIONS ================= -->
    <div class="max-w-3xl mx-auto w-full mb-16 sm:mb-20">
        <div class="text-center mb-8 sm:mb-10">
            <div class="text-xs font-mono text-[#00E599] uppercase tracking-widest mb-2 font-bold">Frequently Asked Questions</div>
            <h2 class="font-heading font-black text-2xl sm:text-3xl text-white tracking-tight">
                Clear Answers, Zero Obfuscation
            </h2>
        </div>

        <div class="space-y-3 sm:space-y-4">
            <details class="glass-card rounded-2xl p-4 sm:p-5 group border border-white/[0.08]">
                <summary class="flex items-center justify-between font-heading font-bold text-white text-sm sm:text-base cursor-pointer list-none">
                    <span>Do I need to create an account or verify KYC?</span>
                    <span class="text-[#00E599] group-open:rotate-45 transition-transform text-xl">+</span>
                </summary>
                <p class="text-xs text-slate-400 mt-3 font-mono leading-relaxed">
                    No. NexSwap is completely non-custodial and anonymous. You do not need to register, verify an email, or submit identity documents.
                </p>
            </details>

            <details class="glass-card rounded-2xl p-4 sm:p-5 group border border-white/[0.08]">
                <summary class="flex items-center justify-between font-heading font-bold text-white text-sm sm:text-base cursor-pointer list-none">
                    <span>What happens if I send more or less than estimated?</span>
                    <span class="text-[#00E599] group-open:rotate-45 transition-transform text-xl">+</span>
                </summary>
                <p class="text-xs text-slate-400 mt-3 font-mono leading-relaxed">
                    Our dynamic re-quoting engine detects the exact amount received on-chain and automatically recalculates your fair market payout without failing your order.
                </p>
            </details>

            <details class="glass-card rounded-2xl p-4 sm:p-5 group border border-white/[0.08]">
                <summary class="flex items-center justify-between font-heading font-bold text-white text-sm sm:text-base cursor-pointer list-none">
                    <span>How long does a cross-chain swap take?</span>
                    <span class="text-[#00E599] group-open:rotate-45 transition-transform text-xl">+</span>
                </summary>
                <p class="text-xs text-slate-400 mt-3 font-mono leading-relaxed">
                    Most swaps settle within 60 to 180 seconds, depending on the block confirmation times of the source and destination blockchains.
                </p>
            </details>
        </div>
    </div>

</div>

<!-- ================= TOKEN SELECTOR MODAL ================= -->
<div id="token-modal" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/85 backdrop-blur-2xl hidden opacity-0 transition-opacity duration-300">
    <div class="glass-card w-full max-w-md rounded-3xl p-5 sm:p-6 shadow-2xl border border-white/[0.1] relative transform scale-95 transition-transform duration-300 bg-[#0C111F]" id="token-modal-content">
        
        <!-- Header -->
        <div class="flex items-center justify-between pb-3 sm:pb-4 border-b border-white/[0.08]">
            <h3 class="font-heading font-black text-base sm:text-lg text-white" id="token-modal-title">Select Asset</h3>
            <button type="button" onclick="closeTokenModal()" class="text-slate-400 hover:text-white p-1.5 rounded-xl hover:bg-white/[0.06] transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Search Input (Enforcing text-base for iOS Safari No-Zoom) -->
        <div class="mt-3 sm:mt-4 mb-3">
            <input 
                type="text" 
                id="token-search" 
                oninput="filterTokens()" 
                placeholder="Search token name, symbol, or chain..." 
                class="w-full glass-input-well rounded-xl px-3.5 sm:px-4 py-2.5 sm:py-3 text-base text-white placeholder-slate-500 focus:outline-none font-mono"
            >
        </div>

        <!-- Token List Container -->
        <div class="max-h-64 sm:max-h-72 overflow-y-auto space-y-1.5 pr-1 mt-2 font-mono" id="token-list">
            @foreach($supportedTokens as $token)
            <button 
                type="button" 
                onclick="selectToken('{{ $token['symbol'] }}', '{{ $token['network'] }}', '{{ $token['network_name'] }}', '{{ $token['icon'] }}', {{ $token['min_amount'] }}, {{ $token['max_amount'] }})"
                data-symbol="{{ $token['symbol'] }}"
                data-network="{{ $token['network'] }}"
                data-name="{{ $token['name'] }}"
                class="token-item w-full flex items-center justify-between p-2.5 sm:p-3 rounded-2xl bg-white/[0.02] hover:bg-white/[0.08] border border-white/[0.04] hover:border-[#00E599]/30 transition-all text-left group"
            >
                <div class="flex items-center gap-2.5 sm:gap-3">
                    <img src="{{ $token['icon'] }}" class="w-7 h-7 sm:w-8 sm:h-8 rounded-full shadow" alt="{{ $token['symbol'] }}">
                    <div>
                        <div class="font-bold text-white text-xs sm:text-sm group-hover:text-[#00E599] transition-colors flex items-center gap-1.5">
                            <span>{{ $token['symbol'] }}</span>
                            <span class="text-[10px] font-normal text-slate-400">{{ $token['name'] }}</span>
                        </div>
                        <div class="text-[9px] sm:text-[10px] text-slate-400 uppercase tracking-wider mt-0.5">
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
    let modalMode = 'from';
    let quoteTimeout = null;
    let addressValidationTimeout = null;
    let isAddressValid = false;

    function setPresetPair(fromSym, fromNet, toSym, toNet) {
        const fromToken = supportedTokens.find(t => t.symbol === fromSym && t.network === fromNet);
        const toToken = supportedTokens.find(t => t.symbol === toSym && t.network === toNet);
        
        if (fromToken) {
            document.getElementById('from_currency').value = fromToken.symbol;
            document.getElementById('from_network').value = fromToken.network;
            document.getElementById('from-token-symbol').innerText = fromToken.symbol;
            document.getElementById('from-token-network').innerText = fromToken.network_name;
            document.getElementById('from-token-icon').src = fromToken.icon;
            document.getElementById('min-max-hint').innerText = `Min: ${fromToken.min_amount} ${fromToken.symbol} • Max: ${fromToken.max_amount.toLocaleString()} ${fromToken.symbol}`;
        }
        if (toToken) {
            document.getElementById('to_currency').value = toToken.symbol;
            document.getElementById('to_network').value = toToken.network;
            document.getElementById('to-token-symbol').innerText = toToken.symbol;
            document.getElementById('to-token-network').innerText = toToken.network_name;
            document.getElementById('to-token-icon').src = toToken.icon;
            document.getElementById('recipient-network-tag').innerText = `${toToken.network_name}`;
        }
        fetchQuote();
        validateRecipientAddress();
    }

    function openTokenModal(mode) {
        modalMode = mode;
        document.getElementById('token-modal-title').innerText = mode === 'from' ? 'Select Asset to Send' : 'Select Asset to Receive';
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
            document.getElementById('recipient-network-tag').innerText = `${networkName}`;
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
        document.getElementById('recipient-network-tag').innerText = `${toToken.network_name}`;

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
            msgEl.className = 'text-[11px] font-mono px-1 min-h-[14px] text-slate-500';
            addressInput.classList.remove('border-rose-500/60', 'border-[#00E599]/60');
            iconEl.classList.add('hidden');
            isAddressValid = false;
            return false;
        }

        const clientValid = validateClientAddress(network, address);

        if (!clientValid) {
            isAddressValid = false;
            addressInput.classList.add('border-rose-500/60');
            addressInput.classList.remove('border-[#00E599]/60');
            msgEl.innerText = `✕ Invalid ${network.toUpperCase()} address`;
            msgEl.className = 'text-[11px] font-mono px-1 min-h-[14px] text-rose-400';
            iconEl.classList.remove('hidden');
            iconEl.innerHTML = `<svg class="w-4 h-4 text-rose-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>`;
            return false;
        }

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
                addressInput.classList.add('border-[#00E599]/60');
                addressInput.classList.remove('border-rose-500/60');
                msgEl.innerText = `✓ Valid ${network.toUpperCase()} address`;
                msgEl.className = 'text-[11px] font-mono px-1 min-h-[14px] text-[#00E599]';
                iconEl.classList.remove('hidden');
                iconEl.innerHTML = `<svg class="w-4 h-4 text-[#00E599]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>`;
                return true;
            } else {
                isAddressValid = false;
                addressInput.classList.add('border-rose-500/60');
                addressInput.classList.remove('border-[#00E599]/60');
                msgEl.innerText = `✕ Invalid ${network.toUpperCase()} address`;
                msgEl.className = 'text-[11px] font-mono px-1 min-h-[14px] text-rose-400';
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

    document.getElementById('swap-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        const address = document.getElementById('payout_address').value.trim();
        const network = document.getElementById('to_network').value;

        if (!address) {
            showToast('Please enter destination address', 'error');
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
        btnText.innerText = 'Generating Ephemeral Sub-Wallet...';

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
                btnText.innerText = 'Initiate Instant Swap';
            }
        } catch (err) {
            showToast('Failed to create swap order', 'error');
            btn.disabled = false;
            btnText.innerText = 'Initiate Instant Swap';
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        fetchQuote();
    });
</script>
@endpush
@endsection
