{{--
Botão de ícone isolado para ações em tabelas/linhas.
Garante aria-label e focus-visible.
--}}
@props([
    'label',
    'color' => 'slate',
    'size' => 'sm',
])

@php
    $colorMap = [
        'slate' => 'text-slate-500 hover:text-slate-700 hover:bg-slate-100 focus-visible:ring-slate-500',
        'indigo' => 'text-indigo-600 hover:text-indigo-700 hover:bg-indigo-50 focus-visible:ring-indigo-500',
        'red' => 'text-red-600 hover:text-red-700 hover:bg-red-50 focus-visible:ring-red-500',
        'green' => 'text-green-600 hover:text-green-700 hover:bg-green-50 focus-visible:ring-green-500',
    ];

    $sizeClasses = $size === 'sm'
        ? 'rounded-md p-1.5'
        : 'rounded-lg p-2';

    $classes = "inline-flex items-center justify-center transition focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-1 {$sizeClasses} {$colorMap[$color]}";
@endphp

<button type="button" {{ $attributes->merge(['class' => $classes]) }} aria-label="{{ $label }}" title="{{ $label }}">
    {{ $slot }}
</button>
