# 📦 PACOTE E-SIC RIO CLARO PARA DESENVOLVIMENTO NO MAC

## ✅ O que foi criado para você

Seu projeto está **100% pronto** para ser levado para um Mac e desenvolvido em VS Code!

### 📄 Documentos Criados

1. **`SETUP_MAC.md`** - Guia completo de instalação no Mac
   - Instrções passo a passo
   - Opções de servidor (PHP built-in, Valet, MAMP)
   - Configuração do VS Code
   - Troubleshooting

2. **`setup-mac.sh`** - Script automatizado
   - Instala automaticamente PHP, MySQL, Composer
   - Cria pastas necessárias
   - Configura arquivo `.env`
   - Execute com: `bash setup-mac.sh`

3. **`INSTRUCOES_EMPACOTAR.md`** - Como exportar o projeto
   - Três opções de empacotamento (Git Archive, Tar, Zip)
   - Checklist de segurança
   - Como desempacotar no Mac

4. **`README_PACOTE.md`** - Documentação completa do projeto
   - Descrição de funcionalidades
   - Estrutura de pastas
   - Padrões de código
   - Usuários de teste

5. **`.env.example`** - Template de variáveis de ambiente
   - Banco de dados
   - Configurações da aplicação
   - Copie e configure no Mac

## 🚀 Como usar no Mac

### Passo 1: Obter o projeto

**Opção A - Via Git (Recomendado)**
```bash
git clone https://github.com/DalmoVieira/esic.git
cd esic
```

**Opção B - Via Arquivo ZIP**
```bash
unzip esic-project.zip
cd esic
```

### Passo 2: Executar setup automatizado

```bash
bash setup-mac.sh
```

O script vai:
- ✅ Instalar Homebrew (se necessário)
- ✅ Instalar PHP 8.1
- ✅ Instalar MySQL
- ✅ Instalar Composer
- ✅ Criar arquivo `.env`
- ✅ Criar pastas necessárias

### Passo 3: Configurar banco de dados

```bash
# Editar arquivo .env com as credenciais
nano .env

# Criar banco de dados
mysql -u root -e "CREATE DATABASE esic_rio_claro;"

# Importar schema
mysql -u root esic_rio_claro < app/config/database.sql
```

### Passo 4: Iniciar desenvolvimento

```bash
# Opção A - PHP built-in server (rápido)
php -S localhost:8000

# Opção B - Valet (recomendado para Mac)
valet link esic
# Acesso: http://esic.local

# Acesso em ambos os casos:
# http://localhost:8000 (ou http://esic.local)
```

### Passo 5: Abrir no VS Code

```bash
# Na pasta do projeto
code .

# Ou arrastar a pasta para o ícone do VS Code
```

## 📋 Extensões VS Code Recomendadas

Já estão listadas no `esic.code-workspace`. Instale:

1. **PHP Intelephense** - `bmewburn.vscode-intelephense-client`
2. **PHP Debug** - `felixbecker.php-debug`
3. **MySQL** - `cweijan.vscode-mysql`
4. **Bootstrap 5 Snippets** - `eveningkid.bootstrap-4-snippets`
5. **Prettier** - `esbenp.prettier-vscode`
6. **GitHub Copilot** (opcional) - `GitHub.copilot`

## 🔒 Arquivo `.env` - IMPORTANTE

**Nunca commitar o arquivo `.env` com senhas reais!**

Use `.env.example` como template. Ele já está configurado no `.gitignore`.

No Mac, crie seu próprio:
```bash
cp .env.example .env
nano .env  # Editar com suas credenciais
```

## 📁 Estrutura de Pastas (importante saber)

```
esic/
├── app/config/        → Configuração do banco de dados
├── assets/            → CSS, JavaScript, imagens
├── includes/          → HTML reutilizável (navbar, etc.)
├── docs/              → Documentação do projeto
├── logs/              → Arquivos de log (criado automaticamente)
├── uploads/           → Uploads de usuários (criado automaticamente)
└── *.php              → Páginas principais
```

## 🐛 Comandos Úteis para Desenvolvimento

```bash
# Ver logs de erros
tail -f logs/pedidos-admin.log

# Verificar status do MySQL
mysql -u root -e "SELECT 1;"

# Testar conexão com banco
php -r "require 'app/config/Database.php'; echo 'Conectado!'"

# Limpar cache do navegador (Cmd+Shift+Delete no Mac)
# Ou adicionar cache-busting aos arquivos JS/CSS
```

## 🆘 Problemas Comuns no Mac

### "php: command not found"
```bash
# Adicionar ao ~/.zshrc ou ~/.bash_profile
export PATH="/usr/local/opt/php@8.1/bin:$PATH"

# Depois recarregar
source ~/.zshrc
```

### "Can't connect to MySQL"
```bash
# Iniciar MySQL
brew services start mysql

# Ou resetar
brew services restart mysql
```

### Erro de permissão em logs/uploads
```bash
chmod 755 logs uploads
```

## 📝 Convenção de Commits

Sempre comitar com descrição clara:

```bash
git commit -m "feat: Nova funcionalidade"
git commit -m "fix: Corrigir bug específico"
git commit -m "docs: Atualizar documentação"
git commit -m "refactor: Melhorar código"
```

## 🔄 Sincronizar com Windows

```bash
# Trazer mudanças do Windows (que fez push)
git pull origin main

# Enviar suas mudanças do Mac
git push origin main
```

## 📚 Documentação Dentro do Projeto

- **`README.md`** - Visão geral (Windows)
- **`SETUP_MAC.md`** - Guia completo para Mac
- **`docs/FLASH_MESSAGES.md`** - Sistema de mensagens
- **`INSTRUCOES_EMPACOTAR.md`** - Como criar pacotes
- **`.vscode/settings.json`** - Configurações do VS Code

## ✨ Funcionalidades Implementadas

✅ Dashboard dinâmico com estatísticas
✅ Autenticação por sessão
✅ Sistema de Flash Messages (sem URL)
✅ Página de perfil do usuário
✅ Barra de navegação reutilizável
✅ Layout responsivo com Bootstrap 5
✅ Smooth scroll corrigido
✅ Cache-busting em CSS/JS
✅ Logging de erros

## 🎯 Próximas Tarefas

Se quiser continuar desenvolvendo:

1. Implementar upload de anexos nos pedidos
2. Adicionar notificações por email
3. Criar API REST para mobile
4. Adicionar testes unitários
5. Implementar gráficos no dashboard
6. Melhorar UX do formulário de pedidos

## 📞 Debug Remoto

Se precisar de ajuda, você pode:

1. Fazer push do código para GitHub
2. Compartilhar os arquivos de log
3. Enviar print do erro no VS Code
4. Fazer print do console do navegador (F12)

---

## 🚀 RESUMO FINAL

**Seu projeto está 100% pronto!**

Tudo que você precisa fazer no Mac:

```bash
# 1. Clonar ou desempacotar
git clone https://github.com/DalmoVieira/esic.git
cd esic

# 2. Executar setup
bash setup-mac.sh

# 3. Configurar .env e banco de dados
nano .env
mysql -u root esic_rio_claro < app/config/database.sql

# 4. Iniciar servidor
php -S localhost:8000

# 5. Abrir VS Code
code .
```

**Sucesso no desenvolvimento! 🎉**

---

*Última atualização: 24 de Outubro de 2025*
