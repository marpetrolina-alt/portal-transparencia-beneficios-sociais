# ADR-001 — Arquitetura e Decisão Tecnológica

**Projeto:** Portal de Transparência e Acompanhamento de Benefícios Sociais  
**Equipe:** Marcelo Ferreira, Anne Louise e Ionaldo Dias  
**Status:** Proposta aprovada para desenvolvimento acadêmico  
**Versão:** 1.0

## 1. Contextualização

O projeto propõe o desenvolvimento de um portal web para facilitar a solicitação e o acompanhamento de benefícios sociais, incluindo funcionalidades relacionadas à Carteira PCD.

A plataforma pretende centralizar informações, permitir o acompanhamento de solicitações por meio de protocolos digitais e oferecer ferramentas de gerenciamento para os profissionais responsáveis pela análise dos pedidos.

A arquitetura deverá priorizar simplicidade, segurança, organização e facilidade de manutenção, considerando os conhecimentos adquiridos pela equipe durante o curso de Análise e Desenvolvimento de Sistemas.

## 2. Decisão arquitetural

Foi definida a utilização de uma arquitetura cliente-servidor organizada em três camadas:

- Camada de apresentação: responsável pela interface utilizada pelos cidadãos e profissionais.
- Camada de aplicação: responsável pelas regras de negócio, autenticação, processamento e gerenciamento das solicitações.
- Camada de dados: responsável pelo armazenamento e recuperação das informações.

Essa organização permite separar as responsabilidades do sistema e facilita sua manutenção e evolução.

## 3. Tecnologias selecionadas

| Tecnologia | Aplicação no projeto |
|---|---|
| PHP 8 | Desenvolvimento do back-end e regras de negócio |
| MySQL | Gerenciamento e armazenamento dos dados |
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização e responsividade |
| JavaScript | Interatividade e validações no navegador |
| PDO | Comunicação entre PHP e MySQL |
| Apache/XAMPP | Ambiente local de desenvolvimento |
| Git e GitHub | Versionamento e colaboração da equipe |

### Justificativa

A escolha das tecnologias considera os conteúdos estudados durante o curso, permitindo que os integrantes apliquem conhecimentos de programação, desenvolvimento web, banco de dados e engenharia de software.

O PHP foi escolhido para implementar a lógica de negócio e o processamento das informações. O MySQL será utilizado para persistência dos dados. HTML5, CSS3 e JavaScript serão responsáveis pela construção da interface.

O PDO permitirá a comunicação com o banco de dados por meio de consultas preparadas, contribuindo para a prevenção de ataques de injeção SQL.

## 4. Diagrama C4 simplificado

### 4.1 Contexto do sistema

O portal será utilizado por diferentes perfis:

- Cidadão: realiza cadastros, solicita benefícios e acompanha pedidos.
- Assistente social: analisa solicitações e documentos.
- Médico perito: registra informações e pareceres técnicos.
- Fiscal: consulta e valida a Carteira PCD.
- Gestor do sistema: administra usuários e acompanha indicadores.

### 4.2 Diagrama de infraestrutura

```mermaid
flowchart TD
    A["Cidadão / Profissionais"] --> B["Navegador Web"]
    B --> C["Servidor Apache"]
    C --> D["Aplicação PHP"]
    D --> E["Camada de acesso a dados - PDO"]
    E --> F[("Banco de dados MySQL")]
```

O navegador realiza as requisições ao servidor Apache, que disponibiliza a aplicação desenvolvida em PHP. A aplicação processa as solicitações e utiliza PDO para acessar o banco de dados MySQL.

O ambiente XAMPP será utilizado inicialmente para desenvolvimento e testes locais. A hospedagem definitiva será definida posteriormente.

## 5. Organização funcional

A aplicação deverá contemplar os seguintes módulos:

1. Cadastro de cidadãos e usuários.
2. Autenticação e controle de acesso.
3. Solicitações de benefícios.
4. Envio e análise de documentos.
5. Avaliação e registro de pareceres.
6. Acompanhamento e histórico de solicitações.
7. Emissão e validação da Carteira PCD.
8. Notificações.
9. Administração e relatórios.

## 6. Segurança e proteção de dados

Considerando a natureza das informações tratadas, o projeto deverá observar princípios da Lei Geral de Proteção de Dados Pessoais (LGPD).

Entre as medidas previstas estão:

- Armazenamento seguro de senhas por meio de funções apropriadas de hash.
- Utilização de consultas preparadas com PDO.
- Controle de acesso conforme os perfis de usuário.
- Validação das informações recebidas.
- Registro de operações relevantes para auditoria.
- Restrição de acesso a documentos e informações pessoais.
- Utilização de dados fictícios durante os testes acadêmicos.

A implementação deverá considerar especialmente a proteção de dados pessoais e informações sensíveis relacionadas à saúde e à deficiência.

## 7. Responsabilidades da equipe

**Anne Louise — Back-end**

Responsável pelo desenvolvimento das funcionalidades do servidor, implementação das regras de negócio em PHP e integração com o banco de dados.

**Ionaldo Dias — Front-end**

Responsável pela construção das interfaces, estruturação das páginas com HTML, estilização com CSS e implementação de interatividade com JavaScript.

**Marcelo Ferreira — Planejamento, documentação, integração e testes**

Responsável pela colaboração na organização do projeto, documentação técnica, acompanhamento das atividades e integração e validação das funcionalidades desenvolvidas pela equipe.

## 8. Considerações e limitações

O projeto possui finalidade acadêmica e propõe uma solução tecnológica para organização e acompanhamento de solicitações de benefícios sociais.

As funcionalidades de QR Code, notificações e avaliação biopsicossocial serão desenvolvidas ou simuladas conforme o escopo e as possibilidades técnicas do protótipo.

Não se pressupõe integração efetiva com bases governamentais, sistemas do CRAS ou serviços externos de validação.

A implantação em ambiente de produção dependerá de avaliações adicionais de segurança, infraestrutura, privacidade e requisitos institucionais.

## 9. Conclusão

A arquitetura escolhida busca oferecer uma estrutura simples, organizada e compatível com os conhecimentos técnicos da equipe.

A utilização de tecnologias estudadas durante o curso permite desenvolver um protótipo funcional, aplicar boas práticas de programação e estabelecer uma base que poderá ser ampliada futuramente.
