{{-- Faixa da demo isolada: troca de perfil sem login e "Recomeçar demo". --}}
@if (config('demo.isolado'))
    @php($emailAtual = auth()->user()?->email)
    <div data-tema-fixo class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1.5 bg-amber-400 px-4 py-1.5 text-sm text-stone-900 lg:pl-64" role="region" aria-label="Demonstração">
        <span class="font-semibold">Demo · dados fictícios</span>
        <span class="text-stone-800">Ver como:</span>
        @foreach (config('demo.perfis') as $chave => [$rotulo, $email])
            <form method="POST" action="{{ route('demo.entrar', $chave) }}">
                @csrf
                <button type="submit" @if ($email === $emailAtual) aria-current="true" @endif
                    class="rounded-sm px-2 py-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-stone-900 {{ $email === $emailAtual ? 'bg-stone-900 text-amber-300' : 'hover:bg-amber-300' }}">{{ $rotulo }}</button>
            </form>
        @endforeach
        <form method="POST" action="{{ route('demo.recomecar') }}">
            @csrf
            <button type="submit" class="font-semibold underline underline-offset-2 hover:no-underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-stone-900">Recomeçar demo</button>
        </form>
    </div>
@endif
