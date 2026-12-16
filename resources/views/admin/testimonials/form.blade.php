@extends('layouts.admin')

@section('title', $testimonial->exists ? 'Edit Testimoni' : 'Tambah Testimoni')

@section('content')
    <div class="mx-auto flex max-w-3xl flex-col gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <x-admin.page-header
            eyebrow="Konten Beranda"
            :title="$testimonial->exists ? 'Edit Testimoni' : 'Tambah Testimoni'"
            description="Atur kutipan, identitas pemberi testimoni, inisial avatar, dan status tampil."
        >
            <a href="{{ route('admin.testimonials.index') }}" class="inline-flex items-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                <x-public.icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-admin.page-header>

        <x-admin.flash />

        <form method="POST"
              action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
              enctype="multipart/form-data"
              class="flex flex-col gap-5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-sm sm:p-6">
            @csrf
            @if ($testimonial->exists)
                @method('PUT')
            @endif

            <x-admin.textarea name="quote" label="Kutipan Testimoni" :value="$testimonial->quote" rows="4" required />

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-admin.input name="name" label="Nama" :value="$testimonial->name" required />
                <x-admin.input name="meta" label="Keterangan" :value="$testimonial->meta" placeholder="Alumni Teknik Elektro 2022" />
                <x-admin.input name="initials" label="Inisial" :value="$testimonial->initials" help="Maksimal 2-3 huruf. Diisi otomatis jika kosong." />
                <x-admin.select name="accent" label="Warna Aksen" :options="['primary' => 'Biru Utama', 'gold' => 'Emas']" :selected="$testimonial->accent ?? 'primary'" />
            </div>

            <x-admin.image-field name="photo" label="Foto" :current="$testimonial->photo" removeName="remove_photo" />

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-admin.input name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$testimonial->sort_order ?? 0" />
                <x-admin.checkbox name="is_active" label="Testimoni aktif" :checked="$testimonial->is_active ?? true" />
            </div>

            <x-admin.form-actions :cancel="route('admin.testimonials.index')">Simpan Testimoni</x-admin.form-actions>
        </form>
    </div>
@endsection
