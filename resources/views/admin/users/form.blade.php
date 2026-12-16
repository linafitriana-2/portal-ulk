@extends('layouts.admin')

@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
    <div class="mx-auto flex max-w-3xl flex-col gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <x-admin.page-header
            eyebrow="Administrasi"
            :title="$user->exists ? 'Edit Pengguna' : 'Tambah Pengguna'"
            description="Atur identitas, peran, dan kata sandi akun panel admin."
        >
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
                <x-public.icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-admin.page-header>

        <x-admin.flash />

        <form method="POST"
              action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
              class="flex flex-col gap-5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-sm sm:p-6">
            @csrf
            @if ($user->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-admin.input name="name" label="Nama Lengkap" :value="$user->name" required />
                <x-admin.input name="email" label="Email Institusi" type="email" :value="$user->email" required />
                <x-admin.select name="role" label="Peran" :options="['admin' => 'Admin', 'editor' => 'Editor']" :selected="$user->role" required help="Editor hanya dapat mengelola berita dan pengumuman." />
                <x-admin.input name="password" label="Kata Sandi" type="password" :required="! $user->exists" :help="$user->exists ? 'Kosongkan jika tidak ingin mengubah kata sandi. Minimal 8 karakter.' : 'Minimal 8 karakter.'" />
            </div>

            <x-admin.form-actions :cancel="route('admin.users.index')">Simpan Pengguna</x-admin.form-actions>
        </form>
    </div>
@endsection
