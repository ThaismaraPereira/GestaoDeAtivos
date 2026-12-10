{{--
Card container padronizado.
Uso: <x-card>conteúdo</x-card> ou <x-card title="..." icon="...">conteúdo</x-card>
--}}
@props([
    'title' => null,
    'icon' => null,
    'padding' => 'p-6',
    'class' => '',
])

@php
    $classes = "rounded-xl border border-slate-200 bg-white shadow-sm {$padding} {$class}";
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    @if ($title)
        <div class="mb-4 flex items-center gap-2">
            @if ($icon)
                <x-icon :name="$icon" class="h-4 w-4 text-slate-400" />
            @endif
            <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500">{{ $title }}</h3>
        </div>
    @endif
    {{ $slot }}
</div>
