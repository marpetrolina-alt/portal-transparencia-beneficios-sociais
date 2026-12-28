# Portal de Transparência e Acompanhamento de Benefícios Sociais

## 1. Apresentação

O Portal de Transparência e Acompanhamento de Benefícios Sociais é um projeto acadêmico desenvolvido no curso de Análise e Desenvolvimento de Sistemas, na disciplina Desenvolvimento de Projeto Extensionista.

O sistema tem como objetivo propor uma plataforma para cadastro de cidadãos, acompanhamento de solicitações de benefícios sociais e apoio aos processos de atendimento, avaliação e gestão administrativa, com atenção especial à emissão e validação da Carteira de Identificação da Pessoa com Deficiência (Carteira PCD).

O projeto possui caráter acadêmico e utiliza ambiente local e dados fictícios para desenvolvimento e testes. Não representa um serviço governamental oficial e não possui integração real com sistemas do governo ou do CRAS.

## 2. Equipe de desenvolvimento

- Marcelo Ferreira — [@marpetrolina-alt](https://github.com/marpetrol-alt)
- Anne Louise — [@LouiseAraujoProgramer](https://github.com/LouiseAraujoProgramer)
- Ionaldo Dias — [@Ionaldo45](https://github.com/Ionaldo45)
- Heloisa — [@heloisa0103](https://github.com/heloisa0103)

## 3. Tecnologias utilizadas

- PHP 8
- MySQL
- PDO
- HTML5
- CSS3
- JavaScript
- Apache / XAMPP
- Git e GitHub
- GitHub Projects
- Figma
- Postman
- draw.io

## 4. Funcionalidades implementadas

### Cadastro e gerenciamento de cidadãos

- Cadastro de cidadãos.
- Listagem de registros.
- Pesquisa por nome e CPF.
- Edição de informações cadastrais.
- Desativação e reativação de registros.
- Indicadores de cidadãos cadastrados, ativos e inativos.
- Validação de campos obrigatórios e CPF único.

### Autenticação e gerenciamento de usuários

- Tela de login.
- Controle de sessão.
- Armazenamento de senhas com hash.
- Perfis de acesso: administrador e atendente.
- Gerenciamento de usuários.
- Restrição de acesso às funcionalidades conforme o perfil.
- Proteção de formulários com token CSRF.

### API REST de cidadãos

Foi desenvolvida uma API REST utilizando PHP e JSON, com as seguintes operações:

- GET: listar cidadãos e consultar registro por ID.
- POST: cadastrar cidadão.
- PUT: atualizar cadastro.
- DELETE: desativar cidadão.

A API utiliza autenticação por sessão PHP e proteção CSRF nas operações que modificam dados.

## 5. Banco de dados

O banco de dados utilizado é o **portal_transparencia**, desenvolvido em MySQL.

Tabelas estruturadas:

- **cidadaos:** armazena os dados cadastrais dos cidadãos.
- **usuarios:** armazena os dados de acesso, perfis e situação dos usuários do sistema.

Foram definidos índices para as chaves primárias e restrições de unicidade para CPF e e-mail.

A documentação do banco e o Diagrama Entidade-Relacionamento (DER) estão disponíveis na pasta `docs`.

## 6. Documentação do projeto

A pasta `docs` contém os seguintes documentos:

- `API.md` — documentação dos endpoints, métodos, parâmetros, autenticação e respostas da API.
- `BANCO_DE_DADOS.md` — documentação da estrutura do banco de dados.
- `DER_Portal_Transparencia.drawio` — diagrama editável do banco de dados.
- `ADR-001-arquitetura.md` — documento de arquitetura e decisões tecnológicas, conforme a organização prevista no Marco 1.

## 7. Protótipo de interface

O protótipo visual foi desenvolvido no Figma e serve como referência para as telas e os perfis de utilização do sistema.

[Visualizar protótipo no Figma](https://www.figma.com/design/psF9hCo5e3TCsMiUxFegWD/Wireframes-%E2%80%94-Portal-de-Transpar%C3%AAncia-e-Benef%C3%ADcios-Sociais?node-id=0-1&t=2tS1qGyJconC5f4i-1)

A implementação das interfaces está em evolução e ainda passa por ajustes de responsividade e adequação visual ao protótipo.

## 8. Testes realizados

Foram realizados testes funcionais no ambiente local, incluindo:

- Cadastro, consulta, edição e desativação de cidadãos.
- Pesquisa por nome e CPF.
- Login com diferentes perfis de usuário.
- Controle de acesso aos módulos administrativos.
- Operações GET, POST, PUT e DELETE da API.
- Validação de CPF duplicado, campos obrigatórios e datas.
- Tratamento de registros inexistentes e acesso sem autenticação.

Os testes complementares de segurança e validação da API continuam em andamento.

## 9. Ambiente de desenvolvimento

O sistema está sendo executado localmente por meio do XAMPP.

Endereço de acesso:

`http://localhost/portal-transparencia-beneficios-sociais/public/`

O endereço acima é destinado exclusivamente ao ambiente local de desenvolvimento.

## 10. Situação atual do projeto

O desenvolvimento encontra-se na etapa do **Marco 2**, com a primeira versão funcional do CRUD de cidadãos, estruturação do banco de dados, autenticação, gerenciamento de usuários e API REST implementados.

### Atividades concluídas

- Primeira versão funcional do CRUD de cidadãos.
- Estruturação das tabelas do banco de dados.
- Implementação da autenticação e controle de acesso.
- Gerenciamento de usuários.
- Implementação da API REST.
- Documentação da API.
- Documentação do banco de dados.
- Elaboração do DER.
- Publicação dos documentos no repositório GitHub.

### Atividades em andamento ou pendentes

- Ajustes de responsividade das tabelas de cidadãos e usuários.
- Complementação dos testes da API e de segurança.
- Revisão de segurança e proteção de dados.
- Revisão da documentação e conferência dos arquivos do repositório.
- Relatório de desempenho da Sprint.
- Gráfico Burndown.
- Validação final das entregas do Marco 2.

## 11. Repositório

[GitHub — Portal de Transparência e Acompanhamento de Benefícios Sociais](https://github.com/marpetrolina-alt/portal-transparencia-beneficios-sociais)

## 12. Considerações finais

O projeto está sendo desenvolvido de forma incremental, com organização das atividades por meio do GitHub Projects e versionamento pelo Git.

As funcionalidades implementadas representam a primeira versão funcional do sistema. As próximas etapas contemplam melhorias de interface, testes complementares, revisão de segurança e consolidação da documentação e dos relatórios acadêmicos.