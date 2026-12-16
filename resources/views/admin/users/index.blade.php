@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <header class="flex flex-col gap-2 border-b border-light-outline-variant pb-5">
            <span class="font-label text-label-md uppercase tracking-[0.14em] text-light-secondary">Administrasi</span>
            <h1 class="font-headline text-headline-md text-light-primary">Manajemen Pengguna</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Daftar akun admin dan editor yang memiliki akses ke panel administrasi portal.
            </p>
        </header>

        <section class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] border-collapse text-left">
                    <thead class="bg-light-surface-container-low">
                        <tr class="font-label text-label-md uppercase tracking-wide text-light-on-surface-variant">
                            <th scope="col" class="px-5 py-3.5">Nama</th>
                            <th scope="col" class="px-5 py-3.5">Email</th>
                            <th scope="col" class="px-5 py-3.5">Peran</th>
                            <th scope="col" class="px-5 py-3.5">Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-md text-light-on-surface">
                        @foreach ($users as $user)
                            <tr class="transition-colors duration-150 hover:bg-light-surface-container-low/60">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-light-primary font-title text-title-sm text-gold-accent">
                                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}
                                        </span>
                                        <span class="font-title text-title-sm text-light-primary">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-light-on-surface-variant">{{ $user->email }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 font-label text-label-md {{ $user->isAdmin() ? 'bg-gold-accent text-on-gold-accent' : 'bg-light-surface-container-high text-light-on-surface' }}">
                                        {{ $user->isAdmin() ? 'Admin' : 'Editor' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-light-on-surface-variant tabular-nums">{{ $user->created_at?->format('j M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="px-5 pb-5">
                    <x-public.pagination :paginator="$users" />
                </div>
            @endif
        </section>
    </div>
@endsection
