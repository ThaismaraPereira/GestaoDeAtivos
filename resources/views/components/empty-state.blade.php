{{--
Estado vazio padronizado: ícone, mensagem e ação opcional.
--}}
@props([
    'icon' => 'clipboard-list',
    'title' => 'Nenhum registro encontrado',
    'message' => null,
])

<div class="flex flex-col items-center justify-center py-12 text-center">
    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400 mb-4">
        <x-icon :name="$icon" class="h-6 w-6" />
    </span>
    <p class="text-sm font-medium text-slate-700">{{ $title }}</p>
    @isset($message)
        <p class="mt-1 text-sm text-slate-500">{{ $message }}</p>
    @endisset
    <div class="mt-4">
        {{ $action ?? '' }}
    </div>
</div>
