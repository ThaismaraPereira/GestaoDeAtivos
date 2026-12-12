{{-- Demo isolada: entrada sem login real. "Demo" entra como Admin TI; os outros botões escolhem o perfil. --}}
<div>
    <h1 class="text-2xl font-bold text-stone-900">Demonstração</h1>
    <p class="mt-1.5 text-sm text-stone-600">Explore o sistema com dados fictícios, sem cadastro. O que você alterar vale só para você e some após {{ config('demo.ttl_minutos') }} min sem uso.</p>

    <form method="POST" action="{{ route('demo.entrar', 'admin') }}" class="mt-6">
        @csrf
        <x-primary-button class="w-full justify-center py-3">Entrar na demo</x-primary-button>
    </form>

    <p class="mt-6 text-sm font-semibold text-stone-900">Ou veja como outro perfil</p>
    <div class="mt-2 grid grid-cols-2 gap-2">
        @foreach (config('demo.perfis') as $chave => [$rotulo])
            <form method="POST" action="{{ route('demo.entrar', $chave) }}">
                @csrf
                <button type="submit" class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm font-medium text-stone-800 hover:border-brand-600 hover:text-brand-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">{{ $rotulo }}</button>
            </form>
        @endforeach
    </div>
    <p class="mt-3 text-xs text-stone-500">Dá para trocar de perfil a qualquer momento pela faixa amarela no topo.</p>
</div>
