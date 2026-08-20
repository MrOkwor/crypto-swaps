<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NexSwap - Anonymous Multi-Chain Crypto Swaps')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Outfit', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            accent: '#6366f1',
                            glow: '#00f2fe',
                        }
                    },
                    boxShadow: {
                        'neon': '0 0 25px -5px rgba(14, 165, 233, 0.4)',
                        'neon-purple': '0 0 25px -5px rgba(99, 102, 241, 0.4)',
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            background-color: #07090e;
            color: #f1f5f9;
        }
        .bg-grid {
            background-size: 40px 40px;
            background-image: 
                linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        }
        .glass-card {
            background: rgba(13, 17, 27, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .glass-input {
            background: rgba(8, 11, 19, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .glass-input:focus {
            border-color: rgba(14, 165, 233, 0.5);
            box-shadow: 0 0 15px -3px rgba(14, 165, 233, 0.25);
        }
        .gradient-text {
            background: linear-gradient(135deg, #ffffff 0%, #38bdf8 50%, #818cf8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        @keyframes pulseGlow {
            0%, 100% { opacity: 0.4; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.05); }
        }
        .animate-glow {
            animation: pulseGlow 6s ease-in-out infinite;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen bg-grid flex flex-col antialiased selection:bg-brand-500 selection:text-white">

    <!-- Glowing Background Orbs -->
    <div class="fixed top-[-150px] left-1/2 -translate-x-1/2 w-[700px] h-[350px] bg-gradient-to-tr from-cyan-600/20 via-brand-accent/20 to-transparent blur-[120px] rounded-full pointer-events-none -z-10 animate-glow"></div>
    <div class="fixed bottom-[-100px] right-[-50px] w-[500px] h-[300px] bg-brand-accent/15 blur-[140px] rounded-full pointer-events-none -z-10"></div>

    <!-- Header Navigation -->
    <header class="w-full border-b border-white/[0.06] sticky top-0 z-40 bg-[#07090e]/80 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('swap.index') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-cyan-400 via-brand-500 to-indigo-600 p-[1px] shadow-neon">
                    <div class="w-full h-full bg-[#07090e] rounded-[15px] flex items-center justify-center">
                        <svg class="w-6 h-6 text-cyan-400 group-hover:rotate-180 transition-transform duration-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </div>
                </div>
                <div>
                    <span class="font-heading font-black text-2xl tracking-tight gradient-text">NexSwap</span>
                    <div class="flex items-center gap-1.5 -mt-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="text-[10px] font-mono uppercase tracking-widest text-slate-400">Anonymous Multi-Chain</span>
                    </div>
                </div>
            </a>

            <!-- Nav Links & Badges -->
            <div class="flex items-center gap-3">
                <a href="{{ route('swap.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-mono font-medium transition-all {{ request()->routeIs('swap.index') ? 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                    Exchange
                </a>
                <a href="{{ route('swap.gas-wallets') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-mono font-medium transition-all flex items-center gap-1.5 {{ request()->routeIs('swap.gas-wallets') ? 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    <span>Gas Stations & Vaults</span>
                </a>
                <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/[0.03] border border-white/[0.06] text-xs font-medium text-slate-300">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>17 Networks</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="w-full border-t border-white/[0.06] bg-[#05070a] py-8 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2 font-mono">
                <span class="text-cyan-400 font-bold">NexSwap</span>
                <span>•</span>
                <span>Powered by Blockchain SDK PHP</span>
            </div>
            <div class="flex items-center gap-4 text-slate-400 text-xs">
                <span>Non-Custodial</span>
                <span>•</span>
                <span>No KYC Required</span>
                <span>•</span>
                <span>Automated Sweeping</span>
            </div>
        </div>
    </footer>

    <!-- Global Toast Container -->
    <div id="toast-container" class="fixed bottom-6 right-6 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <script>
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            const bgClass = type === 'success' ? 'bg-emerald-950/90 border-emerald-500/30 text-emerald-200' : 'bg-rose-950/90 border-rose-500/30 text-rose-200';
            
            toast.className = `${bgClass} border backdrop-blur-md px-4 py-3 rounded-xl text-sm font-medium shadow-xl flex items-center gap-2 transition-all duration-300 transform translate-y-4 opacity-0 pointer-events-auto`;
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
    </script>
    @stack('scripts')
</body>
</html>
