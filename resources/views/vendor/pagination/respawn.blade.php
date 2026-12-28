@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex items-center justify-between gap-4 text-sm">
        <p class="hidden sm:block text-slate-500">
            Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </p>

        <div class="flex items-center gap-1 flex-wrap">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span class="px-3 py-1.5 rounded-lg border border-slate-800 text-slate-600 cursor-not-allowed">‹ Prev</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="px-3 py-1.5 rounded-lg border border-slate-700 text-slate-300 hover:border-emerald-500/50 hover:text-white transition">‹ Prev</a>
            @endif

            {{-- Page numbers --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 text-slate-600">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="px-3 py-1.5 rounded-lg bg-emerald-500 text-slate-950 font-semibold">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}"
                               class="px-3 py-1.5 rounded-lg border border-slate-700 text-slate-300 hover:border-emerald-500/50 hover:text-white transition">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="px-3 py-1.5 rounded-lg border border-slate-700 text-slate-300 hover:border-emerald-500/50 hover:text-white transition">Next ›</a>
            @else
                <span class="px-3 py-1.5 rounded-lg border border-slate-800 text-slate-600 cursor-not-allowed">Next ›</span>
            @endif
        </div>
    </nav>
@endif