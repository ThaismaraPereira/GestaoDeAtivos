<div class="mx-auto max-w-3xl">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">{{ $titulo }}</h1>
        <a href="{{ route('vagas.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-700">← Voltar</a>
    </div>

    <form wire:submit="salvar" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Título *</label>
                <input wire:model="titulo" type="text"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('titulo') border-red-400 @enderror" />
                @error('titulo') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Departamento</label>
                <input wire:model="departamento" type="text" readonly disabled
                    class="w-full cursor-not-allowed rounded-lg border border-slate-200 bg-slate-100 px-3 py-2.5 text-sm text-slate-500 shadow-sm" />
                <p class="mt-1.5 text-xs text-slate-400">Herdado do seu perfil — vagas só podem ser abertas para o seu próprio departamento.</p>
                @error('departamento') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Tipo de Contrato *</label>
                <select wire:model="tipo_contrato"
                    class="w-full rounded-lg border border-slate-300 pl-3 pr-10 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                    <option value="clt">CLT</option>
                    <option value="pj">PJ</option>
                    <option value="estagio">Estágio</option>
                    <option value="temporario">Temporário</option>
                </select>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Modalidade *</label>
                <select wire:model="modalidade"
                    class="w-full rounded-lg border border-slate-300 pl-3 pr-10 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                    <option value="presencial">Presencial</option>
                    <option value="remoto">Remoto</option>
                    <option value="hibrido">Híbrido</option>
                </select>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Salário mínimo (R$)</label>
                <input wire:model="salario_min" type="number" step="0.01" min="0"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Salário máximo (R$)</label>
                <input wire:model="salario_max" type="number" step="0.01" min="0"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('salario_max') border-red-400 @enderror" />
                @error('salario_max') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Data de Abertura</label>
                <input wire:model="data_abertura" type="date"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Data de Encerramento</label>
                <input wire:model="data_encerramento" type="date"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('data_encerramento') border-red-400 @enderror" />
                @error('data_encerramento') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-700">Descrição *</label>
            <textarea wire:model="descricao" rows="4"
                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('descricao') border-red-400 @enderror"></textarea>
            @error('descricao') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-700">Requisitos</label>
            <textarea wire:model="requisitos" rows="3"
                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"></textarea>
        </div>

        {{-- RF05: equipamentos e acessos necessários --}}
        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-700">Equipamentos necessários</label>
            <div class="flex flex-wrap gap-x-6 gap-y-2 rounded-lg border border-slate-200 bg-slate-50 p-3">
                @forelse ($tiposEquipamento as $tipo)
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" wire:model="equipamentos_solicitados" value="{{ $tipo }}" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/40" />
                        {{ $tipo }}
                    </label>
                @empty
                    <p class="text-sm text-slate-500">Nenhum tipo de equipamento cadastrado.</p>
                @endforelse
            </div>
            @error('equipamentos_solicitados') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-700">Acessos necessários</label>
            <textarea wire:model="acessos_solicitados" rows="2" placeholder="Ex.: e-mail corporativo, sistema financeiro, VPN..."
                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"></textarea>
            @error('acessos_solicitados') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('vagas.index') }}" wire:navigate
               class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">Cancelar</a>
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                {{ $this->vaga?->exists ? 'Atualizar' : 'Salvar rascunho' }}
            </button>
        </div>
    </form>
</div>
