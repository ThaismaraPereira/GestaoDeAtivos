<div class="mx-auto max-w-3xl">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-stone-900">Pesquisa de Satisfação</h1>
        <p class="mt-1 text-sm text-stone-500">
            Avalie o sistema numa escala de 1 (muito ruim) a 5 (excelente). Uma resposta a cada 30 dias.
        </p>
    </div>

    @if (session('sucesso'))
        <div role="status" aria-live="polite" class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('sucesso') }}</div>
    @endif

    @if ($proximaResposta)
        <div role="status" class="rounded-md border border-stone-200 bg-white p-6">
            <p class="text-sm text-stone-700">
                Você já respondeu à pesquisa recentemente.
                A próxima resposta poderá ser enviada a partir de
                <strong>{{ $proximaResposta->format('d/m/Y') }}</strong>.
            </p>
        </div>
    @else
        <form wire:submit="enviar" class="space-y-6 rounded-md border border-stone-200 bg-white p-6 sm:p-8">
            @error('geral')
                <div role="alert" class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">{{ $message }}</div>
            @enderror

            @php
                $rotulos = [
                    'facilidade_navegacao' => ['Muito difícil de navegar', 'Muito fácil de navegar'],
                    'eficiencia'           => ['Muito lento para concluir tarefas', 'Muito rápido e eficiente'],
                    'satisfacao_geral'     => ['Muito insatisfeito', 'Muito satisfeito'],
                    'acessibilidade'       => ['Muito difícil de acessar', 'Totalmente acessível'],
                ];
            @endphp

            @foreach ($perguntas as $campo => $titulo)
                <fieldset class="rounded-md border border-stone-200 p-4">
                    <legend class="px-1 text-sm font-semibold text-stone-700">{{ $titulo }} *</legend>
                    <p class="mb-3 text-xs text-stone-500">
                        1 = {{ $rotulos[$campo][0] }} · 5 = {{ $rotulos[$campo][1] }}
                    </p>

                    {{-- Radios nativos: navegáveis por teclado (Tab entra no grupo, setas mudam a opção). --}}
                    <div class="flex flex-wrap gap-4">
                        @foreach (range(1, 5) as $nota)
                            <label for="{{ $campo }}-{{ $nota }}" class="flex cursor-pointer items-center gap-2 rounded-md border border-stone-300 px-3 py-2 text-sm text-stone-700 has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50 focus-within:ring-2 focus-within:ring-amber-400/40">
                                <input wire:model="{{ $campo }}" type="radio" id="{{ $campo }}-{{ $nota }}" value="{{ $nota }}"
                                       class="border-stone-300 text-brand-600 focus:ring-brand-500/40" />
                                {{ $nota }}
                            </label>
                        @endforeach
                    </div>

                    @error($campo) <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </fieldset>
            @endforeach

            <div>
                <label for="pesquisa-comentario" class="mb-1.5 block text-sm font-medium text-stone-700">Comentário (opcional)</label>
                <textarea wire:model="comentario" id="pesquisa-comentario" rows="4"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40"></textarea>
                @error('comentario') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" class="rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-1">
                    Enviar resposta
                </button>
            </div>
        </form>
    @endif
</div>
