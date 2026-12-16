@extends('layouts.admin')

@section('title', $link->exists ? 'Edit Tautan Situs' : 'Tambah Tautan Situs')

@section('content')
    <div class="mx-auto flex max-w-3xl flex-col gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <x-admin.page-header
            eyebrow="Konten Footer"
            :title="$link->exists ? 'Edit Tautan Situs' : 'Tambah Tautan Situs'"
            description="Atur label, URL, grup, dan status tampil tautan footer."
        >
            <a href="{{ route('admin.site-links.index') }}" class="inline-flex items-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                <x-public.icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-admin.page-header>

        <x-admin.flash />

        <form method="POST"
              action="{{ $link->exists ? route('admin.site-links.update', $link) : route('admin.site-links.store') }}"
              class="flex flex-col gap-5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-sm sm:p-6">
            @csrf
            @if ($link->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-admin.input name="label" label="Label Tautan" :value="$link->label" required />
                <x-admin.input name="group_name" label="Grup" :value="$link->group_name" placeholder="sistem-informasi atau layanan-administrasi" required help="Grup sistem-informasi dan layanan-administrasi memiliki judul khusus pada footer." />
                <x-admin.input name="url" label="URL" :value="$link->url" placeholder="https://... atau /berita" required />
                <x-admin.input name="icon" label="Ikon" :value="$link->icon" help="Opsional." />
                <x-admin.input name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$link->sort_order ?? 0" />
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-admin.checkbox name="is_external" label="Tautan eksternal" :checked="$link->is_external ?? true" help="Dibuka pada tab baru jika bukan '#'." />
                <x-admin.checkbox name="is_active" label="Tautan aktif" :checked="$link->is_active ?? true" />
            </div>

            <x-admin.form-actions :cancel="route('admin.site-links.index')">Simpan Tautan</x-admin.form-actions>
        </form>
    </div>
@endsection
