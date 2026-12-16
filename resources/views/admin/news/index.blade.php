@extends('layouts.admin')

@section('title', 'Kelola Berita')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <x-admin.page-header
            eyebrow="Konten Publikasi"
            title="Kelola Berita"
            description="Manajemen artikel, status publikasi, dan penyuntingan berita portal."
        >
            <a href="{{ route($routePrefix.'.create') }}" class="inline-flex items-center gap-2 rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-light-primary-container">
                <x-public.icon name="plus" class="h-4 w-4" />
                Tambah Berita
            </a>
        </x-admin.page-header>

        <x-admin.flash />

        <section class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm">
            <x-admin.search-form :action="route($routePrefix.'.index')" :search="$search" placeholder="Cari judul, kategori, atau penulis...">
                <label for="post-status" class="sr-only">Filter status</label>
                <select id="post-status" name="status" class="rounded border border-light-outline-variant bg-light-surface px-3.5 py-2 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20">
                    <option value="">Semua Status</option>
                    <option value="published" @selected($status === 'published')>Terbit</option>
                    <option value="draft" @selected($status === 'draft')>Draf</option>
                </select>
            </x-admin.search-form>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[980px] border-collapse text-left">
                    <thead class="bg-light-surface-container-low">
                        <tr class="font-label text-label-md uppercase tracking-wide text-light-on-surface-variant">
                            <th scope="col" class="px-5 py-3.5">Judul Berita</th>
                            <th scope="col" class="px-5 py-3.5">Kategori</th>
                            <th scope="col" class="px-5 py-3.5">Penulis</th>
                            <th scope="col" class="px-5 py-3.5">Tanggal Terbit</th>
                            <th scope="col" class="px-5 py-3.5">Status</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-md text-light-on-surface">
                        @forelse ($posts as $post)
                            <tr class="transition-colors duration-150 hover:bg-light-surface-container-low/60">
                                <td class="px-5 py-4">
                                    <span class="block font-title text-title-sm text-light-primary">{{ $post->title }}</span>
                                    <span class="mt-0.5 block font-mono text-mono-sm text-light-on-surface-variant">{{ $post->slug }}</span>
                                </td>
                                <td class="px-5 py-4 text-light-on-surface-variant">{{ $post->category ?: '—' }}</td>
                                <td class="px-5 py-4 text-light-on-surface-variant">{{ $post->author ?: '—' }}</td>
                                <td class="px-5 py-4 whitespace-nowrap text-light-on-surface-variant tabular-nums">{{ $post->published_at?->format('j M Y') ?? '—' }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 font-label text-label-md {{ $post->is_published ? 'bg-success-container text-on-success-container' : 'bg-light-surface-container-high text-light-on-surface' }}">
                                        {{ $post->is_published ? 'Terbit' : 'Draf' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        @if ($post->is_published)
                                            <a href="{{ route('public.news.show', $post->slug) }}" target="_blank" rel="noopener" aria-label="Lihat berita {{ $post->title }}" class="inline-flex h-9 w-9 items-center justify-center rounded bg-light-surface-container-low text-light-primary transition-colors duration-150 hover:bg-light-surface-container-high">
                                                <x-public.icon name="eye" class="h-4 w-4" />
                                            </a>
                                        @endif
                                        <a href="{{ route($routePrefix.'.edit', $post) }}" aria-label="Edit berita {{ $post->title }}" class="inline-flex h-9 w-9 items-center justify-center rounded bg-light-surface-container-low text-light-primary transition-colors duration-150 hover:bg-light-surface-container-high">
                                            <x-public.icon name="pencil" class="h-4 w-4" />
                                        </a>
                                        <form method="POST" action="{{ route($routePrefix.'.destroy', $post) }}" onsubmit="return confirm('Hapus berita ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus berita {{ $post->title }}" class="inline-flex h-9 w-9 items-center justify-center rounded bg-light-error-container text-light-on-error-container transition-colors duration-150 hover:bg-light-error hover:text-light-on-error">
                                                <x-public.icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-light-on-surface-variant">Belum ada berita yang sesuai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($posts->hasPages())
                <div class="px-5 pb-5">
                    <x-public.pagination :paginator="$posts" />
                </div>
            @endif
        </section>
    </div>
@endsection
