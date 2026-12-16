@props(['event', 'showPoster' => false])

<article class="group flex h-full flex-col overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm transition-all duration-150 hover:border-light-primary hover:shadow-md">
    @if ($showPoster)
        <a href="{{ route('public.events.show', $event['slug']) }}" class="block overflow-hidden bg-light-surface-container">
            <img src="{{ asset($event['poster']) }}"
                 alt="Poster {{ $event['title'] }}"
                 class="h-44 w-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.03]"
                 loading="lazy">
        </a>
    @endif

    <div class="flex flex-1 items-start gap-4 p-5 sm:p-6">
        <div class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded bg-light-primary text-light-on-primary">
            <span class="font-headline text-title-lg leading-none tabular-nums">{{ $event['day'] }}</span>
            <span class="font-label text-label-md uppercase text-gold-accent">{{ $event['month_short'] }}</span>
        </div>

        <div class="flex min-w-0 flex-1 flex-col gap-2">
            <h3 class="font-title text-title-md text-light-primary">
                <a href="{{ route('public.events.show', $event['slug']) }}" class="transition-colors duration-150 hover:text-light-secondary">
                    {{ $event['title'] }}
                </a>
            </h3>

            <p class="flex items-center gap-1.5 font-body text-body-sm text-light-on-surface-variant">
                <x-public.icon name="clock" class="h-4 w-4 shrink-0" />
                <span>{{ $event['time'] }}</span>
            </p>
            <p class="flex items-start gap-1.5 font-body text-body-sm text-light-on-surface-variant">
                <x-public.icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0" />
                <span>{{ $event['location'] }}</span>
            </p>

            @if ($showPoster)
                <p class="line-clamp-2 font-body text-body-md text-light-on-surface-variant">{{ $event['excerpt'] }}</p>
            @endif


            <span class="font-label text-label-sm uppercase tracking-wide text-light-secondary">{{ $event['organizer'] }}</span>

            <a href="{{ route('public.events.show', $event['slug']) }}" class="mt-1 inline-flex w-fit items-center gap-1.5 font-label text-label-md text-light-primary transition-colors duration-150 hover:text-light-secondary">
                Detail Agenda
                <x-public.icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    </div>
</article>
