# E-SIC Rio Claro - Sistema Eletrônico de Informações ao Cidadão

> Sistema web para gerenciar solicitações de informações ao cidadão na Prefeitura de Rio Claro - RJ

## 📋 Descrição

O E-SIC Rio Claro é um sistema eletrônico que permite aos cidadãos fazer solicitações de informações ao governo municipal, acompanhar o status de seus pedidos e acessar dados de transparência pública.

### Funcionalidades Principais

- ✅ Autenticação de usuários (cidadão, funcionário, administrador)
- ✅ Submissão de pedidos de informação
- ✅ Acompanhamento de status em tempo real
- ✅ Portal de transparência com dados públicos
- ✅ Painel administrativo com estatísticas
- ✅ Sistema de mensagens em sessão (Flash Messages)
- ✅ Dashboard dinâmico com gráficos

## 🛠️ Tecnologias

- **Backend**: PHP 7.4+
- **Banco de Dados**: MySQL 5.7+ / MariaDB 10.4+
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **JavaScript**: ES6+, jQuery (opcional)
- **Controle de Versão**: Git

## 📦 Instalação

### Windows (XAMPP)

1. Copiar pasta do projeto para `C:\xampp\htdocs\esic`
2. Importar banco de dados via phpMyAdmin
3. Acessar `http://localhost/esic`

### Mac (Recomendado)

```bash
# 1. Executar script de setup
bash setup-mac.sh

# 2. Ou, seguir o guia manual em SETUP_MAC.md
```

### Linux

Consultar `SETUP_MAC.md` e adaptar para sua distribuição.

## 🚀 Iniciando o Desenvolvimento

### Opção 1: PHP Built-in Server (Rápido)

```bash
php -S localhost:8000
# Acesso: http://localhost:8000
```

### Opção 2: Valet (Recomendado para Mac)

```bash
valet link esic
# Acesso: http://esic.local
```

### Opção 3: MAMP/LAMP/LEMP

Configure o servidor web de sua preferência e aponte para a pasta do projeto.

## 📁 Estrutura do Projeto

```
esic/
├── app/
│   ├── config/              # Configuração de banco de dados
│   │   └── Database.php
│   ├── middleware/          # Middlewares (autenticação, etc.)
│   │   └── AuthMiddleware.php
│   └── helpers/             # Funções auxiliares
│       ├── FlashMessage.php
│       └── render-flash-messages.php
├── assets/
│   ├── css/
│   │   └── style.css       # Estilos principais
│   ├── js/
│   │   ├── main.js         # JavaScript global
│   │   └── flash-messages.js
│   └── images/
├── includes/
│   └── navbar.php          # Barra de navegação
├── docs/
│   ├── FLASH_MESSAGES.md   # Documentação do sistema de mensagens
│   └── ...
├── logs/                   # Arquivos de log
├── uploads/                # Uploads de usuários
├── dashboard.php           # Página principal
├── login.php               # Página de login
├── perfil.php              # Página de perfil
├── novo-pedido-v2.php      # Criar novo pedido
├── acompanhar-v2.php       # Acompanhar pedidos
├── logout.php              # Logout
├── .env                    # Variáveis de ambiente (não commitar)
├── .env.example            # Exemplo de .env
├── .gitignore
├── setup-mac.sh            # Script de setup para Mac
├── SETUP_MAC.md            # Guia de setup para Mac
└── README.md               # Este arquivo
```

## 🔧 Configuração

### 1. Variáveis de Ambiente (`.env`)

```bash
cp .env.example .env
# Editar .env com suas credenciais
```

### 2. Banco de Dados

```bash
# Criar banco de dados
mysql -u root -e "CREATE DATABASE esic_rio_claro;"

# Importar schema
mysql -u root esic_rio_claro < app/config/database.sql
```

### 3. Permissões de Pasta

```bash
chmod 755 logs uploads
```

## 📝 Desenvolvimento

### Padrões de Código

- **PHP**: PSR-12 Style Guide
- **JavaScript**: ES6+
- **CSS**: BEM (Block Element Modifier)

### Commits

Siga a convenção de commits:

```
feat:     Nova funcionalidade
fix:      Correção de bug
docs:     Documentação
style:    Formatação, sem mudança de lógica
refactor: Refatoração de código
test:     Adição de testes
chore:    Tarefas de manutenção
```

Exemplo:
```bash
git commit -m "feat: Adicionar novo campo ao formulário de pedidos"
```

### Branch Strategy

- `main`: Versão em produção
- `develop`: Versão de desenvolvimento
- `feature/*`: Novas funcionalidades

## 🧪 Debugging

### PHP Debug com Xdebug

1. Instalar extensão "PHP Debug" no VS Code
2. Configurar `launch.json` (ver `.vscode/`)
3. Colocar breakpoints (F9)
4. Iniciar debug (F5)

### Logs

Verificar erros em `logs/pedidos-admin.log` e `logs/general.log`

## 📚 Documentação

- [SETUP_MAC.md](./SETUP_MAC.md) - Guia completo de setup para Mac
- [docs/FLASH_MESSAGES.md](./docs/FLASH_MESSAGES.md) - Sistema de mensagens
- [PHPDoc](https://www.phpdoc.org/) - Documentação do código PHP

## 🐛 Troubleshooting

### Erro: "404 Not Found"
- Verificar se o arquivo existe
- Verificar permissões da pasta

### Erro: "Connection refused"
- Verificar se MySQL está rodando
- Verificar credenciais no `.env`

### Erro: "Headers already sent"
- Verificar se há output antes de `session_start()`
- Verificar BOM (Byte Order Mark) no arquivo

## 👥 Usuários de Teste

| Tipo | Email | Senha |
|------|-------|-------|
| Cidadão | cidadao@example.com | senha123 |
| Funcionário | funcionario@example.com | senha123 |
| Admin | admin@example.com | admin123 |

*Nota: Consulte o banco de dados para confirmar as credenciais reais*

## 📞 Suporte

Para problemas ou dúvidas:
1. Verificar documentação em `docs/`
2. Verificar logs em `logs/`
3. Abrir issue no GitHub
4. Contatar desenvolvedor

## 📄 Licença

Desenvolvido para a Prefeitura Municipal de Rio Claro - RJ

## 🚀 Próximas Melhorias

- [ ] Adicionar testes unitários
- [ ] Implementar API REST
- [ ] Adicionar upload de anexos
- [ ] Implementar notificações por email
- [ ] Criar mobile app
- [ ] Integrar com sistemas de protocolo

---

**Última atualização**: Outubro 2025

Para mais informações, consulte a documentação na pasta `docs/`
