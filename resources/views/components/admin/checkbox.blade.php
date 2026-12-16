@props(['name', 'label', 'checked' => false, 'help' => null])

@php
    $isChecked = filter_var(old($name, $checked), FILTER_VALIDATE_BOOLEAN);
@endphp

<div class="flex flex-col gap-1.5">
    <input type="hidden" name="{{ $name }}" value="0">
    <label for="{{ $name }}" class="inline-flex w-fit cursor-pointer items-start gap-2.5">
        <input id="{{ $name }}"
               type="checkbox"
               name="{{ $name }}"
               value="1"
               @checked($isChecked)
               class="mt-0.5 h-4 w-4 rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
        <span class="flex flex-col gap-0.5">
            <span class="font-label text-label-lg text-light-on-surface">{{ $label }}</span>
            @if ($help)
                <span class="font-body text-body-sm text-light-on-surface-variant">{{ $help }}</span>
            @endif
        </span>
    </label>
    @error($name)
        <p class="font-body text-body-sm text-light-error">{{ $message }}</p>
    @enderror
</div>
