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

**Daily Urination** é uma aplicação acadêmica que propõe um diário miccional digital. Pacientes podem registrar episódios de micção, enquanto profissionais de saúde podem consultar informações relacionadas ao acompanhamento.

O objetivo desta etapa de desenvolvimento é modernizar e reorganizar a estrutura do projeto, melhorar a separação de responsabilidades e tornar o código mais claro e fácil de manter. O foco atual está na organização do backend e na estrutura orientada a objetos; a interface poderá ser aprimorada em uma etapa posterior.

A aplicação não substitui avaliação, diagnóstico ou orientação médica.

### Funcionalidades

Com base na implementação existente, o projeto contempla:

- Cadastro e autenticação de usuários.
- Fluxos para pacientes e médicos.
- Associação de pacientes a médicos.
- Registro de episódios miccionais, incluindo horário, volume e classificação.
- Consulta de registros e visualização de informações relacionadas aos pacientes.
- Fluxo de redefinição de senha por e-mail, sujeito à configuração do serviço de envio.

Algumas funcionalidades e integrações ainda podem exigir revisão e validação.

### Tecnologias

| Tecnologia | Uso |
|---|---|
| PHP | Backend |
| MySQL | Banco de dados relacional |
| PDO | Comunicação com o banco de dados |
| Composer | Gerenciamento de dependências PHP |
| PHP dotenv | Carregamento de variáveis de ambiente |
| HTML, CSS e JavaScript | Interface e interações no navegador |
| PHPMailer | Envio de e-mails |

### Requisitos

- PHP com as extensões `PDO` e `pdo_mysql`.
- Composer 2.
- MySQL 8.0 ou versão compatível.
- Git.
- Servidor web local ou servidor embutido do PHP para desenvolvimento.

Verifique as instalações:

```bash
php -v
composer --version
mysql --version
```

### Instalação e configuração

1. Clone o repositório:

```bash
git clone https://github.com/Danizinh/-Daily-Urination.git
cd -Daily-Urination
```

2. Instale as dependências:

```bash
composer install
```

3. Configure as variáveis de ambiente necessárias para a conexão com o banco de dados e os serviços utilizados pela aplicação. Não publique credenciais ou arquivos com segredos no repositório.

4. Crie o banco de dados MySQL e importe o script disponível em `database/database.sql`.

5. Configure o servidor web para servir os arquivos públicos a partir de `public/`. Para desenvolvimento local, confirme os caminhos de entrada da aplicação antes de iniciar o servidor.

> A configuração de execução ainda deve ser validada após a reorganização dos caminhos e das dependências entre as camadas.

### Estrutura do projeto

A branch de reorganização utiliza a seguinte estrutura:

```text
.
├── app/
│   ├── Controllers/       # Recebe e coordena as requisições
│   ├── DAO/               # Acesso e operações de persistência
│   ├── Models/            # Modelos e entidades do domínio
│   └── ThirdParty/
│       └── PHPMailer/     # Biblioteca de envio de e-mails
├── config/
│   └── connection/        # Configuração da conexão
├── database/
│   └── database.sql       # Script do banco de dados
├── public/
│   ├── pages/             # Páginas da aplicação
│   └── assets/
│       ├── css/           # Folhas de estilo
│       └── js/            # Scripts do navegador
├── vendor/                # Dependências instaladas pelo Composer
├── .env                   # Configurações locais; não versionar
├── composer.json
├── composer.lock
└── README.md
```

A organização pode evoluir conforme a revisão das Models, DAOs, Controllers e dos caminhos de integração. A estrutura documentada deve acompanhar as alterações efetivamente realizadas no código.

### Desenvolvimento e contribuição

- Trabalhe em uma branch específica para cada conjunto de alterações.
- Mantenha os commits pequenos e com escopo claro.
- Revise os arquivos afetados antes de alterar outras camadas.
- Verifique a sintaxe dos arquivos PHP modificados.
- Teste os fluxos impactados e atualize esta documentação quando necessário.
- Descreva o objetivo e o impacto das mudanças em cada Pull Request.

### Licença

Este repositório não apresenta uma licença de uso identificada. Antes de reutilizar, distribuir ou modificar o projeto fora dos limites permitidos, consulte a autora.

---

## 🇬🇧 English

### About the project

**Daily Urination** is an academic application built around the idea of a digital voiding diary. Patients can record urination events, while healthcare professionals can review information related to patient follow-up.

The current development phase focuses on modernizing and reorganizing the project structure, improving separation of concerns, and making the codebase easier to understand and maintain. The current priority is backend organization and object-oriented structure; the user interface can be improved in a later phase.

This application does not replace medical assessment, diagnosis, or professional advice.

### Features

Based on the existing implementation, the project includes:

- User registration and authentication.
- Patient and doctor workflows.
- Patient-to-doctor association.
- Voiding event records, including time, volume, and classification.
- Record retrieval and patient-related information views.
- Email-based password reset flow, subject to email service configuration.

Some features and integrations may still require review and validation.

### Technologies

| Technology | Purpose |
|---|---|
| PHP | Backend |
| MySQL | Relational database |
| PDO | Database access |
| Composer | PHP dependency management |
| PHP dotenv | Environment variable loading |
| HTML, CSS and JavaScript | Browser interface and interactions |
| PHPMailer | Email delivery |

### Requirements

- PHP with the `PDO` and `pdo_mysql` extensions enabled.
- Composer 2.
- MySQL 8.0 or a compatible version.
- Git.
- A local web server or PHP's built-in server for development.

Verify your installation:

```bash
php -v
composer --version
mysql --version
```

### Installation and configuration

1. Clone the repository:

```bash
git clone https://github.com/Danizinh/-Daily-Urination.git
cd -Daily-Urination
```

2. Install the dependencies:

```bash
composer install
```

3. Configure the environment variables required for the database connection and the services used by the application. Do not commit credentials or secret files.

4. Create the MySQL database and import the script located at `database/database.sql`.

5. Configure the web server to serve public files from `public/`. For local development, verify the application's entry points before starting the server.

> The runtime configuration still needs to be validated after the path and layer-dependency reorganization.

### Project structure

The reorganization branch uses the following structure:

```text
.
├── app/
│   ├── Controllers/       # Handles and coordinates requests
│   ├── DAO/               # Data access and persistence operations
│   ├── Models/            # Domain models and entities
│   └── ThirdParty/
│       └── PHPMailer/     # Email delivery library
├── config/
│   └── connection/        # Database connection configuration
├── database/
│   └── database.sql       # Database script
├── public/
│   ├── pages/             # Application pages
│   └── assets/
│       ├── css/           # Stylesheets
│       └── js/            # Browser scripts
├── vendor/                # Composer-installed dependencies
├── .env                   # Local configuration; do not commit
├── composer.json
├── composer.lock
└── README.md
```

The structure may evolve as Models, DAOs, Controllers, and integration paths are reviewed. This documentation should reflect changes that have actually been implemented in the codebase.

### Development and contribution

- Use a dedicated branch for each focused set of changes.
- Keep commits small and clearly scoped.
- Review affected files before changing other layers.
- Check the syntax of modified PHP files.
- Test affected workflows and update this documentation when needed.
- Explain the purpose and impact of changes in each Pull Request.

### License

No license has been identified in this repository. Contact the author before reusing, distributing, or modifying the project beyond the permissions that apply to it.
