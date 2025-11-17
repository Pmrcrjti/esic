# Deploy E-SIC em /var/www/html

## 📋 Objetivo

Instalar o E-SIC em `/var/www/html/esic` para evitar conflitos com o WordPress que está em `/home/rioclaro.rj.gov.br/public_html`.

## 🔧 Motivo da Mudança

- **Problema:** Tela em branco ao acessar E-SIC em subdiretório do WordPress
- **Causa:** Conflito entre `.htaccess` do WordPress e E-SIC
- **Solução:** Instalar E-SIC em diretório separado (`/var/www/html`)

---

## 🚀 Passo a Passo de Instalação

### 1. Criar Estrutura de Diretórios

```bash
# Criar diretório principal
sudo mkdir -p /var/www/html/esic

# Criar subdiretórios necessários
sudo mkdir -p /var/www/html/esic/{uploads,logs,cache,database}

# Definir permissões
sudo chown -R nobody:nobody /var/www/html/esic
sudo chmod 755 /var/www/html/esic
```

### 2. Upload dos Arquivos

**Opção A: Via SCP (de um PC com arquivos)**

```bash
scp -r C:\xampp\htdocs\esic\* root@SEU_IP:/tmp/esic/
```

**Opção B: Via SFTP (FileZilla)**

- Host: `sftp://SEU_IP`
- Usuário: `root`
- Porta: `22`
- Upload para: `/tmp/esic/`

### 3. Mover Arquivos para Diretório Final

```bash
# Mover arquivos do temp para destino final
sudo cp -r /tmp/esic/* /var/www/html/esic/

# Ajustar proprietário
sudo chown -R nobody:nobody /var/www/html/esic

# Ajustar permissões de diretórios
sudo find /var/www/html/esic -type d -exec chmod 755 {} \;

# Ajustar permissões de arquivos
sudo find /var/www/html/esic -type f -exec chmod 644 {} \;

# Permissões especiais para diretórios de escrita
sudo chmod 775 /var/www/html/esic/uploads
sudo chmod 775 /var/www/html/esic/logs
sudo chmod 775 /var/www/html/esic/cache
```

### 4. Configurar Banco de Dados

```bash
# Editar configuração
sudo nano /var/www/html/esic/app/config/Database.php
```

Configurar:

```php
private $host = "localhost";
private $db_name = "esic_db";
private $username = "esic_user";
private $password = "SUA_SENHA_FORTE";
```

### 5. Importar Schema do Banco

```bash
# Importar estrutura
mysql -u esic_user -p esic_db < /var/www/html/esic/database/esic_db.sql
```

### 6. Configurar Virtual Host no OpenLiteSpeed

#### Opção A: Subdomínio (Recomendado)

Acessar: **http://esic.rioclaro.rj.gov.br**

```bash
# Adicionar Virtual Host no OpenLiteSpeed Admin
# Acesse: https://SEU_IP:7080
```

Configuração no painel:

- **Virtual Host Name:** `esic`
- **Virtual Host Root:** `/var/www/html/esic/`
- **Config File:** `/usr/local/lsws/conf/vhosts/esic/vhconf.conf`
- **Document Root:** `/var/www/html/esic/`
- **Domain:** `esic.rioclaro.rj.gov.br`
- **Port:** `80` (HTTP) e `443` (HTTPS)

#### Opção B: Path Alternativo

Acessar: **http://rioclaro.rj.gov.br/sistema-esic**

No `.htaccess` do WordPress (`/home/rioclaro.rj.gov.br/public_html/.htaccess`):

```apache
# Antes das regras do WordPress, adicionar:
RewriteRule ^sistema-esic(/.*)?$ - [L]
```

No OpenLiteSpeed, adicionar Context:

- **URI:** `/sistema-esic`
- **Location:** `/var/www/html/esic/`
- **Accessible:** Yes

### 7. Criar .htaccess do E-SIC

```bash
sudo nano /var/www/html/esic/.htaccess
```

Conteúdo:

```apache
# E-SIC - Sistema Eletrônico de Informação ao Cidadão
# /var/www/html/esic/

<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /

    # Redirecionar www para não-www (se aplicável)
    # RewriteCond %{HTTP_HOST} ^www\.esic\.rioclaro\.rj\.gov\.br [NC]
    # RewriteRule ^(.*)$ https://esic.rioclaro.rj.gov.br/$1 [R=301,L]

    # Bloquear acesso a diretórios sensíveis
    RewriteRule ^app/ - [F,L]
    RewriteRule ^database/ - [F,L]
    RewriteRule ^logs/ - [F,L]
    RewriteRule ^\.env - [F,L]
    RewriteRule ^\.git - [F,L]

    # Permitir arquivos estáticos
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d

    # Redirecionar tudo para index.php
    RewriteRule ^(.*)$ index.php [QSA,L]
</IfModule>

# Desabilitar listagem de diretórios
Options -Indexes

# Proteger arquivos sensíveis
<FilesMatch "^\.">
    Order allow,deny
    Deny from all
</FilesMatch>

# Proteger arquivos de configuração
<FilesMatch "\.(env|sql|sh|md)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# Habilitar compressão
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript
</IfModule>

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

# PHP Settings
<IfModule mod_php.c>
    php_value upload_max_filesize 10M
    php_value post_max_size 10M
    php_value memory_limit 256M
    php_value max_execution_time 300
</IfModule>
```

### 8. Configurar DNS (se usar subdomínio)

No painel da Hostinger:

- Adicionar registro A: `esic` → `SEU_IP_DO_VPS`
- Aguardar propagação (5-30 minutos)

### 9. Configurar SSL (Let's Encrypt)

```bash
# Instalar Certbot (se não instalado)
sudo dnf install certbot python3-certbot-apache -y

# Obter certificado
sudo certbot --apache -d esic.rioclaro.rj.gov.br

# Renovação automática (já configurado pelo certbot)
sudo certbot renew --dry-run
```

### 10. Testar Instalação

```bash
# Verificar sintaxe PHP
/usr/local/lsws/lsphp82/bin/php -l /var/www/html/esic/index.php

# Verificar permissões
ls -la /var/www/html/esic/

# Verificar banco de dados
mysql -u esic_user -p esic_db -e "SHOW TABLES;"

# Reiniciar OpenLiteSpeed
sudo systemctl restart lsws
```

Acessar no navegador:

- Subdomínio: `https://esic.rioclaro.rj.gov.br`
- Path: `https://rioclaro.rj.gov.br/sistema-esic`

---

## 📁 Estrutura de Diretórios

```
/var/www/html/esic/
├── app/
│   ├── config/
│   │   └── Database.php
│   ├── controllers/
│   ├── models/
│   ├── middleware/
│   └── services/
│       └── EmailService.php
├── api/
│   ├── pedidos-admin.php
│   └── pedidos-filtro.php
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── database/
│   └── esic_db.sql
├── uploads/         (755 - escrita)
├── logs/           (755 - escrita)
├── cache/          (755 - escrita)
├── .htaccess
├── index.php
├── admin-pedidos.php
├── admin-relatorios.php
└── ...demais arquivos PHP
```

---

## 🔒 Segurança

### Permissões Recomendadas

```bash
# Proprietário e grupo
sudo chown -R nobody:nobody /var/www/html/esic

# Diretórios: 755
sudo find /var/www/html/esic -type d -exec chmod 755 {} \;

# Arquivos: 644
sudo find /var/www/html/esic -type f -exec chmod 644 {} \;

# Diretórios de escrita: 775
sudo chmod 775 /var/www/html/esic/{uploads,logs,cache}
```

### SELinux (se ativo)

```bash
# Verificar se SELinux está ativo
getenforce

# Se retornar "Enforcing", ajustar contextos:
sudo semanage fcontext -a -t httpd_sys_content_t "/var/www/html/esic(/.*)?"
sudo semanage fcontext -a -t httpd_sys_rw_content_t "/var/www/html/esic/uploads(/.*)?"
sudo semanage fcontext -a -t httpd_sys_rw_content_t "/var/www/html/esic/logs(/.*)?"
sudo restorecon -Rv /var/www/html/esic
```

### Firewall

```bash
# Permitir HTTP e HTTPS
sudo firewall-cmd --permanent --add-service=http
sudo firewall-cmd --permanent --add-service=https
sudo firewall-cmd --reload
```

---

## 🐛 Diagnóstico de Problemas

### Tela em Branco

```bash
# Verificar logs do PHP
tail -f /var/www/html/esic/logs/error.log

# Verificar logs do OpenLiteSpeed
tail -f /usr/local/lsws/logs/error.log

# Ativar display_errors temporariamente
sudo nano /var/www/html/esic/index.php
# Adicionar no topo:
# error_reporting(E_ALL);
# ini_set('display_errors', 1);
```

### Erro 404

```bash
# Verificar se mod_rewrite está ativo no OpenLiteSpeed
# No painel admin: Configuration > Server > Modules
# Adicionar: mod_rewrite

# Verificar .htaccess
cat /var/www/html/esic/.htaccess

# Testar URL direta
curl -I https://esic.rioclaro.rj.gov.br/index.php
```

### Erro de Banco de Dados

```bash
# Testar conexão
mysql -u esic_user -p esic_db -e "SELECT 1;"

# Verificar configuração
grep -A 5 "private \$host" /var/www/html/esic/app/config/Database.php
```

---

## 📝 Checklist de Deploy

- [ ] Criar diretório `/var/www/html/esic`
- [ ] Upload dos arquivos
- [ ] Configurar permissões (755/644/775)
- [ ] Configurar Database.php
- [ ] Importar banco de dados
- [ ] Criar Virtual Host ou Context no OpenLiteSpeed
- [ ] Criar .htaccess
- [ ] Configurar DNS (se subdomínio)
- [ ] Instalar SSL (Let's Encrypt)
- [ ] Testar acesso
- [ ] Verificar logs
- [ ] Fazer login admin
- [ ] Testar criação de pedido
- [ ] Verificar envio de emails

---

## 📞 Suporte

**E-mail:** dalmo@rioclaro.rj.gov.br
**Sistema:** E-SIC Rio Claro
**Versão:** 1.0
**Data:** 17/11/2025
