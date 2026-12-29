{{-- Alterna claro/escuro; a escolha fica salva neste navegador. --}}
<button type="button" onclick="alternarTema()" {{ $attributes->merge(['class' => 'flex items-center gap-1.5 rounded-md px-2 py-1 text-xs text-stone-400 transition hover:bg-stone-900 hover:text-stone-200']) }} title="Alternar modo claro/escuro" aria-label="Alternar modo claro/escuro">
    <x-icon name="moon" class="h-3.5 w-3.5 text-stone-500 dark:hidden" />
    <x-icon name="sun" class="hidden h-3.5 w-3.5 text-stone-500 dark:block" />
</button>
