@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col items-center justify-between gap-4 sm:flex-row">
        {{-- Mobile Compact Pill Controls --}}
        <div class="flex w-full items-center justify-between gap-3 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center gap-1.5 rounded-full border border-line/70 bg-surface/60 px-4 py-2 text-xs font-semibold text-ink-muted/50 cursor-not-allowed">
                    &larr; Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-1.5 rounded-full border border-white/90 bg-surface px-4 py-2 text-xs font-semibold text-ink bento-shadow transition hover:bg-brand-600 hover:text-white">
                    &larr; Previous
                </a>
            @endif

            <span class="rounded-full bg-canvas-subtle px-3 py-1.5 text-xs font-semibold text-ink tabular-nums">
                {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-1.5 rounded-full border border-white/90 bg-surface px-4 py-2 text-xs font-semibold text-ink bento-shadow transition hover:bg-brand-600 hover:text-white">
                    Next &rarr;
                </a>
            @else
                <span class="inline-flex items-center gap-1.5 rounded-full border border-line/70 bg-surface/60 px-4 py-2 text-xs font-semibold text-ink-muted/50 cursor-not-allowed">
                    Next &rarr;
                </span>
            @endif
        </div>

        {{-- Desktop Result Summary Pill --}}
        <div class="hidden sm:flex items-center">
            <p class="rounded-full bg-canvas-subtle/90 px-4 py-2 text-xs font-medium text-ink-muted tabular-nums">
                Showing
                <span class="font-semibold text-ink">{{ $paginator->firstItem() ?? 0 }}</span>
                &ndash;
                <span class="font-semibold text-ink">{{ $paginator->lastItem() ?? 0 }}</span>
                of
                <span class="font-semibold text-ink">{{ $paginator->total() }}</span>
                results
            </p>
        </div>

        {{-- Desktop Floating Pill Bar --}}
        <div class="hidden sm:inline-flex items-center gap-1 rounded-full border border-white/90 bg-surface p-1.5 bento-shadow">
            {{-- Previous Button --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="Previous" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-ink-muted/40 cursor-not-allowed">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-ink transition hover:bg-canvas-subtle hover:text-brand-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                </a>
            @endif

            {{-- Page Numbers --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-disabled="true" class="inline-flex h-9 min-w-9 items-center justify-center px-2 text-xs font-semibold text-ink-muted">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page === $paginator->currentPage())
                            <span aria-current="page" class="inline-flex h-9 min-w-9 items-center justify-center rounded-full bg-brand-600 px-3 text-xs font-bold text-white shadow-xs tabular-nums">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="inline-flex h-9 min-w-9 items-center justify-center rounded-full px-3 text-xs font-semibold text-ink-muted transition hover:bg-canvas-subtle hover:text-brand-800 tabular-nums" aria-label="Go to page {{ $page }}">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Button --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-ink transition hover:bg-canvas-subtle hover:text-brand-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </a>
            @else
                <span aria-disabled="true" aria-label="Next" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-ink-muted/40 cursor-not-allowed">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </span>
            @endif
        </div>
    </nav>
@endif
