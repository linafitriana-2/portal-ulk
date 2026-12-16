@props(['action', 'search' => '', 'placeholder' => 'Cari data...'])

<form method="GET" action="{{ $action }}" role="search" class="flex flex-col gap-3 border-b border-light-outline-variant p-4 sm:flex-row sm:items-center">
    <label for="admin-search" class="sr-only">Cari data</label>
    <div class="relative flex-1 sm:max-w-md">
        <x-public.icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-light-on-surface-variant" />
        <input id="admin-search"
               type="search"
               name="q"
               value="{{ $search }}"
               placeholder="{{ $placeholder }}"
               class="w-full rounded border border-light-outline-variant bg-light-surface py-2 pl-10 pr-3.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20">
    </div>

    {{ $slot }}

    <div class="flex items-center gap-2">
        <button type="submit" class="inline-flex items-center justify-center rounded bg-light-primary px-4 py-2 font-label text-label-lg text-light-on-primary transition-colors duration-150 hover:bg-light-primary-container">
            Cari
        </button>
        @if ($search !== '' || request()->hasAny(['status', 'kategori']))
            <a href="{{ $action }}" class="font-label text-label-md text-light-secondary transition-colors duration-150 hover:text-light-primary">
                Reset
            </a>
        @endif
    </div>
</form>
