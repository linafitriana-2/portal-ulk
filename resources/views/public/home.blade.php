@extends('layouts.public')

@section('title', 'Beranda')
@section('meta_description', 'Portal resmi Universitas Lentera Khatulistiwa: berita kampus, agenda kegiatan, program studi, fasilitas, dan profil institusi.')

@section('content')
    {{-- Hero Slider --}}
    @if (count($heroSlides))
    <section aria-label="Sorotan Utama Kampus"
             class="relative overflow-hidden bg-light-primary"
             x-data="heroSlider({{ count($heroSlides) }})"
             @mouseenter="stop()"
             @mouseleave="if (total > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) start()">
        <div class="relative min-h-[580px] sm:min-h-[520px]">
            @foreach ($heroSlides as $index => $slide)
                <div x-show="current === {{ $index }}"
                     x-transition.opacity.duration.500ms
                     @if ($index > 0) x-cloak @endif
                     class="relative flex min-h-[580px] items-center sm:min-h-[520px]">
                    <img src="{{ $slide['image'] }}"
                         alt="Ilustrasi {{ $slide['title'] }}"
                         class="absolute inset-0 h-full w-full object-cover"
                         @if ($index === 0) fetchpriority="high" @else loading="lazy" @endif>
                    <div class="absolute inset-0 bg-gradient-to-r from-light-primary via-light-primary/90 to-light-primary/55" aria-hidden="true"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-light-primary/70 via-transparent to-transparent" aria-hidden="true"></div>

                    <div class="relative z-10 mx-auto w-full max-w-7xl px-4 pb-28 pt-12 sm:px-6 sm:pb-24 sm:pt-16 lg:px-8">
                        <div class="flex max-w-3xl flex-col gap-5">
                            @if (filled($slide['badge']))
                                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-gold-accent px-3 py-1 font-label text-label-md text-on-gold-accent">
                                    <x-public.icon name="sparkles" class="h-4 w-4" />
                                    {{ $slide['badge'] }}
                                </span>
                            @endif

                            @if ($loop->first)
                                <h1 class="text-shadow-hero text-balance font-headline text-display-lg-mobile text-light-on-primary sm:text-display-lg">
                                    {{ $slide['title'] }}
                                </h1>
                            @else
                                <h2 class="text-shadow-hero text-balance font-headline text-display-lg-mobile text-light-on-primary sm:text-display-lg">
                                    {{ $slide['title'] }}
                                </h2>
                            @endif

                            <p class="max-w-2xl text-pretty font-body text-body-lg text-light-on-primary-container">
                                {{ $slide['description'] }}
                            </p>

                            <div class="flex flex-wrap items-center gap-3 pt-2">
                                <a href="{{ $slide['primary_url'] }}" class="inline-flex items-center justify-center gap-2 rounded bg-gold-accent px-5 py-3 font-label text-label-lg text-on-gold-accent transition-colors duration-150 hover:bg-light-secondary-container sm:px-6">
                                    {{ $slide['primary_label'] }}
                                    <x-public.icon name="arrow-right" class="h-4 w-4" />
                                </a>
                                @if (filled($slide['secondary_label']) && filled($slide['secondary_url']))
                                    <a href="{{ $slide['secondary_url'] }}" class="inline-flex items-center justify-center gap-2 rounded border border-light-on-primary/40 px-5 py-3 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-light-primary-container sm:px-6">
                                        {{ $slide['secondary_label'] }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="absolute inset-x-0 bottom-6 z-20 mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-2" role="tablist" aria-label="Pilih slide hero">
                    @foreach ($heroSlides as $index => $slide)
                        <button type="button"
                                role="tab"
                                aria-label="Slide {{ $index + 1 }}"
                                :aria-selected="current === {{ $index }} ? 'true' : 'false'"
                                @click="go({{ $index }})"
                                class="h-2 rounded-full transition-all duration-150"
                                :class="current === {{ $index }} ? 'w-8 bg-gold-accent' : 'w-2.5 bg-light-on-primary/40 hover:bg-light-on-primary'"></button>
                    @endforeach
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" @click="previous()" aria-label="Slide sebelumnya" class="flex h-10 w-10 items-center justify-center rounded border border-light-on-primary/20 bg-light-primary-container/90 text-light-on-primary transition-colors duration-150 hover:bg-gold-accent hover:text-on-gold-accent">
                        <x-public.icon name="chevron-left" class="h-5 w-5" />
                    </button>
                    <button type="button" @click="next()" aria-label="Slide berikutnya" class="flex h-10 w-10 items-center justify-center rounded border border-light-on-primary/20 bg-light-primary-container/90 text-light-on-primary transition-colors duration-150 hover:bg-gold-accent hover:text-on-gold-accent">
                        <x-public.icon name="chevron-right" class="h-5 w-5" />
                    </button>
                </div>
            </div>
        </div>
    </section>
    @else
        <section aria-label="Sorotan Utama Kampus" class="bg-light-primary py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex max-w-3xl flex-col gap-4">
                    <span class="inline-flex w-fit items-center gap-2 rounded-full bg-gold-accent px-3 py-1 font-label text-label-md text-on-gold-accent">
                        <x-public.icon name="sparkles" class="h-4 w-4" />
                        {{ $institution['accreditation'] }}
                    </span>
                    <h1 class="text-balance font-headline text-display-lg-mobile text-light-on-primary sm:text-display-lg">
                        {{ $institution['name'] }}
                    </h1>
                    <p class="font-body text-body-lg text-light-on-primary-container">{{ $institution['tagline'] }}</p>
                </div>
            </div>
        </section>
    @endif

    {{-- Sambutan Pimpinan --}}
    <section class="border-b border-light-outline-variant bg-light-surface-container-lowest py-16">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-4">
                <div class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container">
                    <img src="{{ $rector['image'] }}"
                         alt="{{ $rector['name'] }}, {{ $rector['role'] }}"
                         class="h-96 w-full object-cover object-top"
                         loading="lazy">
                </div>
            </div>

            <div class="flex flex-col gap-5 lg:col-span-8">
                <div class="flex flex-col gap-2">
                    <span class="font-label text-label-md uppercase tracking-[0.14em] text-light-secondary">Sambutan Pimpinan</span>
                    <h2 class="text-balance font-headline text-headline-lg-mobile text-light-primary sm:text-headline-lg">
                        {{ $rector['greeting_title'] }}
                    </h2>
                </div>

                <blockquote class="max-w-3xl text-pretty font-body text-body-lg text-light-on-surface">
                    &ldquo;{{ $rector['quote'] }}&rdquo;
                </blockquote>

                <div class="flex flex-col gap-5 border-t border-light-outline-variant pt-4 xl:flex-row xl:items-center xl:justify-between">
                    <div class="flex flex-col">
                        <span class="font-title text-title-md text-light-primary">{{ $rector['name'] }}</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $rector['role'] }}</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-8 gap-y-4">
                        @foreach ($stats as $stat)
                            <div class="flex flex-col">
                                <span class="font-headline text-headline-md text-light-primary tabular-nums">{{ $stat['value'] }}</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">{{ $stat['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Berita Terkini & Pengumuman --}}
    <section class="bg-light-surface py-16">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:gap-8 lg:px-8">
            <div class="flex flex-col gap-6 lg:col-span-8">
                <x-public.section-heading eyebrow="Kabar Kampus" title="Berita Terkini">
                    <a href="{{ route('public.news.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:text-light-secondary">
                        Lihat Semua Berita
                        <x-public.icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </x-public.section-heading>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    @foreach ($latestNews as $article)
                        <x-public.news-card :article="$article" />
                    @endforeach
                </div>
            </div>

            <aside aria-label="Pengumuman Resmi" class="flex flex-col gap-6 lg:col-span-4">
                <div class="flex items-end justify-between gap-4">
                    <div class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md uppercase tracking-[0.14em] text-light-secondary">Informasi Resmi</span>
                        <h2 class="font-headline text-headline-md text-light-primary">Pengumuman</h2>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-light-surface-container-low text-light-primary" aria-hidden="true">
                        <x-public.icon name="megaphone" class="h-5 w-5" />
                    </span>
                </div>

                <div class="flex flex-col divide-y divide-light-outline-variant rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm">
                    @foreach ($announcements as $announcement)
                        @php
                            $badgeClasses = match ($announcement['variant']) {
                                'gold' => 'bg-gold-accent text-on-gold-accent',
                                'success' => 'bg-success-container text-on-success-container',
                                default => 'bg-light-surface-container-high text-light-on-surface',
                            };
                        @endphp
                        <article class="flex flex-col gap-2 p-5">
                            <div class="flex items-center justify-between gap-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-label text-label-md {{ $badgeClasses }}">
                                    {{ $announcement['badge'] }}
                                </span>
                                <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $announcement['date'] }}</span>
                            </div>
                            <h3 class="font-title text-title-md text-light-primary">{{ $announcement['title'] }}</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $announcement['excerpt'] }}</p>
                        </article>
                    @endforeach
                </div>
            </aside>
        </div>
    </section>

    {{-- Agenda Kegiatan Kampus --}}
    <section id="agenda" class="border-y border-light-outline-variant bg-light-surface-container-lowest py-16">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            <x-public.section-heading eyebrow="Kalender Akademik" title="Agenda Kegiatan Kampus">
                <a href="{{ route('public.events.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:text-light-secondary">
                    Lihat Semua Agenda
                    <x-public.icon name="arrow-right" class="h-4 w-4" />
                </a>
            </x-public.section-heading>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($events as $event)
                    <x-public.event-card :event="$event" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section id="program-studi" class="bg-light-surface py-16">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            <x-public.section-heading
                eyebrow="Pendidikan Berkualitas"
                title="Fakultas & Program Studi"
                description="Empat klaster keilmuan utama untuk jenjang sarjana dan magister yang terakreditasi nasional."
            >
                <a href="{{ route('public.study-programs') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:text-light-secondary">
                    Lihat Semua Program
                    <x-public.icon name="arrow-right" class="h-4 w-4" />
                </a>
            </x-public.section-heading>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($studyPrograms as $cluster)
                    <a href="{{ route('public.study-programs') }}" class="flex h-full flex-col justify-between gap-4 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-6 transition-all duration-150 hover:border-light-primary hover:shadow-md">
                        <div class="flex flex-col gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded bg-light-surface-container-low text-light-primary">
                                <x-public.icon :name="$cluster['icon']" class="h-6 w-6" />
                            </span>
                            <h3 class="font-title text-title-lg text-light-primary">{{ $cluster['name'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $cluster['summary'] }}</p>
                        </div>
                        <span class="inline-flex items-center gap-1 font-label text-label-md text-light-secondary">
                            {{ $cluster['program_count'] }} Program Studi
                            <x-public.icon name="arrow-up-right" class="h-4 w-4" />
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fasilitas Kampus --}}
    <section id="fasilitas" class="border-y border-light-outline-variant bg-light-surface-container-lowest py-16">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="flex flex-col gap-6 lg:col-span-6">
                <x-public.section-heading
                    eyebrow="Sarana Penunjang"
                    title="Fasilitas Kampus Modern"
                    description="Lingkungan belajar dirancang untuk mendukung kolaborasi riset, kenyamanan studi, dan pengembangan minat mahasiswa."
                />

                <div class="grid grid-cols-1 gap-4">
                    @foreach ($facilities as $facility)
                        <div class="flex items-start gap-4 rounded-md border border-light-outline-variant bg-light-surface p-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded bg-light-primary text-gold-accent">
                                <x-public.icon :name="$facility['icon']" class="h-5 w-5" />
                            </span>
                            <div class="flex flex-col gap-1">
                                <h3 class="font-title text-title-md text-light-primary">{{ $facility['name'] }}</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility['summary'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>
                    <a href="{{ route('public.facilities') }}" class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest px-5 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                        Lihat Semua Fasilitas
                        <x-public.icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-md border border-light-outline-variant shadow-sm">
                    <img src="{{ $facilityImage }}"
                         alt="Fasilitas Universitas Lentera Khatulistiwa"
                         class="h-80 w-full object-cover sm:h-[420px]"
                         loading="lazy">
                </div>
            </div>
        </div>
    </section>

    {{-- Testimoni --}}
    <section class="bg-light-surface py-16">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            <x-public.section-heading
                eyebrow="Suara Sivitas"
                title="Testimoni Alumni & Mahasiswa"
            />

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                @foreach ($testimonials as $testimonial)
                    <article class="flex flex-col justify-between gap-6 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-6 sm:p-8">
                        <div class="flex flex-col gap-4">
                            <x-public.icon name="quote" class="h-7 w-7 text-light-secondary" />
                            <p class="text-pretty font-body text-body-lg text-light-on-surface">
                                &ldquo;{{ $testimonial['quote'] }}&rdquo;
                            </p>
                        </div>

                        <div class="flex items-center gap-4 border-t border-light-outline-variant pt-4">
                            @if ($testimonial['photo'])
                                <img src="{{ $testimonial['photo'] }}" alt="{{ $testimonial['name'] }}" class="h-11 w-11 shrink-0 rounded-full object-cover" loading="lazy">
                            @else
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full font-title text-title-md {{ $testimonial['accent'] === 'gold' ? 'bg-gold-accent text-on-gold-accent' : 'bg-light-primary text-light-on-primary' }}">
                                    {{ $testimonial['initials'] }}
                                </div>
                            @endif
                            <div class="flex flex-col">
                                <span class="font-title text-title-md text-light-primary">{{ $testimonial['name'] }}</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">{{ $testimonial['meta'] }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
