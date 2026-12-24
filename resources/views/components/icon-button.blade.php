{{--
Botão de ícone isolado para ações em tabelas/linhas.
Garante aria-label e focus-visible.
--}}
@props([
    'label',
    'color' => 'stone',
    'size' => 'sm',
])

@php
    $colorMap = [
        'stone' => 'text-stone-500 hover:text-stone-700 hover:bg-stone-100 focus-visible:ring-stone-500',
        'brand' => 'text-brand-600 hover:text-brand-700 hover:bg-brand-50 focus-visible:ring-brand-500',
        'red' => 'text-red-600 hover:text-red-700 hover:bg-red-50 focus-visible:ring-red-500',
        'green' => 'text-green-600 hover:text-green-700 hover:bg-green-50 focus-visible:ring-green-500',
    ];

    $sizeClasses = $size === 'sm'
        ? 'rounded-md p-1.5'
        : 'rounded-md p-2';

    $classes = "inline-flex items-center justify-center transition focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-1 {$sizeClasses} {$colorMap[$color]}";
@endphp

<button type="button" {{ $attributes->merge(['class' => $classes]) }} aria-label="{{ $label }}" title="{{ $label }}">
    {{ $slot }}
</button>
