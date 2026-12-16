{{-- Theme-aware pagination footer for admin tables --}}
@php
    $total = $paginator->total();
    $current = $paginator->currentPage();
    $last = $paginator->lastPage();

    // Build compact page window with ellipsis for large page counts
    $pages = [];
    if ($last <= 7) {
        $pages = range(1, max(1, $last));
    } else {
        $pages = [1];
        $start = max(2, $current - 1);
        $end = min($last - 1, $current + 1);
        if ($start > 2) {
            $pages[] = '...';
        }
        for ($i = $start; $i <= $end; $i++) {
            $pages[] = $i;
        }
        if ($end < $last - 1) {
            $pages[] = '...';
        }
        $pages[] = $last;
    }
@endphp

<div class="flex flex-col gap-3 border-t border-edge bg-panel px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
    <p class="text-xs text-copy-muted tabular-nums">
        @if ($total > 0)
            Showing <span class="font-semibold text-copy">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-copy">{{ $paginator->lastItem() }}</span>
            of <span class="font-semibold text-copy">{{ $total }}</span> {{ $label ?? 'entries' }}
        @else
            Showing 0 {{ $label ?? 'entries' }}
        @endif
    </p>

    <nav class="flex items-center gap-1" aria-label="Pagination">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span class="inline-flex h-8 items-center gap-1 rounded-lg border border-edge bg-panel-alt/50 px-2.5 text-xs font-medium text-copy-faint cursor-not-allowed select-none" aria-disabled="true">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
                <span class="hidden sm:inline">Prev</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
               class="inline-flex h-8 items-center gap-1 rounded-lg border border-edge bg-panel-alt px-2.5 text-xs font-medium text-copy-sub transition-colors hover:border-edge-strong hover:bg-panel-hover hover:text-copy">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
                <span class="hidden sm:inline">Prev</span>
            </a>
        @endif

        {{-- Page Numbers --}}
        @foreach ($pages as $page)
            @if ($page === '...')
                <span class="inline-flex h-8 min-w-[2rem] items-center justify-center px-1.5 text-xs font-medium text-copy-muted select-none">…</span>
            @elseif ($page === $current)
                <span aria-current="page"
                      class="inline-flex h-8 min-w-[2rem] items-center justify-center rounded-lg bg-accent-red px-2.5 text-xs font-semibold text-white tabular-nums">
                    {{ $page }}
                </span>
            @else
                <a href="{{ $paginator->url($page) }}"
                   class="inline-flex h-8 min-w-[2rem] items-center justify-center rounded-lg border border-edge bg-panel-alt px-2.5 text-xs font-medium text-copy-sub tabular-nums transition-colors hover:border-edge-strong hover:bg-panel-hover hover:text-copy">
                    {{ $page }}
                </a>
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next"
               class="inline-flex h-8 items-center gap-1 rounded-lg border border-edge bg-panel-alt px-2.5 text-xs font-medium text-copy-sub transition-colors hover:border-edge-strong hover:bg-panel-hover hover:text-copy">
                <span class="hidden sm:inline">Next</span>
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </a>
        @else
            <span class="inline-flex h-8 items-center gap-1 rounded-lg border border-edge bg-panel-alt/50 px-2.5 text-xs font-medium text-copy-faint cursor-not-allowed select-none" aria-disabled="true">
                <span class="hidden sm:inline">Next</span>
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </span>
        @endif
    </nav>
</div>
