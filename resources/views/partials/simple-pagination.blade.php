@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex gap-2 items-center justify-between">

        @if ($paginator->onFirstPage())
            <x-button variant="secondary" class="py-1! px-3! text-xs! opacity-50 cursor-not-allowed" disabled>
                {!! __('pagination.previous') !!}
            </x-button>
        @else
            <x-button href="{{ $paginator->previousPageUrl() }}" rel="prev" variant="secondary" class="py-1! px-3! text-xs!">
                {!! __('pagination.previous') !!}
            </x-button>
        @endif

        @if ($paginator->hasMorePages())
            <x-button href="{{ $paginator->nextPageUrl() }}" rel="next" variant="secondary" class="py-1! px-3! text-xs!">
                {!! __('pagination.next') !!}
            </x-button>
        @else
            <x-button variant="secondary" class="py-1! px-3! text-xs! opacity-50 cursor-not-allowed" disabled>
                {!! __('pagination.next') !!}
            </x-button>
        @endif

    </nav>
@endif
