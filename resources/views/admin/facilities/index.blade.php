@extends('layouts.admin')

@section('title', 'Fasilitas Kampus')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <x-admin.page-header
            eyebrow="Data Institusi"
            title="Fasilitas Kampus"
            description="Kelola informasi fasilitas kampus yang tampil di beranda dan halaman fasilitas publik."
        >
            <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center gap-2 rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-light-primary-container">
                <x-public.icon name="plus" class="h-4 w-4" />
                Tambah Fasilitas
            </a>
        </x-admin.page-header>

        <x-admin.flash />

        <section class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm">
            <x-admin.search-form :action="route('admin.facilities.index')" :search="$search" placeholder="Cari nama atau ringkasan fasilitas..." />

            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] border-collapse text-left">
                    <thead class="bg-light-surface-container-low">
                        <tr class="font-label text-label-md uppercase tracking-wide text-light-on-surface-variant">
                            <th scope="col" class="px-5 py-3.5">Fasilitas</th>
                            <th scope="col" class="px-5 py-3.5">Ikon</th>
                            <th scope="col" class="px-5 py-3.5">Urutan</th>
                            <th scope="col" class="px-5 py-3.5">Status</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-md text-light-on-surface">
                        @forelse ($facilities as $facility)
                            <tr class="transition-colors duration-150 hover:bg-light-surface-container-low/60">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($facility->image)
                                            <img src="{{ \App\Support\Media::url($facility->image) }}" alt="" class="h-12 w-20 shrink-0 rounded object-cover">
                                        @endif
                                        <div class="flex min-w-0 flex-col">
                                            <span class="font-title text-title-sm text-light-primary">{{ $facility->name }}</span>
                                            <span class="line-clamp-1 font-body text-body-sm text-light-on-surface-variant">{{ $facility->summary }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 font-mono text-mono-sm text-light-on-surface-variant">{{ $facility->icon }}</td>
                                <td class="px-5 py-4 tabular-nums text-light-on-surface-variant">{{ $facility->sort_order }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 font-label text-label-md {{ $facility->is_active ? 'bg-success-container text-on-success-container' : 'bg-light-surface-container-high text-light-on-surface' }}">
                                        {{ $facility->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.facilities.edit', $facility) }}" aria-label="Edit fasilitas {{ $facility->name }}" class="inline-flex h-9 w-9 items-center justify-center rounded bg-light-surface-container-low text-light-primary transition-colors duration-150 hover:bg-light-surface-container-high">
                                            <x-public.icon name="pencil" class="h-4 w-4" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('Hapus fasilitas ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus fasilitas {{ $facility->name }}" class="inline-flex h-9 w-9 items-center justify-center rounded bg-light-error-container text-light-on-error-container transition-colors duration-150 hover:bg-light-error hover:text-light-on-error">
                                                <x-public.icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-light-on-surface-variant">Belum ada fasilitas yang sesuai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($facilities->hasPages())
                <div class="px-5 pb-5">
                    <x-public.pagination :paginator="$facilities" />
                </div>
            @endif
        </section>
    </div>
@endsection
