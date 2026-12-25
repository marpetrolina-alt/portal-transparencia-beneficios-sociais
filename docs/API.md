# Documentação da API — Portal de Transparência e Acompanhamento de Benefícios Sociais

## 1. Visão geral

A API permite consultar, cadastrar, atualizar e desativar cidadãos cadastrados no Portal de Transparência.

- **Tecnologias:** PHP, MySQL e PDO.
- **Formato de comunicação:** JSON.
- **Arquivo principal:** `public/api/cidadaos.php`.
- **Endereço local:** `http://localhost/portal-transparencia-beneficios-sociais/public/api/cidadaos.php`

> Esta documentação descreve a versão local desenvolvida para o Marco 2. O endereço `localhost` é destinado ao ambiente de desenvolvimento, não à publicação em produção.

## 2. Autenticação e segurança

A API utiliza a sessão de autenticação do próprio portal.

1. O usuário deve entrar no portal com uma conta ativa.
2. As requisições à API devem enviar o cookie de sessão PHP (`PHPSESSID`) correspondente à sessão autenticada.
3. O usuário precisa estar ativo na tabela `usuarios`.
4. As operações que alteram dados (`POST`, `PUT` e `DELETE`) exigem o token CSRF no cabeçalho `X-CSRF-Token`.
5. O token é obtido na resposta de uma requisição `GET` autenticada, no campo `csrf_token`.

Exemplo de cabeçalho para operações de alteração:

| Cabeçalho | Valor |
|---|---|
| `X-CSRF-Token` | Token recebido no campo `csrf_token` |

A API responde com HTTP `401` quando não há sessão autenticada ou quando o usuário não está ativo. Um token CSRF ausente ou inválido resulta em HTTP `403`.

**Importante:** o Postman deve manter os cookies entre a autenticação no portal e as chamadas à API. Não compartilhe cookies, senhas ou tokens.

## 3. Endpoints

Todos os endpoints utilizam o mesmo endereço-base:

`http://localhost/portal-transparencia-beneficios-sociais/public/api/cidadaos.php`

### 3.1 GET — Listar cidadãos

**Método:** `GET`

**URL:**

`http://localhost/portal-transparencia-beneficios-sociais/public/api/cidadaos.php`

Retorna a lista de cidadãos. Para reduzir a exposição de dados pessoais, a consulta retorna somente `id`, `nome` e `status`.

Exemplo de resposta:

```json
{
  "sucesso": true,
  "csrf_token": "TOKEN_DA_SESSAO",
  "total": 3,
  "dados": [
    {
      "id": 1,
      "nome": "Cidadão de Teste",
      "status": "ativo"
    }
  ]
}
```

### 3.2 GET — Consultar cidadão por ID

**Método:** `GET`

**URL:**

`http://localhost/portal-transparencia-beneficios-sociais/public/api/cidadaos.php?id=1`

Substitua `1` pelo identificador do cidadão desejado.

Exemplo de resposta:

```json
{
  "sucesso": true,
  "csrf_token": "TOKEN_DA_SESSAO",
  "dados": {
    "id": 1,
    "nome": "Cidadão de Teste",
    "status": "ativo"
  }
}
```

### 3.3 POST — Cadastrar cidadão

**Método:** `POST`

**URL:**

`http://localhost/portal-transparencia-beneficios-sociais/public/api/cidadaos.php`

**Cabeçalho obrigatório:** `X-CSRF-Token`.

**Body:** selecionar `raw` e `JSON` no Postman.

Exemplo de corpo:

```json
{
  "nome": "Joana API Teste",
  "cpf": "44444444444",
  "data_nascimento": "1992-08-20",
  "telefone": "87990000000",
  "email": "joana.teste@email.com",
  "endereco": "Rua de Teste, 100"
}
```

Campos obrigatórios: `nome`, `cpf` e `data_nascimento`.

A API valida o formato do CPF (11 números), a data e, quando informado, o formato do e-mail. O CPF deve ser único.

Exemplo de resposta de sucesso:

```json
{
  "sucesso": true,
  "mensagem": "Cidadão cadastrado com sucesso.",
  "id": 5
}
```

Código de sucesso: HTTP `201 Created`.

### 3.4 PUT — Atualizar cidadão

**Método:** `PUT`

**URL de exemplo:**

`http://localhost/portal-transparencia-beneficios-sociais/public/api/cidadaos.php?id=5`

O ID identifica o cidadão que será atualizado.

**Cabeçalho obrigatório:** `X-CSRF-Token`.

**Body:** selecionar `raw` e `JSON` no Postman.

Exemplo de corpo:

```json
{
  "nome": "Joana API Teste Atualizada",
  "cpf": "44444444444",
  "data_nascimento": "1992-08-20",
  "telefone": "87998888888",
  "email": "joana.teste@email.com",
  "endereco": "Rua de Teste, 200"
}
```

Exemplo de resposta de sucesso:

```json
{
  "sucesso": true,
  "mensagem": "Cidadão atualizado com sucesso.",
  "id": 5
}
```

Código de sucesso: HTTP `200 OK`.

### 3.5 DELETE — Desativar cidadão

**Método:** `DELETE`

**URL de exemplo:**

`http://localhost/portal-transparencia-beneficios-sociais/public/api/cidadaos.php?id=5`

**Cabeçalho obrigatório:** `X-CSRF-Token`.

Não é necessário enviar Body.

A operação realiza **desativação lógica**: altera o status do cidadão para `inativo`, sem apagar o registro do banco de dados.

Exemplo de resposta:

```json
{
  "sucesso": true,
  "mensagem": "Cidadão desativado com sucesso.",
  "id": 5
}
```

Código de sucesso: HTTP `200 OK`.

## 4. Códigos HTTP e mensagens de erro

| Código | Significado | Situação |
|---|---|---|
| `200` | OK | Consulta, atualização ou desativação concluída |
| `201` | Created | Cidadão cadastrado |
| `400` | Bad Request | ID inválido ou JSON inválido |
| `401` | Unauthorized | Usuário não autenticado ou inativo |
| `403` | Forbidden | Token CSRF ausente ou inválido |
| `404` | Not Found | Cidadão não encontrado |
| `405` | Method Not Allowed | Método HTTP não permitido |
| `409` | Conflict | CPF já cadastrado |
| `422` | Unprocessable Entity | Dados obrigatórios ou validações inválidas |
| `500` | Internal Server Error | Erro interno ao processar a solicitação |

## 5. Testes realizados no Postman

Na versão local, foram realizados testes manuais com os seguintes resultados:

| Teste | Resultado observado |
|---|---|
| GET sem autenticação | Acesso bloqueado com mensagem de não autenticado |
| GET autenticado — listar cidadãos | Sucesso |
| GET autenticado — consultar por ID | Sucesso |
| GET com dados reduzidos | Retornou `id`, `nome` e `status`, sem CPF, telefone ou data de nascimento |
| POST autenticado com token CSRF | Cadastro realizado; resposta informou ID `5` |
| PUT autenticado com token CSRF | Atualização do cidadão de ID `5` realizada |
| DELETE autenticado com token CSRF | Cidadão de ID `5` desativado com sucesso |

Os testes acima são testes manuais feitos no ambiente local com Postman. Eles não representam uma auditoria de segurança nem testes automatizados.

## 6. Observações de segurança e limitações

- Utilizar apenas dados fictícios nos testes e na documentação.
- Não registrar senhas, cookies de sessão ou tokens CSRF em documentos ou repositórios.
- A resposta GET foi reduzida para não expor CPF, telefone e data de nascimento nas consultas da API.
- A aplicação está em ambiente local. Antes de qualquer publicação, será necessária uma revisão adicional de segurança, incluindo HTTPS, configuração segura de cookies e sessões, controle de acesso por perfil, tratamento de dados pessoais e revisão de configurações do servidor.
- A autenticação atual usa sessão PHP do portal; esta API não foi documentada como uma API pública nem como uma API com JWT/OAuth2.

---
**Documento:** `docs/API.md`  
**Projeto:** Portal de Transparência e Acompanhamento de Benefícios Sociais  
**Etapa:** Marco 2 — Incremento de Software Funcional
