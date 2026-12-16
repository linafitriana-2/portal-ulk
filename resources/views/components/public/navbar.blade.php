@props(['institution'])

@php
    $navigation = [
        ['label' => 'Beranda', 'route' => 'public.home', 'active' => request()->routeIs('public.home')],
        ['label' => 'Profil', 'route' => 'public.profile', 'active' => request()->routeIs('public.profile')],
        ['label' => 'Program Studi', 'route' => 'public.study-programs', 'active' => request()->routeIs('public.study-programs')],
        ['label' => 'Fasilitas', 'route' => 'public.facilities', 'active' => request()->routeIs('public.facilities')],
        ['label' => 'Agenda', 'route' => 'public.events.index', 'active' => request()->routeIs('public.events.*')],
        ['label' => 'Berita', 'route' => 'public.news.index', 'active' => request()->routeIs('public.news.*')],
    ];
@endphp

<header x-data="{ open: false }" @keydown.escape.window="open = false" class="sticky top-0 z-40">
    <div class="hidden border-b border-light-primary-container bg-light-primary text-light-on-primary md:block">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-6 py-2 lg:px-8">
            <div class="flex items-center gap-6">
                <span class="inline-flex items-center gap-1.5 font-body text-body-sm text-light-on-primary-container">
                    <x-public.icon name="location" class="h-4 w-4 text-gold-accent" />
                    {{ $institution['address'] }}
                </span>
                <span class="inline-flex items-center gap-1.5 font-body text-body-sm text-light-on-primary-container">
                    <x-public.icon name="mail" class="h-4 w-4 text-gold-accent" />
                    {{ $institution['email'] }}
                </span>
            </div>
            <div class="flex items-center gap-5">
                <a href="{{ route('public.home') }}#sistem-informasi" class="font-label text-label-md text-light-on-primary-container transition-colors duration-150 hover:text-gold-accent">
                    Portal Akademik
                </a>
                <a href="#" title="Panel admin akan tersedia pada tahap berikutnya" class="inline-flex items-center gap-1.5 font-label text-label-md text-gold-accent transition-colors duration-150 hover:text-light-on-primary">
                    <x-public.icon name="shield-check" class="h-4 w-4" />
                    Login Admin
                </a>
            </div>
        </div>
    </div>

    <div class="border-b border-light-outline-variant bg-light-surface-container-lowest">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 sm:py-4 lg:px-8">
            <a href="{{ route('public.home') }}" class="flex min-w-0 items-center gap-2.5 sm:gap-3" aria-label="{{ $institution['name'] }} — Beranda">
                <x-public.logo class="h-10 w-10 shrink-0 sm:h-11 sm:w-11" />
                <span class="flex min-w-0 flex-col">
                    <span class="truncate font-headline text-title-md leading-tight text-light-primary sm:text-title-lg">
                        {{ $institution['name'] }}
                    </span>
                    <span class="hidden font-body text-body-sm text-light-on-surface-variant sm:block">
                        {{ $institution['tagline'] }}
                    </span>
                </span>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden items-center gap-6 xl:flex">
                @foreach ($navigation as $item)
                    <a href="{{ route($item['route']) }}"
                       @if ($item['active']) aria-current="page" @endif
                       class="border-b-2 py-1 font-label text-label-lg transition-colors duration-150 {{ $item['active'] ? 'border-gold-accent text-light-primary' : 'border-transparent text-light-on-surface-variant hover:border-light-outline-variant hover:text-light-primary' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="hidden shrink-0 items-center gap-3 xl:flex">
                <a href="{{ route('public.study-programs') }}" class="inline-flex items-center justify-center gap-2 rounded bg-gold-accent px-5 py-2.5 font-label text-label-lg text-on-gold-accent transition-colors duration-150 hover:bg-light-secondary-container">
                    Admisi 2027
                </a>
            </div>

            <button type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-menu"
                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-low text-light-primary transition-colors duration-150 hover:bg-light-surface-container xl:hidden">
                <span class="sr-only" x-text="open ? 'Tutup menu' : 'Buka menu'">Buka menu</span>
                <x-public.icon name="menu" class="h-6 w-6" x-show="!open" />
                <x-public.icon name="close" class="h-6 w-6" x-show="open" x-cloak />
            </button>
        </div>

        <div id="mobile-menu" x-show="open" x-cloak x-transition.opacity.duration.200ms class="border-t border-light-outline-variant bg-light-surface-container-lowest xl:hidden">
            <nav aria-label="Navigasi Mobile" class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-4 sm:px-6">
                @foreach ($navigation as $item)
                    <a href="{{ route($item['route']) }}"
                       @click="open = false"
                       @if ($item['active']) aria-current="page" @endif
                       class="flex items-center justify-between rounded px-4 py-3 font-label text-label-lg transition-colors duration-150 {{ $item['active'] ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-primary' }}">
                        {{ $item['label'] }}
                        <x-public.icon name="chevron-right" class="h-4 w-4 {{ $item['active'] ? 'text-gold-accent' : 'text-light-outline' }}" />
                    </a>
                @endforeach

                <div class="mt-3 border-t border-light-outline-variant pt-4">
                    <a href="{{ route('public.study-programs') }}" @click="open = false" class="flex w-full items-center justify-center rounded bg-gold-accent px-5 py-3 font-label text-label-lg text-on-gold-accent transition-colors duration-150 hover:bg-light-secondary-container">
                        Admisi 2027
                    </a>
                </div>
            </nav>
        </div>
    </div>
</header>
