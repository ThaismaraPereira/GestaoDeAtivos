<?php

namespace App\Livewire\Vagas;

use App\Models\TipoEquipamento;
use App\Models\Vaga;
use App\Services\AuditLogService;
use Livewire\Component;
use Livewire\Attributes\Locked;

class VagaForm extends Component
{
    public ?Vaga $vaga = null;

    public string $titulo             = '';

    /**
     * Sempre herdado do perfil de quem abre a vaga (nunca digitado
     * livremente) — Gestor só pode abrir vaga para o próprio departamento.
     * #[Locked] impede que o valor seja alterado via manipulação do DOM/
     * requisição Livewire forjada, mesmo com o input desabilitado na view.
     */
    #[Locked]
    public string $departamento       = '';

    public string $descricao          = '';
    public string $requisitos         = '';
    public string $salario_min        = '';
    public string $salario_max        = '';
    public string $tipo_contrato      = 'clt';
    public string $modalidade         = 'presencial';
    public array  $equipamentos_solicitados = [];
    public string $acessos_solicitados = '';
    public string $data_abertura      = '';
    public string $data_encerramento  = '';

    protected function rules(): array
    {
        return [
            'titulo'                   => 'required|string|max:255',
            'departamento'              => 'required|string|max:255',
            'descricao'                 => 'required|string|max:5000',
            'requisitos'                => 'nullable|string|max:5000',
            'salario_min'               => 'nullable|numeric|min:0|max:999999.99',
            'salario_max'               => 'nullable|numeric|min:0|max:999999.99|gte:salario_min',
            'tipo_contrato'             => 'required|in:clt,pj,estagio,temporario',
            'modalidade'                => 'required|in:presencial,remoto,hibrido',
            'equipamentos_solicitados'  => 'nullable|array|max:50',
            'equipamentos_solicitados.*' => 'string|max:255',
            'acessos_solicitados'       => 'nullable|string|max:2000',
            'data_abertura'             => 'nullable|date',
            'data_encerramento'         => 'nullable|date|after_or_equal:data_abertura',
        ];
    }

    public function mount(?Vaga $vaga = null): void
    {
        if ($vaga?->exists) {
            $this->authorize('update', $vaga);
            $this->vaga                    = $vaga;
            $this->titulo                  = $vaga->titulo;
            $this->departamento            = $vaga->departamento;
            $this->descricao               = $vaga->descricao;
            $this->requisitos              = $vaga->requisitos ?? '';
            $this->salario_min             = $vaga->salario_min ?? '';
            $this->salario_max             = $vaga->salario_max ?? '';
            $this->tipo_contrato           = $vaga->tipo_contrato;
            $this->modalidade              = $vaga->modalidade;
            $this->equipamentos_solicitados = $vaga->equipamentos_solicitados ?? [];
            $this->acessos_solicitados     = $vaga->acessos_solicitados ?? '';
            $this->data_abertura           = $vaga->data_abertura?->format('Y-m-d') ?? '';
            $this->data_encerramento       = $vaga->data_encerramento?->format('Y-m-d') ?? '';
        } else {
            $this->authorize('create', Vaga::class);

            abort_unless(
                filled(auth()->user()->departamento),
                403,
                'Seu usuário não tem um departamento definido. Peça para um Admin TI configurar isso em /usuarios antes de abrir uma vaga.'
            );

            $this->departamento = auth()->user()->departamento;
        }
    }

    public function salvar(): void
    {
        $dados = $this->validate();

        $dados['requisitos']              = $dados['requisitos'] ?: null;
        $dados['salario_min']             = $dados['salario_min'] ?: null;
        $dados['salario_max']             = $dados['salario_max'] ?: null;
        $dados['equipamentos_solicitados'] = $dados['equipamentos_solicitados'] ?: null;
        $dados['acessos_solicitados']     = $dados['acessos_solicitados'] ?: null;
        $dados['data_abertura']           = $dados['data_abertura'] ?: null;
        $dados['data_encerramento']       = $dados['data_encerramento'] ?: null;

        if ($this->vaga?->exists) {
            AuditLogService::atualizar($this->vaga, $dados);
            session()->flash('sucesso', 'Vaga atualizada com sucesso.');
        } else {
            $dados['status']     = 'rascunho';
            $dados['criado_por'] = auth()->id();
            AuditLogService::criar(Vaga::class, $dados);
            session()->flash('sucesso', 'Vaga cadastrada como rascunho.');
        }

        $this->redirect(route('vagas.index'), navigate: true);
    }

    public function render()
    {
        $titulo = $this->vaga?->exists ? 'Editar Vaga' : 'Nova Vaga';
        $tiposEquipamento = TipoEquipamento::where('ativo', true)->orderBy('nome')->pluck('nome');

        return view('livewire.vagas.vaga-form', compact('titulo', 'tiposEquipamento'))
            ->layout('layouts.app', ['title' => $titulo]);
    }
}
