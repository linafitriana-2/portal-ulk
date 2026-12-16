@extends('layouts.public')

@section('title', 'Agenda Kegiatan Kampus')
@section('meta_description', 'Agenda kegiatan kampus Universitas Lentera Khatulistiwa: simposium, expo inovasi, kuliah umum, dan kegiatan akademik lainnya.')

@section('content')
    <x-public.page-hero
        eyebrow="Kalender Akademik"
        title="Agenda Kegiatan Kampus"
        description="Jadwal kegiatan akademik, riset, kemahasiswaan, dan layanan kampus yang aktif diselenggarakan di Universitas Lentera Khatulistiwa."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('public.home')],
            ['label' => 'Agenda'],
        ]"
    />

    <section class="bg-light-surface py-12 sm:py-16">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-2 border-b border-light-outline-variant pb-5 sm:flex-row sm:items-end sm:justify-between">
                <div class="flex flex-col gap-1">
                    <h2 class="font-headline text-headline-sm text-light-primary">Agenda Aktif</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Pilih agenda untuk melihat informasi lengkap mengenai waktu, lokasi, dan penyelenggara.</p>
                </div>
                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-light-surface-container-low px-3 py-1.5 font-label text-label-md text-light-primary tabular-nums">
                    <x-public.icon name="calendar" class="h-4 w-4 text-light-secondary" />
                    {{ count($events) }} agenda tersedia
                </span>
            </div>

            @if (count($events))
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($events as $event)
                        <x-public.event-card :event="$event" :show-poster="true" />
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center gap-4 rounded-md border border-dashed border-light-outline-variant bg-light-surface-container-lowest px-6 py-14 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-light-surface-container-low text-light-primary">
                        <x-public.icon name="calendar" class="h-6 w-6" />
                    </span>
                    <div class="flex flex-col gap-1">
                        <h2 class="font-headline text-headline-sm text-light-primary">Belum ada agenda aktif</h2>
                        <p class="max-w-md font-body text-body-md text-light-on-surface-variant">Silakan kunjungi kembali halaman ini untuk melihat pembaruan agenda kegiatan kampus berikutnya.</p>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
