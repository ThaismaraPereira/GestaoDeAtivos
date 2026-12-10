<div class="mx-auto max-w-2xl">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">{{ $titulo }}</h1>
        <a href="{{ route('usuarios.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-700">← Voltar</a>
    </div>

    <form wire:submit="salvar" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div>
            <label for="usuario-nome" class="mb-1.5 block text-sm font-medium text-slate-700">Nome *</label>
            <input wire:model="name" id="usuario-nome" type="text" autocomplete="off" spellcheck="false"
                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('name') border-red-400 @enderror" />
            @error('name') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="usuario-email" class="mb-1.5 block text-sm font-medium text-slate-700">E-mail *</label>
            <input wire:model="email" id="usuario-email" type="email" autocomplete="off" spellcheck="false"
                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('email') border-red-400 @enderror" />
            @error('email') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="usuario-departamento" class="mb-1.5 block text-sm font-medium text-slate-700">Departamento</label>
            <input wire:model="departamento" id="usuario-departamento" type="text" placeholder="Ex.: Tecnologia da Informação…"
                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('departamento') border-red-400 @enderror" />
            <p class="mt-1.5 text-xs text-slate-500">Usado para agrupar os equipamentos deste usuário no dashboard.</p>
            @error('departamento') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="usuario-senha" class="mb-1.5 block text-sm font-medium text-slate-700">
                Senha {{ $this->usuario?->exists ? '(deixe em branco para manter a atual)' : '*' }}
            </label>
            <input wire:model="password" id="usuario-senha" type="password"
                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('password') border-red-400 @enderror" />
            @error('password') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-700">Perfis (RBAC) *</label>
            <div class="grid grid-cols-2 gap-2 rounded border border-slate-200 p-3">
                @foreach ($rolesDisponiveis as $role)
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" wire:model="rolesSelecionadas" value="{{ $role }}" class="rounded border-slate-300" />
                        {{ $role }}
                    </label>
                @endforeach
            </div>
            @error('rolesSelecionadas') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-2">
            <input wire:model="ativo" type="checkbox" id="usuario-ativo" class="rounded border-slate-300" />
            <label for="usuario-ativo" class="text-sm text-slate-700">Conta ativa</label>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('usuarios.index') }}" wire:navigate
               class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">Cancelar</a>
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2" wire:loading.attr="disabled" wire:target="salvar" wire:loading.class="opacity-75 cursor-wait">
                <span wire:loading.remove wire:target="salvar">{{ $this->usuario?->exists ? 'Atualizar' : 'Cadastrar' }}</span>
                <span wire:loading wire:target="salvar">Salvando…</span>
            </button>
        </div>
    </form>
</div>
