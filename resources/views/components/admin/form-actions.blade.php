@props(['cancel'])

<div class="flex flex-wrap items-center gap-3 border-t border-light-outline-variant pt-5">
    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-light-primary-container">
        <x-public.icon name="check" class="h-4 w-4" />
        {{ $slot }}
    </button>
    <a href="{{ $cancel }}" class="inline-flex items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-lowest px-5 py-2.5 font-label text-label-lg text-light-primary transition-colors duration-150 hover:bg-light-surface-container-low">
        Batal
    </a>
</div>
