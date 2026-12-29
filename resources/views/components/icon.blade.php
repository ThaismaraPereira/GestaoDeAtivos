@props(['name'])

<svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('bell')
            <path d="M12 4a4 4 0 0 0-4 4v3.2c0 .6-.2 1.2-.6 1.7L6 15h12l-1.4-2.1a2.8 2.8 0 0 1-.6-1.7V8a4 4 0 0 0-4-4Z" />
            <path d="M9.5 18a2.5 2.5 0 0 0 5 0" />
            @break

        @case('monitor')
            <rect x="3" y="4" width="18" height="12" rx="2" />
            <line x1="8" y1="20" x2="16" y2="20" />
            <line x1="12" y1="16" x2="12" y2="20" />
            @break

        @case('alert-triangle')
            <path d="M12 4 3 20h18L12 4Z" />
            <line x1="12" y1="10" x2="12" y2="13.5" />
            <circle cx="12" cy="16.5" r="0.6" fill="currentColor" stroke="none" />
            @break

        @case('device-mobile')
            <rect x="7" y="2" width="10" height="20" rx="2" />
            <line x1="11" y1="18" x2="13" y2="18" />
            @break

        @case('briefcase')
            <rect x="3" y="7" width="18" height="13" rx="2" />
            <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
            <line x1="3" y1="12" x2="21" y2="12" />
            @break

        @case('user-minus')
            <circle cx="9" cy="7" r="4" />
            <path d="M1 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2" />
            <line x1="17" y1="11" x2="23" y2="11" />
            @break

        @case('clock')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v5l3 3" />
            @break

        @case('chart-bar')
            <rect x="4" y="12" width="4" height="8" />
            <rect x="10" y="7" width="4" height="13" />
            <rect x="16" y="3" width="4" height="17" />
            @break

        @case('home')
            <path d="M3 12l9-9 9 9" />
            <path d="M5 10v10a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1V10" />
            @break

        @case('key')
            <circle cx="8" cy="15" r="4" />
            <path d="M14 11l4-4a2.8 2.8 0 0 1 4 4l-1.5 1.5" />
            <line x1="17" y1="9" x2="19.5" y2="6.5" />
            @break

        @case('device-tablet')
            <rect x="5" y="3" width="14" height="18" rx="2" />
            <line x1="12" y1="18" x2="12" y2="18.01" />
            @break

        @case('tag')
            <path d="M3 7.5V16.5A2.5 2.5 0 0 0 5.5 19H18.5" />
            <path d="M3 7.5L12 2.5L21 7.5" />
            <path d="M8 12.5L14.5 19L21 12.5" />
            @break

        @case('users')
            <circle cx="9" cy="7" r="3.5" />
            <path d="M3 21v-2a4.8 4.8 0 0 1 3-4" />
            <circle cx="17" cy="7" r="3.5" />
            <path d="M21 21v-2a4.8 4.8 0 0 0-3-4" />
            @break

        @case('clipboard-list')
            <rect x="5" y="3" width="14" height="18" rx="2" />
            <path d="M9 7h6" />
            <path d="M9 11h6" />
            <path d="M9 15h4" />
            @break

        @case('user-plus')
            <circle cx="9" cy="7" r="4" />
            <path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2" />
            <line x1="19" y1="8" x2="19" y2="14" />
            <line x1="16" y1="11" x2="22" y2="11" />
            @break

        @case('log-out')
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
            <polyline points="16,17 21,12 16,7" />
            <line x1="21" y1="12" x2="9" y2="12" />
            @break

        @case('search')
            <circle cx="11" cy="11" r="7" />
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
            @break

        @case('plus')
            <line x1="12" y1="5" x2="12" y2="19" />
            <line x1="5" y1="12" x2="19" y2="12" />
            @break

        @case('x-mark')
            <line x1="18" y1="6" x2="6" y2="18" />
            <line x1="6" y1="6" x2="18" y2="18" />
            @break

        @case('chevron-down')
            <polyline points="6,9 12,15 18,9" />
            @break

        @case('dots-vertical')
            <circle cx="12" cy="5" r="1.5" />
            <circle cx="12" cy="12" r="1.5" />
            <circle cx="12" cy="19" r="1.5" />
            @break

        @case('sun')
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" />
            @break

        @case('moon')
            <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" />
            @break

        @case('star')
            <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26" />
            @break

        @case('check')
            <polyline points="20,6 9,17 4,12" />
            @break

        @case('pencil')
            <path d="M17 3a2.83 2.83 0 0 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
            @break

        @case('trash')
            <polyline points="3,6 5,6 21,6" />
            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
            @break

        @case('funnel')
            <polygon points="22,3 2,3 10,12.46 10,19 14,21 14,12.46 22,3" />
            @break

        @default
            <circle cx="12" cy="12" r="9" />
    @endswitch
</svg>
