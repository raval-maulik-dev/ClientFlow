@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-4" aria-label="Pagination">
        <p class="text-xs text-dim">
            Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </p>

        <div class="flex items-center gap-1">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span class="px-3 py-1.5 text-xs text-dim/40 border border-line rounded-sm cursor-not-allowed select-none">← Prev</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   class="px-3 py-1.5 text-xs text-dim border border-line rounded-sm hover:text-ink hover:border-ink transition-all">
                    ← Prev
                </a>
            @endif

            {{-- Page numbers --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 py-1.5 text-xs text-dim/40 select-none">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="px-3 py-1.5 text-xs font-medium bg-ink text-ink-fg border border-ink rounded-sm">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}"
                               class="px-3 py-1.5 text-xs text-dim border border-line rounded-sm hover:text-ink hover:border-ink transition-all">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   class="px-3 py-1.5 text-xs text-dim border border-line rounded-sm hover:text-ink hover:border-ink transition-all">
                    Next →
                </a>
            @else
                <span class="px-3 py-1.5 text-xs text-dim/40 border border-line rounded-sm cursor-not-allowed select-none">Next →</span>
            @endif
        </div>
    </nav>
@endif
