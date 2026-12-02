@props(['name', 'class' => 'h-5 w-5'])

@php
    $ikon = [
        'users'     => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17.5" cy="9" r="2.5"/><path d="M17 14.2c2.4.3 4 2.3 4 4.8"/>',

        'megaphone' => '<path d="M3 11v2a2 2 0 0 0 2 2h2l10 5V4L7 9H5a2 2 0 0 0-2 2z"/><path d="m7 15 2 6h4l-3-5"/><path d="M20 9a4 4 0 0 1 0 6"/>',

        'wallet'    => '<rect x="3" y="6" width="18" height="13" rx="2.5"/><path d="M3 10h18"/><circle cx="16.5" cy="14.5" r="1.2"/>',

        'clock'     => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',

        'check'     => '<circle cx="12" cy="12" r="8.5"/><path d="m8.5 12.3 2.3 2.4 4.7-5"/>',

        'receipt'   => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3z"/><path d="M9 8h6M9 12h6"/>',

        'heart'     => '<path d="M12 20s-7-4.4-9-9c-1.4-3.2.2-6 3.2-6 1.9 0 3.2 1 3.8 2.2.6-1.2 1.9-2.2 3.8-2.2 3 0 4.6 2.8 3.2 6-2 4.6-9 9-9 9z"/>',

        'search'    => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',

        'drop'      => '<path d="M12 3.5s6 6.2 6 10.5a6 6 0 0 1-12 0c0-4.3 6-10.5 6-10.5z"/>',

        'leaf'      => '<path d="M5 19c0-8 5-13 14-14 0 9-5 14-13 14"/><path d="M5 19c3-4 6-6.5 9-8"/>',

        'health'    => '<rect x="4" y="4" width="16" height="16" rx="3.5"/><path d="M12 8v8M8 12h8"/>',

        'book'      => '<path d="M4 5.5C6.5 4.5 9.5 4.5 12 6c2.5-1.5 5.5-1.5 8-.5v13c-2.5-1-5.5-1-8 .5-2.5-1.5-5.5-1.5-8-.5z"/><path d="M12 6v13.5"/>',

        'shield'    => '<path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3z"/><path d="m9 12 2 2 4-4"/>',

        'globe'     => '<circle cx="12" cy="12" r="8.5"/><path d="M3.5 12h17M12 3.5c2.5 2.5 3.5 5.5 3.5 8.5S14.5 18 12 20.5C9.5 18 8.5 15 8.5 12S9.5 6 12 3.5z"/>',

        'camera'    => '<path d="M4 8h3l1.5-2h7L17 8h3v11H4V8z"/><circle cx="12" cy="13" r="3.5"/>',

        'image'     => '<rect x="3.5" y="5" width="17" height="14" rx="2"/><circle cx="9" cy="10" r="1.5"/><path d="m4 18 5-5 4 4 3-3 4 4"/>',

        'x'         => '<path d="M6 6l12 12M18 6 6 18"/>',

        'mail'      => '<rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="m4 7.5 8 6 8-6"/>',

        'lock'      => '<rect x="5" y="10.5" width="14" height="9.5" rx="2"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/>',

        'trash'     => '<path d="M6 7h12M9 7V4h6v3m-8 0 1 13h8l1-13"/>',

        'alert'     => '<path d="M12 4 2.5 20h19L12 4z"/><path d="M12 10v4.5M12 17.5v.1"/>',

        'arrow'     => '<path d="M5 12h14m-5-5 5 5-5 5"/>',

        'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',

        'user'      => '<circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.9 3.1-7 7-7s7 3.1 7 7"/>',

        'link'      => '<path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1"/><path d="M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/>',

        'grid'      => '<rect x="4" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5"/>',

        'clipboard' => '<rect x="5" y="4.5" width="14" height="16" rx="2"/><path d="M9 4.5V3h6v1.5M8.5 10h7M8.5 14h7"/>',

        'clipcheck' => '<rect x="5" y="4.5" width="14" height="16" rx="2"/><path d="M9 4.5V3h6v1.5M8.8 13.2l2.2 2.2 4.2-4.4"/>',

        'flag'      => '<path d="M6 21V4"/><path d="M6 5h11l-2 3.5 2 3.5H6"/>',

        'chart'     => '<path d="M4 20h16M7 16v-5M12 16V7M17 16v-8"/>',

        'plus'      => '<circle cx="12" cy="12" r="8.5"/><path d="M12 8.5v7M8.5 12h7"/>',

        'eye'       => '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/>',

        'eye-off'   => '<path d="M3 3l18 18"/><path d="M10.6 5.7A9.6 9.6 0 0 1 12 5.5c6 0 9.5 6.5 9.5 6.5a17 17 0 0 1-3.2 4"/><path d="M6.6 6.9A16.7 16.7 0 0 0 2.5 12S6 18.5 12 18.5a9.5 9.5 0 0 0 4-.9"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>',

        'logout'    => '<path d="M10 4H6.5A1.5 1.5 0 0 0 5 5.5v13A1.5 1.5 0 0 0 6.5 20H10"/><path d="m15 8 4 4-4 4M19 12H9.5"/>',
    ];

    $dalam = $ikon[$name] ?? $ikon['heart'];

    $isi = $name === 'heart'
        ? 'fill="currentColor" stroke="none"'
        : 'fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"';
@endphp

<svg {{ $attributes->merge(['class' => $class]) }}
     viewBox="0 0 24 24"
     {!! $isi !!}
     aria-hidden="true">
    {!! $dalam !!}
</svg>
