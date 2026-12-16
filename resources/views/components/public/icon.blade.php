@props(['name', 'class' => 'h-5 w-5'])

<svg {{ $attributes->merge([
    'class' => $class,
    'viewBox' => '0 0 24 24',
    'fill' => 'none',
    'stroke' => 'currentColor',
    'stroke-width' => '1.8',
    'stroke-linecap' => 'round',
    'stroke-linejoin' => 'round',
    'aria-hidden' => 'true',
]) }}>
    @switch($name)
        @case('location')
            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"></path>
            <circle cx="12" cy="10" r="2.5"></circle>
            @break

        @case('mail')
            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
            <path d="m3 7 9 6 9-6"></path>
            @break

        @case('shield-check')
            <path d="M12 3 5 6v5c0 4.4 2.9 8.4 7 10 4.1-1.6 7-5.6 7-10V6l-7-3Z"></path>
            <path d="m9.2 12 1.8 1.8 3.8-4"></path>
            @break

        @case('menu')
            <path d="M4 7h16M4 12h16M4 17h16"></path>
            @break

        @case('close')
            <path d="m6 6 12 12M18 6 6 18"></path>
            @break

        @case('arrow-right')
            <path d="M4 12h16"></path>
            <path d="m14 6 6 6-6 6"></path>
            @break

        @case('arrow-left')
            <path d="M20 12H4"></path>
            <path d="m10 18-6-6 6-6"></path>
            @break

        @case('arrow-up-right')
            <path d="M7 17 17 7"></path>
            <path d="M8 7h9v9"></path>
            @break

        @case('chevron-left')
            <path d="m15 18-6-6 6-6"></path>
            @break

        @case('chevron-right')
            <path d="m9 18 6-6-6-6"></path>
            @break

        @case('calendar')
            <rect x="3" y="5" width="18" height="16" rx="2"></rect>
            <path d="M8 3v4M16 3v4M3 10h18"></path>
            @break

        @case('clock')
            <circle cx="12" cy="12" r="9"></circle>
            <path d="M12 7v5l3 2"></path>
            @break

        @case('map-pin')
            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"></path>
            <circle cx="12" cy="10" r="2.5"></circle>
            @break

        @case('search')
            <circle cx="11" cy="11" r="7"></circle>
            <path d="m20 20-4-4"></path>
            @break

        @case('megaphone')
            <path d="m3 11 15-6v14L3 13v-2Z"></path>
            <path d="M7 13v5a2 2 0 0 0 4 0v-3"></path>
            <path d="M21 9v6"></path>
            @break

        @case('book-open')
            <path d="M12 6.5C10.5 5 8.5 4.5 4 4.5v14c4.5 0 6.5.5 8 2 1.5-1.5 3.5-2 8-2v-14c-4.5 0-6.5.5-8 2Z"></path>
            <path d="M12 6.5v14"></path>
            @break

        @case('flask')
            <path d="M9 3h6M10 3v6l-5.5 9.2A2 2 0 0 0 6.2 21h11.6a2 2 0 0 0 1.7-2.8L14 9V3"></path>
            <path d="M7.5 16h9"></path>
            @break

        @case('stadium')
            <path d="M4 9c0-2.2 3.6-4 8-4s8 1.8 8 4-3.6 4-8 4-8-1.8-8-4Z"></path>
            <path d="M4 9v7c0 2.2 3.6 4 8 4s8-1.8 8-4V9"></path>
            <path d="M8 12v7M16 12v7"></path>
            @break

        @case('cpu')
            <rect x="6" y="6" width="12" height="12" rx="2"></rect>
            <rect x="9" y="9" width="6" height="6" rx="1"></rect>
            <path d="M9 3v3M15 3v3M9 18v3M15 18v3M3 9h3M3 15h3M18 9h3M18 15h3"></path>
            @break

        @case('scale')
            <path d="M12 3v18M7 21h10M5 7h14"></path>
            <path d="m5 7-3 6h6L5 7ZM19 7l-3 6h6l-3-6Z"></path>
            @break

        @case('heart-pulse')
            <path d="M20.8 5.6a5.2 5.2 0 0 0-7.4 0L12 7l-1.4-1.4a5.2 5.2 0 1 0-7.4 7.4L12 21l8.8-8a5.2 5.2 0 0 0 0-7.4Z"></path>
            <path d="M3.5 12h4l1.5-3 2.5 6 2-4 1.5 1h5.5"></path>
            @break

        @case('trending-up')
            <path d="m3 17 6-6 4 4 8-8"></path>
            <path d="M15 7h6v6"></path>
            @break

        @case('briefcase')
            <rect x="3" y="7" width="18" height="13" rx="2"></rect>
            <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18M10 12v2h4v-2"></path>
            @break

        @case('graduation-cap')
            <path d="m2.5 9 9.5-5 9.5 5-9.5 5-9.5-5Z"></path>
            <path d="M6 11.2V16c2.8 2.2 9.2 2.2 12 0v-4.8"></path>
            <path d="M21.5 9v6"></path>
            @break

        @case('users')
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"></path>
            @break

        @case('phone')
            <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2Z"></path>
            @break

        @case('external-link')
            <path d="M15 3h6v6M10 14 21 3"></path>
            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
            @break

        @case('quote')
            <path d="M10 11H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v7a4 4 0 0 1-4 4"></path>
            <path d="M20 11h-4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v7a4 4 0 0 1-4 4"></path>
            @break

        @case('check')
            <path d="m5 12 4 4L19 6"></path>
            @break

        @case('info')
            <circle cx="12" cy="12" r="9"></circle>
            <path d="M12 11v5M12 8h.01"></path>
            @break

        @case('sparkles')
            <path d="m12 3 1.2 3.3L16.5 7.5l-3.3 1.2L12 12l-1.2-3.3-3.3-1.2 3.3-1.2L12 3Z"></path>
            <path d="m18.5 13 .8 2.2 2.2.8-2.2.8-.8 2.2-.8-2.2-2.2-.8 2.2-.8.8-2.2ZM5.5 14l.7 1.8 1.8.7-1.8.7-.7 1.8-.7-1.8-1.8-.7 1.8-.7.7-1.8Z"></path>
            @break

        @case('building')
            <path d="M4 21V4a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v17M15 9h4a1 1 0 0 1 1 1v11M2 21h20M8 7h3M8 11h3M8 15h3M8 19h3"></path>
            @break

        @case('globe')
            <circle cx="12" cy="12" r="9"></circle>
            <path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"></path>
            @break

        @case('award')
            <circle cx="12" cy="8" r="5"></circle>
            <path d="m8.5 12-1 9 4.5-2 4.5 2-1-9"></path>
            @break

        @case('lock')
            <rect x="4" y="10" width="16" height="11" rx="2"></rect>
            <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
            @break

        @case('eye')
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
            <circle cx="12" cy="12" r="3"></circle>
            @break

        @case('eye-off')
            <path d="m3 3 18 18"></path>
            <path d="M10.6 5.1A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a17.6 17.6 0 0 1-3.1 4.3M6.1 6.1A17.5 17.5 0 0 0 2 12s3.5 7 10 7c1.6 0 3-.4 4.3-1"></path>
            <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"></path>
            @break

        @case('log-out')
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
            <path d="m16 17 5-5-5-5M21 12H9"></path>
            @break

        @case('layout-dashboard')
            <rect x="3" y="3" width="7" height="9" rx="1"></rect>
            <rect x="14" y="3" width="7" height="5" rx="1"></rect>
            <rect x="14" y="12" width="7" height="9" rx="1"></rect>
            <rect x="3" y="16" width="7" height="5" rx="1"></rect>
            @break

        @case('user')
            <circle cx="12" cy="8" r="4"></circle>
            <path d="M4 21a8 8 0 0 1 16 0"></path>
            @break

        @case('plus')
            <path d="M12 5v14M5 12h14"></path>
            @break

        @case('pencil')
            <path d="M12 20h9"></path>
            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
            @break

        @case('trash')
            <path d="M3 6h18"></path>
            <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
            <path d="M10 11v6M14 11v6"></path>
            @break

        @case('image')
            <rect x="3" y="3" width="18" height="18" rx="2"></rect>
            <circle cx="8.5" cy="8.5" r="1.5"></circle>
            <path d="m21 15-5-5L5 21"></path>
            @break

        @case('newspaper')
            <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9h4"></path>
            <path d="M18 14h-8M15 18h-5M10 6h8v4h-8V6Z"></path>
            @break

        @case('file-text')
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"></path>
            <path d="M14 2v6h6"></path>
            <path d="M16 13H8M16 17H8M10 9H8"></path>
            @break

        @case('link')
            <path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"></path>
            <path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"></path>
            @break

        @default
            <circle cx="12" cy="12" r="9"></circle>
            <path d="M12 8h.01M12 11v5"></path>
    @endswitch
</svg>
