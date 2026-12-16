@props(['article', 'eager' => false])

<article class="group flex h-full flex-col overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm transition-all duration-150 hover:border-light-primary hover:shadow-md">
    <a href="{{ route('public.news.show', $article['slug']) }}" class="block overflow-hidden bg-light-surface-container">
        <img src="{{ asset($article['image']) }}"
             alt="{{ $article['title'] }}"
             class="h-48 w-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.03]"
             @if ($eager) fetchpriority="high" @else loading="lazy" @endif>
    </a>

    <div class="flex flex-1 flex-col gap-3 p-5 sm:p-6">
        <div class="flex flex-wrap items-center gap-x-2 gap-y-1 font-label text-label-md text-light-secondary">
            <span>{{ $article['category'] }}</span>
            <span aria-hidden="true">·</span>
            <time datetime="{{ $article['published_at'] }}" class="tabular-nums">{{ $article['date_label'] }}</time>
        </div>

        <h3 class="font-title text-title-lg text-light-primary">
            <a href="{{ route('public.news.show', $article['slug']) }}" class="transition-colors duration-150 hover:text-light-secondary">
                {{ $article['title'] }}
            </a>
        </h3>

        <p class="line-clamp-3 font-body text-body-md text-light-on-surface-variant">{{ $article['excerpt'] }}</p>

        <a href="{{ route('public.news.show', $article['slug']) }}" class="mt-auto inline-flex w-fit items-center gap-1.5 pt-2 font-label text-label-lg text-light-primary transition-colors duration-150 hover:text-light-secondary">
            Baca Selengkapnya
            <x-public.icon name="arrow-right" class="h-4 w-4" />
        </a>
    </div>
</article>
