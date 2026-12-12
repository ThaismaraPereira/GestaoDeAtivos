{{-- Demo isolada: entra com um perfil de exemplo, sem senha. Some fora da demo. --}}
@if (config('demo.isolado'))
    <div class="mt-8 border-t border-stone-200 pt-6">
        <p class="text-sm font-semibold text-stone-900">Demonstração: entre como</p>
        <p class="mt-1 text-xs text-stone-600">Dados fictícios. Suas alterações ficam só nesta sessão e somem em até {{ config('demo.ttl_minutos') }} min sem uso.</p>
        <div class="mt-3 grid grid-cols-2 gap-2">
            @foreach (config('demo.perfis') as $chave => [$rotulo])
                <form method="POST" action="{{ route('demo.entrar', $chave) }}">
                    @csrf
                    <button type="submit" class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm font-medium text-stone-800 hover:border-brand-600 hover:text-brand-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">{{ $rotulo }}</button>
                </form>
            @endforeach
        </div>
    </div>
@endif
