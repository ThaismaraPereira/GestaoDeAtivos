<div class="mx-auto max-w-3xl">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Pesquisa de Satisfação</h1>
        <p class="mt-1 text-sm text-slate-500">
            Avalie o sistema numa escala de 1 (muito ruim) a 5 (excelente). Uma resposta a cada 30 dias.
        </p>
    </div>

    @if (session('sucesso'))
        <div role="status" aria-live="polite" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('sucesso') }}</div>
    @endif

    @if ($proximaResposta)
        <div role="status" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-700">
                Você já respondeu à pesquisa recentemente.
                A próxima resposta poderá ser enviada a partir de
                <strong>{{ $proximaResposta->format('d/m/Y') }}</strong>.
            </p>
        </div>
    @else
        <form wire:submit="enviar" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @error('geral')
                <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">{{ $message }}</div>
            @enderror

            @php
                // Rótulos extremos das escalas Likert: cada pergunta tem a sua
                // legenda para o usuário saber o que 1 e 5 significam.
                $rotulos = [
                    'facilidade_navegacao' => ['Muito difícil de navegar', 'Muito fácil de navegar'],
                    'eficiencia'           => ['Muito lento para concluir tarefas', 'Muito rápido e eficiente'],
                    'satisfacao_geral'     => ['Muito insatisfeito', 'Muito satisfeito'],
                    'acessibilidade'       => ['Muito difícil de acessar', 'Totalmente acessível'],
                ];
            @endphp

            @foreach ($perguntas as $campo => $titulo)
                <fieldset class="rounded-lg border border-slate-200 p-4">
                    <legend class="px-1 text-sm font-semibold text-slate-700">{{ $titulo }} *</legend>
                    <p class="mb-3 text-xs text-slate-500">
                        1 = {{ $rotulos[$campo][0] }} · 5 = {{ $rotulos[$campo][1] }}
                    </p>

                    {{-- Radios nativos: navegáveis por teclado (Tab entra no grupo, setas mudam a opção). --}}
                    <div class="flex flex-wrap gap-4">
                        @foreach (range(1, 5) as $nota)
                            <label for="{{ $campo }}-{{ $nota }}" class="flex cursor-pointer items-center gap-2 rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-700 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50">
                                <input wire:model="{{ $campo }}" type="radio" id="{{ $campo }}-{{ $nota }}" value="{{ $nota }}"
                                       class="border-slate-300 text-indigo-600 focus:ring-indigo-500/40" />
                                {{ $nota }}
                            </label>
                        @endforeach
                    </div>

                    @error($campo) <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </fieldset>
            @endforeach

            <div>
                <label for="pesquisa-comentario" class="mb-1.5 block text-sm font-medium text-slate-700">Comentário (opcional)</label>
                <textarea wire:model="comentario" id="pesquisa-comentario" rows="4"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"></textarea>
                @error('comentario') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                    Enviar resposta
                </button>
            </div>
        </form>
    @endif
</div>
