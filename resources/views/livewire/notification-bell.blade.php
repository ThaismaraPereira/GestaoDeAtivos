<div x-data="{ open: false }" class="relative">
    <button type="button" @click="open = ! open" aria-haspopup="true" :aria-expanded="open.toString()" aria-label="Notificações{{ $naoLidas > 0 ? " ({$naoLidas} não lidas)" : '' }}" class="relative rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
        </svg>

        @if ($naoLidas > 0)
            <span aria-hidden="true" class="absolute -top-0.5 -right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white ring-2 ring-white">
                {{ $naoLidas > 9 ? '9+' : $naoLidas }}
            </span>
        @endif
    </button>

    <div x-show="open" @click.outside="open = false" @keydown.escape.window="open = false" x-cloak
         role="menu"
         aria-label="Notificações"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         class="absolute right-0 z-50 mt-2 w-80 rounded-xl border border-slate-200 bg-white shadow-lg overscroll-behavior-contain">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
            <span class="text-sm font-semibold text-slate-700">Notificações</span>
            @if ($naoLidas > 0)
                <button wire:click="marcarTodasComoLidas" class="text-xs font-medium text-indigo-600 hover:text-indigo-800">Marcar todas como lidas</button>
            @endif
        </div>

        <div class="max-h-80 overflow-y-auto">
            @forelse ($notificacoes as $notificacao)
                <button wire:click="marcarComoLida('{{ $notificacao->id }}')"
                        class="block w-full border-b border-slate-50 px-4 py-3 text-left text-sm transition hover:bg-slate-50 focus:outline-none focus-visible:bg-indigo-50 focus-visible:text-indigo-700 {{ $notificacao->read_at ? 'text-slate-500' : 'text-slate-700 font-medium' }}">
                    @php $dados = $notificacao->data; @endphp
                    <p>
                        @if (!empty($dados['equipamentos']))
                            {{ count($dados['equipamentos']) }} equipamento(s) com garantia vencendo.
                        @endif
                        @if (!empty($dados['licencas']))
                            {{ count($dados['licencas']) }} licença(s) vencendo.
                        @endif
                        @if (!empty($dados['chips']))
                            {{ count($dados['chips']) }} chip(s) com fidelidade terminando.
                        @endif
                    </p>
                    <p class="mt-1 text-xs text-slate-500">{{ $notificacao->created_at->diffForHumans() }}</p>
                </button>
            @empty
                <p class="px-4 py-6 text-center text-sm text-slate-500">Nenhuma notificação.</p>
            @endforelse
        </div>
    </div>
</div>
