@extends('layouts.public')

@section('title', $event['title'])
@section('meta_description', $event['excerpt'])

@section('content')
    <div class="border-b border-light-outline-variant bg-light-surface-container-lowest">
        <nav aria-label="Breadcrumb" class="mx-auto flex max-w-7xl flex-wrap items-center gap-1.5 px-4 py-4 font-body text-body-sm text-light-on-surface-variant sm:px-6 lg:px-8">
            <a href="{{ route('public.home') }}" class="transition-colors duration-150 hover:text-light-primary">Beranda</a>
            <x-public.icon name="chevron-right" class="h-3.5 w-3.5" />
            <a href="{{ route('public.events.index') }}" class="transition-colors duration-150 hover:text-light-primary">Agenda</a>
            <x-public.icon name="chevron-right" class="h-3.5 w-3.5" />
            <span aria-current="page" class="line-clamp-1 font-medium text-light-primary">{{ $event['title'] }}</span>
        </nav>
    </div>

    <section class="bg-light-surface py-10 sm:py-14">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <article class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm lg:col-span-8">
                <div class="flex flex-col gap-5 p-5 sm:p-8">
                    <div class="flex flex-col gap-4">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-gold-accent px-3 py-1 font-label text-label-md text-on-gold-accent">
                                <x-public.icon name="calendar" class="h-4 w-4" />
                                Agenda Kegiatan Kampus
                            </span>
                            <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $event['date_label'] }}</span>
                        </div>

                        <h1 class="text-balance font-headline text-headline-lg-mobile text-light-primary sm:text-headline-lg">
                            {{ $event['title'] }}
                        </h1>
                        <p class="max-w-3xl text-pretty font-body text-body-lg text-light-on-surface-variant">{{ $event['excerpt'] }}</p>
                    </div>

                    <figure class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container">
                        <img src="{{ asset($event['poster']) }}"
                             alt="Poster {{ $event['title'] }}"
                             class="h-64 w-full object-cover sm:h-96"
                             fetchpriority="high">
                    </figure>

                    <div class="flex flex-col gap-4 font-body text-body-lg text-light-on-surface">
                        <h2 class="font-headline text-headline-sm text-light-primary">Tentang Kegiatan</h2>
                        @foreach ($event['description'] as $paragraph)
                            <p class="text-pretty">{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-light-outline-variant pt-5">
                        <a href="{{ route('public.events.index') }}" class="inline-flex items-center gap-2 font-label text-label-lg text-light-primary transition-colors duration-150 hover:text-light-secondary">
                            <x-public.icon name="arrow-left" class="h-4 w-4" />
                            Kembali ke Daftar Agenda
                        </a>
                    </div>
                </div>
            </article>

            <aside class="flex flex-col gap-6 lg:col-span-4">
                <div class="flex flex-col gap-4 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-sm sm:p-6">
                    <h2 class="font-headline text-headline-sm text-light-primary">Informasi Kegiatan</h2>

                    <dl class="flex flex-col divide-y divide-light-outline-variant">
                        <div class="flex items-start gap-3 py-3 first:pt-0">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-light-surface-container-low text-light-primary">
                                <x-public.icon name="calendar" class="h-4 w-4" />
                            </span>
                            <div class="flex flex-col">
                                <dt class="font-label text-label-md uppercase tracking-wide text-light-secondary">Tanggal Mulai</dt>
                                <dd class="font-body text-body-md text-light-on-surface">{{ $event['date_label'] }}</dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 py-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-light-surface-container-low text-light-primary">
                                <x-public.icon name="clock" class="h-4 w-4" />
                            </span>
                            <div class="flex flex-col">
                                <dt class="font-label text-label-md uppercase tracking-wide text-light-secondary">Waktu</dt>
                                <dd class="font-body text-body-md text-light-on-surface">{{ $event['time'] }}</dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 py-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-light-surface-container-low text-light-primary">
                                <x-public.icon name="map-pin" class="h-4 w-4" />
                            </span>
                            <div class="flex flex-col">
                                <dt class="font-label text-label-md uppercase tracking-wide text-light-secondary">Lokasi</dt>
                                <dd class="font-body text-body-md text-light-on-surface">{{ $event['location'] }}</dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 py-3 last:pb-0">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-light-surface-container-low text-light-primary">
                                <x-public.icon name="users" class="h-4 w-4" />
                            </span>
                            <div class="flex flex-col">
                                <dt class="font-label text-label-md uppercase tracking-wide text-light-secondary">Penyelenggara</dt>
                                <dd class="font-body text-body-md text-light-on-surface">{{ $event['organizer'] }}</dd>
                            </div>
                        </div>
                    </dl>
                </div>

                @if (count($otherEvents))
                    <div class="flex flex-col gap-4">
                        <h2 class="font-headline text-headline-sm text-light-primary">Agenda Lainnya</h2>

                        <div class="flex flex-col gap-3">
                            @foreach ($otherEvents as $other)
                                <a href="{{ route('public.events.show', $other['slug']) }}" class="group flex items-start gap-3 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-4 shadow-sm transition-all duration-150 hover:border-light-primary hover:shadow-md">
                                    <span class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded bg-light-primary text-light-on-primary">
                                        <span class="font-headline text-title-md leading-none tabular-nums">{{ $other['day'] }}</span>
                                        <span class="font-label text-label-sm uppercase text-gold-accent">{{ $other['month_short'] }}</span>
                                    </span>
                                    <span class="flex min-w-0 flex-col gap-1">
                                        <span class="font-title text-title-sm text-light-primary transition-colors duration-150 group-hover:text-light-secondary">{{ $other['title'] }}</span>
                                        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $other['location'] }}</span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </section>
@endsection
