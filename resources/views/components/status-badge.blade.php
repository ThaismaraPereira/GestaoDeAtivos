@props(['status', 'cores' => [], 'labels' => []])

@php
    $baseClasses = 'inline-flex items-center gap-1.5 rounded-sm px-2 py-0.5 text-xs font-semibold';
    $colorClasses = $cores[$status] ?? 'bg-stone-100 text-stone-600';
@endphp

<span {{ $attributes->merge(['class' => "{$baseClasses} {$colorClasses}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-80" aria-hidden="true"></span>
    {{ $labels[$status] ?? str_replace('_', ' ', ucfirst($status)) }}
</span>
