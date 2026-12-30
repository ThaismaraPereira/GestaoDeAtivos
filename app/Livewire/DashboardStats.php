<?php

namespace App\Livewire;

use App\Models\Candidatura;
use App\Models\Chip;
use App\Models\Desligamento;
use App\Models\Equipamento;
use App\Models\Licenca;
use App\Models\LogAuditoria;
use App\Models\TipoEquipamento;
use App\Models\User;
use App\Models\Vaga;
use App\Support\Roles;
use Livewire\Component;

/**
 * RF04: painel inicial com indicadores dos módulos + atividade recente.
 * Toda regra de negócio (limiares de alerta, o que cada perfil enxerga,
 * tradução da trilha de auditoria) vive aqui — a view só recebe arrays
 * prontos para renderizar (Clean Architecture: nada de lógica na tela).
 */
class DashboardStats extends Component
{
    /** Traduz o código técnico da ação registrada em logs_auditoria numa frase legível. */
    private const ACOES = [
        'criar' => 'criou',
        'atualizar' => 'atualizou',
        'deletar' => 'excluiu',
        'ativar' => 'ativou',
        'desativar' => 'desativou',
        'desativar_conta' => 'desativou a conta de',
        'devolucao_por_desligamento' => 'enviou para avaliação',
        'avaliar_devolucao' => 'avaliou a devolução de',
        'desvinculacao_por_desligamento' => 'desvinculou',
        'sincronizar_perfis' => 'atualizou os perfis de',
        'confiar_dispositivo' => 'confiou por 30 dias em um novo dispositivo para',
        'revogar_dispositivo_confiavel' => 'revogou um dispositivo confiável de',
        'revogar_todos_dispositivos_confiaveis' => 'revogou todos os dispositivos confiáveis de',
    ];

    /** Mesmas ações quando o usuário age sobre a própria conta (ex.: confiar no próprio dispositivo). */
    private const ACOES_PROPRIAS = [
        'confiar_dispositivo' => 'confiou em um novo dispositivo por 30 dias',
        'revogar_dispositivo_confiavel' => 'revogou um dos seus dispositivos confiáveis',
        'revogar_todos_dispositivos_confiaveis' => 'revogou todos os seus dispositivos confiáveis',
    ];

    /** Traduz o nome da classe do model auditado para um substantivo legível. */
    private const ENTIDADES = [
        'Equipamento' => 'um equipamento',
        'Licenca' => 'uma licença',
        'Chip' => 'um chip',
        'Vaga' => 'uma vaga',
        'Candidatura' => 'uma candidatura',
        'Desligamento' => 'um desligamento',
        'User' => 'um usuário',
        'DispositivoConfiavel' => 'um dispositivo confiável',
        'TipoEquipamento' => 'um tipo de equipamento',
        'PesquisaSatisfacao' => 'uma resposta de satisfação',
    ];

    private const CORES_STATUS_EQUIPAMENTO = [
        'disponivel' => 'bg-stone-400',
        'em_uso' => 'bg-brand-500',
        'manutencao' => 'bg-amber-500',
        'aguardando_avaliacao' => 'bg-orange-500',
        'descartado' => 'bg-stone-300',
    ];

    private const LABELS_STATUS_EQUIPAMENTO = [
        'disponivel' => 'Disponível',
        'em_uso' => 'Em uso',
        'manutencao' => 'Manutenção',
        'aguardando_avaliacao' => 'Aguardando avaliação',
        'descartado' => 'Descartado',
    ];

    /** Paleta cíclica pros departamentos — não há um número fixo deles, ao contrário dos status. */
    private const CORES_DEPARTAMENTO = [
        'bg-brand-500', 'bg-emerald-500', 'bg-amber-500', 'bg-rose-500',
        'bg-sky-500', 'bg-brand-500', 'bg-teal-500', 'bg-orange-500',
    ];

    private const SEM_DEPARTAMENTO = 'Sem departamento / estoque';

    /**
     * Filtro opcional por tipo de equipamento — afeta as duas distribuições
     * (status e departamento). String (não int) de propósito: o <select>
     * manda "" pra "Todos os tipos", e manter o tipo simples evita depender
     * da coerção automática de tipos do Livewire para propriedades ?int.
     */
    public string $filtroTipo = '';

    public function render()
    {
        $user = auth()->user();

        $secoes = [$this->secaoAtivos($user)];

        if ($user->hasAnyRole(Roles::MODULO_VAGAS)) {
            $secoes[] = $this->secaoVagas();
        }

        if ($user->hasAnyRole([Roles::RH_PRINCIPAL, Roles::AUTORIDADE])) {
            $secoes[] = $this->secaoDesligamentos();
        }

        return view('livewire.dashboard-stats', [
            'secoes' => $secoes,
            'tiposEquipamento' => TipoEquipamento::orderBy('nome')->get(['id', 'nome']),
            'distribuicaoEquipamentos' => $this->distribuicaoEquipamentos(),
            'distribuicaoDepartamentos' => $this->distribuicaoDepartamentos(),
            'atividadesRecentes' => $this->atividadesRecentes(),
        ]);
    }

    private function secaoAtivos(User $user): array
    {
        $garantiasVencendo = Equipamento::whereNotNull('garantia_ate')
            ->whereBetween('garantia_ate', [now(), now()->addDays(30)])
            ->count();

        $licencasVencendo = Licenca::whereNotNull('validade')
            ->whereBetween('validade', [now(), now()->addDays(30)])
            ->count();

        return [
            'titulo' => 'Ativos de TI',
            'cards' => [
                $this->card('Equipamentos cadastrados', Equipamento::count(), 'monitor', 'slate', route('equipamentos.index')),
                $this->card('Em uso', Equipamento::where('status', 'em_uso')->count(), 'monitor', 'brand', route('equipamentos.index', ['filterStatus' => 'em_uso'])),
                $this->card('Em manutenção', Equipamento::where('status', 'manutencao')->count(), 'alert-triangle', 'amber', route('equipamentos.index', ['filterStatus' => 'manutencao'])),
                $this->card('Aguardando avaliação', Equipamento::where('status', 'aguardando_avaliacao')->count(), 'clock', 'amber', route('equipamentos.index', ['filterStatus' => 'aguardando_avaliacao'])),
                $this->card('Garantias vencendo (30 dias)', $garantiasVencendo, 'alert-triangle', 'amber'),
                $this->card('Licenças vencendo (30 dias)', $licencasVencendo, 'alert-triangle', 'amber', route('licencas.index')),
                $this->card('Chips ativos', Chip::where('status', 'ativo')->count(), 'device-mobile', 'green', route('chips.index')),
                $this->card('Notificações', $user->unreadNotifications->count(), 'bell'),
            ],
        ];
    }

    private function secaoVagas(): array
    {
        return [
            'titulo' => 'Recrutamento e seleção',
            'cards' => [
                $this->card('Vagas abertas', Vaga::whereIn('status', ['em_divulgacao', 'em_selecao'])->count(), 'briefcase', 'brand'),
                $this->card('Candidaturas em andamento', Candidatura::whereNotIn('status', [
                    'contratado', 'reprovado', 'desistencia', 'proposta_recusada',
                ])->count(), 'briefcase', 'brand'),
            ],
        ];
    }

    private function secaoDesligamentos(): array
    {
        $pendentes = Desligamento::whereIn('status', ['pendente', 'aprovado'])->count();

        return [
            'titulo' => 'Desligamentos',
            'cards' => [
                $this->card('Desligamentos pendentes', $pendentes, 'user-minus'),
            ],
        ];
    }

    private function tipoFiltradoId(): ?int
    {
        return $this->filtroTipo !== '' ? (int) $this->filtroTipo : null;
    }

    /**
     * @return array{label: string, valor: int, icone: string, tom: string, url: string|null}
     */
    private function card(string $label, int $valor, string $icone, ?string $tom = null, ?string $url = null): array
    {
        return [
            'label' => $label,
            'valor' => $valor,
            'icone' => $icone,
            // Sem tom explícito: vermelho se houver algo pedindo atenção, neutro caso contrário.
            'tom' => $tom ?? ($valor > 0 ? 'red' : 'slate'),
            'url' => $url,
        ];
    }

    /**
     * @return array<int, array{status: string, label: string, total: int, percentual: float, cor: string}>
     */
    private function distribuicaoEquipamentos(): array
    {
        $porStatus = Equipamento::query()
            ->when($this->tipoFiltradoId(), fn ($q, $tipoId) => $q->where('tipo_id', $tipoId))
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalGeral = $porStatus->sum();

        return collect(self::LABELS_STATUS_EQUIPAMENTO)
            ->map(function (string $label, string $status) use ($porStatus, $totalGeral) {
                $total = (int) ($porStatus[$status] ?? 0);

                return [
                    'status' => $status,
                    'label' => $label,
                    'total' => $total,
                    'percentual' => $totalGeral > 0 ? round(($total / $totalGeral) * 100, 1) : 0.0,
                    'cor' => self::CORES_STATUS_EQUIPAMENTO[$status],
                ];
            })
            ->filter(fn (array $linha) => $linha['total'] > 0)
            ->values()
            ->all();
    }

    /**
     * RF04: equipamentos agrupados pelo departamento de quem está com eles
     * (herdado do usuário via usuario_id) — equipamentos em estoque, sem
     * usuário, ou cujo usuário não tem departamento preenchido, caem em
     * "Sem departamento / estoque".
     *
     * @return array<int, array{label: string, total: int, percentual: float, cor: string}>
     */
    private function distribuicaoDepartamentos(): array
    {
        $porDepartamento = Equipamento::query()
            ->when($this->tipoFiltradoId(), fn ($q, $tipoId) => $q->where('tipo_id', $tipoId))
            ->leftJoin('users', 'users.id', '=', 'equipamentos.usuario_id')
            ->selectRaw("COALESCE(NULLIF(users.departamento, ''), ?) as departamento, count(*) as total", [self::SEM_DEPARTAMENTO])
            ->groupBy('departamento')
            ->orderByDesc('total')
            ->pluck('total', 'departamento');

        $totalGeral = $porDepartamento->sum();

        if ($totalGeral === 0) {
            return [];
        }

        $indice = 0;

        return $porDepartamento
            ->map(function (int $total, string $departamento) use ($totalGeral, &$indice) {
                $cor = $departamento === self::SEM_DEPARTAMENTO
                    ? 'bg-stone-300'
                    : self::CORES_DEPARTAMENTO[$indice++ % count(self::CORES_DEPARTAMENTO)];

                return [
                    'label' => $departamento,
                    'total' => $total,
                    'percentual' => round(($total / $totalGeral) * 100, 1),
                    'cor' => $cor,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{usuario: string, frase: string, quando: string}>
     */
    private function atividadesRecentes(): array
    {
        return LogAuditoria::with('usuario')
            // Histórico de uso é derivado da troca de responsável, que já
            // aparece no feed como "atualizou um equipamento" — sem este
            // filtro, cada atribuição abriria/fecharia encheria a lista.
            ->where('entidade', '!=', 'EquipamentoAtribuicao')
            ->latest('created_at')
            ->take(8)
            ->get()
            ->map(fn (LogAuditoria $log) => [
                'usuario' => $log->usuario?->name ?? 'Sistema',
                'frase' => $this->frase($log),
                // diffForHumans diria "há 0 segundo" logo após a ação.
                'quando' => $log->created_at->diffInSeconds(now()) < 60 ? 'agora mesmo' : $log->created_at->diffForHumans(),
            ])
            ->all();
    }

    private function frase(LogAuditoria $log): string
    {
        if (isset(self::ACOES_PROPRIAS[$log->acao]) && $log->entidade === 'User' && (int) $log->entidade_id === (int) $log->usuario_id) {
            return self::ACOES_PROPRIAS[$log->acao];
        }

        return trim((self::ACOES[$log->acao] ?? str_replace('_', ' ', $log->acao))
            .' '.(self::ENTIDADES[$log->entidade] ?? mb_strtolower($log->entidade)));
    }
}
