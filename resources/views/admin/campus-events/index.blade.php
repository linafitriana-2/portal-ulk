@extends('layouts.admin')

@section('title', 'Agenda Kegiatan Kampus')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <x-admin.page-header
            eyebrow="Fitur Khas"
            title="Agenda Kegiatan Kampus"
            description="Kelola agenda kampus. Agenda aktif otomatis tampil di beranda dan halaman publik /agenda serta dapat dibuka lewat slug unik."
        >
            <a href="{{ route('admin.campus-events.create') }}" class="inline-flex items-center gap-2 rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-light-primary-container">
                <x-public.icon name="plus" class="h-4 w-4" />
                Tambah Agenda
            </a>
        </x-admin.page-header>

        <x-admin.flash />

        <section class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm">
            <x-admin.search-form :action="route('admin.campus-events.index')" :search="$search" placeholder="Cari judul, lokasi, atau penyelenggara..." />

            <div class="overflow-x-auto">
                <table class="w-full min-w-[920px] border-collapse text-left">
                    <thead class="bg-light-surface-container-low">
                        <tr class="font-label text-label-md uppercase tracking-wide text-light-on-surface-variant">
                            <th scope="col" class="px-5 py-3.5">Judul</th>
                            <th scope="col" class="px-5 py-3.5">Tanggal Mulai</th>
                            <th scope="col" class="px-5 py-3.5">Lokasi</th>
                            <th scope="col" class="px-5 py-3.5">Penyelenggara</th>
                            <th scope="col" class="px-5 py-3.5">Status</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-md text-light-on-surface">
                        @forelse ($events as $event)
                            <tr class="transition-colors duration-150 hover:bg-light-surface-container-low/60">
                                <td class="px-5 py-4">
                                    <span class="block font-title text-title-sm text-light-primary">{{ $event->title }}</span>
                                    <span class="mt-0.5 block font-mono text-mono-sm text-light-on-surface-variant">{{ $event->slug }}</span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-light-on-surface-variant tabular-nums">
                                    {{ $event->start_date->format('j M Y') }}
                                    @if ($event->time)
                                        <span class="block font-body text-body-sm">{{ $event->time }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-light-on-surface-variant">{{ $event->location }}</td>
                                <td class="px-5 py-4 text-light-on-surface-variant">{{ $event->organizer }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 font-label text-label-md {{ $event->is_active ? 'bg-success-container text-on-success-container' : 'bg-light-surface-container-high text-light-on-surface' }}">
                                        {{ $event->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        @if ($event->is_active)
                                            <a href="{{ route('public.events.show', $event->slug) }}" target="_blank" rel="noopener" aria-label="Lihat agenda {{ $event->title }}" class="inline-flex h-9 w-9 items-center justify-center rounded bg-light-surface-container-low text-light-primary transition-colors duration-150 hover:bg-light-surface-container-high">
                                                <x-public.icon name="eye" class="h-4 w-4" />
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.campus-events.edit', $event) }}" aria-label="Edit agenda {{ $event->title }}" class="inline-flex h-9 w-9 items-center justify-center rounded bg-light-surface-container-low text-light-primary transition-colors duration-150 hover:bg-light-surface-container-high">
                                            <x-public.icon name="pencil" class="h-4 w-4" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.campus-events.destroy', $event) }}" onsubmit="return confirm('Hapus agenda ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus agenda {{ $event->title }}" class="inline-flex h-9 w-9 items-center justify-center rounded bg-light-error-container text-light-on-error-container transition-colors duration-150 hover:bg-light-error hover:text-light-on-error">
                                                <x-public.icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-light-on-surface-variant">Belum ada agenda kegiatan kampus.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($events->hasPages())
                <div class="px-5 pb-5">
                    <x-public.pagination :paginator="$events" />
                </div>
            @endif
        </section>
    </div>
@endsection
