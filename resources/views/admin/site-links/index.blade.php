@extends('layouts.admin')

@section('title', 'Tautan Situs')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <x-admin.page-header
            eyebrow="Konten Footer"
            title="Tautan Situs"
            description="Kelola tautan sistem informasi dan layanan yang tampil pada footer portal publik."
        >
            <a href="{{ route('admin.site-links.create') }}" class="inline-flex items-center gap-2 rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-light-primary-container">
                <x-public.icon name="plus" class="h-4 w-4" />
                Tambah Tautan
            </a>
        </x-admin.page-header>

        <x-admin.flash />

        <section class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm">
            <x-admin.search-form :action="route('admin.site-links.index')" :search="$search" placeholder="Cari label, URL, atau grup tautan..." />

            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] border-collapse text-left">
                    <thead class="bg-light-surface-container-low">
                        <tr class="font-label text-label-md uppercase tracking-wide text-light-on-surface-variant">
                            <th scope="col" class="px-5 py-3.5">Label</th>
                            <th scope="col" class="px-5 py-3.5">Grup</th>
                            <th scope="col" class="px-5 py-3.5">URL</th>
                            <th scope="col" class="px-5 py-3.5">Urutan</th>
                            <th scope="col" class="px-5 py-3.5">Status</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-md text-light-on-surface">
                        @forelse ($links as $link)
                            <tr class="transition-colors duration-150 hover:bg-light-surface-container-low/60">
                                <td class="px-5 py-4 font-title text-title-sm text-light-primary">{{ $link->label }}</td>
                                <td class="px-5 py-4 font-mono text-mono-sm text-light-on-surface-variant">{{ $link->group_name }}</td>
                                <td class="px-5 py-4 max-w-xs truncate text-light-on-surface-variant">{{ $link->url }}</td>
                                <td class="px-5 py-4 tabular-nums text-light-on-surface-variant">{{ $link->sort_order }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 font-label text-label-md {{ $link->is_active ? 'bg-success-container text-on-success-container' : 'bg-light-surface-container-high text-light-on-surface' }}">
                                        {{ $link->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.site-links.edit', $link) }}" aria-label="Edit tautan {{ $link->label }}" class="inline-flex h-9 w-9 items-center justify-center rounded bg-light-surface-container-low text-light-primary transition-colors duration-150 hover:bg-light-surface-container-high">
                                            <x-public.icon name="pencil" class="h-4 w-4" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.site-links.destroy', $link) }}" onsubmit="return confirm('Hapus tautan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus tautan {{ $link->label }}" class="inline-flex h-9 w-9 items-center justify-center rounded bg-light-error-container text-light-on-error-container transition-colors duration-150 hover:bg-light-error hover:text-light-on-error">
                                                <x-public.icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-light-on-surface-variant">Belum ada tautan yang sesuai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($links->hasPages())
                <div class="px-5 pb-5">
                    <x-public.pagination :paginator="$links" />
                </div>
            @endif
        </section>
    </div>
@endsection
