@extends('layouts.admin')

@section('title', $post->exists ? 'Edit Berita' : 'Tambah Berita')

@section('content')
    <div class="mx-auto flex max-w-4xl flex-col gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <x-admin.page-header
            eyebrow="Konten Publikasi"
            :title="$post->exists ? 'Edit Berita' : 'Tambah Berita'"
            description="Lengkapi konten berita. Slug dibuat otomatis dari judul jika dikosongkan dan selalu unik."
        >
            <a href="{{ route($routePrefix.'.index') }}" class="inline-flex items-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                <x-public.icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-admin.page-header>

        <x-admin.flash />

        <form method="POST"
              action="{{ $post->exists ? route($routePrefix.'.update', $post) : route($routePrefix.'.store') }}"
              enctype="multipart/form-data"
              class="flex flex-col gap-5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-sm sm:p-6">
            @csrf
            @if ($post->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-5">
                <x-admin.input name="title" label="Judul Berita" :value="$post->title" required />
                <x-admin.input name="slug" label="Slug" :value="$post->slug" help="Opsional. Gunakan huruf kecil, angka, dan tanda hubung." />
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-admin.select name="category" label="Kategori" :options="array_combine(\App\Models\Post::CATEGORIES, \App\Models\Post::CATEGORIES)" :selected="$post->category" placeholder="Pilih kategori" required />
                <x-admin.input name="author" label="Penulis" :value="$post->author" placeholder="Biro Humas & Protokoler" />
            </div>

            <x-admin.textarea name="excerpt" label="Ringkasan" :value="$post->excerpt" rows="3" help="Tampil pada kartu berita dan meta deskripsi." />
            <x-admin.textarea name="content" label="Isi Berita" :value="$post->content" rows="10" help="Pisahkan paragraf dengan baris baru." />

            <x-admin.image-field name="image" label="Gambar Utama" :current="$post->image" />

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-admin.input name="published_at" label="Tanggal Terbit" type="datetime-local" :value="$post->published_at?->format('Y-m-d\TH:i')" />
                <x-admin.checkbox name="is_published" label="Terbitkan berita" :checked="$post->is_published ?? true" />
            </div>

            <x-admin.form-actions :cancel="route($routePrefix.'.index')">Simpan Berita</x-admin.form-actions>
        </form>
    </div>
@endsection
