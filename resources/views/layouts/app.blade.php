<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Primary SEO Meta Tags -->
    <title>@yield('title', 'NexSwap — Fast, Non-Custodial Multi-Chain Crypto Exchange')</title>
    <meta name="title" content="@yield('title', 'NexSwap — Fast, Non-Custodial Multi-Chain Crypto Exchange')">
    <meta name="description" content="@yield('meta_description', 'Swap crypto instantly across 17+ blockchains including Bitcoin, Ethereum, Solana, and BSC. $0 KYC, non-custodial direct-to-wallet settlement with automated gas sponsorship.')">
    <meta name="keywords" content="@yield('meta_keywords', 'crypto swap, instant exchange, non-custodial crypto exchange, cross chain swap, bitcoin to ethereum, solana exchange, usdt swap, zero kyc exchange, blockchain swap')">
    <meta name="robots" content="@yield('meta_robots', 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1')">
    <meta name="author" content="NexSwap Protocol">
    <link rel="canonical" href="@yield('canonical_url', url()->current())">
    
    <!-- Mobile & PWA Meta -->
    <meta name="theme-color" content="#050811">
    <meta name="msapplication-TileColor" content="#050811">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="NexSwap">
    <meta name="application-name" content="NexSwap">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="NexSwap">
    <meta property="og:title" content="@yield('title', 'NexSwap — Fast, Non-Custodial Multi-Chain Crypto Exchange')">
    <meta property="og:description" content="@yield('meta_description', 'Swap crypto instantly across 17+ blockchains including Bitcoin, Ethereum, Solana, and BSC. $0 KYC, non-custodial direct-to-wallet settlement.')">
    <meta property="og:image" content="@yield('og_image', asset('images/logo.svg'))">
    <meta property="og:image:alt" content="NexSwap Non-Custodial Multi-Chain Exchange">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('title', 'NexSwap — Fast, Non-Custodial Multi-Chain Crypto Exchange')">
    <meta name="twitter:description" content="@yield('meta_description', 'Swap crypto instantly across 17+ blockchains including Bitcoin, Ethereum, Solana, and BSC. $0 KYC, non-custodial direct-to-wallet settlement.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/logo.svg'))">

    <!-- Structured Data / JSON-LD Rich Snippet -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "WebApplication",
        "name": "NexSwap",
        "url": "{{ url('/') }}",
        "description": "Non-custodial multi-chain crypto exchange across 17+ blockchains with zero KYC and automated gas sponsorship.",
        "applicationCategory": "FinanceApplication",
        "operatingSystem": "All",
        "offers": {
            "@@type": "Offer",
            "price": "0",
            "priceCurrency": "USD"
        },
        "featureList": [
            "Non-custodial instant crypto swaps",
            "Zero account registration & $0 KYC",
            "Direct-to-wallet on-chain payouts",
            "17+ supported blockchain networks",
            "Automated ephemeral gas sponsorship"
        ]
    }
    </script>
    
    <!-- Favicons -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Google Fonts: Plus Jakarta Sans, Outfit, JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="min-h-screen bg-grid flex flex-col antialiased selection:bg-[#00E599] selection:text-black overflow-x-hidden w-full">

    <!-- Atmospheric Bioluminescent Aura Glow Mesh -->
    <div class="fixed top-[-140px] left-[10%] w-[500px] sm:w-[680px] h-[350px] sm:h-[440px] bg-[#00E599]/14 blur-[130px] sm:blur-[150px] rounded-full pointer-events-none -z-10 animate-blob-1"></div>
    <div class="fixed top-[-80px] right-[5%] w-[500px] sm:w-[720px] h-[350px] sm:h-[480px] bg-[#2563EB]/16 blur-[130px] sm:blur-[160px] rounded-full pointer-events-none -z-10 animate-blob-2"></div>
    <div class="fixed bottom-[-140px] left-[30%] w-[500px] sm:w-[800px] h-[350px] sm:h-[400px] bg-[#6366F1]/10 blur-[140px] sm:blur-[170px] rounded-full pointer-events-none -z-10"></div>

    <!-- Floating Island Navigation (Mobile Responsive) -->
    <div class="w-full sticky top-2 sm:top-4 z-40 px-2 sm:px-6 lg:px-8">
        <header class="max-w-6xl mx-auto rounded-full bg-[#0C111F]/90 border border-white/[0.1] backdrop-blur-2xl shadow-[0_10px_35px_rgba(0,0,0,0.6)] px-3 sm:px-6 h-14 sm:h-18 flex items-center justify-between transition-all">
            
            <!-- Brand Logo (Image with Lazy Load) -->
            <a href="{{ route('swap.index') }}" class="flex items-center gap-2.5 sm:gap-3 group flex-shrink-0">
                <img 
                    src="{{ asset('images/logo.svg') }}" 
                    alt="NexSwap Logo" 
                    class="w-8 h-8 sm:w-10 sm:h-10 rounded-2xl shadow-[0_0_20px_-3px_rgba(0,229,153,0.5)] group-hover:scale-105 transition-transform" 
                    loading="lazy" 
                    width="40" 
                    height="40"
                >
                <div>
                    <span class="font-heading font-black text-lg sm:text-2xl tracking-tight text-white">Nex<span class="text-[#00E599]">Swap</span></span>
                    <div class="items-center gap-1.5 -mt-1 hidden md:flex">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#00E599] animate-pulse"></span>
                        <span class="text-[9px] font-mono uppercase tracking-widest text-slate-400 font-semibold">Non-Custodial</span>
                    </div>
                </div>
            </a>

            <!-- Desktop Nav Links & Actions -->
            <div class="hidden sm:flex items-center gap-1 sm:gap-2">
                <a href="{{ route('swap.index') }}" class="px-3.5 py-1.5 rounded-full text-xs font-mono font-bold transition-all {{ request()->routeIs('swap.index') ? 'bg-[#00E599] text-black shadow-[0_0_15px_-3px_rgba(0,229,153,0.4)]' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                    Exchange
                </a>
                <a href="{{ route('swap.list') }}" class="px-3.5 py-1.5 rounded-full text-xs font-mono font-bold transition-all flex items-center gap-1.5 {{ request()->routeIs('swap.list') ? 'bg-[#00E599] text-black shadow-[0_0_15px_-3px_rgba(0,229,153,0.4)]' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('swap.list') ? 'bg-black' : 'bg-[#00E599]' }}"></span>
                    <span>All Swaps</span>
                </a>
                <a href="{{ route('swap.gas-wallets') }}" class="flex px-3.5 py-1.5 rounded-full text-xs font-mono font-bold transition-all items-center gap-1.5 {{ request()->routeIs('swap.gas-wallets') ? 'bg-amber-400 text-black shadow-[0_0_15px_-3px_rgba(245,158,11,0.4)]' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    <span>Gas Wallets</span>
                </a>
                <a href="{{ route('admin.withdraw') }}" class="flex px-3.5 py-1.5 rounded-full text-xs font-mono font-bold transition-all items-center gap-1.5 {{ request()->routeIs('admin.withdraw') ? 'bg-purple-500 text-white shadow-[0_0_15px_-3px_rgba(168,85,247,0.4)]' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>
                    <span>Withdraw</span>
                </a>
                <div class="hidden lg:flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/[0.04] border border-white/[0.08] text-xs font-mono font-medium text-slate-300">
                    <span class="w-2 h-2 rounded-full bg-[#00E599] animate-pulse"></span>
                    <span>17 Chains</span>
                </div>
            </div>

            <!-- Mobile Hamburger Toggle Button -->
            <div class="flex sm:hidden items-center gap-2">
                <button 
                    type="button" 
                    id="mobile-menu-open-btn" 
                    class="p-2 rounded-xl bg-white/[0.05] hover:bg-white/[0.1] border border-white/[0.08] text-slate-300 hover:text-white transition-all focus:outline-none"
                    aria-label="Open mobile menu"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>
        </header>
    </div>

    <!-- Mobile Drawer Menu Overlay -->
    <div id="mobile-menu-drawer" class="fixed inset-0 z-50 pointer-events-none opacity-0 transition-opacity duration-300">
        <!-- Backdrop -->
        <div id="mobile-menu-backdrop" class="absolute inset-0 bg-[#050811]/80 backdrop-blur-md transition-opacity"></div>
        
        <!-- Drawer Sheet -->
        <div id="mobile-menu-content" class="absolute top-0 right-0 bottom-0 w-[82%] max-w-[320px] bg-[#0C111F] border-l border-white/[0.1] shadow-2xl p-6 flex flex-col justify-between transform translate-x-full transition-transform duration-300 pointer-events-auto">
            
            <div>
                <!-- Drawer Header -->
                <div class="flex items-center justify-between pb-5 border-b border-white/[0.08]">
                    <div class="flex items-center gap-2.5">
                        <img src="{{ asset('images/logo.svg') }}" alt="NexSwap Logo" class="w-7 h-7 rounded-xl" loading="lazy" width="28" height="28">
                        <span class="font-heading font-black text-xl text-white">Nex<span class="text-[#00E599]">Swap</span></span>
                    </div>
                    <button 
                        type="button" 
                        id="mobile-menu-close-btn" 
                        class="p-1.5 rounded-xl bg-white/[0.05] hover:bg-white/[0.1] border border-white/[0.08] text-slate-400 hover:text-white transition-all"
                        aria-label="Close mobile menu"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Navigation Links -->
                <nav class="mt-6 flex flex-col gap-2 font-mono text-sm">
                    <a 
                        href="{{ route('swap.index') }}" 
                        class="flex items-center justify-between px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('swap.index') ? 'bg-[#00E599] text-black font-bold shadow-[0_0_15px_-3px_rgba(0,229,153,0.3)]' : 'text-slate-300 hover:text-white hover:bg-white/[0.04]' }}"
                    >
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                            <span>Instant Exchange</span>
                        </span>
                        <span class="text-xs">→</span>
                    </a>

                    <a 
                        href="{{ route('swap.list') }}" 
                        class="flex items-center justify-between px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('swap.list') ? 'bg-[#00E599] text-black font-bold shadow-[0_0_15px_-3px_rgba(0,229,153,0.3)]' : 'text-slate-300 hover:text-white hover:bg-white/[0.04]' }}"
                    >
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <span>Public Swaps Ledger</span>
                        </span>
                        <span class="text-xs">→</span>
                    </a>

                    <a 
                        href="{{ route('swap.gas-wallets') }}" 
                        class="flex items-center justify-between px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('swap.gas-wallets') ? 'bg-amber-400 text-black font-bold shadow-[0_0_15px_-3px_rgba(245,158,11,0.3)]' : 'text-slate-300 hover:text-white hover:bg-white/[0.04]' }}"
                    >
                        <span class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            <span>Gas Wallets & Vaults</span>
                        </span>
                        <span class="text-xs">→</span>
                    </a>

                    <a 
                        href="{{ route('admin.withdraw') }}" 
                        class="flex items-center justify-between px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.withdraw') ? 'bg-purple-500 text-white font-bold shadow-[0_0_15px_-3px_rgba(168,85,247,0.3)]' : 'text-slate-300 hover:text-white hover:bg-white/[0.04]' }}"
                    >
                        <span class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-purple-400"></span>
                            <span>Vault Withdrawals</span>
                        </span>
                        <span class="text-xs">→</span>
                    </a>
                </nav>
            </div>

            <!-- Drawer Footer Info -->
            <div class="pt-5 border-t border-white/[0.08] space-y-3 font-mono text-xs">
                <div class="flex items-center justify-between p-3 rounded-xl bg-white/[0.03] border border-white/[0.06]">
                    <span class="text-slate-400">Supported Networks:</span>
                    <span class="text-[#00E599] font-bold">17+ Chains</span>
                </div>
                <div class="text-[11px] text-slate-500 text-center">
                    Non-Custodial • 100% On-Chain
                </div>
            </div>

        </div>
    </div>

    <!-- Main Page Content -->
    <main class="flex-1 flex flex-col w-full">
        @yield('content')
    </main>

    <!-- Agency-Grade Footer (Mobile Responsive) -->
    <footer class="w-full border-t border-white/[0.06] bg-[#03050A] py-10 sm:py-12 text-xs text-slate-500 mt-16 sm:mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 pb-8 sm:pb-10 border-b border-white/[0.06]">
                <div class="sm:col-span-2 space-y-3">
                    <div class="flex items-center gap-2.5">
                        <img src="{{ asset('images/logo.svg') }}" alt="NexSwap Logo" class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl" loading="lazy" width="32" height="32">
                        <span class="font-heading font-black text-xl sm:text-2xl text-white">Nex<span class="text-[#00E599]">Swap</span></span>
                    </div>
                    <p class="text-xs text-slate-400 max-w-sm leading-relaxed">
                        Non-custodial cross-chain exchange. Direct-to-wallet routing across 17+ blockchains with automated sub-wallet gas sponsorship.
                    </p>
                </div>

                <div>
                    <h4 class="font-mono font-bold text-xs uppercase tracking-wider text-white mb-3">Protocol</h4>
                    <ul class="space-y-2 font-mono text-xs text-slate-400">
                        <li><a href="{{ route('swap.index') }}" class="hover:text-[#00E599] transition-colors">Instant Exchange</a></li>
                        <li><a href="{{ route('swap.list') }}" class="hover:text-[#00E599] transition-colors">Public Swaps Ledger</a></li>
                        <li><a href="{{ route('swap.gas-wallets') }}" class="hover:text-[#00E599] transition-colors">Gas Wallets & Vaults</a></li>
                        <li><a href="{{ route('admin.withdraw') }}" class="hover:text-purple-400 transition-colors">Vault Withdrawals</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-mono font-bold text-xs uppercase tracking-wider text-white mb-3">Guarantees</h4>
                    <ul class="space-y-2 font-mono text-xs text-slate-400">
                        <li class="flex items-center gap-1.5"><span class="text-[#00E599]">✓</span> Zero KYC Verification</li>
                        <li class="flex items-center gap-1.5"><span class="text-[#00E599]">✓</span> Ephemeral Private Keys</li>
                        <li class="flex items-center gap-1.5"><span class="text-[#00E599]">✓</span> Direct Payouts</li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 font-mono text-xs text-center sm:text-left">
                <span>© 2026 NexSwap Protocol. Powered by <a href="https://github.com/MrOkwor/blockchain-sdk-php" target="_blank" rel="noopener noreferrer" class="text-[#00E599] hover:underline font-bold transition-colors">Blockchain SDK PHP</a>.</span>
                <span class="text-slate-400">Non-Custodial • Multi-Chain • Sovereign</span>
            </div>
        </div>
    </footer>

    <!-- Global Toast Container -->
    <div id="toast-container" class="fixed bottom-4 sm:bottom-6 right-4 sm:right-6 z-50 flex flex-col gap-2 pointer-events-none max-w-[90vw]"></div>

    <script>
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            const bgClass = type === 'success' ? 'bg-[#0C111F]/95 border-[#00E599]/50 text-[#00E599]' : 'bg-[#1D0E12]/95 border-rose-500/50 text-rose-300';
            
            toast.className = `${bgClass} border backdrop-blur-2xl px-4 sm:px-5 py-3 sm:py-3.5 rounded-2xl text-xs font-mono font-semibold shadow-2xl flex items-center gap-2.5 sm:gap-3 transition-all duration-300 transform translate-y-4 opacity-0 pointer-events-auto`;
            toast.innerHTML = `
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                <span>${message}</span>
            `;
            container.appendChild(toast);

            setTimeout(() => {
                toast.classList.remove('translate-y-4', 'opacity-0');
            }, 10);

            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        function copyToClipboard(text, label = 'Copied to clipboard!') {
            navigator.clipboard.writeText(text).then(() => {
                showToast(label, 'success');
            }).catch(() => {
                showToast('Failed to copy', 'error');
            });
        }

        // Mobile Menu Drawer Functionality
        document.addEventListener('DOMContentLoaded', () => {
            const openBtn = document.getElementById('mobile-menu-open-btn');
            const closeBtn = document.getElementById('mobile-menu-close-btn');
            const drawer = document.getElementById('mobile-menu-drawer');
            const backdrop = document.getElementById('mobile-menu-backdrop');
            const content = document.getElementById('mobile-menu-content');

            function openMobileMenu() {
                if (!drawer) return;
                drawer.classList.remove('pointer-events-none', 'opacity-0');
                drawer.classList.add('pointer-events-auto', 'opacity-100');
                content.classList.remove('translate-x-full');
                content.classList.add('translate-x-0');
                document.body.style.overflow = 'hidden';
            }

            function closeMobileMenu() {
                if (!drawer) return;
                drawer.classList.remove('pointer-events-auto', 'opacity-100');
                drawer.classList.add('pointer-events-none', 'opacity-0');
                content.classList.remove('translate-x-0');
                content.classList.add('translate-x-full');
                document.body.style.overflow = '';
            }

            if (openBtn) openBtn.addEventListener('click', openMobileMenu);
            if (closeBtn) closeBtn.addEventListener('click', closeMobileMenu);
            if (backdrop) backdrop.addEventListener('click', closeMobileMenu);

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeMobileMenu();
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
