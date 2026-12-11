# Sistema Web para Gestão de Ativos de TI

Sistema web desenvolvido como Trabalho de Conclusão de Curso (Atividade Extensionista I) no Centro Universitário Internacional UNINTER, por Thaismara Laís Pereira (RU 4195961), para a empresa Rline, cliente da primeira implantação e apresentação.

O sistema integra três módulos:

- **Gestão de Ativos de TI** — cadastro de equipamentos, licenças de software e chips de telefonia, com histórico de manutenções, avaliação de danos e controle de vencimentos.
- **Gestão de Vagas** — fluxo completo de recrutamento e seleção, com aprovação por adendos, verificação de disponibilidade pelo TI, etapas seletivas configuráveis pelo RH e admissão.
- **Desligamento Seguro** — processo de desligamento com sigilo configurável, roteamento por conflito de interesse, revogação de acessos agendada e log de auditoria imutável.

## Links

- Repositório: [github.com/ThaismaraPereira/GestaoDeAtivos](https://github.com/ThaismaraPereira/GestaoDeAtivos)
- Ambiente de teste: [ativos.locuscode.tech](https://ativos.locuscode.tech)

## Ambiente de demonstração

Credenciais de teste (criadas pelo `AdminTiSeeder`, disponíveis apenas em ambientes `local`/`testing`/`demo` — nunca em produção):

| Perfil | E-mail | Senha |
|---|---|---|
| Admin TI | `admin@exemplo.com.br` | `password` |
| Colaborador | `colaborador@exemplo.com.br` | `password` |

O perfil Admin TI exige 2FA por e-mail a cada novo dispositivo (RNF03). Como `admin@exemplo.com.br` não é uma caixa de e-mail real, use o login **Colaborador** para explorar o sistema sem passar pelo desafio de 2FA.

**Exceção de 2FA para a conta `admin@exemplo.com.br`:** o ambiente de demonstração está configurado (via `TWO_FACTOR_BYPASS_EMAIL` no `.env`, ver `config/auth.php`) para permitir que **somente essa conta** faça login sem 2FA, exclusivamente para viabilizar testes (ex.: criar novos usuários pelo Admin TI, que exige esse perfil). Essa exceção nunca tem efeito em produção (guarda dupla no código: e-mail + `app()->environment('production')`), e o RNF03 continua obrigatório para todas as demais contas com perfil sensível.

## Stack

- PHP 8.3 / Laravel 13
- Livewire 3 + Volt
- Spatie Laravel Permission (RBAC)
- Tailwind CSS + Vite
- MySQL

## Requisitos

- PHP 8.3+
- Composer
- Node.js 18+
- MySQL 8+

## Instalação

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configure as credenciais do banco de dados no arquivo `.env` e execute:

```bash
php artisan migrate --seed
npm install
npm run build
```

Para ambiente de desenvolvimento com hot reload:

```bash
npm run dev
```

## Testes

```bash
php artisan test
```

## Licença

Todos os direitos reservados — consulte o arquivo [LICENSE](LICENSE). O código está disponível publicamente neste repositório exclusivamente para fins de avaliação acadêmica e consulta de portfólio.
