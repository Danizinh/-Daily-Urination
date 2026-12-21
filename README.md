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

#### 3. Inicie o servidor local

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

#### 3. Start the local server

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

### Contributing

1. Create a branch for your change.
2. Keep changes small and focused.
3. Test the affected workflows.
4. Update the documentation when needed.
5. Open a Pull Request explaining the purpose and impact of your changes.

### License

No license has been identified in this repository so far. Contact the author before reusing, distributing, or modifying this project beyond the permissions that apply to it.
