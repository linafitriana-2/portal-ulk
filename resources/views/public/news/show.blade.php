@extends('layouts.public')

@section('title', $article['title'])
@section('meta_description', $article['excerpt'])

@section('content')
    <div class="border-b border-light-outline-variant bg-light-surface-container-lowest">
        <nav aria-label="Breadcrumb" class="mx-auto flex max-w-7xl flex-wrap items-center gap-1.5 px-4 py-4 font-body text-body-sm text-light-on-surface-variant sm:px-6 lg:px-8">
            <a href="{{ route('public.home') }}" class="transition-colors duration-150 hover:text-light-primary">Beranda</a>
            <x-public.icon name="chevron-right" class="h-3.5 w-3.5" />
            <a href="{{ route('public.news.index') }}" class="transition-colors duration-150 hover:text-light-primary">Berita</a>
            <x-public.icon name="chevron-right" class="h-3.5 w-3.5" />
            <span aria-current="page" class="line-clamp-1 font-medium text-light-primary">{{ $article['title'] }}</span>
        </nav>
    </div>

    <section class="bg-light-surface py-10 sm:py-14">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <article class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm lg:col-span-8">
                <div class="flex flex-col gap-5 p-5 sm:p-8">
                    <div class="flex flex-col gap-4">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="inline-flex items-center rounded-full bg-gold-accent px-3 py-1 font-label text-label-md text-on-gold-accent">
                                {{ $article['category'] }}
                            </span>
                            <time datetime="{{ $article['published_at'] }}" class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
                                {{ $article['date_label'] }}
                            </time>
                        </div>

                        <h1 class="text-balance font-headline text-headline-lg-mobile text-light-primary sm:text-headline-lg">
                            {{ $article['title'] }}
                        </h1>

                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1 border-b border-light-outline-variant pb-5 font-body text-body-sm text-light-on-surface-variant">
                            <span>Ditulis oleh</span>
                            <span class="font-medium text-light-primary">{{ $article['author'] }}</span>
                        </div>
                    </div>

                    <figure class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container">
                        <img src="{{ asset($article['image']) }}"
                             alt="{{ $article['title'] }}"
                             class="h-64 w-full object-cover sm:h-80"
                             fetchpriority="high">
                    </figure>

                    <div class="flex flex-col gap-4 font-body text-body-lg text-light-on-surface">
                        @foreach ($article['content'] as $paragraph)
                            <p class="text-pretty">{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-light-outline-variant pt-5">
                        <a href="{{ route('public.news.index') }}" class="inline-flex items-center gap-2 font-label text-label-lg text-light-primary transition-colors duration-150 hover:text-light-secondary">
                            <x-public.icon name="arrow-left" class="h-4 w-4" />
                            Kembali ke Daftar Berita
                        </a>
                    </div>
                </div>
            </article>

            <aside aria-label="Berita Lainnya" class="flex flex-col gap-5 lg:col-span-4">
                <div class="flex flex-col gap-1">
                    <span class="font-label text-label-md uppercase tracking-[0.14em] text-light-secondary">Kabar Lainnya</span>
                    <h2 class="font-headline text-headline-sm text-light-primary">Berita Lainnya</h2>
                </div>

                <div class="flex flex-col gap-4">
                    @foreach ($relatedNews as $related)
                        <article class="group grid grid-cols-12 gap-4 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-3 shadow-sm transition-all duration-150 hover:border-light-primary hover:shadow-md">
                            <a href="{{ route('public.news.show', $related['slug']) }}" class="col-span-4 overflow-hidden rounded bg-light-surface-container">
                                <img src="{{ asset($related['image']) }}"
                                     alt="{{ $related['title'] }}"
                                     class="h-full min-h-24 w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                     loading="lazy">
                            </a>
                            <div class="col-span-8 flex flex-col gap-1.5">
                                <span class="font-label text-label-sm uppercase tracking-wide text-light-secondary">{{ $related['category'] }}</span>
                                <h3 class="font-title text-title-sm text-light-primary">
                                    <a href="{{ route('public.news.show', $related['slug']) }}" class="transition-colors duration-150 hover:text-light-secondary">
                                        {{ $related['title'] }}
                                    </a>
                                </h3>
                                <time datetime="{{ $related['published_at'] }}" class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $related['date_short'] }}</time>
                            </div>
                        </article>
                    @endforeach
                </div>

                <a href="{{ route('public.news.index') }}" class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest px-5 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                    Lihat Semua Berita
                    <x-public.icon name="arrow-right" class="h-4 w-4" />
                </a>
            </aside>
        </div>
    </section>
@endsection
