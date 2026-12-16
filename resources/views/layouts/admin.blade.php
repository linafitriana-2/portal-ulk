@php
    $adminUser = auth()->user();
    $adminInitial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($adminUser->name ?? 'A', 0, 1));
    $roleLabel = $adminUser?->isAdmin() ? 'Administrator' : 'Editor';
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin') — Universitas Lentera Khatulistiwa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface font-body text-light-on-surface antialiased" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    <a href="#konten-admin" class="sr-only z-50 rounded bg-gold-accent px-4 py-2 font-label text-label-lg text-on-gold-accent focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
        Lewati ke konten utama
    </a>

    <div class="min-h-screen lg:flex">
        <div x-show="sidebarOpen"
             x-cloak
             @click="sidebarOpen = false"
             class="fixed inset-0 z-30 bg-light-primary/50 lg:hidden"
             aria-hidden="true"></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 flex-col justify-between bg-light-primary text-light-on-primary transition-transform duration-300 ease-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
               aria-label="Menu Admin">
            <div class="flex flex-col gap-8 overflow-y-auto p-6">
                <div class="flex items-center justify-between gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <x-public.logo variant="dark" class="h-10 w-10 shrink-0" />
                        <span class="flex flex-col">
                            <span class="font-headline text-title-md leading-tight text-light-on-primary">Panel Admin</span>
                            <span class="font-body text-body-sm text-light-on-primary-container">Lentera Khatulistiwa</span>
                        </span>
                    </a>
                    <button type="button" @click="sidebarOpen = false" class="flex h-9 w-9 items-center justify-center rounded text-light-on-primary-container hover:bg-light-primary-container lg:hidden" aria-label="Tutup menu">
                        <x-public.icon name="close" class="h-5 w-5" />
                    </button>
                </div>

                @php
                    $navLinkClass = fn (string $pattern): string => request()->routeIs($pattern)
                        ? 'flex items-center gap-3 rounded px-3.5 py-2.5 font-label text-label-lg transition-colors duration-150 bg-gold-accent text-on-gold-accent'
                        : 'flex items-center gap-3 rounded px-3.5 py-2.5 font-label text-label-lg transition-colors duration-150 text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary';
                    $navGroupClass = 'px-3.5 pt-3 pb-1 font-label text-label-sm uppercase tracking-[0.16em] text-light-on-primary-container/70';
                @endphp

                <nav class="flex flex-col gap-1" aria-label="Navigasi Panel Admin">
                    <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif class="{{ $navLinkClass('admin.dashboard') }}">
                        <x-public.icon name="layout-dashboard" class="h-5 w-5" />
                        <span>Dashboard</span>
                    </a>

                    <span class="{{ $navGroupClass }}">Konten</span>

                    @can('viewAny', App\Models\Post::class)
                        <a href="{{ route('admin.news.index') }}" @if (request()->routeIs('admin.news.*')) aria-current="page" @endif class="{{ $navLinkClass('admin.news.*') }}">
                            <x-public.icon name="newspaper" class="h-5 w-5" />
                            <span>Kelola Berita</span>
                        </a>
                        <a href="{{ route('admin.announcements.index') }}" @if (request()->routeIs('admin.announcements.*')) aria-current="page" @endif class="{{ $navLinkClass('admin.announcements.*') }}">
                            <x-public.icon name="megaphone" class="h-5 w-5" />
                            <span>Pengumuman</span>
                        </a>
                    @endcan

                    @can('viewAny', App\Models\CampusEvent::class)
                        <a href="{{ route('admin.campus-events.index') }}" @if (request()->routeIs('admin.campus-events.*')) aria-current="page" @endif class="{{ $navLinkClass('admin.campus-events.*') }}">
                            <x-public.icon name="calendar" class="h-5 w-5" />
                            <span>Agenda Kegiatan Kampus</span>
                        </a>
                    @endcan

                    @if (auth()->user()?->isAdmin())
                        <a href="{{ route('admin.hero-slides.index') }}" @if (request()->routeIs('admin.hero-slides.*')) aria-current="page" @endif class="{{ $navLinkClass('admin.hero-slides.*') }}">
                            <x-public.icon name="image" class="h-5 w-5" />
                            <span>Hero Slider</span>
                        </a>
                        <a href="{{ route('admin.pages.index') }}" @if (request()->routeIs('admin.pages.*')) aria-current="page" @endif class="{{ $navLinkClass('admin.pages.*') }}">
                            <x-public.icon name="file-text" class="h-5 w-5" />
                            <span>Profil, Sambutan &amp; Visi-Misi</span>
                        </a>

                        <span class="{{ $navGroupClass }}">Institusi</span>

                        <a href="{{ route('admin.study-programs.index') }}" @if (request()->routeIs('admin.study-programs.*')) aria-current="page" @endif class="{{ $navLinkClass('admin.study-programs.*') }}">
                            <x-public.icon name="graduation-cap" class="h-5 w-5" />
                            <span>Program Studi</span>
                        </a>
                        <a href="{{ route('admin.facilities.index') }}" @if (request()->routeIs('admin.facilities.*')) aria-current="page" @endif class="{{ $navLinkClass('admin.facilities.*') }}">
                            <x-public.icon name="building" class="h-5 w-5" />
                            <span>Fasilitas</span>
                        </a>
                        <a href="{{ route('admin.testimonials.index') }}" @if (request()->routeIs('admin.testimonials.*')) aria-current="page" @endif class="{{ $navLinkClass('admin.testimonials.*') }}">
                            <x-public.icon name="quote" class="h-5 w-5" />
                            <span>Testimoni</span>
                        </a>
                        <a href="{{ route('admin.site-links.index') }}" @if (request()->routeIs('admin.site-links.*')) aria-current="page" @endif class="{{ $navLinkClass('admin.site-links.*') }}">
                            <x-public.icon name="link" class="h-5 w-5" />
                            <span>Tautan Situs</span>
                        </a>

                        <span class="{{ $navGroupClass }}">Administrasi</span>

                        <a href="{{ route('admin.users.index') }}" @if (request()->routeIs('admin.users.*')) aria-current="page" @endif class="{{ $navLinkClass('admin.users.*') }}">
                            <x-public.icon name="users" class="h-5 w-5" />
                            <span>Manajemen Pengguna</span>
                        </a>
                    @endif
                </nav>
            </div>

            <div class="flex flex-col gap-4 border-t border-light-primary-container p-6">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gold-accent font-title text-title-md text-on-gold-accent">
                        {{ $adminInitial }}
                    </div>
                    <div class="flex min-w-0 flex-col">
                        <span class="truncate font-title text-title-sm text-light-on-primary">{{ $adminUser?->name }}</span>
                        <span class="font-body text-body-sm text-light-on-primary-container">{{ $roleLabel }}</span>
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <a href="{{ route('public.home') }}" class="inline-flex items-center gap-2 font-label text-label-md text-light-on-primary-container transition-colors duration-150 hover:text-gold-accent">
                        <x-public.icon name="external-link" class="h-4 w-4" />
                        Lihat Portal Publik
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 font-label text-label-md text-light-on-primary-container transition-colors duration-150 hover:text-gold-accent">
                            <x-public.icon name="log-out" class="h-4 w-4" />
                            Keluar Sesi
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex items-center justify-between gap-4 border-b border-light-outline-variant bg-light-surface-container-lowest px-4 py-3 lg:hidden">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <x-public.logo class="h-8 w-8" />
                    <span class="font-headline text-title-md text-light-primary">Panel Admin</span>
                </a>
                <button type="button" @click="sidebarOpen = true" class="flex h-10 w-10 items-center justify-center rounded border border-light-outline-variant text-light-primary" aria-label="Buka menu">
                    <x-public.icon name="menu" class="h-5 w-5" />
                </button>
            </header>

            <main id="konten-admin" tabindex="-1" class="flex-1">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
