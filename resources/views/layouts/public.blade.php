<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') — {{ $institution['name'] }}</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi '.$institution['name'].' — informasi akademik, berita, agenda kegiatan kampus, program studi, dan fasilitas.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface font-body text-light-on-surface antialiased">
    <a href="#konten-utama" class="sr-only z-50 rounded bg-gold-accent px-4 py-2 font-label text-label-lg text-on-gold-accent focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
        Lewati ke konten utama
    </a>

    <div class="flex min-h-screen flex-col">
        <x-public.navbar :institution="$institution" />

        <main id="konten-utama" tabindex="-1" class="flex-1">
            @yield('content')
        </main>

        <x-public.footer :institution="$institution" :link-groups="$linkGroups ?? []" />
    </div>

    @stack('scripts')
</body>
</html>
