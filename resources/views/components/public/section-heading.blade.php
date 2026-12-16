@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'align' => 'left',
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between']) }}>
    <div class="flex max-w-3xl flex-col gap-2 {{ $align === 'center' ? 'mx-auto text-center' : '' }}">
        @if ($eyebrow)
            <span class="font-label text-label-md uppercase tracking-[0.14em] text-light-secondary">{{ $eyebrow }}</span>
        @endif
        <h2 class="font-headline text-headline-lg-mobile text-light-primary sm:text-headline-lg">{{ $title }}</h2>
        @if ($description)
            <p class="font-body text-body-lg text-light-on-surface-variant">{{ $description }}</p>
        @endif
    </div>

    @if ($slot->isNotEmpty())
        <div class="shrink-0">{{ $slot }}</div>
    @endif
</div>
