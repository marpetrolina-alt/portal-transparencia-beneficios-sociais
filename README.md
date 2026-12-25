# Portal de Transparência e Acompanhamento de Benefícios Sociais

Projeto acadêmico de desenvolvimento de software do curso de Análise e Desenvolvimento de Sistemas (ADS).

## 1. Sobre o Projeto

O Portal de Transparência e Acompanhamento de Benefícios Sociais é um projeto acadêmico que tem como objetivo propor uma solução digital para facilitar a solicitação, a gestão e o acompanhamento de benefícios sociais, com atenção especial à emissão da Carteira de Identificação da Pessoa com Deficiência (Carteira PCD).

A proposta busca reduzir a burocracia, melhorar a comunicação entre cidadãos e órgãos públicos e proporcionar maior transparência no andamento das solicitações.

## 2. Problema Identificado

Muitos cidadãos enfrentam dificuldades para acessar serviços de assistência social devido a processos burocráticos, atendimento presencial, demora na análise documental e falta de informações sobre o andamento das solicitações.

O projeto propõe uma plataforma que centralize essas informações e facilite o trabalho dos profissionais responsáveis pelo atendimento.

## 3. Objetivos

- Digitalizar o processo de solicitação da Carteira PCD.
- Permitir o acompanhamento dos protocolos pelos cidadãos.
- Facilitar a análise e a tramitação dos processos pelos profissionais da assistência social.
- Disponibilizar a emissão digital da Carteira PCD com QR Code.
- Melhorar a transparência e a comunicação entre cidadãos e administração pública.
- Considerar os princípios de segurança da informação e proteção de dados pessoais, conforme a LGPD.

## 4. Público-alvo

- Pessoas com deficiência e seus familiares.
- Assistentes sociais.
- Gestores dos CRAS e CREAS.
- Profissionais responsáveis pelas avaliações biopsicossociais.
- Gestores de tecnologia da informação.

## 5. Protótipo e Wireframes — Figma

O projeto conta com um protótipo de interface desenvolvido no Figma, contemplando as principais funcionalidades e os fluxos de navegação das personas envolvidas no sistema.

O protótipo possui sete telas:

1. Acesso do cidadão;
2. Painel do cidadão;
3. Nova solicitação;
4. Fila de análise do CRAS;
5. Avaliação biopsicossocial — Dr. Roberto;
6. Validação da Carteira PCD por QR Code — Claudinei;
7. Painel administrativo — Gabriel.

**[Acessar o protótipo completo no Figma](https://www.figma.com/design/psF9hCo5e3TCsMiUxFegWD/Wireframes-%E2%80%94-Portal-de-Transpar%C3%AAncia-e-Benef%C3%ADcios-Sociais?node-id=0-1)**

*Observação: o Figma apresenta o protótipo visual de referência do projeto. A implementação das interfaces em HTML e CSS ainda está em desenvolvimento e não reproduz integralmente o layout, as cores e os elementos visuais definidos no protótipo. O alinhamento visual entre o sistema implementado e o Figma será realizado nas próximas etapas.*

*Protótipo acadêmico desenvolvido para fins de demonstração.*
## 6. Tecnologias Utilizadas

As tecnologias definidas para o desenvolvimento do projeto são:

- **PHP 8:** desenvolvimento do backend.
- **MySQL:** gerenciamento do banco de dados.
- **PDO:** conexão e interação com o banco de dados.
- **HTML5:** estruturação das páginas.
- **CSS3:** estilização e apresentação das interfaces.
- **JavaScript:** recursos de interação no frontend.
- **Apache / XAMPP:** ambiente local de desenvolvimento.
- **Git e GitHub:** versionamento e hospedagem do código.
- **GitHub Projects:** gerenciamento das tarefas e Sprints.
- **Figma:** prototipação das interfaces.

## 7. Funcionalidades Previstas

O sistema foi planejado para contemplar:

- Cadastro de cidadãos.
- Solicitação digital de benefícios sociais e Carteira PCD.
- Anexação e análise de documentos.
- Agendamento e registro de avaliação biopsicossocial.
- Acompanhamento do andamento dos protocolos.
- Emissão digital da Carteira PCD com QR Code.
- Validação da carteira digital.
- Notificações sobre atualizações dos processos.
- Controle de acesso e auditoria.

## 8. Funcionalidades Implementadas — Marco 2

Nesta etapa, foi desenvolvida a primeira versão funcional do sistema, com foco no cadastro de cidadãos, gerenciamento de usuários, autenticação e API REST.

### 8.1 Banco de Dados

- Banco de dados MySQL denominado `portal_transparencia`.
- Estrutura inicial das tabelas `cidadaos` e `usuarios`.
- Identificadores automáticos e restrições de unicidade.
- Campos de controle de status e datas de criação e atualização.
- Conexão com o banco utilizando PHP PDO.

### 8.2 Cadastro e Gerenciamento de Cidadãos

- Cadastro de cidadãos.
- Listagem dos registros.
- Pesquisa por nome e CPF.
- Edição dos dados cadastrados.
- Desativação e reativação de registros.
- Indicadores de total de cidadãos, ativos e inativos.

### 8.3 Autenticação e Controle de Acesso

- Tela de login.
- Autenticação de usuários com verificação de senha.
- Armazenamento de senhas utilizando hash.
- Controle de acesso por perfil.
- Perfis de administrador e atendente.
- Gerenciamento de usuários pelo administrador.
- Proteção de operações por token CSRF.

### 8.4 API REST de Cidadãos

Foi desenvolvida uma API REST utilizando PHP, MySQL e PDO, com respostas no formato JSON.

Operações implementadas:

- **GET:** consulta e listagem de cidadãos.
- **POST:** cadastro de cidadãos.
- **PUT:** atualização de registros.
- **DELETE:** desativação lógica de cidadãos.

A API possui autenticação baseada em sessão, verificação de token CSRF nas operações de escrita e validações de dados.

### 8.5 Testes Realizados

Foram realizados testes manuais no ambiente local, incluindo:

- Autenticação de administrador e atendente.
- Restrição de acesso às funções administrativas.
- Cadastro, edição, pesquisa e desativação de cidadãos.
- Consulta de registros pela API.
- Cadastro, atualização e desativação de cidadãos pela API.
- Validação de CPF duplicado, campos obrigatórios e datas inválidas.

## 9. Documentação do Projeto

A documentação técnica está organizada na pasta `docs`:

- `API.md`: documentação dos endpoints, métodos HTTP, parâmetros, respostas e autenticação da API.

A documentação de arquitetura e decisões técnicas do projeto também faz parte dos registros desenvolvidos no Marco 1.

## 10. Organização e Gerenciamento

O desenvolvimento é organizado de forma incremental, utilizando recursos de gerenciamento e versionamento:

- GitHub para versionamento e documentação.
- GitHub Projects para gerenciamento do backlog e das Sprints.
- Histórias de usuário para identificação das funcionalidades.
- Story Points para estimativa de esforço.
- Organização das atividades em etapas de desenvolvimento.

## 11. Equipe do Projeto

- Marcelo Ferreira
- Anne Louise
- Ionaldo Dias
- Heloisa

## 12. Situação Atual do Projeto

O projeto já possui a etapa inicial de planejamento e arquitetura aprovada, incluindo levantamento de requisitos, histórias de usuário, protótipo no Figma e documentação arquitetural.

No Marco 2, foi desenvolvida uma primeira versão funcional, contemplando:

- Banco de dados estruturado em MySQL.
- CRUD de cidadãos.
- Autenticação e controle de acesso por perfil.
- Gerenciamento de usuários.
- API REST com operações GET, POST, PUT e DELETE.
- Testes manuais das principais funcionalidades.
- Documentação inicial da API.

As demais funcionalidades previstas, como solicitação de benefícios, análise documental, avaliação biopsicossocial, acompanhamento de protocolos e emissão da Carteira PCD, permanecem como etapas futuras do desenvolvimento.

## 13. Observação

Este projeto possui finalidade acadêmica e representa uma proposta de solução tecnológica. Não constitui um sistema oficial de concessão ou gerenciamento de benefícios sociais.

As funcionalidades desenvolvidas são executadas em ambiente local e utilizam dados fictícios para fins de demonstração. A utilização em ambiente real exigiria revisão de segurança, adequação à LGPD e demais requisitos institucionais.
