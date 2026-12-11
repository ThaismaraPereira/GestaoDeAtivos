# Documentação da API REST v1

Sistema de gestão de ativos de TI — API somente leitura + atualização de status.

## Autenticação

Todos os endpoints exigem header:

```
Authorization: Bearer SEU_TOKEN_AQUI
```

O token é gerado pelo comando `api:token` (ver seção Comandos abaixo).

## Endpoints

### GET /api/v1/me

Retorna o perfil do usuário autenticado.

**Ability:** `leitura`

**Exemplo:**
```bash
curl -X GET https://seudominio.com/api/v1/me \
  -H "Authorization: Bearer SEU_TOKEN_AQUI" \
  -H "Accept: application/json"
```

**Resposta 200:**
```json
{
  "data": {
    "id": 1,
    "name": "Administrador TI",
    "email": "admin@exemplo.com.br",
    "departamento": "TI",
    "ativo": true,
    "roles": ["Admin TI"],
    "created_at": "2026-01-01T00:00:00.000000Z",
    "updated_at": "2026-01-01T00:00:00.000000Z"
  }
}
```

---

### GET /api/v1/equipamentos

Lista equipamentos com paginação (25 por página).

**Query params (opcionais):**
| Param | Descrição |
|-------|-----------|
| `status` | Filtra por status (`disponivel`, `em_uso`, `manutencao`, `descartado`, `aguardando_avaliacao`) |
| `tipo_id` | Filtra por tipo de equipamento |
| `busca` | Busca em patrimonio, marca, modelo, numero_serie |

**Ability:** `leitura`

**Exemplo:**
```bash
curl -X GET "https://seudominio.com/api/v1/equipamentos?status=em_uso&busca=Dell" \
  -H "Authorization: Bearer SEU_TOKEN_AQUI" \
  -H "Accept: application/json"
```

---

### GET /api/v1/equipamentos/{id}

Retorna um equipamento específico.

**Ability:** `leitura`

**Exemplo:**
```bash
curl -X GET https://seudominio.com/api/v1/equipamentos/1 \
  -H "Authorization: Bearer SEU_TOKEN_AQUI" \
  -H "Accept: application/json"
```

---

### PATCH /api/v1/equipamentos/{id}/status

Atualiza o status de um equipamento.

**Ability:** `escrita`

**Corpo (JSON):**
| Campo | Tipo | Descrição |
|-------|------|-----------|
| `status` | string | Obrigatório. Um de: `disponivel`, `em_uso`, `manutencao`, `descartado`, `aguardando_avaliacao` |
| `usuario_id` | integer | Obrigatório quando `status=em_uso`; proibido quando `status` é `disponivel`, `descartado` ou `aguardando_avaliacao` |

**Exemplo:**
```bash
curl -X PATCH https://seudominio.com/api/v1/equipamentos/1/status \
  -H "Authorization: Bearer SEU_TOKEN_AQUI" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "status": "em_uso",
    "usuario_id": 5
  }'
```

---

### GET /api/v1/licencas

Lista licenças de software (paginação 25).

**Ability:** `leitura`

**Observação:** O campo `chave` NUNCA é retornado pela API.

**Exemplo:**
```bash
curl -X GET https://seudominio.com/api/v1/licencas \
  -H "Authorization: Bearer SEU_TOKEN_AQUI" \
  -H "Accept: application/json"
```

---

### GET /api/v1/licencas/{id}

Retorna uma licença específica.

**Ability:** `leitura`

---

### GET /api/v1/chips

Lista chips (paginação 25).

**Ability:** `leitura`

**Exemplo:**
```bash
curl -X GET https://seudominio.com/api/v1/chips \
  -H "Authorization: Bearer SEU_TOKEN_AQUI" \
  -H "Accept: application/json"
```

---

### GET /api/v1/chips/{id}

Retorna um chip específico.

**Ability:** `leitura`

---

## Códigos de erro

| Código | Significado |
|--------|-------------|
| `401` | Token não fornecido, inválido ou expirado |
| `403` | Token sem ability necessária, ou usuário inativo |
| `404` | Recurso não encontrado |
| `422` | Dados de entrada inválidos (erros no corpo da resposta) |
| `429` | Limite de requisições excedido (60 req/min) |

**Exemplo 401:**
```json
{
  "message": "Unauthenticated."
}
```

**Exemplo 403 (sem ability):**
```json
{
  "message": "Your API token does not have the required scope."
}
```

**Exemplo 403 (usuário inativo):**
```json
{
  "message": "Esta conta está desativada."
}
```

**Exemplo 422:**
```json
{
  "message": "The status field is required.",
  "errors": {
    "status": ["The status field is required."]
  }
}
```

---

## Comandos Artisan

### api:token

Cria um token de API para um usuário.

```bash
php artisan api:token admin@exemplo.com.br "Token Integracao BI" --abilities=leitura
php artisan api:token admin@exemplo.com.br "Token Integracao Inventario" --abilities=leitura,escrita
```

O token é impresso uma única vez. Guarde-o em local seguro.

### api:token-revogar

Revoga um ou mais tokens de um usuário.

```bash
# Revoga todos os tokens do usuário:
php artisan api:token-revogar admin@exemplo.com.br

# Revoga apenas o token com nome específico:
php artisan api:token-revogar admin@exemplo.com.br "Token Integracao BI"
```

---

## Rate limiting

Padrão: 60 requisições por minuto por usuário autenticado (`throttle:60,1`).

## Datas

Todas as datas são retornadas em formato ISO 8601 (ex.: `2026-01-15T00:00:00.000000Z`).
