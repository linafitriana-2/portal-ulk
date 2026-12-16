@extends('layouts.public')

@section('title', 'Profil')
@section('meta_description', $profilePage?->meta_description ?: 'Profil, identitas institusi, visi, dan misi Universitas Lentera Khatulistiwa.')

@section('content')
    <x-public.page-hero
        :eyebrow="$profilePage?->subtitle ?: 'Tentang Kami'"
        :title="$profilePage?->title ?: 'Profil Universitas Lentera Khatulistiwa'"
        description="Mengenal identitas, arah keilmuan, serta komitmen institusi dalam menghadirkan pendidikan tinggi yang bermutu dan berdampak."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('public.home')],
            ['label' => 'Profil'],
        ]"
    />

    <section class="bg-light-surface py-16">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="flex flex-col gap-5 lg:col-span-7">
                <span class="font-label text-label-md uppercase tracking-[0.14em] text-light-secondary">{{ $profilePage?->subtitle ?: 'Identitas Institusi' }}</span>
                <h2 class="text-balance font-headline text-headline-lg-mobile text-light-primary sm:text-headline-lg">
                    {{ $profilePage?->title ?: 'Universitas Lentera Khatulistiwa' }}
                </h2>

                @if (count($paragraphs))
                    <div class="flex flex-col gap-4 font-body text-body-lg text-light-on-surface-variant">
                        @foreach ($paragraphs as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                @endif

                @if (filled($rector['quote']))
                    <blockquote class="mt-2 flex flex-col gap-4 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-6 shadow-sm">
                        <x-public.icon name="quote" class="h-7 w-7 text-light-secondary" />
                        <p class="text-pretty font-body text-body-lg text-light-on-surface">
                            &ldquo;{{ $rector['quote'] }}&rdquo;
                        </p>
                        <footer class="border-t border-light-outline-variant pt-4">
                            <cite class="not-italic">
                                <span class="block font-title text-title-md text-light-primary">{{ $rector['name'] }}</span>
                                <span class="block font-body text-body-sm text-light-on-surface-variant">{{ $rector['role'] }}</span>
                            </cite>
                        </footer>
                    </blockquote>
                @endif
            </div>

            <div class="flex flex-col gap-6 lg:col-span-5">
                <div class="overflow-hidden rounded-md border border-light-outline-variant shadow-sm">
                    <img src="{{ \App\Support\Media::url($profilePage?->image ?: 'images/hero-campus-community.svg') }}"
                         alt="Suasana kampus Universitas Lentera Khatulistiwa"
                         class="h-56 w-full object-cover sm:h-64"
                         loading="lazy">
                </div>

                @if (count($facts))
                    <dl class="divide-y divide-light-outline-variant overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm">
                        @foreach ($facts as $fact)
                            <div class="flex items-center justify-between gap-4 px-5 py-4">
                                <dt class="font-body text-body-sm text-light-on-surface-variant">{{ $fact['label'] }}</dt>
                                <dd class="text-right font-title text-title-sm text-light-primary">{{ $fact['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
            </div>
        </div>
    </section>

    <section class="border-y border-light-outline-variant bg-light-surface-container-lowest py-16">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            <x-public.section-heading
                eyebrow="Arah Institusi"
                :title="$visionTitle"
                description="Landasan pengembangan pendidikan, riset, dan pengabdian di Universitas Lentera Khatulistiwa."
            />

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <article class="relative flex flex-col gap-4 overflow-hidden rounded-md bg-light-primary p-7 text-light-on-primary sm:p-8 lg:col-span-5">
                    <div class="absolute inset-0 bg-campus-pattern opacity-70" aria-hidden="true"></div>
                    <div class="relative flex flex-col gap-4">
                        <span class="flex h-11 w-11 items-center justify-center rounded bg-gold-accent text-on-gold-accent">
                            <x-public.icon name="sparkles" class="h-5 w-5" />
                        </span>
                        <h3 class="font-headline text-headline-md text-light-on-primary">Visi</h3>
                        <p class="text-pretty font-body text-body-lg text-light-on-primary-container">{{ $vision }}</p>
                    </div>
                </article>

                <article class="flex flex-col gap-5 rounded-md border border-light-outline-variant bg-light-surface p-7 sm:p-8 lg:col-span-7">
                    <h3 class="font-headline text-headline-md text-light-primary">Misi</h3>
                    <ol class="flex flex-col gap-4">
                        @forelse ($missions as $index => $mission)
                            <li class="flex items-start gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-light-primary font-label text-label-md text-gold-accent tabular-nums">
                                    {{ $index + 1 }}
                                </span>
                                <span class="pt-0.5 font-body text-body-lg text-light-on-surface">{{ $mission }}</span>
                            </li>
                        @empty
                            <li class="font-body text-body-md text-light-on-surface-variant">Belum ada poin misi.</li>
                        @endforelse
                    </ol>
                </article>
            </div>
        </div>
    </section>

    @if (count($stats))
        <section class="bg-light-surface py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-6 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-6 sm:grid-cols-3 sm:p-8">
                    @foreach ($stats as $stat)
                        <div class="flex flex-col gap-1 border-light-outline-variant sm:border-l sm:first:border-l-0 sm:pl-8 sm:first:pl-0">
                            <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stat['value'] }}</span>
                            <span class="font-body text-body-md text-light-on-surface-variant">{{ $stat['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
