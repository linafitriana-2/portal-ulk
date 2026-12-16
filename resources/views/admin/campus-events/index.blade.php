@extends('layouts.admin')

@section('title', 'Agenda Kegiatan Kampus')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <header class="flex flex-col gap-2 border-b border-light-outline-variant pb-5">
            <span class="font-label text-label-md uppercase tracking-[0.14em] text-light-secondary">Fitur Khas</span>
            <h1 class="font-headline text-headline-md text-light-primary">Agenda Kegiatan Kampus</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Daftar agenda kampus. Agenda aktif otomatis tampil di beranda dan halaman publik /agenda.
            </p>
        </header>

        <section class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] border-collapse text-left">
                    <thead class="bg-light-surface-container-low">
                        <tr class="font-label text-label-md uppercase tracking-wide text-light-on-surface-variant">
                            <th scope="col" class="px-5 py-3.5">Judul</th>
                            <th scope="col" class="px-5 py-3.5">Tanggal Mulai</th>
                            <th scope="col" class="px-5 py-3.5">Lokasi</th>
                            <th scope="col" class="px-5 py-3.5">Penyelenggara</th>
                            <th scope="col" class="px-5 py-3.5">Status</th>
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
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center font-body text-body-md text-light-on-surface-variant">
                                    Belum ada agenda kegiatan kampus.
                                </td>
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
