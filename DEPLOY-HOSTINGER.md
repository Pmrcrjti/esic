# 🚀 DEPLOY E-SIC NA HOSTINGER - GUIA COMPLETO PASSO A PASSO

## 📋 **PRÉ-REQUISITOS**

Antes de começar, certifique-se de ter:

- ✅ Conta Hostinger ativa (Premium ou Business)
- ✅ Domínio configurado ou subdomínio
- ✅ Acesso ao hPanel da Hostinger
- ✅ Código E-SIC no GitHub: https://github.com/DalmoVieira/esic
- ✅ FileZilla ou WinSCP instalado (para upload de arquivos)

---

## 🎯 **VISÃO GERAL DO PROCESSO**

```
1. Configurar Banco de Dados MySQL na Hostinger
2. Preparar arquivos do E-SIC
3. Fazer upload via FTP/SFTP
4. Configurar variáveis de ambiente
5. Importar schema do banco de dados
6. Configurar permissões de arquivos
7. Testar o sistema
```

**Tempo estimado:** 30-45 minutos

---

## 📂 **PASSO 1: ACESSAR O hPANEL**

1. Acesse: https://hpanel.hostinger.com
2. Faça login com suas credenciais
3. Selecione o site/domínio onde vai instalar o E-SIC

---

## 🗄️ **PASSO 2: CRIAR BANCO DE DADOS MYSQL**

### 2.1 Acessar Gerenciador de Banco de Dados

1. No hPanel, vá em: **Avançado** → **Bases de Dados MySQL**
2. Clique em **Criar nova base de dados**

### 2.2 Criar Banco de Dados

```
Nome da base de dados: u123456789_esic
Nome de usuário: u123456789_esic_user
Senha: [Gere uma senha forte]
```

**⚠️ IMPORTANTE:** Anote essas informações! Você vai precisar delas.

### 2.3 Criar Usuário (se necessário)

Se o usuário não foi criado automaticamente:

1. Vá em **Gerenciar** ao lado do banco criado
2. Clique em **Adicionar novo utilizador**
3. Crie o usuário com permissões **ALL PRIVILEGES**

### 2.4 Anotar Informações do Banco

```plaintext
Host: localhost (ou IP fornecido pela Hostinger)
Porta: 3306
Nome do Banco: u123456789_esic
Usuário: u123456789_esic_user
Senha: [sua senha]
```

---

## 📥 **PASSO 3: OBTER CREDENCIAIS FTP/SFTP**

### 3.1 Acessar Informações FTP

1. No hPanel, vá em: **Arquivos** → **Gerenciador de Arquivos**
2. Ou vá em: **Avançado** → **Contas FTP**

### 3.2 Obter Credenciais

As credenciais padrão são:

```
Tipo: FTP ou SFTP
Host: ftp.seudominio.com.br (ou IP fornecido)
Porta FTP: 21
Porta SFTP: 22 (ou 65002 para SSH)
Usuário: u123456789 (ou nome de usuário fornecido)
Senha: [sua senha do hPanel]
Diretório: /public_html (ou /domains/seudominio.com.br/public_html)
```

---

## 📦 **PASSO 4: PREPARAR ARQUIVOS DO E-SIC**

### 4.1 Baixar do GitHub

**Opção A: Clonar repositório (se tem Git instalado)**

```powershell
cd C:\temp
git clone https://github.com/DalmoVieira/esic.git esic-hostinger
cd esic-hostinger
```

**Opção B: Baixar ZIP**

1. Acesse: https://github.com/DalmoVieira/esic
2. Clique em **Code** → **Download ZIP**
3. Extraia o ZIP em `C:\temp\esic-hostinger`

### 4.2 Criar Arquivo .env

Na pasta `C:\temp\esic-hostinger`, crie o arquivo `.env`:

```env
# Ambiente
APP_ENV=production
APP_DEBUG=false
APP_URL=https://seudominio.com.br

# Informações da Organização
ORG_NAME=Prefeitura Municipal de Rio Claro - RJ
ORG_LOGO=/assets/images/logo-pmrcrj.png
ORG_EMAIL=ouvidoria@rioclaro.rj.gov.br

# Banco de Dados - ALTERE COM SUAS CREDENCIAIS
DB_HOST=localhost
DB_PORT=3306
DB_NAME=u123456789_esic
DB_USER=u123456789_esic_user
DB_PASS=SUA_SENHA_AQUI
DB_CHARSET=utf8mb4

# Email - Configure depois
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=587
MAIL_USER=noreply@seudominio.com.br
MAIL_PASS=senha_do_email
MAIL_FROM=noreply@seudominio.com.br
MAIL_FROM_NAME=E-SIC Rio Claro

# Sessão
SESSION_LIFETIME=7200
SESSION_COOKIE_NAME=esic_session

# Upload
UPLOAD_MAX_SIZE=10485760
UPLOAD_ALLOWED_TYPES=pdf,doc,docx,jpg,jpeg,png,zip

# Timezone
TIMEZONE=America/Sao_Paulo
```

**⚠️ IMPORTANTE:** Substitua os valores do banco de dados com os que você anotou no Passo 2!

### 4.3 Atualizar config/constants.php

Abra `config/constants.php` e adicione no início (após `<?php`):

```php
<?php
// Carregar variáveis do .env
if (file_exists(__DIR__ . '/../.env')) {
    $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            $_ENV[trim($name)] = trim($value);
        }
    }
}

// Configurações do Banco de Dados
define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
define('DB_NAME', $_ENV['DB_NAME'] ?? 'esic_db');
define('DB_USER', $_ENV['DB_USER'] ?? 'esic_user');
define('DB_PASS', $_ENV['DB_PASS'] ?? '');
define('DB_CHARSET', $_ENV['DB_CHARSET'] ?? 'utf8mb4');

// URL Base
define('BASE_URL', $_ENV['APP_URL'] ?? 'http://localhost');

// ... resto do arquivo
```

---

## 📤 **PASSO 5: FAZER UPLOAD VIA FTP/SFTP**

### 5.1 Instalar FileZilla (se ainda não tiver)

1. Baixe: https://filezilla-project.org/download.php?type=client
2. Instale o FileZilla Client

### 5.2 Conectar ao Servidor

1. Abra o FileZilla
2. **Arquivo** → **Gestor de Sites** → **Novo Site**

Configure:

```
Protocolo: FTP ou SFTP
Host: ftp.seudominio.com.br
Porta: 21 (FTP) ou 22 (SFTP)
Tipo de autenticação: Normal
Utilizador: u123456789
Senha: [sua senha]
```

3. Clique em **Ligar**

### 5.3 Navegar para o Diretório Correto

No painel direito (servidor), navegue para:
```
/public_html
```

Ou para subdomínio:
```
/domains/seudominio.com.br/public_html
```

### 5.4 Limpar Diretório (se necessário)

Se houver arquivos padrão da Hostinger (index.html, etc), **delete-os**.

### 5.5 Fazer Upload dos Arquivos

1. No painel esquerdo (local), navegue para: `C:\temp\esic-hostinger`
2. **Selecione TODOS os arquivos e pastas** (Ctrl+A)
3. Arraste para o painel direito (servidor)
4. Aguarde o upload completar (pode levar alguns minutos)

**📊 Progresso:** O FileZilla mostra o progresso na parte inferior.

**⚠️ IMPORTANTE:** Certifique-se de que o arquivo `.htaccess` foi enviado!

---

## 🗄️ **PASSO 6: IMPORTAR SCHEMA DO BANCO DE DADOS**

### 6.1 Acessar phpMyAdmin

1. No hPanel, vá em: **Avançado** → **phpMyAdmin**
2. Ou acesse: https://phpmyadmin.hostinger.com
3. Faça login com as credenciais do banco

### 6.2 Selecionar Banco de Dados

No menu lateral esquerdo, clique no banco: `u123456789_esic`

### 6.3 Importar SQL

1. Clique na aba **Importar** (Import)
2. Clique em **Escolher arquivo** (Choose File)
3. Selecione: `C:\temp\esic-hostinger\database\schema_novo.sql`
4. Clique em **Executar** (Go)

**✅ Sucesso:** Você verá uma mensagem verde confirmando.

### 6.4 Verificar Tabelas

Na aba **Estrutura** (Structure), você deve ver as tabelas:
- usuarios
- pedidos
- recursos
- logs
- etc.

---

## 🔧 **PASSO 7: CONFIGURAR PERMISSÕES DE ARQUIVOS**

### 7.1 Via Gerenciador de Arquivos (hPanel)

1. No hPanel: **Arquivos** → **Gerenciador de Arquivos**
2. Navegue para: `/public_html`

### 7.2 Ajustar Permissões

**Diretórios que precisam de escrita (777):**
- `uploads/`
- `logs/`
- `cache/`

Para cada um:
1. Clique com botão direito na pasta
2. Selecione **Permissões** ou **Chmod**
3. Configure para **777** ou marque todas as opções
4. Marque **Recursivo** (aplicar a subpastas)
5. Clique em **OK**

**Arquivos PHP (644):**
- Todos os arquivos `.php` devem estar em **644**

**Diretório raiz (755):**
- `/public_html` deve estar em **755**

### 7.3 Via FileZilla (alternativa)

1. No FileZilla, clique com botão direito na pasta `uploads`
2. Selecione **Permissões de arquivos...**
3. Digite: **777**
4. Marque **Recursivo**
5. Clique em **OK**

Repita para `logs` e `cache`.

---

## ⚙️ **PASSO 8: CONFIGURAR .htaccess**

### 8.1 Verificar .htaccess

O arquivo `.htaccess` deve estar em `/public_html/.htaccess`

Se não estiver visível:
1. No FileZilla: **Servidor** → **Forçar mostrar ficheiros escondidos**
2. No hPanel: Ative **Mostrar arquivos ocultos**

### 8.2 Conteúdo do .htaccess

O arquivo já deve ter o conteúdo correto, mas verifique:

```apache
# Habilitar RewriteEngine
RewriteEngine On

# Base do site (ajuste se estiver em subdiretório)
RewriteBase /

# Redirecionar HTTP para HTTPS (descomente depois de configurar SSL)
# RewriteCond %{HTTPS} off
# RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Página inicial padrão
DirectoryIndex index.php login.php

# Desabilitar listagem de diretórios
Options -Indexes

# Proteger arquivos sensíveis
<FilesMatch "\.(sql|md|env|log|ini|sh|zip|tar|gz)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# Proteger diretórios
RedirectMatch 404 /\.git
RedirectMatch 404 /config/
RedirectMatch 404 /database/
RedirectMatch 404 /logs/

# Configurações PHP
php_value upload_max_filesize 10M
php_value post_max_size 10M
php_value max_execution_time 300
php_value max_input_time 300

# Cache de arquivos estáticos
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
</IfModule>

# Compressão GZIP
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript
</IfModule>

# Segurança
Header set X-Content-Type-Options "nosniff"
Header set X-Frame-Options "SAMEORIGIN"
Header set X-XSS-Protection "1; mode=block"
```

---

## 🔐 **PASSO 9: CONFIGURAR SSL/HTTPS**

### 9.1 Ativar SSL Gratuito

1. No hPanel: **Segurança** → **SSL**
2. Selecione seu domínio
3. Clique em **Instalar SSL**
4. Escolha: **Let's Encrypt (Gratuito)**
5. Aguarde a instalação (pode levar alguns minutos)

### 9.2 Forçar HTTPS

Após o SSL estar ativo, edite o `.htaccess` e **descomente** estas linhas:

```apache
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

---

## ✅ **PASSO 10: TESTAR O SISTEMA**

### 10.1 Acessar o Site

No navegador, acesse:
```
https://seudominio.com.br
```

Ou:
```
https://seudominio.com.br/login.php
```

### 10.2 Checklist de Testes

```
☐ Página de login carrega corretamente
☐ CSS e imagens aparecem
☐ Logo da prefeitura está visível
☐ Formulário de login funciona
☐ Banco de dados conecta (sem erros)
☐ SSL/HTTPS funcionando
☐ Formulário de novo pedido carrega
☐ Upload de arquivos funciona
```

### 10.3 Login Inicial

**Credenciais padrão** (conforme schema):
```
Usuário: admin
Senha: admin123
```

**⚠️ IMPORTANTE:** Mude a senha imediatamente após o primeiro login!

---

## 🐛 **SOLUÇÃO DE PROBLEMAS**

### Erro: "Erro ao conectar com o banco de dados"

**Solução:**
1. Verifique as credenciais no arquivo `.env`
2. Certifique-se de que o banco foi criado
3. Verifique se o usuário tem permissões corretas
4. Tente trocar `localhost` por `127.0.0.1`

### Erro: "500 Internal Server Error"

**Solução:**
1. Verifique o arquivo `.htaccess`
2. Verifique permissões (uploads, logs devem estar em 777)
3. Ative exibição de erros temporariamente:
   - Edite `config/constants.php`
   - Adicione: `error_reporting(E_ALL); ini_set('display_errors', 1);`

### Erro: "404 Not Found" em páginas internas

**Solução:**
1. Verifique se o `.htaccess` foi enviado
2. Verifique se o `mod_rewrite` está ativo (geralmente está na Hostinger)
3. Corrija o `RewriteBase` no `.htaccess`

### CSS/JavaScript não carregam

**Solução:**
1. Verifique se a pasta `assets/` foi enviada completamente
2. Verifique permissões da pasta `assets/` (deve ser 755)
3. Limpe o cache do navegador (Ctrl+Shift+Del)

### Upload de arquivos não funciona

**Solução:**
1. Verifique permissões da pasta `uploads/` (deve ser 777)
2. Verifique configurações no `.htaccess`:
   ```apache
   php_value upload_max_filesize 10M
   php_value post_max_size 10M
   ```

### Erro de charset/caracteres estranhos

**Solução:**
1. Certifique-se de que o banco foi criado com `utf8mb4_unicode_ci`
2. No phpMyAdmin, vá em **Operações** → **Collation** → Selecione `utf8mb4_unicode_ci`

---

## 📧 **PASSO 11: CONFIGURAR EMAIL (OPCIONAL)**

### 11.1 Criar Conta de Email

1. No hPanel: **Emails** → **Contas de Email**
2. Crie: `noreply@seudominio.com.br`
3. Anote a senha

### 11.2 Configurar SMTP no .env

```env
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=587
MAIL_USER=noreply@seudominio.com.br
MAIL_PASS=senha_do_email
MAIL_FROM=noreply@seudominio.com.br
MAIL_FROM_NAME=E-SIC Rio Claro
```

### 11.3 Testar Envio de Email

Teste enviando um pedido e verificando se o email de confirmação chega.

---

## 🔒 **PASSO 12: SEGURANÇA PÓS-INSTALAÇÃO**

### 12.1 Mudar Senha do Admin

1. Faça login como admin
2. Vá em **Configurações** → **Minha Conta**
3. Altere a senha padrão

### 12.2 Criar Usuários Operacionais

1. Vá em **Administração** → **Usuários**
2. Crie usuários para operadores
3. Defina permissões adequadas

### 12.3 Backups Automáticos

1. No hPanel: **Arquivos** → **Backups**
2. Configure backup automático semanal

### 12.4 Proteger Arquivo .env

Adicione ao `.htaccess`:

```apache
<Files ".env">
    Order allow,deny
    Deny from all
</Files>
```

---

## 📊 **CHECKLIST FINAL**

```
☐ Banco de dados criado e schema importado
☐ Arquivos enviados via FTP/SFTP
☐ Arquivo .env configurado com credenciais corretas
☐ Permissões ajustadas (uploads/logs/cache em 777)
☐ SSL/HTTPS configurado e funcionando
☐ Site acessível e funcionando
☐ Login funciona
☐ Formulários funcionam
☐ Upload de arquivos funciona
☐ Emails configurados (opcional)
☐ Senha do admin alterada
☐ Backups configurados
☐ Arquivo .env protegido
```

---

## 🎉 **DEPLOY CONCLUÍDO!**

Seu sistema E-SIC está agora rodando na Hostinger!

**URLs importantes:**
- Site: https://seudominio.com.br
- Login: https://seudominio.com.br/login.php
- Admin: https://seudominio.com.br/admin.php

**Próximos passos:**
1. Personalize textos e informações da organização
2. Configure usuários e permissões
3. Teste todos os fluxos do sistema
4. Divulgue o link para os cidadãos

---

## 📞 **SUPORTE**

### Documentação
- README.md
- PACOTE-MACOS.md
- VSCODE-REMOTE.md

### Suporte Hostinger
- https://www.hostinger.com.br/ajuda
- Chat ao vivo: hPanel → botão Ajuda

### GitHub
- https://github.com/DalmoVieira/esic
- Issues: https://github.com/DalmoVieira/esic/issues

---

✅ **Sistema E-SIC v3.0.0 implantado com sucesso na Hostinger!** 🚀
