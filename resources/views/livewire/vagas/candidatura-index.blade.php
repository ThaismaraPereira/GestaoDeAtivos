<div>
    @if (session('sucesso'))
        <div role="status" aria-live="polite" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('sucesso') }}</div>
    @endif

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-stone-900">Candidaturas</h1>
            <p class="text-sm text-stone-500">{{ $vaga->titulo }} — {{ $vaga->departamento }}</p>
        </div>
        <a href="{{ route('vagas.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm font-medium text-stone-500 hover:text-stone-700">← Voltar para Vagas</a>
    </div>

    {{-- Adicionar candidatura --}}
    @can('update', $vaga)
        <form wire:submit="adicionar" class="mb-6 grid grid-cols-1 gap-3 rounded-md border border-stone-200 bg-white p-5 sm:grid-cols-5">
            <div class="sm:col-span-1">
                <label for="cand-nome" class="mb-1.5 block text-sm font-medium text-stone-700">Nome</label>
                <input wire:model="nome" id="cand-nome" type="text" placeholder="Ex.: João da Silva…"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40 @error('nome') border-red-400 @enderror" />
                @error('nome') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-1">
                <label for="cand-email" class="mb-1.5 block text-sm font-medium text-stone-700">E-mail</label>
                <input wire:model="email" id="cand-email" type="email" placeholder="Ex.: joao@example.com…"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40 @error('email') border-red-400 @enderror" />
                @error('email') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-1">
                <label for="cand-telefone" class="mb-1.5 block text-sm font-medium text-stone-700">Telefone</label>
                <input wire:model="telefone" id="cand-telefone" type="text" placeholder="Ex.: (41) 99999-0000…"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40" />
            </div>
            <div class="sm:col-span-1">
                <label for="cand-curriculo" class="mb-1.5 block text-sm font-medium text-stone-700">Currículo</label>
                <input wire:model="curriculo" id="cand-curriculo" type="file" accept=".pdf,.doc,.docx"
                    class="w-full rounded border border-stone-300 px-2 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-brand-500" />
                <div wire:loading wire:target="curriculo" class="mt-1 text-xs text-stone-500">Enviando…</div>
                @error('curriculo') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-1">
                <button type="submit" class="w-full rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-1">
                    + Adicionar Candidatura
                </button>
            </div>
        </form>
    @endcan

    <div class="overflow-x-auto rounded-md border border-stone-200 bg-white">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <thead class="bg-stone-50">
                <tr>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">Nome</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">Contato</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">Currículo</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">Status</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">Responsável</th>
                    @can('update', $vaga)
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">Alterar Status</th>
                    @endcan
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">LGPD</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($candidaturas as $candidatura)
                    <tr class="hover:bg-stone-50">
                        <td class="px-4 py-3">{{ $candidatura->nome }}</td>
                        <td class="px-4 py-3 text-stone-500">{{ $candidatura->email }} @if($candidatura->telefone) · {{ $candidatura->telefone }} @endif</td>
                        <td class="px-4 py-3">
                            @if ($candidatura->curriculo_path)
                                <a href="{{ route('candidaturas.curriculo', $candidatura) }}" class="font-medium text-brand-600 hover:text-brand-800">Baixar</a>
                            @else
                                <span class="text-stone-500">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-stone-100 px-2 py-0.5 text-xs font-medium text-stone-700">
                                {{ str_replace('_', ' ', ucfirst($candidatura->status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $candidatura->responsavel?->name ?? '—' }}</td>
                        @can('update', $vaga)
                            <td class="px-4 py-3">
                                <select wire:change="atualizarStatus({{ $candidatura->id }}, $event.target.value)"
                                        class="rounded border border-stone-300 px-2 py-1 text-xs focus:outline-none focus:ring-2 focus:ring-brand-500">
                                    @foreach ($statusDisponiveis as $status)
                                        <option value="{{ $status }}" @selected($candidatura->status === $status)>
                                            {{ str_replace('_', ' ', ucfirst($status)) }}
                                        </option>
                                    @endforeach
                                </select>

                                @can('registrarCandidatoAprovado', $vaga)
                                    <button wire:click="registrarAprovado({{ $candidatura->id }})"
                                            wire:confirm="Confirma {{ $candidatura->nome }} como candidato aprovado para esta vaga?"
                                            class="mt-1 block text-xs font-medium text-green-600 hover:text-green-800">
                                        Registrar como aprovado (RF13)
                                    </button>
                                @endcan
                            </td>
                        @endcan
                        <td class="px-4 py-3">
                            @can('anonimizar', $candidatura)
                                @if ($candidatura->nome !== 'Candidato anonimizado')
                                    <button wire:click="anonimizar({{ $candidatura->id }})"
                                            wire:confirm="Confirma a anonimização dos dados deste candidato? Essa ação não pode ser desfeita."
                                            class="text-xs font-medium text-red-600 hover:text-red-800">Anonimizar dados</button>
                                @else
                                    <span class="text-xs text-stone-500">Anonimizado</span>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">
                        <x-empty-state title="Nenhuma candidatura registrada" message="Os candidatos interessados aparecerão aqui." />
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
