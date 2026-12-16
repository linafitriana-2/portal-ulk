@props(['eyebrow' => null, 'title', 'description' => null])

<header class="flex flex-col gap-4 border-b border-light-outline-variant pb-5 sm:flex-row sm:items-end sm:justify-between">
    <div class="flex flex-col gap-2">
        @if ($eyebrow)
            <span class="font-label text-label-md uppercase tracking-[0.14em] text-light-secondary">{{ $eyebrow }}</span>
        @endif
        <h1 class="font-headline text-headline-md text-light-primary">{{ $title }}</h1>
        @if ($description)
            <p class="max-w-3xl font-body text-body-md text-light-on-surface-variant">{{ $description }}</p>
        @endif
    </div>

    @if ($slot->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2">
            {{ $slot }}
        </div>
    @endif
</header>
