@extends('layouts.public')

@section('title', 'Fasilitas')
@section('meta_description', 'Fasilitas kampus Universitas Lentera Khatulistiwa: perpustakaan, laboratorium, auditorium, klinik, dan ruang kolaborasi.')

@section('content')
    <x-public.page-hero
        eyebrow="Sarana Penunjang"
        title="Fasilitas Kampus Modern"
        description="Lingkungan belajar yang dirancang untuk mendukung kolaborasi riset, kenyamanan studi, layanan kesehatan, dan pengembangan minat mahasiswa."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('public.home')],
            ['label' => 'Fasilitas'],
        ]"
    />

    <section class="bg-light-surface py-16">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-6 px-4 sm:px-6 md:grid-cols-2 lg:px-8">
            @forelse ($facilities as $facility)
                @if ($loop->first)
                    <article class="grid overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm md:col-span-2 lg:grid-cols-2">
                        <div class="bg-light-surface-container">
                            <img src="{{ $facility['image'] }}"
                                 alt="{{ $facility['name'] }}"
                                 class="h-64 w-full object-cover lg:h-full lg:min-h-[360px]"
                                 loading="lazy">
                        </div>
                        <div class="flex flex-col justify-center gap-5 p-6 sm:p-8">
                            <span class="flex h-12 w-12 items-center justify-center rounded bg-light-primary text-gold-accent">
                                <x-public.icon :name="$facility['icon']" class="h-6 w-6" />
                            </span>
                            <div class="flex flex-col gap-2">
                                <span class="font-label text-label-md uppercase tracking-[0.14em] text-light-secondary">Fasilitas Utama</span>
                                <h2 class="font-headline text-headline-md text-light-primary">{{ $facility['name'] }}</h2>
                                <p class="font-body text-body-lg text-light-on-surface-variant">{{ $facility['summary'] }}</p>
                            </div>
                            <ul class="flex flex-col gap-2.5">
                                @foreach ($facility['features'] as $feature)
                                    <li class="flex items-start gap-2.5 font-body text-body-md text-light-on-surface">
                                        <x-public.icon name="check" class="mt-1 h-4 w-4 shrink-0 text-light-secondary" />
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </article>
                @else
                    <article class="flex h-full flex-col overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm">
                        <div class="bg-light-surface-container">
                            <img src="{{ $facility['image'] }}"
                                 alt="{{ $facility['name'] }}"
                                 class="h-52 w-full object-cover"
                                 loading="lazy">
                        </div>
                        <div class="flex flex-1 flex-col gap-4 p-6">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-light-surface-container-low text-light-primary">
                                    <x-public.icon :name="$facility['icon']" class="h-5 w-5" />
                                </span>
                                <h2 class="font-title text-title-lg text-light-primary">{{ $facility['name'] }}</h2>
                            </div>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility['summary'] }}</p>
                            <ul class="mt-auto flex flex-col gap-2 border-t border-light-outline-variant pt-4">
                                @foreach ($facility['features'] as $feature)
                                    <li class="flex items-start gap-2.5 font-body text-body-sm text-light-on-surface">
                                        <x-public.icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-light-secondary" />
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </article>
                @endif
            @empty
                <div class="flex flex-col items-center gap-4 rounded-md border border-dashed border-light-outline-variant bg-light-surface-container-lowest px-6 py-14 text-center md:col-span-2">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-light-surface-container-low text-light-primary">
                        <x-public.icon name="building" class="h-6 w-6" />
                    </span>
                    <div class="flex flex-col gap-1">
                        <h2 class="font-headline text-headline-sm text-light-primary">Belum ada fasilitas</h2>
                        <p class="max-w-md font-body text-body-md text-light-on-surface-variant">Informasi fasilitas kampus aktif akan tampil di halaman ini setelah ditambahkan oleh administrator.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </section>
@endsection
