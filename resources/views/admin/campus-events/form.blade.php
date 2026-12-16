@extends('layouts.admin')

@section('title', $event->exists ? 'Edit Agenda Kegiatan Kampus' : 'Tambah Agenda Kegiatan Kampus')

@section('content')
    <div class="mx-auto flex max-w-3xl flex-col gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <x-admin.page-header
            eyebrow="Fitur Khas"
            :title="$event->exists ? 'Edit Agenda Kegiatan Kampus' : 'Tambah Agenda Kegiatan Kampus'"
            description="Lengkapi informasi agenda. Slug dibuat otomatis dari judul jika dikosongkan dan selalu unik."
        >
            <a href="{{ route('admin.campus-events.index') }}" class="inline-flex items-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                <x-public.icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-admin.page-header>

        <x-admin.flash />

        <form method="POST"
              action="{{ $event->exists ? route('admin.campus-events.update', $event) : route('admin.campus-events.store') }}"
              enctype="multipart/form-data"
              class="flex flex-col gap-5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-sm sm:p-6">
            @csrf
            @if ($event->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-5">
                <x-admin.input name="title" label="Judul Agenda" :value="$event->title" required />
                <x-admin.input name="slug" label="Slug" :value="$event->slug" help="Opsional. Gunakan huruf kecil, angka, dan tanda hubung." />
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-admin.input name="start_date" label="Tanggal Mulai" type="date" :value="$event->start_date?->format('Y-m-d')" required />
                <x-admin.input name="time" label="Waktu" :value="$event->time" placeholder="09.00 – 15.00 WIB" />
                <x-admin.input name="location" label="Lokasi" :value="$event->location" required />
                <x-admin.input name="organizer" label="Penyelenggara" :value="$event->organizer" required />
            </div>

            <x-admin.textarea name="excerpt" label="Ringkasan" :value="$event->excerpt" rows="2" help="Tampil pada daftar agenda dan meta deskripsi." />
            <x-admin.textarea name="description" label="Deskripsi" :value="$event->description" rows="6" help="Pisahkan paragraf dengan baris baru." />

            <x-admin.image-field name="poster" label="Poster Agenda" :current="$event->poster" removeName="remove_poster" :required="false" />

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-admin.checkbox name="is_active" label="Agenda aktif" :checked="$event->is_active ?? true" help="Agenda aktif tampil di beranda, /agenda, dan dapat dibuka detailnya." />
            </div>

            <x-admin.form-actions :cancel="route('admin.campus-events.index')">Simpan Agenda</x-admin.form-actions>
        </form>
    </div>
@endsection
