@extends('layouts.auth')

@section('title', 'Login Admin')

@section('content')
    <div class="flex w-full max-w-md flex-col gap-6">
        <div class="flex flex-col items-center gap-3 text-center">
            <x-public.logo class="h-14 w-14" />
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-md text-light-primary">Portal Administrasi</h1>
                <p class="font-body text-body-md text-light-on-surface-variant">Universitas Lentera Khatulistiwa</p>
            </div>
        </div>

        <section aria-label="Formulir Masuk Admin" class="flex flex-col gap-6 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-6 shadow-sm sm:p-8">
            @if (session('status'))
                <div role="status" class="flex items-start gap-2 rounded border border-success-container bg-success-container px-4 py-3 font-body text-body-sm text-on-success-container">
                    <x-public.icon name="check" class="mt-0.5 h-4 w-4 shrink-0" />
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="flex flex-col gap-5" x-data="{ showPassword: false }">
                @csrf

                <div class="flex flex-col gap-1.5">
                    <label for="email" class="font-label text-label-md text-light-on-surface">Email Institusi</label>
                    <div class="relative flex items-center">
                        <x-public.icon name="mail" class="pointer-events-none absolute left-3.5 h-5 w-5 text-light-on-surface-variant" />
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="username"
                               inputmode="email"
                               placeholder="admin@lenterakhatulistiwa.ac.id"
                               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                               class="w-full rounded border bg-light-surface-container-lowest py-2.5 pl-10 pr-3.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant transition-colors duration-150 focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20 {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }}">
                    </div>
                    @error('email')
                        <p id="email-error" class="font-body text-body-sm text-light-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="password" class="font-label text-label-md text-light-on-surface">Kata Sandi</label>
                    <div class="relative flex items-center">
                        <x-public.icon name="lock" class="pointer-events-none absolute left-3.5 h-5 w-5 text-light-on-surface-variant" />
                        <input id="password"
                               type="password"
                               name="password"
                               :type="showPassword ? 'text' : 'password'"
                               required
                               autocomplete="current-password"
                               placeholder="Masukkan kata sandi"
                               @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                               class="w-full rounded border bg-light-surface-container-lowest py-2.5 pl-10 pr-12 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant transition-colors duration-150 focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20 {{ $errors->has('password') ? 'border-light-error' : 'border-light-outline-variant' }}">
                        <button type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                :aria-pressed="showPassword.toString()"
                                class="absolute right-2.5 flex h-8 w-8 items-center justify-center rounded text-light-on-surface-variant transition-colors duration-150 hover:text-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
                            <x-public.icon name="eye" class="h-5 w-5" x-show="! showPassword" />
                            <x-public.icon name="eye-off" class="h-5 w-5" x-show="showPassword" x-cloak />
                        </button>
                    </div>
                    @error('password')
                        <p id="password-error" class="font-body text-body-sm text-light-error">{{ $message }}</p>
                    @enderror
                </div>

                <label class="inline-flex w-fit cursor-pointer items-center gap-2">
                    <input type="checkbox"
                           name="remember"
                           value="1"
                           @checked(old('remember'))
                           class="h-4 w-4 rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                    <span class="font-body text-body-sm text-light-on-surface-variant">Ingat sesi saya</span>
                </label>

                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded bg-light-primary px-5 py-3 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-light-primary-container focus:outline-none focus-visible:ring-2 focus-visible:ring-light-secondary">
                    Masuk ke Dashboard
                    <x-public.icon name="arrow-right" class="h-4 w-4" />
                </button>
            </form>

            <div class="flex items-center justify-center border-t border-light-outline-variant pt-4">
                <a href="{{ route('public.home') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-light-on-surface-variant transition-colors duration-150 hover:text-light-primary">
                    <x-public.icon name="arrow-left" class="h-4 w-4" />
                    Kembali ke Beranda Portal
                </a>
            </div>
        </section>
    </div>
@endsection
