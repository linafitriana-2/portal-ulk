@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'breadcrumbs' => [],
])

<section class="relative overflow-hidden bg-light-primary text-light-on-primary">
    <div class="absolute inset-0 bg-campus-pattern opacity-80" aria-hidden="true"></div>
    <div class="absolute inset-x-0 bottom-0 h-1 bg-gold-accent" aria-hidden="true"></div>

    <div class="relative mx-auto flex max-w-7xl flex-col gap-5 px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
        @if (count($breadcrumbs))
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 font-body text-body-sm text-light-on-primary-container">
                @foreach ($breadcrumbs as $crumb)
                    @if (! $loop->first)
                        <x-public.icon name="chevron-right" class="h-3.5 w-3.5 text-light-on-primary-container/60" />
                    @endif

                    @if (! empty($crumb['url']) && ! $loop->last)
                        <a href="{{ $crumb['url'] }}" class="transition-colors duration-150 hover:text-gold-accent">{{ $crumb['label'] }}</a>
                    @else
                        <span @if ($loop->last) aria-current="page" class="font-medium text-light-on-primary" @endif>{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        <div class="flex max-w-4xl flex-col gap-3">
            @if ($eyebrow)
                <span class="font-label text-label-md uppercase tracking-[0.14em] text-gold-accent">{{ $eyebrow }}</span>
            @endif
            <h1 class="text-balance font-headline text-headline-lg-mobile text-light-on-primary sm:text-headline-lg">{{ $title }}</h1>
            @if ($description)
                <p class="max-w-3xl text-pretty font-body text-body-lg text-light-on-primary-container">{{ $description }}</p>
            @endif
        </div>
    </div>
</section>
