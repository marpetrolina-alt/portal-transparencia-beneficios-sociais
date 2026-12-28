# DOCUMENTAÇÃO DO BANCO DE DADOS
## Portal de Transparência e Acompanhamento de Benefícios Sociais

### 1. IDENTIFICAÇÃO

Banco de dados: portal_transparencia
SGBD: MySQL
Conexão com a aplicação: PHP utilizando PDO
Codificação: utf8mb4_unicode_ci

---

### 2. TABELA: cidadaos

Finalidade: Armazenar os dados cadastrais dos cidadãos.

CAMPO             | TIPO              | RESTRIÇÃO
------------------|-------------------|--------------------------------
id                | INT(10) UNSIGNED  | PK, AUTO_INCREMENT
nome              | VARCHAR(150)      | NOT NULL
cpf               | CHAR(11)          | NOT NULL, UNIQUE
data_nascimento   | DATE              | NOT NULL
telefone          | VARCHAR(20)       | Opcional
email             | VARCHAR(150)      | Opcional
endereco          | VARCHAR(255)      | Opcional
status            | ENUM              | ativo / inativo
criado_em         | TIMESTAMP         | Data de criação
atualizado_em     | TIMESTAMP         | Data de atualização

Índices:
- PRIMARY KEY: id
- UNIQUE: cpf

---

### 3. TABELA: usuarios

Finalidade: Armazenar os dados dos usuários responsáveis pelo acesso ao sistema.

CAMPO             | TIPO              | RESTRIÇÃO
------------------|-------------------|--------------------------------
id                | INT(10) UNSIGNED  | PK, AUTO_INCREMENT
nome              | VARCHAR(150)      | NOT NULL
email             | VARCHAR(150)      | NOT NULL, UNIQUE
senha             | VARCHAR(255)      | NOT NULL
perfil            | ENUM              | administrador / atendente
status            | ENUM              | ativo / inativo
criado_em         | TIMESTAMP         | Data de criação
atualizado_em     | TIMESTAMP         | Data de atualização

Índices:
- PRIMARY KEY: id
- UNIQUE: email

---

### 4. RELACIONAMENTOS

Na estrutura atual do banco de dados, não foram identificadas chaves estrangeiras entre as tabelas cidadaos e usuarios.

Dessa forma, as duas tabelas são representadas como entidades independentes no Diagrama Entidade-Relacionamento (DER).

---

### 5. INTEGRIDADE DOS DADOS

O banco utiliza chaves primárias para identificar os registros e índices únicos para impedir duplicidade de CPF e e-mail.

A aplicação utiliza PDO e consultas preparadas para realizar operações no banco de dados.

---

### 6. DIAGRAMA ENTIDADE-RELACIONAMENTO

O DER apresenta as duas entidades existentes, seus atributos, chaves primárias e campos únicos.

Arquivo: DER_Portal_Transparencia.drawio

---

### 7. CONSIDERAÇÕES FINAIS

A estrutura apresentada corresponde ao banco de dados implementado e consultado durante o desenvolvimento do Marco 2 do projeto.

O banco poderá receber novas tabelas e relacionamentos conforme a evolução das funcionalidades do sistema.