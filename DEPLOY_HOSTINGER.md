# 🚀 Deploy E-SIC na Hostinger (Hospedagem Compartilhada)

## ⚠️ Nota Importante

Hospedagem compartilhada **NÃO suporta Docker**. Use este guia para deploy tradicional.

## 📋 Pré-requisitos

- Conta Hostinger ativa (Business ou Premium)
- Domínio configurado
- Acesso ao painel hPanel
- Cliente FTP (FileZilla) ou usar File Manager do hPanel

## 🔧 Passo 1: Preparar Projeto Localmente

### 1.1 Remover arquivos Docker

Estes arquivos não são necessários na hospedagem compartilhada:

- `Dockerfile`
- `docker-compose.prod.yml`
- `.dockerignore`
- `deploy-docker.sh`
- `nginx/` (pasta completa)

### 1.2 Criar .htaccess

Crie o arquivo `.htaccess` na raiz:

```apache
# .htaccess para produção Hostinger

# Ativar Rewrite Engine
RewriteEngine On

# Redirecionar para HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Bloquear acesso a arquivos sensíveis
<FilesMatch "^\.env">
    Order allow,deny
    Deny from all
</FilesMatch>

<FilesMatch "\.(sql|md|sh|json|yml|yaml)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# Bloquear diretórios sensíveis
RedirectMatch 403 ^/database/
RedirectMatch 403 ^/config/
RedirectMatch 403 ^/\.git

# Configurações PHP
php_value upload_max_filesize 20M
php_value post_max_size 20M
php_value max_execution_time 300
php_value max_input_time 300
php_value memory_limit 256M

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

# Proteção contra hotlinking
RewriteCond %{HTTP_REFERER} !^$
RewriteCond %{HTTP_REFERER} !^https?://(www\.)?seudominio\.com [NC]
RewriteRule \.(jpg|jpeg|png|gif|svg)$ - [F,NC]

# Índice padrão
DirectoryIndex index.php login.php
```

### 1.3 Configurar config/database.php

Edite o arquivo para pegar credenciais do ambiente Hostinger:

```php
<?php
// config/database.php - Configuração Hostinger

// Credenciais Hostinger (você receberá no painel)
define('DB_HOST', 'localhost'); // ou IP específico do Hostinger
define('DB_NAME', 'u123456789_esic'); // formato Hostinger
define('DB_USER', 'u123456789_esic');
define('DB_PASS', 'SuaSenhaSegura123!');
define('DB_CHARSET', 'utf8mb4');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch(PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}
```

## 🔧 Passo 2: Configurar Banco de Dados na Hostinger

### 2.1 Criar Banco via hPanel

1. Acesse **hPanel** → **Banco de Dados** → **MySQL**
2. Clique em **Criar novo banco de dados**
3. Nome: `esic` (será algo como `u123456789_esic`)
4. Criar usuário: `esic_user` (será `u123456789_esic`)
5. Senha forte
6. Anotar as credenciais

### 2.2 Importar Estrutura

1. Acesse **phpMyAdmin** no hPanel
2. Selecione seu banco
3. Aba **Importar**
4. Selecione arquivo `database/esic.sql`
5. Executar

**OU via Terminal SSH (se disponível):**

```bash
mysql -u u123456789_esic -p u123456789_esic < database/esic.sql
```

## 📤 Passo 3: Upload dos Arquivos

### Opção A: Via File Manager (Mais Fácil)

1. Acesse **hPanel** → **Arquivos** → **Gerenciador de Arquivos**
2. Navegue até `public_html/`
3. Clique em **Upload**
4. Selecione **TODOS os arquivos** do projeto
5. Aguarde upload completar

### Opção B: Via FTP (FileZilla)

1. **Configurar FileZilla:**

   - Host: `ftp.seudominio.com`
   - Usuário: seu usuário FTP
   - Senha: sua senha FTP
   - Porta: 21

2. **Upload:**
   - Conectar ao servidor
   - Navegar até `public_html/`
   - Arrastar arquivos do projeto
   - Aguardar transferência

### Opção C: Via Git (Se disponível SSH)

```bash
# Conectar via SSH
ssh u123456789@servidor.hostinger.com

# Navegar para public_html
cd public_html

# Clonar repositório
git clone https://github.com/DalmoVieira/esic.git .

# Configurar permissões
chmod -R 755 .
chmod -R 777 uploads/
chmod -R 777 logs/
```

## 🔐 Passo 4: Configurar Permissões

### Via File Manager:

1. Selecione pasta `uploads/`
2. Clique direito → **Permissões**
3. Configure: **777** (Ler, Escrever, Executar para todos)
4. Aplicar recursivamente

5. Repetir para pasta `logs/`

### Via SSH:

```bash
chmod -R 755 /home/u123456789/public_html
chmod -R 777 /home/u123456789/public_html/uploads
chmod -R 777 /home/u123456789/public_html/logs
```

## 🌐 Passo 5: Configurar Domínio e SSL

### 5.1 Apontar Domínio

1. **hPanel** → **Domínios**
2. Adicionar domínio: `esic.rioclaro.rj.gov.br`
3. Apontar para `public_html/`

### 5.2 Ativar SSL (HTTPS)

1. **hPanel** → **SSL**
2. Selecione seu domínio
3. Clique em **Instalar SSL**
4. Escolher **Let's Encrypt** (grátis)
5. Aguardar ativação (~15 minutos)

### 5.3 Forçar HTTPS

O `.htaccess` já tem regra de redirecionamento.

## ✅ Passo 6: Testar Sistema

### 6.1 Acessar

```
https://esic.rioclaro.rj.gov.br
```

### 6.2 Verificar Conexão DB

Crie arquivo temporário `test-db.php` na raiz:

```php
<?php
require_once 'config/database.php';
echo "✅ Conexão com banco OK!";
// APAGUE ESTE ARQUIVO DEPOIS!
?>
```

Acesse: `https://seudominio.com/test-db.php`

Se mostrar "✅ Conexão OK", está funcionando!

**⚠️ APAGUE o arquivo test-db.php depois!**

### 6.3 Testar Login

Tente fazer login com usuário interno.

## 🔧 Passo 7: Configurações Adicionais

### 7.1 Email (SMTP)

A Hostinger tem limite de envio de emails nativos PHP. Configure SMTP:

```php
// Em app/classes/Email.php
$mail->isSMTP();
$mail->Host = 'smtp.hostinger.com';
$mail->Port = 587;
$mail->SMTPAuth = true;
$mail->Username = 'seu-email@seudominio.com';
$mail->Password = 'sua-senha';
```

### 7.2 Cron Jobs (Backups automáticos)

1. **hPanel** → **Avançado** → **Cron Jobs**
2. Adicionar novo:
   - Comando: `/usr/bin/php /home/u123456789/public_html/database/backup.php`
   - Frequência: Diariamente às 2:00 AM

### 7.3 Logs de Erro

Verificar logs:

1. **hPanel** → **Arquivos** → **logs/**
2. Baixar `error.log` se houver erros

## 📊 Monitoramento

### Verificar Saúde do Sistema

1. **hPanel** → **Estatísticas**

   - Uso de CPU
   - Uso de memória
   - Tráfego

2. **Logs de Acesso**
   - Verificar acessos suspeitos
   - Monitorar erros 404/500

## 🆘 Troubleshooting

### Erro: "Erro de conexão ao banco"

- Verificar credenciais em `config/database.php`
- Confirmar nome do banco no hPanel
- Testar conexão via phpMyAdmin

### Erro: "Permission denied" ao fazer upload

- Verificar permissões da pasta `uploads/` (deve ser 777)
- Verificar propriedade dos arquivos

### Página em branco

- Verificar logs de erro PHP
- Ativar display_errors temporariamente:
  ```php
  ini_set('display_errors', 1);
  error_reporting(E_ALL);
  ```

### SSL não ativa

- Aguardar até 24h para propagação DNS
- Verificar se domínio aponta corretamente
- Limpar cache do navegador

## 📱 Acesso Final

- **Sistema**: https://esic.rioclaro.rj.gov.br
- **phpMyAdmin**: Através do hPanel
- **File Manager**: Através do hPanel

## 🔒 Segurança Pós-Deploy

1. **Remover arquivos desnecessários:**

   - `test-db.php`
   - `README.md`
   - `.git/` (se fez upload manual)

2. **Proteger .env:**
   Já protegido pelo `.htaccess`

3. **Backups regulares:**

   - Configurar backup automático no hPanel
   - Download manual mensal

4. **Atualizar senhas:**
   - Trocar senhas padrão
   - Usar senhas fortes

## ✅ Checklist Final

- [ ] Banco de dados criado e importado
- [ ] Arquivos enviados via FTP/File Manager
- [ ] Permissões configuradas (uploads/ e logs/)
- [ ] Domínio apontado corretamente
- [ ] SSL/HTTPS ativado
- [ ] Teste de login funcionando
- [ ] Emails funcionando (recuperação de senha)
- [ ] Backup automático configurado
- [ ] `.htaccess` ativo
- [ ] Arquivos de teste removidos

---

## 🎯 Resumo Rápido

```bash
# 1. Criar banco no hPanel
# 2. Upload arquivos para public_html/
# 3. Configurar config/database.php
# 4. Importar SQL via phpMyAdmin
# 5. Ativar SSL
# 6. Testar: https://seudominio.com
```

🎉 **Sistema no ar!**

```

```
