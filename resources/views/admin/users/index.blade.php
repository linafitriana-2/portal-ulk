@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <x-admin.page-header
            eyebrow="Administrasi"
            title="Manajemen Pengguna"
            description="Kelola akun admin dan editor yang memiliki akses ke panel administrasi portal."
        >
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-light-primary-container">
                <x-public.icon name="plus" class="h-4 w-4" />
                Tambah Pengguna
            </a>
        </x-admin.page-header>

        <x-admin.flash />

        <section class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm">
            <x-admin.search-form :action="route('admin.users.index')" :search="$search" placeholder="Cari nama atau email..." />

            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] border-collapse text-left">
                    <thead class="bg-light-surface-container-low">
                        <tr class="font-label text-label-md uppercase tracking-wide text-light-on-surface-variant">
                            <th scope="col" class="px-5 py-3.5">Nama</th>
                            <th scope="col" class="px-5 py-3.5">Email</th>
                            <th scope="col" class="px-5 py-3.5">Peran</th>
                            <th scope="col" class="px-5 py-3.5">Terdaftar</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-md text-light-on-surface">
                        @forelse ($users as $user)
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
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.users.edit', $user) }}" aria-label="Edit pengguna {{ $user->name }}" class="inline-flex h-9 w-9 items-center justify-center rounded bg-light-surface-container-low text-light-primary transition-colors duration-150 hover:bg-light-surface-container-high">
                                            <x-public.icon name="pencil" class="h-4 w-4" />
                                        </a>
                                        @if (! $user->is(auth()->user()))
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" aria-label="Hapus pengguna {{ $user->name }}" class="inline-flex h-9 w-9 items-center justify-center rounded bg-light-error-container text-light-on-error-container transition-colors duration-150 hover:bg-light-error hover:text-light-on-error">
                                                    <x-public.icon name="trash" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-light-on-surface-variant">Belum ada pengguna yang sesuai.</td>
                            </tr>
                        @endforelse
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
