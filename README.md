# Daily Urination

<p align="center">
  <strong>A digital voiding diary for patients and healthcare professionals.</strong>
</p>

<p align="center">
  <em>Um diário miccional digital para pacientes e profissionais de saúde.</em>
</p>

---

## 🇧🇷 Português

### Sobre o projeto

**Daily Urination** é um projeto acadêmico desenvolvido como Trabalho de Conclusão de Curso (TCC). A proposta é oferecer um diário miccional digital para ajudar pessoas a registrar seus episódios de micção e permitir que profissionais de saúde acompanhem essas informações.

O objetivo é organizar os registros em um só lugar e facilitar a visualização de padrões que podem ser discutidos entre paciente e profissional de saúde. A aplicação não substitui avaliação, diagnóstico ou orientação médica.

### Funcionalidades

Com base na implementação atual do repositório, o projeto contempla:

- Cadastro e autenticação de usuários.
- Fluxos distintos para pacientes e médicos.
- Associação de pacientes a médicos.
- Registro de episódios miccionais, incluindo horário, volume e classificação.
- Consulta de registros e visualização de dados do paciente.
- Área de acesso do médico para acompanhamento de pacientes.
- Fluxo de solicitação e redefinição de senha por e-mail (requer configuração de SMTP).

**Em desenvolvimento / a confirmar:** o registro de ingestão de líquidos aparece na proposta original do projeto, mas ainda precisa ser confirmado e integrado à implementação atual.

### Tecnologias

| Tecnologia | Uso |
|---|---|
| PHP | Linguagem do backend |
| MySQL | Banco de dados relacional |
| PDO | Comunicação entre PHP e MySQL |
| Composer | Gerenciamento de dependências PHP |
| PHP dotenv | Leitura de variáveis de ambiente |
| HTML, CSS e JavaScript | Interface e interações no navegador |
| PHPMailer | Envio de e-mails no fluxo de redefinição de senha |

### Requisitos

Antes de começar, instale:

- PHP com as extensões `PDO` e `pdo_mysql` habilitadas.
- Composer 2.
- MySQL 8.0 ou uma versão compatível.
- Git.
- Um servidor web local ou o servidor embutido do PHP.

Confira as instalações:

```bash
php -v
composer --version
mysql --version
```

### Instalação

#### 1. Clone o repositório

```bash
git clone https://github.com/Danizinh/-Daily-Urination.git
cd -Daily-Urination
```

Se estiver trabalhando em uma branch específica de desenvolvimento, faça checkout dela depois do clone:

```bash
git switch refactor/structure-cleanup
```

#### 2. Instale as dependências PHP

Na raiz do projeto, onde está o arquivo `composer.json`, execute:

```bash
composer install
```

O Composer instalará as dependências registradas em `composer.lock` e criará a pasta `vendor/`.

#### 3. Configure as variáveis de ambiente

Crie uma cópia do modelo:

macOS / Linux:

```bash
cp .env.example .env
```

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Edite o arquivo `.env` com os dados do seu ambiente local. Exemplo:

```env
APP_ENV=development
APP_DEBUG=true

DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=dados
DB_USER=seu_usuario
DB_PASSWORD=sua_senha

SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_ENCRYPTION=tls
SMTP_USER=
SMTP_PASSWORD=
SMTP_FROM_EMAIL=
SMTP_FROM_NAME=
```

**Importante:** nunca coloque senhas reais no `.env.example`, em commits ou em mensagens públicas. O arquivo `.env` deve permanecer local e estar listado no `.gitignore`.

> **Estado da integração:** o pacote `vlucas/phpdotenv` já está declarado nas dependências do Composer, mas a classe de conexão atualmente presente no código ainda contém configurações diretamente no PHP. A leitura do `.env` precisa ser integrada ao bootstrap/conexão antes que as variáveis acima sejam utilizadas pela aplicação. Não considere a configuração de ambiente concluída até essa integração ser implementada e testada.

#### 4. Prepare o banco de dados

Crie um banco MySQL chamado `dados` e configure o usuário e a senha no seu ambiente local.

O arquivo de referência do esquema está em:

```text
TCC/global/server/database.sql
```

**Atenção antes de executar:** revise esse script. Na versão atual do repositório ele contém uma instrução `DROP DATABASE dados;` no final, que pode apagar o banco recém-criado e seus dados. Remova essa instrução antes de importar o esquema. Faça backup de qualquer banco que contenha dados importantes.

Depois de revisar o arquivo, importe o esquema usando seu cliente MySQL, por exemplo:

```bash
mysql -u seu_usuario -p dados < TCC/global/server/database.sql
```

Se o script contiver comandos `CREATE DATABASE` e `USE`, confirme que eles correspondem ao banco que você pretende utilizar.

#### 5. Inicie o servidor local

A página de login está atualmente em `TCC/global/src/view/public/login.php`. A partir da raiz do repositório, execute:

```bash
php -S 127.0.0.1:8000 -t TCC/global/src/view/public
```

Acesse no navegador:

```text
http://127.0.0.1:8000/login.php
```

O servidor embutido do PHP é indicado apenas para desenvolvimento local, não para produção.

### Estrutura atual do projeto

A estrutura abaixo representa a organização existente no repositório neste momento:

```text
.
├── TCC/
│   └── global/
│       ├── connection/       # Conexão com o banco de dados
│       ├── server/           # Script SQL do banco
│       └── src/
│           ├── DAO/          # Acesso a dados
│           ├── controllers/  # Fluxos e requisições da aplicação
│           ├── models/       # Entidades e modelos
│           └── view/
│               └── public/   # Páginas, CSS e JavaScript
├── .env.example
├── .gitignore
├── composer.json
├── composer.lock
└── vendor/                   # Gerado pelo Composer; não versionar
```

A estrutura poderá mudar durante a etapa de reorganização. Quando isso acontecer, este documento deverá ser atualizado junto com as alterações.

### Segurança e limitações conhecidas

Este repositório está em processo de modernização e **não deve ser considerado pronto para produção**. Entre os pontos que precisam de revisão estão:

- Substituir o uso de MD5 no fluxo de senhas por `password_hash()` e `password_verify()`, incluindo uma estratégia de migração das senhas existentes.
- Carregar credenciais exclusivamente por configuração segura, sem valores secretos no código.
- Revisar o fluxo de redefinição de senha, incluindo geração de tokens seguros, expiração e uso único.
- Revisar validação de entrada, autorização, sessões, proteção CSRF e tratamento de erros.
- Adicionar testes automatizados e instruções de execução.

Se alguma credencial real já foi publicada no histórico do Git, **troque/revogue essa credencial**. Remover o valor do arquivo ou adicionar o caminho ao `.gitignore` não apaga versões antigas do histórico.

### Como contribuir

1. Crie uma branch para sua alteração.
2. Faça mudanças pequenas e específicas.
3. Teste os fluxos afetados.
4. Atualize a documentação quando necessário.
5. Abra um Pull Request descrevendo o motivo e o impacto da mudança.

### Licença

Nenhuma licença de uso foi identificada neste repositório até o momento. Consulte a autora antes de reutilizar, distribuir ou modificar o projeto fora dos limites permitidos.

---

## 🇬🇧 English

### About the project

**Daily Urination** is an academic project developed as a final-year course project. It aims to provide a digital voiding diary where patients can record urination events and healthcare professionals can review those records.

The goal is to keep records organized and make it easier for patients and healthcare professionals to discuss urinary patterns. This application does not replace medical assessment, diagnosis, or professional advice.

### Features

Based on the current repository implementation, the project includes:

- User registration and authentication.
- Separate workflows for patients and doctors.
- Patient-to-doctor association.
- Voiding event records, including time, volume, and classification.
- Record retrieval and patient data visualization.
- A doctor-facing area for patient follow-up.
- Email-based password reset flow (requires SMTP configuration).

**Planned / to be verified:** fluid intake tracking is mentioned in the original project proposal, but it still needs to be verified and integrated into the current implementation.

### Technologies

| Technology | Purpose |
|---|---|
| PHP | Backend programming language |
| MySQL | Relational database |
| PDO | PHP-to-MySQL database access |
| Composer | PHP dependency management |
| PHP dotenv | Environment variable loading |
| HTML, CSS and JavaScript | Browser interface and interactions |
| PHPMailer | Email delivery for password reset |

### Requirements

Install the following tools before getting started:

- PHP with the `PDO` and `pdo_mysql` extensions enabled.
- Composer 2.
- MySQL 8.0 or a compatible version.
- Git.
- A local web server or PHP's built-in development server.

Verify your installation:

```bash
php -v
composer --version
mysql --version
```

### Installation

#### 1. Clone the repository

```bash
git clone https://github.com/Danizinh/-Daily-Urination.git
cd -Daily-Urination
```

If you are working on a specific development branch, switch to it after cloning:

```bash
git switch refactor/structure-cleanup
```

#### 2. Install PHP dependencies

From the project root, where `composer.json` is located, run:

```bash
composer install
```

Composer will install the dependencies recorded in `composer.lock` and create the `vendor/` directory.

#### 3. Configure environment variables

Create your local environment file from the example:

macOS / Linux:

```bash
cp .env.example .env
```

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Edit `.env` with your local settings. Example:

```env
APP_ENV=development
APP_DEBUG=true

DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=dados
DB_USER=your_user
DB_PASSWORD=your_password

SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_ENCRYPTION=tls
SMTP_USER=
SMTP_PASSWORD=
SMTP_FROM_EMAIL=
SMTP_FROM_NAME=
```

**Important:** never put real credentials in `.env.example`, commits, or public messages. Keep `.env` on your local machine and make sure it is ignored by Git.

> **Integration status:** `vlucas/phpdotenv` is declared as a Composer dependency, but the current database connection class still contains configuration values directly in PHP. The application bootstrap/database connection must be updated to load `.env` before these variables can be used. Do not consider environment configuration complete until this integration has been implemented and tested.

#### 4. Set up the database

Create a MySQL database named `dados` and configure your local database username and password.

The reference schema is located at:

```text
TCC/global/server/database.sql
```

**Review the SQL file before running it:** the current version contains a `DROP DATABASE dados;` statement at the end. This can delete the database and its data after the schema statements run. Remove that statement before importing the schema. Back up any database containing data you need to keep.

After reviewing the script, import it with your MySQL client. For example:

```bash
mysql -u your_user -p dados < TCC/global/server/database.sql
```

If the script includes `CREATE DATABASE` and `USE` statements, make sure they target the database you intend to use.

#### 5. Start the local server

The current login page is located at `TCC/global/src/view/public/login.php`. From the repository root, run:

```bash
php -S 127.0.0.1:8000 -t TCC/global/src/view/public
```

Open the following address in your browser:

```text
http://127.0.0.1:8000/login.php
```

PHP's built-in server is intended for local development only, not production use.

### Current project structure

The following tree reflects the repository's current organization:

```text
.
├── TCC/
│   └── global/
│       ├── connection/       # Database connection
│       ├── server/           # Database SQL script
│       └── src/
│           ├── DAO/          # Data access objects
│           ├── controllers/  # Application request flows
│           ├── models/       # Domain models
│           └── view/
│               └── public/   # Pages, CSS and JavaScript
├── .env.example
├── .gitignore
├── composer.json
├── composer.lock
└── vendor/                   # Generated by Composer; do not commit
```

This structure may change during the ongoing refactoring. Update this document whenever the project structure changes.

### Security and known limitations

This repository is being modernized and **must not be considered production-ready**. Areas that still require review include:

- Replace MD5 password handling with `password_hash()` and `password_verify()`, including a migration strategy for existing passwords.
- Load credentials from secure configuration rather than hardcoding secrets.
- Review the password reset flow, including secure token generation, expiration, and single-use behavior.
- Review input validation, authorization, sessions, CSRF protection, and error handling.
- Add automated tests and document how to run them.

If a real credential has ever been committed to Git history, **rotate or revoke it**. Removing a secret from the current file or adding it to `.gitignore` does not remove it from previous commits.

### Contributing

1. Create a branch for your change.
2. Keep changes small and focused.
3. Test the affected workflows.
4. Update the documentation when needed.
5. Open a Pull Request explaining the purpose and impact of your changes.

### License

No license has been identified in this repository so far. Contact the author before reusing, distributing, or modifying this project beyond the permissions that apply to it.
