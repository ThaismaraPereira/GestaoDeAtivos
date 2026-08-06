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

        @default
            <circle cx="12" cy="12" r="9" />
    @endswitch
</svg>
