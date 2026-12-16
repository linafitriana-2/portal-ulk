@props([
    'name' => 'image',
    'label' => 'Gambar',
    'current' => null,
    'removeName' => 'remove_image',
    'help' => 'Format JPG, PNG, WEBP, atau GIF. Maksimal 4 MB.',
    'required' => false,
])

@php
    $previewUrl = $current ? \App\Support\Media::url($current) : null;
@endphp

<div class="flex flex-col gap-2">
    <label for="{{ $name }}" class="font-label text-label-md text-light-on-surface">
        {{ $label }}
        @if ($required)
            <span class="text-light-error" aria-hidden="true">*</span>
        @endif
    </label>

    @if ($previewUrl)
        <div class="flex flex-col gap-2 rounded border border-light-outline-variant bg-light-surface p-3 sm:flex-row sm:items-center">
            <img src="{{ $previewUrl }}" alt="Pratinjau {{ $label }}" class="h-24 w-full rounded object-cover sm:w-40">
            <label class="inline-flex cursor-pointer items-center gap-2 font-body text-body-sm text-light-on-surface-variant">
                <input type="checkbox" name="{{ $removeName }}" value="1" class="h-4 w-4 rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                Hapus {{ strtolower($label) }} saat ini
            </label>
        </div>
    @endif

    <input id="{{ $name }}"
           type="file"
           name="{{ $name }}"
           accept="image/jpeg,image/png,image/webp,image/gif"
           class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface file:mr-3 file:rounded file:border-0 file:bg-light-primary file:px-3 file:py-1.5 file:font-label file:text-label-md file:text-light-on-primary focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20">

    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $help }}</p>

    @error($name)
        <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
    @enderror
</div>
