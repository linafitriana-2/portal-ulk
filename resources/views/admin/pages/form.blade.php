@extends('layouts.admin')

@section('title', $page->exists ? 'Edit Halaman' : 'Tambah Halaman')

@section('content')
    @php
        $content = is_array($page->content) ? $page->content : [];
        $paragraphsValue = implode("\n\n", $content['paragraphs'] ?? []);
        $missionsValue = implode("\n", $content['missions'] ?? []);
        $factsValue = \App\Support\Text::formatPairs($content['facts'] ?? []);
        $statsValue = \App\Support\Text::formatPairs($content['stats'] ?? []);
        $slugValue = old('slug', $page->slug);
        $isSpecialSambutan = $slugValue === 'sambutan-pimpinan';
        $isSpecialVisi = $slugValue === 'visi-misi';
        $showProfil = ! $page->exists || (! $isSpecialSambutan && ! $isSpecialVisi) || $slugValue === 'profil';
        $showSambutan = ! $page->exists || $isSpecialSambutan;
        $showVisi = ! $page->exists || $isSpecialVisi;
    @endphp

    <div class="mx-auto flex max-w-4xl flex-col gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <x-admin.page-header
            eyebrow="Konten Institusi"
            :title="$page->exists ? 'Edit Halaman' : 'Tambah Halaman'"
            description="Perbarui konten halaman statis portal. Bagian isi menyesuaikan slug halaman."
        >
            <a href="{{ route('admin.pages.index') }}" class="inline-flex items-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                <x-public.icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-admin.page-header>

        <x-admin.flash />

        <form method="POST"
              action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}"
              enctype="multipart/form-data"
              class="flex flex-col gap-5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-sm sm:p-6">
            @csrf
            @if ($page->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-admin.input name="title" label="Judul Halaman" :value="$page->title" required />
                <x-admin.input name="slug" label="Slug" :value="$page->slug" help="Contoh: profil, sambutan-pimpinan, visi-misi." />
                <x-admin.input name="subtitle" label="Subjudul" :value="$page->subtitle" />
                <x-admin.input name="meta_description" label="Meta Deskripsi" :value="$page->meta_description" />
            </div>

            <x-admin.image-field name="image" label="Gambar Halaman" :current="$page->image" />

            <x-admin.checkbox name="is_published" label="Halaman terbit" :checked="$page->is_published ?? true" />

            @if ($showProfil)
                <fieldset class="flex flex-col gap-5 rounded border border-light-outline-variant bg-light-surface p-4 sm:p-5">
                    <legend class="px-1 font-title text-title-md text-light-primary">Isi Profil Institusi</legend>
                    <x-admin.textarea name="paragraphs" label="Paragraf Profil" :value="$paragraphsValue" rows="5" help="Pisahkan setiap paragraf dengan baris baru." />
                    <x-admin.textarea name="facts" label="Fakta Institusi" :value="$factsValue" rows="4" help="Satu fakta per baris dengan format: Label | Nilai." />
                    <x-admin.textarea name="stats" label="Statistik Institusi" :value="$statsValue" rows="3" help="Satu statistik per baris dengan format: Label | Nilai. Contoh: Mahasiswa Aktif | 18.450." />
                </fieldset>
            @endif

            @if ($showSambutan)
                <fieldset class="flex flex-col gap-5 rounded border border-light-outline-variant bg-light-surface p-4 sm:p-5">
                    <legend class="px-1 font-title text-title-md text-light-primary">Isi Sambutan Pimpinan</legend>
                    <x-admin.input name="greeting_title" label="Judul Sambutan" :value="$content['greeting_title'] ?? ''" />
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <x-admin.input name="rector_name" label="Nama Pimpinan" :value="$content['name'] ?? ''" />
                        <x-admin.input name="rector_role" label="Jabatan" :value="$content['role'] ?? ''" />
                    </div>
                    <x-admin.textarea name="quote" label="Kutipan Sambutan" :value="$content['quote'] ?? ''" rows="4" />
                </fieldset>
            @endif

            @if ($showVisi)
                <fieldset class="flex flex-col gap-5 rounded border border-light-outline-variant bg-light-surface p-4 sm:p-5">
                    <legend class="px-1 font-title text-title-md text-light-primary">Isi Visi &amp; Misi</legend>
                    <x-admin.textarea name="vision" label="Visi" :value="$content['vision'] ?? ''" rows="3" />
                    <x-admin.textarea name="missions" label="Misi" :value="$missionsValue" rows="5" help="Satu poin misi per baris." />
                </fieldset>
            @endif

            <x-admin.form-actions :cancel="route('admin.pages.index')">Simpan Halaman</x-admin.form-actions>
        </form>
    </div>
@endsection
