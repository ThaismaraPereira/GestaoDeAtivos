@props(['status', 'cores' => [], 'labels' => []])

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset ring-black/5 ' . ($cores[$status] ?? 'bg-slate-100 text-slate-600')]) }}>
    {{ $labels[$status] ?? str_replace('_', ' ', ucfirst($status)) }}
</span>
