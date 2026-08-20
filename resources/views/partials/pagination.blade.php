@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between w-full">
        <!-- Mobile Navigation -->
        <div class="flex justify-between flex-1 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="relative inline-flex items-center px-4 py-2 text-xs font-mono font-medium text-slate-500 bg-white/[0.02] border border-white/[0.06] cursor-not-allowed rounded-xl">
                    &laquo; Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-xs font-mono font-medium text-slate-200 bg-white/[0.05] border border-white/[0.1] rounded-xl hover:bg-cyan-500/10 hover:border-cyan-500/30 hover:text-cyan-400 transition-all">
                    &laquo; Previous
                </a>
            @endif

            <span class="text-xs font-mono text-slate-400 py-2">
                Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-xs font-mono font-medium text-slate-200 bg-white/[0.05] border border-white/[0.1] rounded-xl hover:bg-cyan-500/10 hover:border-cyan-500/30 hover:text-cyan-400 transition-all">
                    Next &raquo;
                </a>
            @else
                <span class="relative inline-flex items-center px-4 py-2 text-xs font-mono font-medium text-slate-500 bg-white/[0.02] border border-white/[0.06] cursor-not-allowed rounded-xl">
                    Next &raquo;
                </span>
            @endif
        </div>

        <!-- Desktop Navigation -->
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-mono text-slate-400">
                    Showing
                    <span class="font-bold text-white">{{ $paginator->firstItem() ?? 0 }}</span>
                    to
                    <span class="font-bold text-white">{{ $paginator->lastItem() ?? 0 }}</span>
                    of
                    <span class="font-bold text-[#00E599]">{{ $paginator->total() }}</span>
                    swaps
                </p>
            </div>

            <div>
                <span class="relative z-0 inline-flex rounded-2xl shadow-sm gap-1.5 p-1 bg-[#070A12] border border-white/[0.06]">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                            <span class="relative inline-flex items-center px-3 py-1.5 text-xs font-mono font-medium text-slate-600 bg-white/[0.01] rounded-xl cursor-not-allowed" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                            </span>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="relative inline-flex items-center px-3 py-1.5 text-xs font-mono font-medium text-slate-300 bg-white/[0.03] hover:bg-[#00E599]/15 hover:text-[#00E599] border border-transparent hover:border-[#00E599]/30 rounded-xl transition-all" aria-label="{{ __('pagination.previous') }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <span aria-disabled="true">
                                <span class="relative inline-flex items-center px-3 py-1.5 text-xs font-mono text-slate-600">{{ $element }}</span>
                            </span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page">
                                        <span class="relative inline-flex items-center px-3.5 py-1.5 text-xs font-mono font-bold text-black bg-[#00E599] rounded-xl shadow-[0_0_15px_-3px_rgba(0,229,153,0.4)]">{{ $page }}</span>
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="relative inline-flex items-center px-3.5 py-1.5 text-xs font-mono font-medium text-slate-300 bg-white/[0.03] hover:bg-[#00E599]/15 hover:text-[#00E599] border border-transparent hover:border-[#00E599]/30 rounded-xl transition-all" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="relative inline-flex items-center px-3 py-1.5 text-xs font-mono font-medium text-slate-300 bg-white/[0.03] hover:bg-[#00E599]/15 hover:text-[#00E599] border border-transparent hover:border-[#00E599]/30 rounded-xl transition-all" aria-label="{{ __('pagination.next') }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    @else
                        <span aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                            <span class="relative inline-flex items-center px-3 py-1.5 text-xs font-mono font-medium text-slate-600 bg-white/[0.01] rounded-xl cursor-not-allowed" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
