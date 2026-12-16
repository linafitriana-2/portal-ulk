@props(['class' => 'w-11 h-11', 'variant' => 'light'])

<svg {{ $attributes->merge(['class' => $class, 'viewBox' => '0 0 48 48', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
    <rect width="48" height="48" rx="10" fill="{{ $variant === 'dark' ? '#102A43' : '#00152A' }}"></rect>
    <path d="M24 8L37 14V24C37 31.8 31.4 38.4 24 40.5C16.6 38.4 11 31.8 11 24V14L24 8Z" stroke="#FEC73F" stroke-width="2.2"></path>
    <path d="M24 14L28 22H20L24 14Z" fill="#FEC73F"></path>
    <rect x="18" y="25" width="12" height="3" rx="1.5" fill="#FFFFFF"></rect>
    <rect x="20" y="30" width="8" height="2.5" rx="1.25" fill="#FEC73F"></rect>
</svg>
