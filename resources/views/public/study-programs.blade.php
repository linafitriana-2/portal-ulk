@extends('layouts.public')

@section('title', 'Program Studi')
@section('meta_description', 'Daftar fakultas dan program studi Universitas Lentera Khatulistiwa beserta jenjang dan akreditasinya.')

@section('content')
    <x-public.page-hero
        eyebrow="Pendidikan Berkualitas"
        title="Fakultas & Program Studi"
        description="Klaster keilmuan utama dengan {{ $totalPrograms }} program studi pilihan untuk jenjang sarjana dan magister."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('public.home')],
            ['label' => 'Program Studi'],
        ]"
    />

    <section class="bg-light-surface py-16">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            @forelse ($studyPrograms as $cluster)
                <article id="{{ \Illuminate\Support\Str::slug($cluster['name']) }}" class="grid scroll-mt-28 grid-cols-1 gap-6 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-6 shadow-sm sm:p-8 lg:grid-cols-12 lg:gap-8">
                    <div class="flex flex-col gap-4 lg:col-span-4">
                        <span class="flex h-12 w-12 items-center justify-center rounded bg-light-primary text-gold-accent">
                            <x-public.icon :name="$cluster['icon']" class="h-6 w-6" />
                        </span>
                        <div class="flex flex-col gap-2">
                            <span class="font-label text-label-md uppercase tracking-[0.14em] text-light-secondary">{{ $cluster['program_count'] }} Program Studi</span>
                            <h2 class="font-headline text-headline-md text-light-primary">{{ $cluster['name'] }}</h2>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $cluster['summary'] }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:col-span-8">
                        @foreach ($cluster['programs'] as $program)
                            <div class="flex items-center justify-between gap-4 rounded border border-light-outline-variant bg-light-surface px-4 py-3.5">
                                <div class="flex min-w-0 flex-col">
                                    <h3 class="font-title text-title-md text-light-primary">{{ $program['name'] }}</h3>
                                    <span class="font-body text-body-sm text-light-on-surface-variant">Jenjang {{ $program['degree'] }}</span>
                                </div>
                                <span class="shrink-0 rounded-full px-2.5 py-1 font-label text-label-md {{ $program['accreditation'] === 'Unggul' ? 'bg-gold-accent text-on-gold-accent' : 'bg-light-surface-container-high text-light-on-surface' }}">
                                    {{ $program['accreditation'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </article>
            @empty
                <div class="flex flex-col items-center gap-4 rounded-md border border-dashed border-light-outline-variant bg-light-surface-container-lowest px-6 py-14 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-light-surface-container-low text-light-primary">
                        <x-public.icon name="graduation-cap" class="h-6 w-6" />
                    </span>
                    <div class="flex flex-col gap-1">
                        <h2 class="font-headline text-headline-sm text-light-primary">Belum ada program studi</h2>
                        <p class="max-w-md font-body text-body-md text-light-on-surface-variant">Daftar program studi aktif akan tampil di halaman ini setelah ditambahkan oleh administrator.</p>
                    </div>
                </div>
            @endforelse

            <div class="flex flex-col items-start justify-between gap-4 rounded-md border border-light-outline-variant bg-light-primary p-6 text-light-on-primary sm:flex-row sm:items-center sm:p-8">
                <div class="flex flex-col gap-1">
                    <h2 class="font-headline text-headline-sm text-light-on-primary">Ingin mengenal fasilitas pendukung pembelajaran?</h2>
                    <p class="font-body text-body-md text-light-on-primary-container">Lihat sarana akademik dan layanan kampus yang tersedia bagi mahasiswa.</p>
                </div>
                <a href="{{ route('public.facilities') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded bg-gold-accent px-5 py-2.5 font-label text-label-lg text-on-gold-accent transition-colors duration-150 hover:bg-light-secondary-container">
                    Lihat Fasilitas
                    <x-public.icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        </div>
    </section>
@endsection
