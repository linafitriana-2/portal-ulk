@extends('layouts.public')

@section('title', 'Berita')
@section('meta_description', 'Pusat berita dan informasi resmi Universitas Lentera Khatulistiwa: liputan akademik, riset, kerjasama, dan kemahasiswaan.')

@section('content')
    <x-public.page-hero
        eyebrow="Kabar Kampus"
        title="Pusat Berita Kampus"
        description="Liputan resmi kegiatan akademik, riset unggulan, kerja sama, dan prestasi sivitas akademika Universitas Lentera Khatulistiwa."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('public.home')],
            ['label' => 'Berita'],
        ]"
    />

    <section class="bg-light-surface py-12 sm:py-16">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-4 shadow-sm sm:p-5">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex flex-col gap-1">
                        <h2 class="font-headline text-headline-sm text-light-primary">Daftar Berita</h2>
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            Gunakan pencarian atau filter kategori untuk menemukan berita yang Anda butuhkan.
                        </p>
                    </div>

                    <form method="GET" action="{{ route('public.news.index') }}" role="search" class="flex w-full flex-col gap-2 sm:flex-row lg:w-auto">
                        @if ($category !== 'Semua')
                            <input type="hidden" name="kategori" value="{{ $category }}">
                        @endif
                        <label for="news-search" class="sr-only">Cari judul berita</label>
                        <div class="relative flex-1 sm:w-72">
                            <x-public.icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-light-on-surface-variant" />
                            <input id="news-search"
                                   name="q"
                                   type="search"
                                   value="{{ $search }}"
                                   placeholder="Cari judul berita..."
                                   class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest py-2.5 pl-10 pr-3.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant transition-colors duration-150 focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20">
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-light-primary-container">
                            Cari Berita
                        </button>
                    </form>
                </div>

                <div class="flex flex-wrap items-center gap-2" role="navigation" aria-label="Filter kategori berita">
                    @php
                        $baseParameters = $search !== '' ? ['q' => $search] : [];
                    @endphp

                    @foreach ($categories as $item)
                        @php
                            $parameters = $baseParameters;
                            if ($item !== 'Semua') {
                                $parameters['kategori'] = $item;
                            }
                            $isActive = $category === $item;
                        @endphp
                        <a href="{{ route('public.news.index', $parameters) }}"
                           @if ($isActive) aria-current="true" @endif
                           class="rounded-full px-4 py-2 font-label text-label-md transition-colors duration-150 {{ $isActive ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface-variant hover:border-light-primary hover:text-light-primary' }}">
                            {{ $item }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-col gap-6">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="font-body text-body-md text-light-on-surface-variant tabular-nums">
                        @if ($news->count())
                            Menampilkan {{ $news->firstItem() }}–{{ $news->lastItem() }} dari {{ $totalNews }} berita
                        @else
                            0 berita ditemukan
                        @endif
                    </p>
                    @if ($search !== '' || $category !== 'Semua')
                        <a href="{{ route('public.news.index') }}" class="font-label text-label-md text-light-secondary transition-colors duration-150 hover:text-light-primary">
                            Reset pencarian
                        </a>
                    @endif
                </div>

                @if ($news->count())
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($news as $article)
                            <x-public.news-card :article="$article" :eager="$loop->first" />
                        @endforeach
                    </div>

                    <x-public.pagination :paginator="$news" />
                @else
                    <div class="flex flex-col items-center gap-4 rounded-md border border-dashed border-light-outline-variant bg-light-surface-container-lowest px-6 py-14 text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-light-surface-container-low text-light-primary">
                            <x-public.icon name="search" class="h-6 w-6" />
                        </span>
                        <div class="flex flex-col gap-1">
                            <h2 class="font-headline text-headline-sm text-light-primary">Berita tidak ditemukan</h2>
                            <p class="max-w-md font-body text-body-md text-light-on-surface-variant">
                                Tidak ada berita yang sesuai dengan kata kunci atau kategori yang dipilih. Silakan coba pencarian lain.
                            </p>
                        </div>
                        <a href="{{ route('public.news.index') }}" class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-light-primary-container">
                            Lihat Semua Berita
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
