@extends('layouts.admin')

@section('title', $slide->exists ? 'Edit Hero Slider' : 'Tambah Hero Slider')

@section('content')
    <div class="mx-auto flex max-w-3xl flex-col gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <x-admin.page-header
            eyebrow="Konten Beranda"
            :title="$slide->exists ? 'Edit Hero Slider' : 'Tambah Hero Slider'"
            description="Atur teks, tautan tombol, gambar latar, dan urutan tampil slide."
        >
            <a href="{{ route('admin.hero-slides.index') }}" class="inline-flex items-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                <x-public.icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-admin.page-header>

        <x-admin.flash />

        <form method="POST"
              action="{{ $slide->exists ? route('admin.hero-slides.update', $slide) : route('admin.hero-slides.store') }}"
              enctype="multipart/form-data"
              class="flex flex-col gap-5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-sm sm:p-6">
            @csrf
            @if ($slide->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-5">
                <x-admin.input name="title" label="Judul Slide" :value="$slide->title" required />
                <x-admin.input name="badge" label="Badge" :value="$slide->badge" placeholder="Terakreditasi Unggul BAN-PT" />
                <x-admin.textarea name="description" label="Deskripsi" :value="$slide->description" rows="4" required />
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-admin.input name="primary_label" label="Label Tombol Utama" :value="$slide->primary_label" required />
                <x-admin.input name="primary_url" label="URL Tombol Utama" :value="$slide->primary_url" placeholder="/program-studi" required />
                <x-admin.input name="secondary_label" label="Label Tombol Sekunder" :value="$slide->secondary_label" />
                <x-admin.input name="secondary_url" label="URL Tombol Sekunder" :value="$slide->secondary_url" placeholder="/berita" />
            </div>

            <x-admin.image-field name="image" label="Gambar Latar" :current="$slide->image" />

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-admin.input name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$slide->sort_order ?? 0" />
                <x-admin.checkbox name="is_active" label="Slide aktif" :checked="$slide->is_active ?? true" />
            </div>

            <x-admin.form-actions :cancel="route('admin.hero-slides.index')">Simpan Slide</x-admin.form-actions>
        </form>
    </div>
@endsection
