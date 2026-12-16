@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <header class="flex flex-col gap-2 border-b border-light-outline-variant pb-5">
            <h1 class="font-headline text-headline-md text-light-primary">Dashboard Portal</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Ringkasan publikasi dan aktivitas portal Universitas Lentera Khatulistiwa.
            </p>
        </header>

        <section aria-label="Ringkasan Statistik" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="flex flex-col gap-2 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-sm">
                <span class="font-label text-label-md uppercase tracking-wide text-light-on-surface-variant">Berita</span>
                <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stats['news'] }}</span>
                <span class="font-body text-body-sm text-light-on-surface-variant">Berita terpublikasi di portal</span>
            </article>

            <article class="flex flex-col gap-2 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-sm">
                <span class="font-label text-label-md uppercase tracking-wide text-light-on-surface-variant">Pengumuman</span>
                <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stats['announcements'] }}</span>
                <span class="font-body text-body-sm text-light-on-surface-variant">Pengumuman resmi kampus</span>
            </article>

            <article class="flex flex-col gap-2 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-sm">
                <span class="font-label text-label-md uppercase tracking-wide text-light-on-surface-variant">Agenda Aktif</span>
                <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stats['activeEvents'] }}</span>
                <span class="font-body text-body-sm text-light-on-surface-variant">Tampil di beranda dan /agenda</span>
            </article>

            @if ($stats['users'] !== null)
                <article class="flex flex-col gap-2 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-sm">
                    <span class="font-label text-label-md uppercase tracking-wide text-light-on-surface-variant">Pengguna</span>
                    <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stats['users'] }}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Admin dan editor terdaftar</span>
                </article>
            @endif
        </section>

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            <section class="flex flex-col gap-4 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-sm xl:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-col gap-1">
                        <span class="font-label text-label-md uppercase tracking-[0.14em] text-light-secondary">Kalender Kampus</span>
                        <h2 class="font-headline text-headline-sm text-light-primary">Agenda Aktif Terdekat</h2>
                    </div>

                    @can('viewAny', App\Models\CampusEvent::class)
                        <a href="{{ route('admin.campus-events.index') }}" class="font-label text-label-md text-light-primary transition-colors duration-150 hover:text-light-secondary">
                            Kelola Agenda
                        </a>
                    @endcan
                </div>

                @if ($recentEvents->count())
                    <ul class="flex flex-col divide-y divide-light-outline-variant">
                        @foreach ($recentEvents as $event)
                            <li class="flex items-start gap-4 py-3 first:pt-0 last:pb-0">
                                <span class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded bg-light-primary text-light-on-primary">
                                    <span class="font-headline text-title-md leading-none tabular-nums">{{ $event->start_date->format('j') }}</span>
                                    <span class="font-label text-label-sm uppercase text-gold-accent">{{ $event->start_date->format('M') }}</span>
                                </span>
                                <div class="flex min-w-0 flex-col gap-1">
                                    <span class="font-title text-title-sm text-light-primary">{{ $event->title }}</span>
                                    <span class="font-body text-body-sm text-light-on-surface-variant">{{ $event->location }} · {{ $event->organizer }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="font-body text-body-md text-light-on-surface-variant">Belum ada agenda aktif.</p>
                @endif
            </section>

            <section class="flex flex-col gap-4 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-sm">
                <div class="flex flex-col gap-1">
                    <span class="font-label text-label-md uppercase tracking-[0.14em] text-light-secondary">Akses Cepat</span>
                    <h2 class="font-headline text-headline-sm text-light-primary">Menu Utama</h2>
                </div>

                <div class="flex flex-col gap-3">
                    @can('viewAny', App\Models\Post::class)
                        <a href="{{ route('admin.news.index') }}" class="flex items-center gap-3 rounded border border-light-outline-variant bg-light-surface p-4 transition-colors duration-150 hover:border-light-primary">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-light-surface-container-low text-light-primary">
                                <x-public.icon name="newspaper" class="h-5 w-5" />
                            </span>
                            <span class="flex flex-col">
                                <span class="font-title text-title-sm text-light-primary">Kelola Berita</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">Tulis dan terbitkan berita kampus</span>
                            </span>
                        </a>

                        <a href="{{ route('admin.announcements.index') }}" class="flex items-center gap-3 rounded border border-light-outline-variant bg-light-surface p-4 transition-colors duration-150 hover:border-light-primary">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-light-surface-container-low text-light-primary">
                                <x-public.icon name="megaphone" class="h-5 w-5" />
                            </span>
                            <span class="flex flex-col">
                                <span class="font-title text-title-sm text-light-primary">Pengumuman</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">Kelola informasi resmi kampus</span>
                            </span>
                        </a>
                    @endcan

                    @can('viewAny', App\Models\User::class)
                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 rounded border border-light-outline-variant bg-light-surface p-4 transition-colors duration-150 hover:border-light-primary">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-light-surface-container-low text-light-primary">
                                <x-public.icon name="users" class="h-5 w-5" />
                            </span>
                            <span class="flex flex-col">
                                <span class="font-title text-title-sm text-light-primary">Manajemen Pengguna</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">Kelola akun admin dan editor</span>
                            </span>
                        </a>
                    @endcan

                    @can('viewAny', App\Models\CampusEvent::class)
                        <a href="{{ route('admin.campus-events.index') }}" class="flex items-center gap-3 rounded border border-light-outline-variant bg-light-surface p-4 transition-colors duration-150 hover:border-light-primary">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-light-surface-container-low text-light-primary">
                                <x-public.icon name="calendar" class="h-5 w-5" />
                            </span>
                            <span class="flex flex-col">
                                <span class="font-title text-title-sm text-light-primary">Agenda Kegiatan Kampus</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">Kelola agenda dan status tampil</span>
                            </span>
                        </a>
                    @endcan

                    @can('viewAny', App\Models\HeroSlide::class)
                        <a href="{{ route('admin.hero-slides.index') }}" class="flex items-center gap-3 rounded border border-light-outline-variant bg-light-surface p-4 transition-colors duration-150 hover:border-light-primary">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-light-surface-container-low text-light-primary">
                                <x-public.icon name="image" class="h-5 w-5" />
                            </span>
                            <span class="flex flex-col">
                                <span class="font-title text-title-sm text-light-primary">Hero Slider</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">Atur sorotan utama beranda</span>
                            </span>
                        </a>
                    @endcan

                    @can('viewAny', App\Models\Page::class)
                        <a href="{{ route('admin.pages.index') }}" class="flex items-center gap-3 rounded border border-light-outline-variant bg-light-surface p-4 transition-colors duration-150 hover:border-light-primary">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-light-surface-container-low text-light-primary">
                                <x-public.icon name="file-text" class="h-5 w-5" />
                            </span>
                            <span class="flex flex-col">
                                <span class="font-title text-title-sm text-light-primary">Halaman Statis</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">Sambutan, visi-misi, dan profil</span>
                            </span>
                        </a>
                    @endcan

                    @can('viewAny', App\Models\StudyProgram::class)
                        <a href="{{ route('admin.study-programs.index') }}" class="flex items-center gap-3 rounded border border-light-outline-variant bg-light-surface p-4 transition-colors duration-150 hover:border-light-primary">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-light-surface-container-low text-light-primary">
                                <x-public.icon name="graduation-cap" class="h-5 w-5" />
                            </span>
                            <span class="flex flex-col">
                                <span class="font-title text-title-sm text-light-primary">Program Studi</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">Kelola fakultas dan program studi</span>
                            </span>
                        </a>
                    @endcan

                    @can('viewAny', App\Models\Facility::class)
                        <a href="{{ route('admin.facilities.index') }}" class="flex items-center gap-3 rounded border border-light-outline-variant bg-light-surface p-4 transition-colors duration-150 hover:border-light-primary">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-light-surface-container-low text-light-primary">
                                <x-public.icon name="building" class="h-5 w-5" />
                            </span>
                            <span class="flex flex-col">
                                <span class="font-title text-title-sm text-light-primary">Fasilitas</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">Sarana dan prasarana kampus</span>
                            </span>
                        </a>
                    @endcan

                    @can('viewAny', App\Models\Testimonial::class)
                        <a href="{{ route('admin.testimonials.index') }}" class="flex items-center gap-3 rounded border border-light-outline-variant bg-light-surface p-4 transition-colors duration-150 hover:border-light-primary">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-light-surface-container-low text-light-primary">
                                <x-public.icon name="quote" class="h-5 w-5" />
                            </span>
                            <span class="flex flex-col">
                                <span class="font-title text-title-sm text-light-primary">Testimoni</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">Kutipan alumni dan mahasiswa</span>
                            </span>
                        </a>
                    @endcan

                    @can('viewAny', App\Models\SiteLink::class)
                        <a href="{{ route('admin.site-links.index') }}" class="flex items-center gap-3 rounded border border-light-outline-variant bg-light-surface p-4 transition-colors duration-150 hover:border-light-primary">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-light-surface-container-low text-light-primary">
                                <x-public.icon name="link" class="h-5 w-5" />
                            </span>
                            <span class="flex flex-col">
                                <span class="font-title text-title-sm text-light-primary">Tautan Footer</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">Sistem informasi dan layanan</span>
                            </span>
                        </a>
                    @endcan

                    <a href="{{ route('public.home') }}" class="flex items-center gap-3 rounded border border-light-outline-variant bg-light-surface p-4 transition-colors duration-150 hover:border-light-primary">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-light-surface-container-low text-light-primary">
                            <x-public.icon name="globe" class="h-5 w-5" />
                        </span>
                        <span class="flex flex-col">
                            <span class="font-title text-title-sm text-light-primary">Portal Publik</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Lihat tampilan halaman publik</span>
                        </span>
                    </a>
                </div>
            </section>
        </div>
    </div>
@endsection
