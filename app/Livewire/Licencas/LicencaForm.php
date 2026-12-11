<?php

namespace App\Livewire\Licencas;

use App\Models\Licenca;
use App\Services\AuditLogService;
use App\Services\LicencaAtribuicaoService;
use App\Models\LicencaAtribuicao;
use Livewire\Component;

class LicencaForm extends Component
{
    public ?Licenca $licenca = null;

    public string $software           = '';
    public string $versao             = '';
    public string $tipo               = 'assinatura';
    public string $chave              = '';
    public string $quantidade_total   = '1';
    public string $quantidade_em_uso  = '0';
    public string $fornecedor         = '';
    public string $data_aquisicao     = '';
    public string $validade           = '';
    public string $valor              = '';
    public string $observacoes        = '';

    // Seção de atribuições
    public ?int $atribuir_equipamento_id = null;
    public ?int $atribuir_usuario_id     = null;

    protected function rules(): array
    {
        return [
            'software'          => 'required|string|max:255',
            'versao'            => 'nullable|string|max:255',
            'tipo'              => 'required|in:perpetua,assinatura,por_usuario,por_dispositivo',
            'chave'             => 'nullable|string|max:255',
            'quantidade_total'  => 'required|integer|min:1|max:100000',
            'quantidade_em_uso' => 'required|integer|min:0|max:100000|lte:quantidade_total',
            'fornecedor'        => 'nullable|string|max:255',
            'data_aquisicao'    => 'nullable|date',
            'validade'          => 'nullable|date',
            'valor'             => 'nullable|numeric|min:0|max:99999999.99',
            'observacoes'       => 'nullable|string|max:2000',
        ];
    }

    public function mount(?Licenca $licenca = null): void
    {
        if ($licenca?->exists) {
            $this->authorize('update', $licenca);
            $this->licenca            = $licenca;
            $this->software           = $licenca->software;
            $this->versao             = $licenca->versao ?? '';
            $this->tipo               = $licenca->tipo;
            $this->chave              = $licenca->chave ?? '';
            $this->quantidade_total   = (string) $licenca->quantidade_total;
            $this->quantidade_em_uso  = (string) $licenca->quantidade_em_uso;
            $this->fornecedor         = $licenca->fornecedor ?? '';
            $this->data_aquisicao     = $licenca->data_aquisicao?->format('Y-m-d') ?? '';
            $this->validade           = $licenca->validade?->format('Y-m-d') ?? '';
            $this->valor              = $licenca->valor ?? '';
            $this->observacoes        = $licenca->observacoes ?? '';
        } else {
            $this->authorize('create', Licenca::class);
        }
    }

    public function salvar(): void
    {
        $dados = $this->validate();

        $dados['chave']          = $dados['chave'] ?: null;
        $dados['versao']         = $dados['versao'] ?: null;
        $dados['fornecedor']     = $dados['fornecedor'] ?: null;
        $dados['data_aquisicao'] = $dados['data_aquisicao'] ?: null;
        $dados['validade']       = $dados['validade'] ?: null;
        $dados['valor']          = $dados['valor'] ?: null;

        if ($this->licenca?->exists) {
            AuditLogService::atualizar($this->licenca, $dados);
            session()->flash('sucesso', 'Licença atualizada com sucesso.');
        } else {
            AuditLogService::criar(Licenca::class, $dados);
            session()->flash('sucesso', 'Licença cadastrada com sucesso.');
        }

        $this->redirect(route('licencas.index'), navigate: true);
    }

    /** Atribui a licença a um equipamento ou usuário. */
    public function atribuir(): void
    {
        $this->authorize('update', $this->licenca);

        // ValidationException do service é tratada pelo Livewire e vira erro no formulário.
        LicencaAtribuicaoService::atribuir(
            $this->licenca,
            $this->atribuir_equipamento_id,
            $this->atribuir_usuario_id,
        );

        $this->reset(['atribuir_equipamento_id', 'atribuir_usuario_id']);
        session()->flash('sucesso', 'Licença atribuída com sucesso.');
    }

    /** Libera uma atribuição ativa. */
    public function liberar(int $atribuicaoId): void
    {
        $this->authorize('update', $this->licenca);

        $atribuicao = LicencaAtribuicao::where('licenca_id', $this->licenca->id)
            ->where('id', $atribuicaoId)
            ->firstOrFail();

        LicencaAtribuicaoService::liberar($atribuicao);

        session()->flash('sucesso', 'Atribuição liberada com sucesso.');
    }

    public function render()
    {
        $titulo = $this->licenca?->exists ? 'Editar Licença' : 'Nova Licença';

        $equipamentos = \App\Models\Equipamento::orderBy('patrimonio')->get(['id', 'patrimonio', 'marca', 'modelo']);
        $usuarios = \App\Models\User::orderBy('name')->get(['id', 'name']);

        return view('livewire.licencas.licenca-form', compact('titulo', 'equipamentos', 'usuarios'))
            ->layout('layouts.app', ['title' => $titulo]);
    }
}
