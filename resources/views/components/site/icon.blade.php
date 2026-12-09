@props(['name'])

{{-- Thin-line icons in the hand of the site (stroke 1.2, currentColor). --}}
<svg {{ $attributes->class(['shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('school')
            <path d="M3 9.5 12 5l9 4.5-9 4.5-9-4.5Z"/><path d="M7 11.5V16c0 1.4 2.2 2.8 5 2.8s5-1.4 5-2.8v-4.5"/><path d="M21 9.5v5"/>
            @break
        @case('journal')
            <path d="M5 4.5h11a3 3 0 0 1 3 3v12H8a3 3 0 0 1-3-3v-12Z"/><path d="M5 16.5a3 3 0 0 1 3-3h11"/><path d="M9 8h6"/>
            @break
        @case('community')
            <path d="M4 6.5h11v7H9l-3.5 3v-3H4v-7Z"/><path d="M15 9.5h5v7h-1.5v3l-3.5-3H10v-3"/>
            @break
        @case('prayer')
            <path d="M12 3v7"/><path d="M9.5 5.5h5"/><path d="M6 21c0-4 2-6.5 6-8.5 4 2 6 4.5 6 8.5"/><path d="M12 12.5V21"/>
            @break
        @case('library')
            <path d="M4 20h16"/><path d="M5.5 20V6h3v14"/><path d="M8.5 20V4h3v16"/><path d="m13 7 2.8-.9 4 13.4-2.8.9Z"/>
            @break
        @case('home')
            <path d="M4 11 12 4l8 7"/><path d="M6 9.5V20h12V9.5"/><path d="M10.5 20v-5h3v5"/>
            @break
        @case('search')
            <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
            @break
        @case('user')
            <circle cx="12" cy="8.5" r="3.5"/><path d="M5 20c.8-3.6 3.6-5.5 7-5.5s6.2 1.9 7 5.5"/>
            @break
        @case('arrow')
            <path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>
            @break
        @case('chevron')
            <path d="m6 9 6 6 6-6"/>
            @break
        @case('close')
            <path d="M6 6l12 12M18 6 6 18"/>
            @break
        @case('menu')
            <path d="M3 7h18M3 12h18M3 17h18"/>
            @break
        @case('calendar')
            <rect x="4" y="5.5" width="16" height="14"/><path d="M4 10h16M8.5 3.5v4M15.5 3.5v4"/>
            @break
        @case('route')
            <circle cx="6" cy="18" r="2"/><circle cx="18" cy="6" r="2"/><path d="M8 18h6.5a3.5 3.5 0 0 0 0-7h-5a3.5 3.5 0 0 1 0-7H16"/>
            @break
        @case('church')
            <path d="M12 2.5v4M10.5 4h3"/><path d="M7 11l5-4.5 5 4.5"/><path d="M7 11v9.5h10V11"/><path d="M3.5 20.5V14L7 12M20.5 20.5V14L17 12"/><path d="M10.5 20.5v-4a1.5 1.5 0 0 1 3 0v4"/>
            @break
        @case('popes')
            <path d="M12 3c-3 1.5-5 4.5-5 8.5h10C17 7.5 15 4.5 12 3Z"/><path d="M7.5 8h9M7 11.5h10"/><path d="M8 11.5 7 20.5h10l-1-9"/><path d="M12 14v4M10.5 15.5h3"/>
            @break
        @case('saints')
            <ellipse cx="12" cy="4.5" rx="4" ry="1.4"/><circle cx="12" cy="10" r="3"/><path d="M6 21c.6-4 3-6.5 6-6.5s5.4 2.5 6 6.5"/>
            @break
        @case('catechism')
            <path d="M12 6.5C10 5 7 4.5 3.5 5v13.5c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5Z"/><path d="M12 6.5V20"/><path d="M6.5 9h3M14.5 9h3M6.5 12h3M14.5 12h3"/>
            @break
        @case('graph')
            <circle cx="12" cy="12" r="2.2"/><circle cx="5" cy="6" r="1.6"/><circle cx="19" cy="5.5" r="1.6"/><circle cx="18.5" cy="18" r="1.6"/><circle cx="5.5" cy="18.5" r="1.6"/><path d="m6.3 7 4 3.6M17.7 6.6l-4 3.8M17.3 16.9l-3.6-3.4M6.8 17.4l3.6-3.6"/>
            @break
        @case('rosary')
            <circle cx="12" cy="9" r="6"/><path d="M12 15v3"/><path d="M12 18v4M10.5 19.5h3"/><circle cx="12" cy="3" r=".6" fill="currentColor"/><circle cx="6" cy="9" r=".6" fill="currentColor"/><circle cx="18" cy="9" r=".6" fill="currentColor"/><circle cx="7.8" cy="4.8" r=".6" fill="currentColor"/><circle cx="16.2" cy="4.8" r=".6" fill="currentColor"/><circle cx="7.8" cy="13.2" r=".6" fill="currentColor"/><circle cx="16.2" cy="13.2" r=".6" fill="currentColor"/>
            @break
        @case('mass')
            <path d="M7 3.5h10c0 4.5-2.2 7.5-5 7.5s-5-3-5-7.5Z"/><path d="M12 11v7"/><path d="M8 20.5h8l-1.5-2.5h-5Z"/><circle cx="12" cy="6" r="1.2"/>
            @break
        @case('cross')
            <path d="M12 3v18M7 8h10"/>
            @break
        @case('lectio')
            <path d="M3.5 6.5C6 5.5 9 5.5 12 7c3-1.5 6-1.5 8.5-.5v12c-2.5-1-5.5-1-8.5.5-3-1.5-6-1.5-8.5-.5v-12Z"/><path d="M12 7v12.5"/><path d="M17 2.5v4.5l-1.2-1-1.2 1V3"/>
            @break
        @case('discernment')
            <circle cx="12" cy="12" r="8.5"/><path d="m15.5 8.5-2 5-5 2 2-5 5-2Z"/><path d="M12 3.5v1.5M12 19v1.5M3.5 12H5M19 12h1.5"/>
            @break
        @case('prayers')
            <path d="M12 21v-6.5"/><path d="M12 14.5 9 21h6Z" fill="none"/><path d="M10 14.5 8.5 7.5a1.5 1.5 0 0 1 2.9-.8L12 9l.6-2.3a1.5 1.5 0 0 1 2.9.8L14 14.5"/><path d="M12 2.5v2M9 3.5l.7 1.4M15 3.5l-.7 1.4"/>
            @break
        @case('examination')
            <path d="M12 3.5v16M7 20.5h10"/><path d="M4.5 7h15"/><path d="M6.5 7 4 13h5L6.5 7ZM17.5 7 15 13h5l-2.5-6Z"/>
            @break
        @case('intentions')
            <path d="M9 21h6v-9H9v9Z"/><path d="M12 12v-1.5"/><path d="M12 3c1.6 1.8 2 3.2 2 4.2a2 2 0 0 1-4 0C10 6.2 10.4 4.8 12 3Z"/>
            @break
        @case('notes')
            <path d="M5 3.5h10.5l3.5 3.5v13.5H5Z"/><path d="M15 3.5V7h4"/><path d="M8 11h8M8 14.5h8M8 18h5"/>
            @break
        @case('glossary')
            <path d="M4 20 9.5 5h1L16 20"/><path d="M6.2 14.5h7.6"/><path d="M17 9.5h3.5M17 13h3.5M17 16.5h3.5"/>
            @break
        @case('resources')
            <path d="M6 3.5h12v17l-6-4-6 4Z"/>
            @break
        @case('questions')
            <circle cx="12" cy="12" r="8.5"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.6 2.2c-.7.4-1.1 1-1.1 1.8v.5"/><circle cx="12" cy="16.8" r=".5" fill="currentColor"/>
            @break
        @case('about')
            <path d="M8.5 13.5c-1.6 0-2.5-1.8-2.5-4S7 5 8.5 5 11 7 11 9.5s-1 4-2.5 4Z"/><path d="M7 16h3v1.5a1.5 1.5 0 0 1-3 0V16Z"/><path d="M15.5 9.5c1.6 0 2.5-1.8 2.5-4"/><path d="M15.5 9.5c-1.5 0-2.5-1.5-2.5-4S14 1.5 15.5 1.5 18 3 18 5.5"/><path d="M14 12h3v1.5a1.5 1.5 0 0 1-3 0V12Z"/>
            @break
    @endswitch
</svg>
