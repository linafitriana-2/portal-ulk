<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login Admin') — Universitas Lentera Khatulistiwa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface font-body text-light-on-surface antialiased">
    <div class="flex min-h-screen flex-col justify-between">
        <div class="h-2 w-full bg-light-primary" aria-hidden="true"></div>

        <main class="flex flex-1 items-center justify-center px-4 py-10 sm:px-6 sm:py-12">
            @yield('content')
        </main>

        <footer class="px-4 py-5 text-center font-body text-body-sm text-light-on-surface-variant">
            &copy; {{ date('Y') }} Universitas Lentera Khatulistiwa · Sistem Informasi Terpadu
        </footer>
    </div>
</body>
</html>
