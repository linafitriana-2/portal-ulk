@extends('layouts.admin')

@section('title', $program->exists ? 'Edit Program Studi' : 'Tambah Program Studi')

@section('content')
    <div class="mx-auto flex max-w-3xl flex-col gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <x-admin.page-header
            eyebrow="Data Akademik"
            :title="$program->exists ? 'Edit Program Studi' : 'Tambah Program Studi'"
            description="Lengkapi data program studi. Program studi aktif tampil pada halaman publik program studi dan beranda."
        >
            <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                <x-public.icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-admin.page-header>

        <x-admin.flash />

        <form method="POST"
              action="{{ $program->exists ? route('admin.study-programs.update', $program) : route('admin.study-programs.store') }}"
              class="flex flex-col gap-5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-sm sm:p-6">
            @csrf
            @if ($program->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-admin.input name="name" label="Nama Program Studi" :value="$program->name" required />
                <x-admin.input name="slug" label="Slug" :value="$program->slug" help="Opsional, dibuat otomatis jika kosong." />
                <x-admin.input name="faculty" label="Fakultas" :value="$program->faculty" required />
                <x-admin.select name="degree" label="Jenjang" :options="['D3' => 'D3', 'D4' => 'D4', 'S1' => 'S1', 'S2' => 'S2', 'S3' => 'S3']" :selected="$program->degree ?? 'S1'" required />
                <x-admin.input name="accreditation" label="Akreditasi" :value="$program->accreditation" placeholder="Unggul / Baik Sekali" required />
                <x-admin.input name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$program->sort_order ?? 0" />
            </div>

            <x-admin.textarea name="description" label="Deskripsi" :value="$program->description" rows="4" help="Ringkasan fakultas/program yang tampil pada bagian program studi." />

            <x-admin.checkbox name="is_active" label="Program studi aktif" :checked="$program->is_active ?? true" />

            <x-admin.form-actions :cancel="route('admin.study-programs.index')">Simpan Program Studi</x-admin.form-actions>
        </form>
    </div>
@endsection
