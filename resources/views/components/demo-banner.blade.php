{{-- Faixa da demo isolada: lembra que os dados são fictícios e permite recomeçar. --}}
@if (config('demo.isolado'))
    <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1 bg-amber-400 px-4 py-1.5 text-sm text-stone-900 lg:pl-64" role="status">
        <span>Demonstração com dados fictícios. Alterações valem só para você e somem após {{ config('demo.ttl_minutos') }} min sem uso.</span>
        <form method="POST" action="{{ route('demo.recomecar') }}">
            @csrf
            <button type="submit" class="font-semibold underline underline-offset-2 hover:no-underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-stone-900">Recomeçar demo</button>
        </form>
    </div>
@endif
