<?php

namespace App\Livewire\Satisfacao;

use App\Models\PesquisaSatisfacao;
use App\Services\AuditLogService;
use Livewire\Component;

/**
 * Pesquisa de satisfação (objetivo específico c, escala Likert 1 a 5).
 * Acessível a qualquer usuário autenticado; cada um responde no máximo uma
 * vez a cada 30 dias — a regra vale no servidor, não só na tela.
 */
class PesquisaSatisfacaoForm extends Component
{
    public string $facilidade_navegacao = '';
    public string $eficiencia = '';
    public string $satisfacao_geral = '';
    public string $acessibilidade = '';
    public string $comentario = '';

    public function mount(): void
    {
        $this->authorize('responder', PesquisaSatisfacao::class);
    }

    protected function rules(): array
    {
        // Likert: cada pergunta é obrigatória e só aceita 1..5.
        $resposta = 'required|integer|between:1,5';

        return [
            'facilidade_navegacao' => $resposta,
            'eficiencia' => $resposta,
            'satisfacao_geral' => $resposta,
            'acessibilidade' => $resposta,
            'comentario' => 'nullable|string|max:2000',
        ];
    }

    public function enviar(): void
    {
        $this->authorize('responder', PesquisaSatisfacao::class);

        if (PesquisaSatisfacao::proximaRespostaPermitida(auth()->user()) !== null) {
            $this->addError('geral', 'Você já respondeu à pesquisa nos últimos 30 dias.');

            return;
        }

        $dados = $this->validate();
        $dados['usuario_id'] = auth()->id();
        $dados['comentario'] = $dados['comentario'] ?: null;

        AuditLogService::criar(PesquisaSatisfacao::class, $dados);

        $this->reset(['facilidade_navegacao', 'eficiencia', 'satisfacao_geral', 'acessibilidade', 'comentario']);
        session()->flash('sucesso', 'Obrigado! Sua resposta foi registrada.');
    }

    public function render()
    {
        return view('livewire.satisfacao.pesquisa-satisfacao-form', [
            'perguntas' => PesquisaSatisfacao::PERGUNTAS,
            'proximaResposta' => PesquisaSatisfacao::proximaRespostaPermitida(auth()->user()),
        ])->layout('layouts.app', ['title' => 'Pesquisa de Satisfação']);
    }
}
