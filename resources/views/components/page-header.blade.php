{{--
Cabeçalho padrão de página: título, descrição opcional e slot para ação primária.
Mantém hierarquia consistente em todas as telas do sistema.
--}}
<div class="mb-6 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-stone-900">{{ $title }}</h1>
        @isset($description)
            <p class="mt-1 text-sm text-stone-500">{{ $description }}</p>
        @endisset
    </div>
    <div class="flex items-center gap-3">
        {{ $action ?? '' }}
    </div>
</div>
