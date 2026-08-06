# Conformidade com a LGPD (Lei nº 13.709/2018)

Este documento mapeia os dados pessoais tratados pelo sistema, a base legal aplicável a cada tratamento e os controles técnicos implementados. Serve como referência tanto para a defesa do TCC (RNF de segurança/privacidade) quanto para a operação real do sistema na Satys.

## 1. Dados pessoais tratados, por módulo

| Módulo | Dado pessoal | Titular | Base legal (art. 7º) |
|---|---|---|---|
| Usuários/Autenticação | Nome, e-mail, senha (hash) | Colaborador com acesso ao sistema | Execução de contrato de trabalho (art. 7º, V) |
| Ativos de TI | Vínculo equipamento/chip ↔ colaborador | Colaborador | Execução de contrato de trabalho (art. 7º, V) |
| Gestão de Vagas | Nome, e-mail, telefone, currículo (pode conter dados sensíveis, art. 5º II) | Candidato externo | Procedimento preliminar relacionado a contrato (art. 7º, V) |
| Desligamento Seguro | Motivo e detalhes do desligamento | Colaborador desligado | Execução de contrato de trabalho + obrigação legal trabalhista (art. 7º, II e V) |
| Logs de auditoria | Cópia de antes/depois de qualquer registro acima | Todos os titulares acima | Cumprimento de obrigação legal/exercício regular de direitos — defesa em processo (art. 7º, II e VI) |

**Ponto de atenção:** currículos podem conter, por iniciativa do próprio candidato, dados sensíveis (foto, informações de saúde para vagas PCD, etc.). O sistema não solicita esse tipo de dado, mas não tem como impedir que o candidato o inclua no arquivo. Recomenda-se que a Satys inclua um aviso de privacidade no anúncio da vaga orientando o candidato a não incluir dados sensíveis desnecessários no currículo.

## 2. Controles técnicos implementados

- **Minimização e acesso por perfil (RBAC):** cada módulo só é visível a quem precisa dele para a função (ver Policies em `app/Policies`). Colaborador comum não acessa dados de outros colaboradores; Admin TI não vê o motivo sigiloso de um desligamento.
- **Confidencialidade no Desligamento:** motivo e detalhes só são visíveis a RH Principal e Autoridade — Admin TI só enxerga o necessário para revogar acessos (`DesligamentoPolicy`).
- **Armazenamento privado de currículos:** arquivos ficam em disco privado (`storage/app/private`), nunca em URL pública. Download passa por autorização explícita (`CandidaturaCurriculoController` + `CandidaturaPolicy`).
- **`.gitignore`:** `storage/app/private` e `storage/app/public` estão excluídos do controle de versão — currículos e uploads nunca vão para o repositório público usado como evidência do TCC.
- **Log de auditoria imutável:** toda criação/alteração/exclusão de dado pessoal é registrada com ator, ação, dados antes/depois (`logs_auditoria`, `AuditLogService`) — atende ao dever de prestação de contas (art. 6º, X) e serve de prova em caso de disputa.
- **Segurança de acesso:** senha com hash (bcrypt), 2FA por e-mail para perfis com acesso a dados sensíveis (Admin TI, Admin TI Backup, Autoridade, RH Principal), bloqueio automático de conta ao concluir um desligamento — art. 46 (medidas de segurança).
- **Limitação de retenção (art. 15/16):** candidaturas encerradas (reprovado, desistência, proposta recusada) há mais de 12 meses são anonimizadas automaticamente pelo comando `lgpd:anonimizar-candidaturas` (agendado mensalmente). O nome, e-mail, telefone e currículo são substituídos/removidos; o registro permanece apenas para fins estatísticos, sem possibilidade de reidentificação.
- **Direito de eliminação sob demanda (art. 18, VI):** RH Principal e Autoridade podem anonimizar uma candidatura manualmente a qualquer momento (botão "Anonimizar dados" na tela de candidaturas), para atender pedido do titular antes do prazo automático.

## 3. O que é responsabilidade organizacional (fora do código)

Isso não pode ser resolvido só com código — depende de decisão da empresa aplicadora (Satys):

1. **Encarregado de Dados (DPO):** a LGPD (art. 41) exige um canal de contato divulgado. Precisa ser definido quem exerce esse papel e como o contato é publicado (ex.: rodapé de e-mails, aviso de privacidade).
2. **Aviso de privacidade para candidatos:** o anúncio da vaga (fora do sistema) deveria informar que os dados serão tratados para fins de recrutamento, por quanto tempo, e como exercer direitos — o sistema oferece o mecanismo (anonimização), mas o aviso em si é um documento/processo, não código.
3. **Retenção de 12 meses:** é um valor razoável e comum no mercado de RH, mas a Satys pode querer um prazo diferente — o comando aceita `--meses=N` para ajustar.
4. **Log de e-mails (`MAIL_MAILER=log`):** enquanto não houver um SMTP configurado, os e-mails (incluindo código 2FA e alertas com nomes de colaboradores) ficam em `storage/logs/laravel.log`. Esse arquivo já está no `.gitignore`, mas em produção precisa ficar em um servidor com acesso restrito.

## 4. Resumo para a banca

O sistema aplica, de forma verificável no código: minimização de acesso por perfil (RBAC), confidencialidade reforçada no módulo de desligamento, log de auditoria imutável, autenticação forte (2FA) para quem acessa dados sensíveis, armazenamento privado de documentos pessoais, e um mecanismo automático e manual de limitação de retenção/anonimização — os pilares técnicos mais diretamente exigidos pela LGPD para um sistema de RH/TI interno.
