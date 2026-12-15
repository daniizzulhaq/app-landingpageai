@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination') }}" class="flex items-center justify-between gap-4">
        @php($btn = 'inline-flex h-11 items-center gap-2 rounded-xl border border-line bg-surface px-4 text-sm font-semibold')
        @if ($paginator->onFirstPage())
            <span class="{{ $btn }} text-muted opacity-50" aria-disabled="true"><x-icon name="chevron-left" class="size-4" /> {{ __('Previous') }}</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $btn }} hover:border-ink/30"><x-icon name="chevron-left" class="size-4" /> {{ __('Previous') }}</a>
        @endif

        <p class="text-sm text-muted">{{ __('Page :current of :last', ['current' => $paginator->currentPage(), 'last' => $paginator->lastPage()]) }}</p>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $btn }} hover:border-ink/30">{{ __('Next') }} <x-icon name="chevron-right" class="size-4" /></a>
        @else
            <span class="{{ $btn }} text-muted opacity-50" aria-disabled="true">{{ __('Next') }} <x-icon name="chevron-right" class="size-4" /></span>
        @endif
    </nav>
@endif
