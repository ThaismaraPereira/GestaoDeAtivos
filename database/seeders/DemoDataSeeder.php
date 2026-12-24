<?php

namespace Database\Seeders;

use App\Models\Candidatura;
use App\Models\Chip;
use App\Models\Desligamento;
use App\Models\DispositivoConfiavel;
use App\Models\Equipamento;
use App\Models\EquipamentoAtribuicao;
use App\Models\EquipamentoManutencao;
use App\Models\Licenca;
use App\Models\PesquisaSatisfacao;
use App\Models\TipoEquipamento;
use App\Models\User;
use App\Models\Vaga;
use App\Models\VagaAprovacao;
use App\Models\VagaMovimentacao;
use App\Services\AuditLogService;
use App\Services\DesligamentoFlowService;
use App\Support\Roles;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

/**
 * Popula o ambiente local com dados de exemplo da Rline para
 * demonstração/apresentação: um usuário por perfil, equipamentos em
 * diferentes status (incluindo garantias vencendo, para o dashboard),
 * licenças, chips, uma vaga com candidaturas, um desligamento pendente e
 * um desligamento já concluído (conta desativada, equipamento devolvido).
 *
 * Mesma restrição do AdminTiSeeder: só roda em local/testing, porque cria
 * contas com senha fixa e dados que não fazem sentido em produção.
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment(['local', 'testing', 'demo']) && !config('demo.isolado')) {
            $this->command?->warn('DemoDataSeeder ignorado: só roda em local/testing.');

            return;
        }

        $usuarios = $this->criarUsuarios();
        $tipos = $this->tiposEquipamento();

        Auth::login($usuarios['admin']);
        $equipamentos = $this->criarEquipamentos($usuarios, $tipos);
        $this->criarHistoricoDeUso($usuarios, $equipamentos);
        $this->criarLicencas();
        $this->criarChips($usuarios, $equipamentos);
        $this->criarDispositivosConfiaveis($usuarios);

        Auth::login($usuarios['gestor']);
        $vaga = $this->criarVaga($usuarios);

        Auth::login($usuarios['rh_principal']);
        $this->criarCandidaturas($vaga, $usuarios);

        Auth::login($usuarios['gestor']);
        $this->criarDesligamento($usuarios);
        $this->criarDesligamentoConcluido($usuarios);

        Auth::login($usuarios['admin']);
        $this->criarPesquisasSatisfacao($usuarios);

        Auth::logout();

        $this->command?->info('DemoDataSeeder concluído: usuários, equipamentos, licenças, chips, vaga, desligamento e pesquisas de satisfação de exemplo criados.');
    }

    /**
     * @return array<string, User>
     */
    private function criarUsuarios(): array
    {
        // admin@exemplo.com.br e colaborador@exemplo.com.br vêm do AdminTiSeeder
        // (mesmo domínio neutro @exemplo.com.br usado em todo o resto).
        // 4º item de cada linha é o departamento, usado pelo dashboard para
        // agrupar equipamentos por área (o equipamento herda o departamento
        // de quem está com ele via usuario_id).
        $definicoes = [
            'admin' => ['admin@exemplo.com.br', 'Administrador TI', Roles::ADMIN_TI, 'Tecnologia da Informação'],
            'admin_backup' => ['ana.souza@exemplo.com.br', 'Ana Beatriz Souza', Roles::ADMIN_TI_BACKUP, 'Tecnologia da Informação'],
            'gestor' => ['marcos.lima@exemplo.com.br', 'Marcos Vinícius Lima', Roles::GESTOR, 'Operações'],
            'aprovador' => ['patricia.nogueira@exemplo.com.br', 'Patrícia Nogueira', Roles::APROVADOR, 'Diretoria'],
            'rh_principal' => ['camila.duarte@exemplo.com.br', 'Camila Ferreira Duarte', Roles::RH_PRINCIPAL, 'Recursos Humanos'],
            'rh_secundario' => ['bruno.costa@exemplo.com.br', 'Bruno Andrade Costa', Roles::RH_SECUNDARIO, 'Recursos Humanos'],
            'autoridade' => ['roberto.carvalho@exemplo.com.br', 'Roberto Carvalho Neto', Roles::AUTORIDADE, 'Diretoria'],
            'colaborador' => ['colaborador@exemplo.com.br', 'Colaborador Teste', Roles::COLABORADOR, 'Operações'],
            'joao' => ['joao.alves@exemplo.com.br', 'João Pereira Alves', Roles::COLABORADOR, 'Comercial'],
            'mariana' => ['mariana.rocha@exemplo.com.br', 'Mariana Santos Rocha', Roles::COLABORADOR, 'Financeiro'],
            'felipe' => ['felipe.cardoso@exemplo.com.br', 'Felipe Oliveira Cardoso', Roles::COLABORADOR, 'Marketing'],
            'rodrigo' => ['rodrigo.santana@exemplo.com.br', 'Rodrigo Almeida Santana', Roles::COLABORADOR, 'Comercial'],
        ];

        $usuarios = [];

        foreach ($definicoes as $chave => [$email, $nome, $role, $departamento]) {
            $usuario = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $nome,
                    'departamento' => $departamento,
                    'password' => 'password',
                    'ativo' => true,
                    'email_verified_at' => now(),
                ]
            );

            if (!$usuario->hasRole($role)) {
                $usuario->assignRole($role);
            }

            $usuarios[$chave] = $usuario;
        }

        return $usuarios;
    }

    /**
     * @return array<string, TipoEquipamento>
     */
    private function tiposEquipamento(): array
    {
        return TipoEquipamento::whereIn('nome', [
            'Notebook',
            'Computador',
            'Monitor',
            'Impressora',
            'Telefone',
            'Servidor',
            'Tablet',
        ])->get()->keyBy('nome')->all();
    }

    /**
     * @param array<string, User> $usuarios
     * @param array<string, TipoEquipamento> $tipos
     * @return array<string, Equipamento>
     */
    private function criarEquipamentos(array $usuarios, array $tipos): array
    {
        $dados = [
            'notebook_joao' => [
                'patrimonio' => 'PAT-000001',
                'tipo' => 'Notebook',
                'marca' => 'Dell',
                'modelo' => 'Latitude 5440',
                'numero_serie' => 'SN-DL001',
                'status' => 'em_uso',
                'usuario_id' => $usuarios['joao']->id,
                'data_aquisicao' => now()->subYear(),
                'valor_aquisicao' => 6500,
                'garantia_ate' => now()->addYear(),
            ],
            'notebook_mariana' => [
                'patrimonio' => 'PAT-000002',
                'tipo' => 'Notebook',
                'marca' => 'Lenovo',
                'modelo' => 'ThinkPad E14',
                'numero_serie' => 'SN-LN002',
                'status' => 'em_uso',
                'usuario_id' => $usuarios['mariana']->id,
                'data_aquisicao' => now()->subMonths(23),
                'valor_aquisicao' => 5800,
                'garantia_ate' => now()->addDays(20), // vencendo em breve — aparece no dashboard
            ],
            'computador_estoque' => [
                'patrimonio' => 'PAT-000003',
                'tipo' => 'Computador',
                'marca' => 'Dell',
                'modelo' => 'OptiPlex 7010',
                'numero_serie' => 'SN-DL003',
                'status' => 'disponivel',
                'usuario_id' => null,
                'data_aquisicao' => now()->subMonths(6),
                'valor_aquisicao' => 4200,
                'garantia_ate' => now()->addYears(2),
            ],
            'monitor_felipe' => [
                'patrimonio' => 'PAT-000004',
                'tipo' => 'Monitor',
                'marca' => 'Dell',
                'modelo' => 'P2422H',
                'numero_serie' => 'SN-DL004',
                'status' => 'em_uso',
                'usuario_id' => $usuarios['felipe']->id,
                'data_aquisicao' => now()->subMonths(4),
                'valor_aquisicao' => 900,
                'garantia_ate' => now()->addMonths(20),
            ],
            'impressora_manutencao' => [
                'patrimonio' => 'PAT-000005',
                'tipo' => 'Impressora',
                'marca' => 'HP',
                'modelo' => 'LaserJet Pro M404',
                'numero_serie' => 'SN-HP005',
                'status' => 'manutencao',
                'usuario_id' => null,
                'data_aquisicao' => now()->subYears(2),
                'valor_aquisicao' => 1800,
                'garantia_ate' => now()->subMonth(), // garantia já vencida
            ],
            'telefone_ana' => [
                'patrimonio' => 'PAT-000006',
                'tipo' => 'Telefone',
                'marca' => 'Samsung',
                'modelo' => 'Galaxy A54',
                'numero_serie' => 'SN-SG006',
                'status' => 'em_uso',
                'usuario_id' => $usuarios['admin_backup']->id,
                'data_aquisicao' => now()->subMonths(10),
                'valor_aquisicao' => 1600,
                'garantia_ate' => now()->addMonths(14),
            ],
            'servidor_estoque' => [
                'patrimonio' => 'PAT-000007',
                'tipo' => 'Servidor',
                'marca' => 'Dell',
                'modelo' => 'PowerEdge R450',
                'numero_serie' => 'SN-DL007',
                'status' => 'disponivel',
                'usuario_id' => null,
                'data_aquisicao' => now()->subMonths(2),
                'valor_aquisicao' => 28000,
                'garantia_ate' => now()->addYears(3),
            ],
            'tablet_camila' => [
                'patrimonio' => 'PAT-000008',
                'tipo' => 'Tablet',
                'marca' => 'Apple',
                'modelo' => 'iPad 10ª geração',
                'numero_serie' => 'SN-AP008',
                'status' => 'em_uso',
                'usuario_id' => $usuarios['rh_principal']->id,
                'data_aquisicao' => now()->subMonths(8),
                'valor_aquisicao' => 3200,
                'garantia_ate' => now()->addDays(15), // vencendo em breve
            ],
            'notebook_rodrigo' => [
                // Fica com Rodrigo até o desligamento concluído (ver
                // criarDesligamentoConcluido) enviá-lo para avaliação — RF25.
                'patrimonio' => 'PAT-000009',
                'tipo' => 'Notebook',
                'marca' => 'Dell',
                'modelo' => 'Vostro 3400',
                'numero_serie' => 'SN-DL009',
                'status' => 'em_uso',
                'usuario_id' => $usuarios['rodrigo']->id,
                'data_aquisicao' => now()->subMonths(14),
                'valor_aquisicao' => 4900,
                'garantia_ate' => now()->addMonths(10),
            ],
            'notebook_devolvido' => [
                // Objetivo específico (b): exemplo de equipamento devolvido
                // que aguarda a avaliação do TI antes de voltar ao estoque.
                'patrimonio' => 'PAT-000010',
                'tipo' => 'Notebook',
                'marca' => 'Lenovo',
                'modelo' => 'ThinkPad L14',
                'numero_serie' => 'SN-LN010',
                'status' => 'aguardando_avaliacao',
                'usuario_id' => null,
                'data_aquisicao' => now()->subMonths(20),
                'valor_aquisicao' => 5300,
                'garantia_ate' => now()->addMonths(4),
            ],
        ];

        $equipamentos = [];

        foreach ($dados as $chave => $linha) {
            $tipoNome = $linha['tipo'];
            unset($linha['tipo']);
            $linha['tipo_id'] = $tipos[$tipoNome]->id;

            $equipamento = Equipamento::firstOrCreate(
                ['patrimonio' => $linha['patrimonio']],
                $linha
            );

            if ($equipamento->wasRecentlyCreated) {
                AuditLogService::registrar('criar', $equipamento, null, $equipamento->toArray());
            }

            $equipamentos[$chave] = $equipamento;
        }

        if ($equipamentos['impressora_manutencao']->manutencoes()->doesntExist()) {
            EquipamentoManutencao::create([
                'equipamento_id' => $equipamentos['impressora_manutencao']->id,
                'registrado_por' => $usuarios['admin_backup']->id,
                'tipo' => 'manutencao_corretiva',
                'descricao' => 'Troca do cilindro de imagem — impressão saindo borrada e com falhas.',
                'custo' => 320.00,
                'data_ocorrencia' => now()->subDays(3),
            ]);
        }

        return $equipamentos;
    }

    /**
     * Objetivo específico (b): histórico de uso de exemplo. O observer de
     * Equipamento já cria a atribuição aberta no cadastro; aqui acrescentamos
     * um uso anterior encerrado e o caso do equipamento devolvido (que já
     * veio sem responsável, então não gera atribuição automática).
     *
     * forceCreate: registros históricos precisam de datas passadas.
     *
     * @param array<string, User> $usuarios
     * @param array<string, Equipamento> $equipamentos
     */
    private function criarHistoricoDeUso(array $usuarios, array $equipamentos): void
    {
        $historico = [
            // Notebook do João: usado antes pela Mariana, devolvido na troca.
            [
                'equipamento' => $equipamentos['notebook_joao'],
                'usuario' => $usuarios['mariana'],
                'inicio' => now()->subMonths(14),
                'fim' => now()->subMonths(2),
                'motivo' => 'troca de responsável',
            ],
            // Equipamento devolvido (aguardando avaliação): último uso do Felipe.
            [
                'equipamento' => $equipamentos['notebook_devolvido'],
                'usuario' => $usuarios['felipe'],
                'inicio' => now()->subMonths(18),
                'fim' => now()->subDays(6),
                'motivo' => 'devolução por desligamento',
            ],
        ];

        foreach ($historico as $linha) {
            // Guarda contra duplicação ao rodar o seeder mais de uma vez.
            $jaExiste = EquipamentoAtribuicao::where('equipamento_id', $linha['equipamento']->id)
                ->where('usuario_id', $linha['usuario']->id)
                ->whereNotNull('fim')
                ->exists();

            if ($jaExiste) {
                continue;
            }

            EquipamentoAtribuicao::forceCreate([
                'equipamento_id' => $linha['equipamento']->id,
                'usuario_id' => $linha['usuario']->id,
                'registrado_por' => $usuarios['admin']->id,
                'inicio' => $linha['inicio'],
                'fim' => $linha['fim'],
                'motivo' => $linha['motivo'],
                'created_at' => $linha['inicio'],
                'updated_at' => $linha['fim'],
            ]);
        }

        // A atribuição aberta do João nasceu no seed (agora); recua o início
        // para que o histórico case com o uso anterior da Mariana.
        EquipamentoAtribuicao::where('equipamento_id', $equipamentos['notebook_joao']->id)
            ->whereNull('fim')
            ->update(['inicio' => now()->subMonths(2)]);
    }

    private function criarLicencas(): void
    {
        $licencas = [
            [
                'software' => 'Microsoft 365 Business Standard',
                'tipo' => 'assinatura',
                'quantidade_total' => 20,
                'quantidade_em_uso' => 14,
                'fornecedor' => 'Microsoft',
                'data_aquisicao' => now()->subYear(),
                'validade' => now()->addDays(25),
                'valor' => 3200,
            ],
            [
                'software' => 'Adobe Creative Cloud',
                'tipo' => 'assinatura',
                'quantidade_total' => 5,
                'quantidade_em_uso' => 3,
                'fornecedor' => 'Adobe',
                'data_aquisicao' => now()->subMonths(9),
                'validade' => now()->addMonths(5),
                'valor' => 2400,
            ],
            [
                'software' => 'Windows Server 2022 Standard',
                'tipo' => 'perpetua',
                'quantidade_total' => 2,
                'quantidade_em_uso' => 2,
                'fornecedor' => 'Dell',
                'data_aquisicao' => now()->subMonths(2),
                'validade' => null,
                'valor' => 5600,
            ],
            [
                'software' => 'Kaspersky Endpoint Security',
                'tipo' => 'por_dispositivo',
                'quantidade_total' => 30,
                'quantidade_em_uso' => 22,
                'fornecedor' => 'Kaspersky',
                'data_aquisicao' => now()->subMonths(11),
                'validade' => now()->addDays(10),
                'valor' => 1800,
            ],
            [
                'software' => 'Slack Business+',
                'tipo' => 'por_usuario',
                'quantidade_total' => 25,
                'quantidade_em_uso' => 18,
                'fornecedor' => 'Salesforce',
                'data_aquisicao' => now()->subMonths(6),
                'validade' => now()->addMonths(7),
                'valor' => 900,
            ],
        ];

        foreach ($licencas as $dados) {
            $licenca = Licenca::firstOrCreate(
                ['software' => $dados['software']],
                $dados
            );

            if ($licenca->wasRecentlyCreated) {
                AuditLogService::registrar('criar', $licenca, null, $licenca->toArray());
            }
        }
    }

    /**
     * @param array<string, User> $usuarios
     * @param array<string, Equipamento> $equipamentos
     */
    private function criarChips(array $usuarios, array $equipamentos): void
    {
        $chips = [
            [
                'numero' => '(41) 99811-2233',
                'operadora' => 'Vivo',
                'iccid' => '89550001000000000001',
                'status' => 'ativo',
                'equipamento_id' => $equipamentos['telefone_ana']->id,
                'usuario_id' => $usuarios['admin_backup']->id,
                'plano' => 'Corporativo 20GB',
                'valor_mensal' => 79.90,
                'data_ativacao' => now()->subMonths(10),
                // Fidelidade de 12 meses: contrato iniciado há 10 meses, vence
                // em 2 — aparece no alerta de vencimentos (objetivo específico c).
                'contrato_inicio' => now()->subMonths(10),
                'fidelidade_ate' => now()->addMonths(2),
                'multa_cancelamento' => 480.00,
            ],
            [
                'numero' => '(41) 99822-3344',
                'operadora' => 'Claro',
                'iccid' => '89550001000000000002',
                'status' => 'ativo',
                'equipamento_id' => $equipamentos['tablet_camila']->id,
                'usuario_id' => $usuarios['rh_principal']->id,
                'plano' => 'Dados 15GB',
                'valor_mensal' => 59.90,
                'data_ativacao' => now()->subMonths(8),
                // Fidelidade vencendo em 20 dias — entra no alerta diário.
                'contrato_inicio' => now()->subMonths(8),
                'fidelidade_ate' => now()->addDays(20),
                'multa_cancelamento' => 320.00,
            ],
            [
                'numero' => '(41) 99833-4455',
                'operadora' => 'Tim',
                'iccid' => '89550001000000000003',
                'status' => 'ativo',
                'equipamento_id' => null,
                'usuario_id' => $usuarios['felipe']->id,
                'plano' => 'Voz + Dados 10GB',
                'valor_mensal' => 69.90,
                'data_ativacao' => now()->subMonths(3),
                // Sem fidelidade (linha pré-paga avulsa): livre para cancelar.
                'contrato_inicio' => null,
                'fidelidade_ate' => null,
                'multa_cancelamento' => null,
            ],
            [
                'numero' => '(41) 99999-0000',
                'operadora' => 'Vivo',
                'iccid' => '89550001000000000004',
                'status' => 'suspenso',
                'equipamento_id' => null,
                'usuario_id' => null,
                'plano' => 'Reserva',
                'valor_mensal' => 39.90,
                'data_ativacao' => now()->subMonth(),
                // Fidelidade já vencida: livre para cancelar sem multa.
                'contrato_inicio' => now()->subYears(2),
                'fidelidade_ate' => now()->subMonth(),
                'multa_cancelamento' => 200.00,
                'observacoes' => 'Chip reserva, suspenso até nova alocação.',
            ],
        ];

        foreach ($chips as $dados) {
            $chip = Chip::firstOrCreate(
                ['numero' => $dados['numero']],
                $dados
            );

            if ($chip->wasRecentlyCreated) {
                AuditLogService::registrar('criar', $chip, null, $chip->toArray());
            }
        }
    }

    /**
     * @param array<string, User> $usuarios
     */
    private function criarVaga(array $usuarios): Vaga
    {
        $vaga = Vaga::firstOrCreate(
            ['titulo' => 'Analista de Suporte de TI Pleno', 'departamento' => 'Tecnologia da Informação'],
            [
                'descricao' => 'Atendimento e suporte técnico de nível 2 para os colaboradores da Rline, incluindo gestão de equipamentos e acessos.',
                'requisitos' => 'Experiência com Active Directory, redes, suporte a notebooks e impressoras. Desejável conhecimento em ITIL.',
                'salario_min' => 3800,
                'salario_max' => 5200,
                'tipo_contrato' => 'clt',
                'modalidade' => 'hibrido',
                'equipamentos_solicitados' => ['Notebook', 'Chip corporativo'],
                'acessos_solicitados' => 'VPN, Google Workspace, sistema interno de chamados',
                'status' => 'em_selecao',
                'criado_por' => $usuarios['gestor']->id,
                'aprovado_por' => $usuarios['aprovador']->id,
                'data_abertura' => now()->subDays(20),
            ]
        );

        if ($vaga->wasRecentlyCreated) {
            AuditLogService::registrar('criar', $vaga, null, $vaga->toArray());

            // forceCreate: 'created_at' não está em $fillable (são registros
            // imutáveis, ver App\Models\VagaAprovacao/VagaMovimentacao) —
            // precisa contornar a proteção de mass assignment para poder
            // simular um histórico com datas diferentes.
            VagaAprovacao::forceCreate([
                'vaga_id' => $vaga->id,
                'aprovador_id' => $usuarios['aprovador']->id,
                'tipo' => 'aprovacao_vaga',
                'decisao' => 'aprovado',
                'justificativa' => 'Necessidade validada pelo orçamento do trimestre.',
                'created_at' => now()->subDays(18),
            ]);

            VagaMovimentacao::forceCreate([
                'vaga_id' => $vaga->id,
                'usuario_id' => null,
                'tipo' => 'status_auto',
                'descricao' => 'Vaga aprovada e liberada para divulgação.',
                'status_anterior' => 'aguardando_aprovacao',
                'status_novo' => 'em_divulgacao',
                'created_at' => now()->subDays(18),
            ]);

            VagaMovimentacao::forceCreate([
                'vaga_id' => $vaga->id,
                'usuario_id' => $usuarios['rh_principal']->id,
                'tipo' => 'status_manual',
                'descricao' => 'Processo seletivo iniciado após recebimento de candidaturas.',
                'status_anterior' => 'em_divulgacao',
                'status_novo' => 'em_selecao',
                'created_at' => now()->subDays(10),
            ]);
        }

        return $vaga;
    }

    /**
     * @param array<string, User> $usuarios
     */
    private function criarCandidaturas(Vaga $vaga, array $usuarios): void
    {
        $candidaturas = [
            [
                'nome' => 'Rafael Augusto Martins',
                'email' => 'rafael.martins@example.com',
                'telefone' => '(41) 98811-2020',
                'status' => 'entrevista_agendada',
                'responsavel_id' => $usuarios['rh_principal']->id,
            ],
            [
                'nome' => 'Juliana Ramos Silveira',
                'email' => 'juliana.silveira@example.com',
                'telefone' => '(41) 98822-3030',
                'status' => 'triagem_aprovada',
                'responsavel_id' => $usuarios['rh_secundario']->id,
            ],
            [
                'nome' => 'Eduardo Nascimento Braga',
                'email' => 'eduardo.braga@example.com',
                'telefone' => '(41) 98833-4040',
                'status' => 'reprovado',
                'observacoes' => 'Perfil não atende aos requisitos técnicos mínimos.',
                'responsavel_id' => $usuarios['rh_principal']->id,
            ],
        ];

        foreach ($candidaturas as $dados) {
            $dados['vaga_id'] = $vaga->id;

            $candidatura = Candidatura::firstOrCreate(
                ['vaga_id' => $vaga->id, 'email' => $dados['email']],
                $dados
            );

            if ($candidatura->wasRecentlyCreated) {
                AuditLogService::registrar('criar', $candidatura, null, $candidatura->toArray());
            }
        }
    }

    /**
     * @param array<string, User> $usuarios
     */
    private function criarDesligamento(array $usuarios): void
    {
        $existente = Desligamento::where('colaborador_id', $usuarios['felipe']->id)
            ->where('status', 'pendente')
            ->exists();

        if ($existente) {
            return;
        }

        $desligamento = Desligamento::create([
            'colaborador_id' => $usuarios['felipe']->id,
            'gestor_solicitante_id' => $usuarios['gestor']->id,
            'motivo' => 'pedido_demissao',
            'motivo_detalhe' => 'Colaborador aceitou proposta em outra empresa.',
            'data_desligamento' => now()->addDays(15),
            'status' => 'pendente',
            'sigilo' => true,
        ]);

        AuditLogService::registrar('criar', $desligamento, null, $desligamento->toArray());
    }

    /**
     * Um desligamento já concluído (Rodrigo), pra demonstrar o ciclo
     * completo: conta desativada, equipamento devolvido ao estoque e chip
     * desvinculado (RF22/RF25). Passa pelo DesligamentoFlowService real —
     * a mesma regra de negócio usada pelas telas — em vez de montar o
     * estado final "na mão", que poderia divergir do fluxo de verdade.
     *
     * @param array<string, User> $usuarios
     */
    private function criarDesligamentoConcluido(array $usuarios): void
    {
        $rodrigo = $usuarios['rodrigo'];

        if (Desligamento::where('colaborador_id', $rodrigo->id)->exists()) {
            return;
        }

        $desligamento = DesligamentoFlowService::abrirProcesso(
            colaborador: $rodrigo,
            gestor: $usuarios['gestor'],
            motivo: 'fim_contrato',
            motivoDetalhe: 'Encerramento de contrato temporário.',
            dataDesligamento: now()->subDays(5)->toDateString(),
        );

        Auth::login($usuarios['rh_principal']);
        DesligamentoFlowService::aprovar($desligamento, $usuarios['rh_principal'], 'Aprovado — sem pendências com o RH.');

        Auth::login($usuarios['admin']);
        DesligamentoFlowService::executar($desligamento, $usuarios['admin']);
    }

    /**
     * Dispositivos confiáveis (2FA): alguns perfis com dispositivo já
     * marcado como confiável e outros não, para demonstrar o painel de
     * dispositivos em perfis diferentes (RNF03).
     *
     * @param array<string, User> $usuarios
     */
    private function criarDispositivosConfiaveis(array $usuarios): void
    {
        $agora = now();

        $dispositivos = [
            [
                'usuario_id' => $usuarios['admin']->id,
                'token_hash' => hash('sha256', 'demo-admin-device-1'),
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120 — Notebook Dell PAT-000001',
                'ip' => '192.168.1.10',
                'expira_em' => $agora->copy()->addDays(15),
                'ultimo_uso_em' => $agora->copy()->subHours(2),
            ],
            [
                'usuario_id' => $usuarios['admin']->id,
                'token_hash' => hash('sha256', 'demo-admin-device-2'),
                'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 14_2) Safari/17 — MacBook Pro',
                'ip' => '192.168.1.15',
                'expira_em' => $agora->copy()->addDays(28),
                'ultimo_uso_em' => $agora->copy()->subDay(),
            ],
            [
                'usuario_id' => $usuarios['gestor']->id,
                'token_hash' => hash('sha256', 'demo-gestor-device-1'),
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120 — Computador Dell PAT-000003',
                'ip' => '192.168.1.20',
                'expira_em' => $agora->copy()->addDays(5),
                'ultimo_uso_em' => $agora->copy()->subHours(5),
            ],
            [
                'usuario_id' => $usuarios['rh_principal']->id,
                'token_hash' => hash('sha256', 'demo-rh-device-1'),
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Edge/120 — Tablet iPad PAT-000008',
                'ip' => '192.168.1.30',
                'expira_em' => $agora->copy()->addDays(20),
                'ultimo_uso_em' => $agora->copy()->subDays(3),
            ],
            [
                'usuario_id' => $usuarios['joao']->id,
                'token_hash' => hash('sha256', 'demo-joao-device-1'),
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120 — Notebook Dell PAT-000001',
                'ip' => '192.168.1.45',
                'expira_em' => $agora->copy()->addDays(12),
                'ultimo_uso_em' => $agora->copy()->subHours(8),
            ],
            [
                'usuario_id' => $usuarios['colaborador']->id,
                'token_hash' => hash('sha256', 'demo-colab-device-1'),
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120 — Desktop Operações',
                'ip' => '192.168.1.50',
                'expira_em' => $agora->copy()->addDays(3),
                'ultimo_uso_em' => $agora->copy()->subHours(1),
            ],
        ];

        foreach ($dispositivos as $dados) {
            $dispositivo = DispositivoConfiavel::firstOrCreate(
                ['usuario_id' => $dados['usuario_id'], 'token_hash' => $dados['token_hash']],
                $dados
            );

            if ($dispositivo->wasRecentlyCreated) {
                AuditLogService::registrar('criar', $dispositivo, null, $dispositivo->toArray());
            }
        }
    }

    /**
     * Respostas de exemplo da pesquisa de satisfação (objetivo específico c),
     * com datas espalhadas nos últimos 30 dias para o painel de resultados
     * não nascer vazio. Como o DemoDataSeeder usa Auth::login para atribuir
     * autoria na auditoria, as respostas são criadas com o Admin TI logado.
     *
     * @param array<string, User> $usuarios
     */
    private function criarPesquisasSatisfacao(array $usuarios): void
    {
        if (PesquisaSatisfacao::exists()) {
            return;
        }

        // [usuário, navegação, eficiência, satisfação geral, acessibilidade, comentário, dias atrás]
        $respostas = [
            [$usuarios['admin'], 5, 5, 5, 4, 'Painel de ativos bem completo, facilita a conferência do inventário.', 25],
            [$usuarios['admin_backup'], 4, 4, 4, 4, 'O alerta de garantias vencendo economiza bastante tempo.', 20],
            [$usuarios['gestor'], 4, 3, 4, 3, 'Gostaria de exportar o quadro de vagas em planilha.', 15],
            [$usuarios['rh_principal'], 3, 4, 4, 3, 'O fluxo de candidaturas funciona bem; a triagem poderia ter mais filtros.', 10],
            [$usuarios['colaborador'], 5, 4, 5, 5, 'Consegui navegar só com o teclado sem dificuldade.', 5],
        ];

        foreach ($respostas as [$usuario, $navegacao, $eficiencia, $geral, $acessibilidade, $comentario, $diasAtras]) {
            $pesquisa = AuditLogService::criar(PesquisaSatisfacao::class, [
                'usuario_id' => $usuario->id,
                'facilidade_navegacao' => $navegacao,
                'eficiencia' => $eficiencia,
                'satisfacao_geral' => $geral,
                'acessibilidade' => $acessibilidade,
                'comentario' => $comentario,
            ]);

            // created_at não é fillable (resposta imutável) — força a data
            // simulada para a distribuição no tempo ficar realista.
            $pesquisa->forceFill(['created_at' => now()->subDays($diasAtras)])->saveQuietly();
        }
    }
}
