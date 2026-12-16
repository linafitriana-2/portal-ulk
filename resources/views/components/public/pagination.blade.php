@props(['paginator'])

@if ($paginator->hasPages())
    @php
        $start = max(1, $paginator->currentPage() - 2);
        $end = min($paginator->lastPage(), $paginator->currentPage() + 2);
    @endphp

    <nav aria-label="Navigasi halaman" {{ $attributes->merge(['class' => 'flex flex-col gap-4 border-t border-light-outline-variant pt-6 sm:flex-row sm:items-center sm:justify-between']) }}>
        <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
        </p>

        <div class="flex flex-wrap items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="cursor-not-allowed rounded border border-light-outline-variant bg-light-surface-container-low px-3 py-1.5 font-label text-label-md text-light-outline">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-label text-label-md text-light-on-surface-variant transition-colors duration-150 hover:border-light-primary hover:text-light-primary">
                    Sebelumnya
                </a>
            @endif

            @foreach ($paginator->getUrlRange($start, $end) as $page => $url)
                @if ($page === $paginator->currentPage())
                    <span aria-current="page" class="rounded bg-light-primary px-3 py-1.5 font-label text-label-md text-light-on-primary tabular-nums">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-label text-label-md text-light-on-surface-variant transition-colors duration-150 hover:border-light-primary hover:text-light-primary tabular-nums">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-label text-label-md text-light-on-surface-variant transition-colors duration-150 hover:border-light-primary hover:text-light-primary">
                    Berikutnya
                </a>
            @else
                <span aria-disabled="true" class="cursor-not-allowed rounded border border-light-outline-variant bg-light-surface-container-low px-3 py-1.5 font-label text-label-md text-light-outline">
                    Berikutnya
                </span>
            @endif
        </div>
    </nav>
@endif
