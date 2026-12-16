@extends('layouts.admin')

@section('title', $facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas')

@section('content')
    @php
        $featuresValue = implode("\n", $facility->features ?? []);
    @endphp

    <div class="mx-auto flex max-w-3xl flex-col gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <x-admin.page-header
            eyebrow="Data Institusi"
            :title="$facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas'"
            description="Lengkapi informasi fasilitas kampus beserta gambar dan poin unggulannya."
        >
            <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                <x-public.icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-admin.page-header>

        <x-admin.flash />

        <form method="POST"
              action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
              enctype="multipart/form-data"
              class="flex flex-col gap-5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-sm sm:p-6">
            @csrf
            @if ($facility->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-admin.input name="name" label="Nama Fasilitas" :value="$facility->name" required />
                <x-admin.input name="slug" label="Slug" :value="$facility->slug" help="Opsional, dibuat otomatis jika kosong." />
                <x-admin.input name="icon" label="Nama Ikon" :value="$facility->icon ?? 'building'" help="Contoh: book-open, flask, stadium, heart-pulse, briefcase, building." />
                <x-admin.input name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$facility->sort_order ?? 0" />
            </div>

            <x-admin.textarea name="summary" label="Ringkasan" :value="$facility->summary" rows="3" required />
            <x-admin.textarea name="features" label="Poin Fasilitas" :value="$featuresValue" rows="5" help="Satu poin per baris." />

            <x-admin.image-field name="image" label="Gambar Fasilitas" :current="$facility->image" />

            <x-admin.checkbox name="is_active" label="Fasilitas aktif" :checked="$facility->is_active ?? true" />

            <x-admin.form-actions :cancel="route('admin.facilities.index')">Simpan Fasilitas</x-admin.form-actions>
        </form>
    </div>
@endsection
