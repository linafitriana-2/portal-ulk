@props([
    'name',
    'label',
    'type' => 'text',
    'value' => '',
    'required' => false,
    'placeholder' => null,
    'help' => null,
    'min' => null,
    'step' => null,
])

@php
    $id = str_replace(['[', ']'], ['-', ''], $name);
    $fieldValue = $type === 'password' ? '' : old($name, $value);
@endphp

<div class="flex flex-col gap-1.5">
    <label for="{{ $id }}" class="font-label text-label-md text-light-on-surface">
        {{ $label }}
        @if ($required)
            <span class="text-light-error" aria-hidden="true">*</span>
        @endif
    </label>

    <input id="{{ $id }}"
           type="{{ $type }}"
           name="{{ $name }}"
           value="{{ $fieldValue }}"
           @if ($placeholder) placeholder="{{ $placeholder }}" @endif
           @if ($min !== null) min="{{ $min }}" @endif
           @if ($step !== null) step="{{ $step }}" @endif
           @required($required)
           @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror
           class="w-full rounded border bg-light-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant transition-colors duration-150 focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20 {{ $errors->has($name) ? 'border-light-error' : 'border-light-outline-variant' }}">

    @if ($help)
        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $help }}</p>
    @endif

    @error($name)
        <p id="{{ $id }}-error" class="font-body text-body-sm text-light-error">{{ $message }}</p>
    @enderror
</div>
