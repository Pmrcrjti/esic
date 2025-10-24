# Setup do Projeto E-SIC Rio Claro em Mac

## Pré-requisitos

- **Mac OS** (10.14 ou superior)
- **Homebrew** (gerenciador de pacotes para Mac)
- **PHP 7.4+** (idealmente 8.0+)
- **MySQL 5.7+** ou **MariaDB 10.4+**
- **Composer** (gerenciador de dependências PHP)
- **VS Code** com extensões recomendadas
- **Git**

## Instalação Rápida

### 1. Instalar Dependências com Homebrew

```bash
# Instalar Homebrew (se não estiver instalado)
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Instalar PHP
brew install php@8.1

# Instalar MySQL
brew install mysql

# Instalar Composer
brew install composer

# Iniciar MySQL
brew services start mysql
```

### 2. Configurar MySQL

```bash
# Acessar MySQL
mysql -u root

# No prompt do MySQL, criar o banco de dados
CREATE DATABASE esic_rio_claro;
USE esic_rio_claro;

# Sair do MySQL
exit
```

### 3. Clonar/Preparar o Repositório

```bash
# Navegar para o diretório desejado
cd ~/projects  # ou qualquer outro diretório

# Clonar o repositório
git clone https://github.com/DalmoVieira/esic.git
cd esic

# Ou, se já tiver o projeto em zip
unzip esic.zip
cd esic
```

### 4. Configurar o Banco de Dados

```bash
# Importar o schema do banco (se existir um arquivo SQL)
mysql -u root esic_rio_claro < app/config/database.sql

# Se não existir, criar a tabela manualmente (ver instruções abaixo)
```

### 5. Configurar Variáveis de Ambiente

```bash
# Copiar arquivo de exemplo (se existir)
cp .env.example .env

# Ou criar um novo arquivo .env
nano .env
```

**Conteúdo do `.env` (exemplo):**

```env
DB_HOST=localhost
DB_PORT=3306
DB_NAME=esic_rio_claro
DB_USER=root
DB_PASS=
APP_URL=http://localhost:8000
APP_ENV=development
```

### 6. Verificar Permissões de Pastas

```bash
# Garantir que a pasta de logs tem permissão de escrita
mkdir -p logs
chmod 755 logs

# Garantir que uploads tem permissão de escrita (se existir)
mkdir -p uploads
chmod 755 uploads
```

## Rodando o Servidor Local

### Opção 1: PHP Built-in Server (Recomendado para Desenvolvimento)

```bash
# Na raiz do projeto
php -S localhost:8000

# Acesso: http://localhost:8000
```

### Opção 2: MAMP (Mac, Apache, MySQL, PHP)

1. Baixar MAMP Pro em [https://www.mamp.info/](https://www.mamp.info/)
2. Instalar e abrir MAMP
3. Configurar o Document Root para apontar para a pasta do projeto
4. Clicar em "Start Servers"
5. Acesso: `http://localhost:8888`

### Opção 3: Valet (Recomendado - mais rápido)

```bash
# Instalar Valet (requer Composer)
composer global require laravel/valet

# Inicializar Valet
valet install

# Na pasta do projeto
valet link esic

# Acesso: http://esic.local
```

## Configurar VS Code

### Extensões Recomendadas

1. **PHP Intelephense** - `bmewburn.vscode-intelephense-client`
2. **PHP Debug** - `felixbecker.php-debug`
3. **MySQL** - `cweijan.vscode-mysql`
4. **Bootstrap 5 Class Autocomplete** - `eveningkid.bootstrap-4-snippets`
5. **ES7+ React/Redux/React-Native snippets** - `dsznajder.es7-react-js-snippets`
6. **Prettier - Code formatter** - `esbenp.prettier-vscode`
7. **GitHub Copilot** - `GitHub.copilot` (opcional, mas recomendado)

### Instalar Extensões

```bash
# No terminal VS Code, usar Ctrl+Shift+P e buscar "Extensions: Install from VSIX"
# Ou usar o comando:
code --install-extension bmewburn.vscode-intelephense-client
code --install-extension felixbecker.php-debug
```

### Configuração de Workspace (`.vscode/settings.json`)

```json
{
    "php.validate.executablePath": "/usr/local/bin/php",
    "php.validate.enable": true,
    "php.validate.run": "onSave",
    "[php]": {
        "editor.defaultFormatter": "esbenp.prettier-vscode",
        "editor.formatOnSave": true
    },
    "[javascript]": {
        "editor.defaultFormatter": "esbenp.prettier-vscode",
        "editor.formatOnSave": true
    },
    "mysql.host": "localhost",
    "mysql.port": 3306,
    "mysql.user": "root",
    "mysql.password": "",
    "mysql.database": "esic_rio_claro"
}
```

## Estrutura do Projeto

```
esic/
├── app/
│   ├── config/          # Configuração de banco de dados
│   ├── middleware/      # Middlewares (autenticação, etc.)
│   ├── helpers/         # Funções auxiliares (Flash Messages, etc.)
│   └── controllers/     # Controllers (se houver)
├── assets/
│   ├── css/            # Estilos CSS
│   ├── js/             # Scripts JavaScript
│   └── images/         # Imagens
├── includes/           # Includes reutilizáveis (navbar, etc.)
├── docs/               # Documentação do projeto
├── logs/               # Arquivos de log
├── uploads/            # Uploads de usuários (se houver)
├── dashboard.php       # Página principal
├── login.php           # Página de login
├── perfil.php          # Página de perfil
├── novo-pedido-v2.php  # Criar novo pedido
├── acompanhar-v2.php   # Acompanhar pedidos
├── .gitignore
├── .env                # Variáveis de ambiente (não commitar)
├── README.md
└── SETUP_MAC.md        # Este arquivo
```

## Troubleshooting

### PHP não encontrado
```bash
# Verificar instalação
which php

# Se não achar, instalar novamente
brew install php@8.1

# Adicionar ao PATH (adicionar ao ~/.zshrc ou ~/.bash_profile)
export PATH="/usr/local/opt/php@8.1/bin:$PATH"
```

### MySQL não conecta
```bash
# Verificar se MySQL está rodando
brew services list

# Iniciar MySQL
brew services start mysql

# Conectar e verificar
mysql -u root
```

### Permissão negada em logs ou uploads
```bash
# Dar permissão de escrita
chmod -R 755 logs uploads
```

### VS Code não encontra PHP
1. Abrir VS Code
2. Cmd+Shift+P → "PHP: Select Interpreter"
3. Procurar por `/usr/local/bin/php` ou similar

## Desenvolvimento

### Padrões de Código

- **PHP**: PSR-12 (style guide)
- **JavaScript**: ES6+
- **CSS**: BEM (Block Element Modifier)

### Commits

```bash
# Fazer commit com mensagem clara
git commit -m "feat: Descrição da funcionalidade"

# Tipos de commit:
# feat:   Nova funcionalidade
# fix:    Correção de bug
# docs:   Documentação
# style:  Formatação, sem mudança de lógica
# refactor: Refatoração de código
# test:   Adição de testes
# chore:  Tarefas de manutenção
```

### Fazer Push

```bash
git push origin main
```

## Documentação Adicional

- Ver `README.md` para visão geral do projeto
- Ver `docs/FLASH_MESSAGES.md` para sistema de mensagens
- Ver `app/config/Database.php` para configuração de DB

## Suporte

Se encontrar problemas, verifique:
1. Se todas as dependências estão instaladas
2. Se o MySQL está rodando
3. Se as permissões de pasta estão corretas
4. Se o arquivo `.env` está configurado corretamente

Bom desenvolvimento! 🚀
