# 🚀 DEPLOY E-SIC - AlmaLinux 9

## Guia Completo para Servidor de Produção

### https://rioclaro.rj.gov.br/esic

---

## � **ÍNDICE**

1. [Deploy com OpenLiteSpeed](#deploy-openlitespeed) ⚡ **RECOMENDADO**
2. [Deploy com Apache](#deploy-apache)
3. [Configuração do Banco de Dados](#banco-de-dados)
4. [Segurança e SSL](#seguranca-ssl)

---

# ⚡ DEPLOY COM OPENLITESPEED <a name="deploy-openlitespeed"></a>

OpenLiteSpeed é um servidor web de alta performance, ideal para aplicações PHP.

## 🎯 **PASSO 1: PREPARAR O SERVIDOR**

### 1.1. Atualizar Sistema

```bash
sudo dnf update -y
sudo dnf install -y wget curl nano unzip git
```

### 1.2. Instalar OpenLiteSpeed

```bash
# Adicionar repositório oficial
sudo rpm -Uvh http://rpms.litespeedtech.com/centos/litespeed-repo-1.3-1.el9.noarch.rpm

# Instalar OpenLiteSpeed e lsphp
sudo dnf install -y openlitespeed lsphp82 lsphp82-common lsphp82-mysqlnd lsphp82-gd lsphp82-process lsphp82-mbstring lsphp82-xml lsphp82-mcrypt lsphp82-pdo lsphp82-imap lsphp82-opcache

# Iniciar e habilitar serviço
sudo systemctl start lsws
sudo systemctl enable lsws
```

### 1.3. Configurar Senha Admin

```bash
# Definir senha para admin do painel web
sudo /usr/local/lsws/admin/misc/admpass.sh
# Usuário: admin
# Senha: [escolha uma senha forte]
```

### 1.4. Instalar MariaDB

```bash
sudo dnf install -y mariadb-server mariadb
sudo systemctl start mariadb
sudo systemctl enable mariadb
sudo mysql_secure_installation
```

---

## 🎯 **PASSO 2: CRIAR BANCO DE DADOS**

```bash
# Conectar ao MySQL
sudo mysql -u root -p

# No prompt do MySQL, executar:
```

```sql
CREATE DATABASE esic_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'esic_user'@'localhost' IDENTIFIED BY 'SenhaForte123!@#';
GRANT ALL PRIVILEGES ON esic_db.* TO 'esic_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

---

## 🎯 **PASSO 3: PREPARAR ARQUIVOS DO SISTEMA**

### 3.1. Criar Diretório

```bash
# OpenLiteSpeed usa /usr/local/lsws/Example/html por padrão
# Vamos criar um vhost específico
sudo mkdir -p /usr/local/lsws/esic/html
```

### 3.2. Upload dos Arquivos

**Opção A: Via SCP (do seu computador local)**

```bash
# No seu computador Windows (PowerShell)
scp -r C:\xampp\htdocs\esic\* dalmo@192.168.0.8:/tmp/esic/
```

**Opção B: Via Git (no servidor)**

```bash
cd /tmp

# OPÇÃO B1: Repositório Público (Clone direto)
git clone https://github.com/DalmoVieira/esic.git

# OPÇÃO B2: Se o repositório for PRIVADO, use Personal Access Token
# Primeiro, gere um token em: https://github.com/settings/tokens
# Depois use:
git clone https://<SEU_TOKEN>@github.com/DalmoVieira/esic.git

# OPÇÃO B3: Usar SSH (recomendado para repositórios privados)
# Configurar chave SSH primeiro:
ssh-keygen -t ed25519 -C "seu-email@example.com"
cat ~/.ssh/id_ed25519.pub
# Copie a chave e adicione em: https://github.com/settings/ssh/new
# Depois clone via SSH:
git clone git@github.com:DalmoVieira/esic.git
```

**SOLUÇÃO RÁPIDA: Se der erro de autenticação:**

```bash
# 1. Tornar o repositório público no GitHub (Configurações > Danger Zone > Change visibility)
# OU
# 2. Criar Personal Access Token:
#    - Acesse: https://github.com/settings/tokens
#    - Generate new token (classic)
#    - Marque: repo (acesso completo)
#    - Copie o token gerado
#    - Use no comando:

git clone https://ghp_SeuTokenAqui@github.com/DalmoVieira/esic.git
```

**Opção C: Via FTP/Upload manual**

- Use FileZilla ou WinSCP para enviar os arquivos

### 3.3. Mover Arquivos para o Local Correto

```bash
# Mover arquivos
sudo mv /tmp/esic/* /usr/local/lsws/esic/html/

# Ajustar permissões
sudo chown -R lsadm:lsadm /usr/local/lsws/esic
sudo find /usr/local/lsws/esic/html -type d -exec chmod 755 {} \;
sudo find /usr/local/lsws/esic/html -type f -exec chmod 644 {} \;

# Permissões especiais para uploads
sudo mkdir -p /usr/local/lsws/esic/html/uploads
sudo chmod 775 /usr/local/lsws/esic/html/uploads
sudo chown -R lsadm:lsadm /usr/local/lsws/esic/html/uploads
```

---

## 🎯 **PASSO 4: CONFIGURAR BANCO DE DADOS**

### 4.1. Editar Configuração

```bash
sudo nano /usr/local/lsws/esic/html/app/config/Database.php
```

**Ajustar credenciais:**

```php
private $host = "localhost";
private $db_name = "esic_db";
private $username = "esic_user";
private $password = "SenhaForte123!@#";
```

### 4.2. Importar Estrutura do Banco

```bash
# Se você tem um arquivo SQL
mysql -u esic_user -p esic_db < /usr/local/lsws/esic/html/database/esic.sql

# OU criar as tabelas manualmente via PHPMyAdmin ou MySQL
```

---

## 🎯 **PASSO 5: CONFIGURAR VIRTUAL HOST NO OPENLITESPEED**

### 5.1. Acessar Painel Admin

```
URL: https://192.168.0.8:7080
Usuário: admin
Senha: [senha definida anteriormente]
```

### 5.2. Criar Virtual Host

1. **Virtual Hosts > Add**

   - Virtual Host Name: `esic`
   - Virtual Host Root: `$SERVER_ROOT/esic/`
   - Config File: `$SERVER_ROOT/conf/vhosts/esic/vhconf.conf`
   - Enable Scripts/ExtApps: `Yes`
   - Restrained: `No`
   - Click **Save**

2. **General Tab**

   - Document Root: `$VH_ROOT/html/`
   - Domain Name: `rioclaro.rj.gov.br, www.rioclaro.rj.gov.br`
   - Enable GZIP Compression: `Yes`
   - Enable Brotli Compression: `Yes`

3. **Rewrite Tab**

   - Enable Rewrite: `Yes`
   - Auto Load from .htaccess: `Yes`

   **OU adicionar Rewrite Rules:**

   ```
   RewriteEngine On
   RewriteCond %{REQUEST_FILENAME} !-f
   RewriteCond %{REQUEST_FILENAME} !-d
   RewriteRule ^(.*)$ index.php [L,QSA]
   ```

4. **Script Handler**

   - Suffixes: `php`
   - Handler Type: `LiteSpeed SAPI`
   - Handler Name: `lsphp82`

5. **Context**
   - Type: `Static`
   - URI: `/`
   - Location: `$DOC_ROOT/`
   - Accessible: `Yes`

### 5.3. Mapear Virtual Host ao Listener

1. **Listeners > Default (HTTP - Port 80)**

   - Virtual Host Mappings > Add
   - Virtual Host: `esic`
   - Domains: `rioclaro.rj.gov.br, www.rioclaro.rj.gov.br`
   - Click **Save**

2. **Graceful Restart**
   - Actions > Graceful Restart (botão verde no topo)

---

## 🎯 **PASSO 6: CONFIGURAR REWRITE RULES (.htaccess)**

### 6.1. Criar .htaccess

```bash
sudo nano /usr/local/lsws/esic/html/.htaccess
```

**Conteúdo:**

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /

    # Redirecionar para HTTPS (quando SSL estiver configurado)
    # RewriteCond %{HTTPS} off
    # RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

    # Bloquear acesso a arquivos sensíveis
    RewriteRule ^app/ - [F,L]
    RewriteRule ^config/ - [F,L]
    RewriteRule ^vendor/ - [F,L]

    # Redirecionar tudo para index.php se arquivo não existir
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php [L,QSA]
</IfModule>

# Bloquear listagem de diretórios
Options -Indexes

# PHP Settings
<IfModule mod_php.c>
    php_value upload_max_filesize 50M
    php_value post_max_size 50M
    php_value memory_limit 256M
    php_value max_execution_time 300
</IfModule>
```

```bash
sudo chmod 644 /usr/local/lsws/esic/html/.htaccess
```

---

## 🎯 **PASSO 7: CONFIGURAR FIREWALL**

```bash
# Abrir portas HTTP e HTTPS
sudo firewall-cmd --permanent --add-service=http
sudo firewall-cmd --permanent --add-service=https
sudo firewall-cmd --permanent --add-port=7080/tcp  # Painel Admin
sudo firewall-cmd --reload

# Verificar regras
sudo firewall-cmd --list-all
```

---

## 🎯 **PASSO 8: CONFIGURAR SELINUX**

```bash
# Permitir que OpenLiteSpeed acesse arquivos
sudo semanage fcontext -a -t httpd_sys_rw_content_t "/usr/local/lsws/esic/html/uploads(/.*)?"
sudo restorecon -Rv /usr/local/lsws/esic/html/uploads

# Permitir conexão de rede para PHP
sudo setsebool -P httpd_can_network_connect 1
sudo setsebool -P httpd_can_network_connect_db 1

# OU desabilitar SELinux temporariamente (NÃO RECOMENDADO EM PRODUÇÃO)
# sudo setenforce 0
```

---

## 🎯 **PASSO 9: TESTAR O SISTEMA**

### 9.1. Verificar Serviços

```bash
# Status do OpenLiteSpeed
sudo systemctl status lsws

# Status do MariaDB
sudo systemctl status mariadb

# Verificar PHP
/usr/local/lsws/lsphp82/bin/php -v
```

### 9.2. Testar no Navegador

```
http://192.168.0.8
ou
http://rioclaro.rj.gov.br
```

### 9.3. Verificar Logs

```bash
# Logs do OpenLiteSpeed
sudo tail -f /usr/local/lsws/logs/error.log
sudo tail -f /usr/local/lsws/esic/logs/error.log

# Logs do PHP
sudo tail -f /usr/local/lsws/logs/stderr.log
```

---

## 🎯 **PASSO 10: CONFIGURAR SSL/HTTPS (CERTBOT)**

### 10.1. Instalar Certbot

```bash
sudo dnf install -y certbot
```

### 10.2. Obter Certificado

```bash
# Parar temporariamente o OpenLiteSpeed
sudo systemctl stop lsws

# Obter certificado
sudo certbot certonly --standalone -d rioclaro.rj.gov.br -d www.rioclaro.rj.gov.br

# Iniciar OpenLiteSpeed novamente
sudo systemctl start lsws
```

### 10.3. Configurar SSL no Painel Admin

1. **Listeners > Add (HTTPS - Port 443)**

   - Listener Name: `SSL`
   - IP Address: `ANY`
   - Port: `443`
   - Secure: `Yes`

2. **SSL Tab**

   - SSL Private Key: `/etc/letsencrypt/live/rioclaro.rj.gov.br/privkey.pem`
   - SSL Certificate: `/etc/letsencrypt/live/rioclaro.rj.gov.br/fullchain.pem`
   - Chained Certificate: `Yes`

3. **Virtual Host Mappings**

   - Virtual Host: `esic`
   - Domains: `rioclaro.rj.gov.br, www.rioclaro.rj.gov.br`

4. **Graceful Restart**

### 10.4. Renovação Automática

```bash
# Testar renovação
sudo certbot renew --dry-run

# Adicionar ao crontab
sudo crontab -e
```

**Adicionar linha:**

```
0 3 * * * certbot renew --quiet --deploy-hook "systemctl reload lsws"
```

---

## 🎯 **PASSO 11: OTIMIZAÇÕES DE PERFORMANCE**

### 11.1. Configurar PHP OPcache

```bash
sudo nano /usr/local/lsws/lsphp82/etc/php.d/10-opcache.ini
```

**Adicionar:**

```ini
opcache.enable=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=10000
opcache.revalidate_freq=60
opcache.fast_shutdown=1
```

### 11.2. Configurar Cache no OpenLiteSpeed

No Painel Admin:

- **Server > Cache**
  - Enable Cache: `Yes`
  - Cache Storage Path: `$SERVER_ROOT/cachedata`
  - Cache Size: `200M`

### 11.3. Reiniciar para Aplicar

```bash
sudo systemctl restart lsws
```

---

## 🎯 **PASSO 12: BACKUP AUTOMATIZADO**

### 12.1. Script de Backup

```bash
sudo nano /usr/local/bin/backup-esic.sh
```

**Conteúdo:**

```bash
#!/bin/bash
BACKUP_DIR="/backup/esic"
DATE=$(date +%Y%m%d_%H%M%S)

# Criar diretório de backup
mkdir -p $BACKUP_DIR

# Backup dos arquivos
tar -czf $BACKUP_DIR/esic-files-$DATE.tar.gz -C /usr/local/lsws/esic/html .

# Backup do banco de dados
mysqldump -u esic_user -p'SenhaForte123!@#' esic_db > $BACKUP_DIR/esic-db-$DATE.sql

# Manter apenas últimos 7 dias
find $BACKUP_DIR -name "esic-*" -mtime +7 -delete

echo "Backup concluído: $DATE"
```

```bash
sudo chmod +x /usr/local/bin/backup-esic.sh

# Agendar backup diário às 2h da manhã
sudo crontab -e
```

**Adicionar:**

```
0 2 * * * /usr/local/bin/backup-esic.sh >> /var/log/backup-esic.log 2>&1
```

---

## 📊 **MONITORAMENTO E MANUTENÇÃO**

### Verificar Status

```bash
# Status geral
sudo systemctl status lsws
sudo systemctl status mariadb

# Uso de recursos
htop

# Espaço em disco
df -h

# Logs em tempo real
sudo tail -f /usr/local/lsws/logs/error.log
```

### Comandos Úteis OpenLiteSpeed

```bash
# Iniciar
sudo systemctl start lsws

# Parar
sudo systemctl stop lsws

# Reiniciar
sudo systemctl restart lsws

# Graceful Restart (sem derrubar conexões)
sudo /usr/local/lsws/bin/lswsctrl restart

# Verificar configuração
sudo /usr/local/lsws/bin/lswsctrl configtest
```

---

## 🔒 **CHECKLIST DE SEGURANÇA**

- [ ] Firewall configurado (apenas portas 80, 443, 22)
- [ ] SELinux ativado e configurado
- [ ] SSL/HTTPS configurado
- [ ] Senha forte para admin OpenLiteSpeed
- [ ] Senha forte para banco de dados
- [ ] Backup automatizado configurado
- [ ] Logs sendo monitorados
- [ ] Atualizações automáticas configuradas
- [ ] Permissões de arquivo corretas (755 para diretórios, 644 para arquivos)
- [ ] Diretórios sensíveis bloqueados (.git, app, config, vendor)

---

## 🆘 **TROUBLESHOOTING**

### Erro 404

```bash
# Verificar Virtual Host
cat /usr/local/lsws/conf/vhosts/esic/vhconf.conf

# Verificar logs
sudo tail -50 /usr/local/lsws/logs/error.log
```

### Erro 403 (Permissão Negada)

```bash
# Ajustar permissões
sudo chown -R lsadm:lsadm /usr/local/lsws/esic
sudo find /usr/local/lsws/esic/html -type d -exec chmod 755 {} \;
sudo find /usr/local/lsws/esic/html -type f -exec chmod 644 {} \;

# Verificar SELinux
sudo tail -50 /var/log/audit/audit.log | grep denied
```

### Erro 500 (Erro Interno)

```bash
# Ver logs de erro PHP
sudo tail -50 /usr/local/lsws/logs/stderr.log

# Verificar sintaxe PHP
/usr/local/lsws/lsphp82/bin/php -l /usr/local/lsws/esic/html/index.php
```

### Banco de Dados não Conecta

```bash
# Verificar se MariaDB está rodando
sudo systemctl status mariadb

# Testar conexão
mysql -u esic_user -p esic_db

# Verificar permissões
mysql -u root -p -e "SHOW GRANTS FOR 'esic_user'@'localhost';"
```

---

## 📞 **SUPORTE**

- **OpenLiteSpeed Docs**: https://openlitespeed.org/kb/
- **OpenLiteSpeed Forum**: https://forum.openlitespeed.org/
- **Email Suporte**: cpdinfo@rioclaro.rj.gov.br

---

# 🐧 DEPLOY COM APACHE <a name="deploy-apache"></a>

## �🔍 **DIAGNÓSTICO DO ERRO 404**

O erro 404 em AlmaLinux 9 geralmente ocorre por:

1. ✅ DocumentRoot incorreto no VirtualHost
2. ✅ SELinux bloqueando acesso
3. ✅ Permissões de arquivo/diretório incorretas
4. ✅ Apache não reiniciado após configuração
5. ✅ Módulo mod_rewrite não habilitado
6. ✅ Arquivo .htaccess não sendo lido

---

## 📋 **PASSO 1: VERIFICAR ESTRUTURA DE ARQUIVOS**

### No servidor, verifique onde os arquivos estão:

```bash
# Conectar via SSH
ssh usuario@rioclaro.rj.gov.br

# Verificar estrutura
ls -la /var/www/html/esic
# ou
ls -la /var/www/esic
# ou
ls -la /usr/share/nginx/html/esic
```

**Estrutura esperada:**

```
/var/www/html/esic/
├── index.php
├── login.php
├── transparencia.php
├── assets/
├── app/
├── config/
├── uploads/
└── .htaccess (se Apache)
```

---

## 🔧 **PASSO 2: CORRIGIR CONFIGURAÇÃO DO APACHE/NGINX**

### Se estiver usando APACHE:

#### 2.1. Verificar qual Apache está instalado:

```bash
sudo httpd -v
sudo systemctl status httpd
```

#### 2.2. Editar Virtual Host:

```bash
sudo nano /etc/httpd/conf.d/esic.conf
```

**Configuração correta para AlmaLinux 9:**

```apache
<VirtualHost *:80>
    ServerName rioclaro.rj.gov.br
    ServerAlias www.rioclaro.rj.gov.br

    # IMPORTANTE: DocumentRoot deve apontar para onde os arquivos estão
    DocumentRoot /var/www/html/esic

    <Directory /var/www/html/esic>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted

        # Permitir .htaccess
        AllowOverride All

        # Desabilitar listagem de diretórios
        Options -Indexes
    </Directory>

    # Logs específicos
    ErrorLog /var/log/httpd/esic-error.log
    CustomLog /var/log/httpd/esic-access.log combined

    # PHP Settings
    <FilesMatch \.php$>
        SetHandler "proxy:unix:/run/php-fpm/www.sock|fcgi://localhost"
    </FilesMatch>
</VirtualHost>
```

**IMPORTANTE: Configuração HTTPS só após instalar mod_ssl**

Se você receber o erro `Invalid command 'SSLEngine'`, significa que o mod_ssl não está instalado.

**Instalar mod_ssl:**

```bash
sudo dnf install -y mod_ssl
sudo systemctl restart httpd
```

**Depois de instalar mod_ssl, adicionar VirtualHost HTTPS:**

```apache
# Redirecionamento HTTPS (adicionar SOMENTE após instalar mod_ssl)
<VirtualHost *:443>
    ServerName rioclaro.rj.gov.br
    ServerAlias www.rioclaro.rj.gov.br

    DocumentRoot /var/www/html/esic

    SSLEngine on
    SSLCertificateFile /etc/letsencrypt/live/rioclaro.rj.gov.br/fullchain.pem
    SSLCertificateKeyFile /etc/letsencrypt/live/rioclaro.rj.gov.br/privkey.pem

    <Directory /var/www/html/esic>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog /var/log/httpd/esic-ssl-error.log
    CustomLog /var/log/httpd/esic-ssl-access.log combined
</VirtualHost>
```

````

#### 2.3. Habilitar módulos necessários:
```bash
# Verificar módulos carregados
sudo httpd -M | grep rewrite
sudo httpd -M | grep ssl

# Se não estiverem ativos, editar configuração
sudo nano /etc/httpd/conf.modules.d/00-base.conf
````

Garantir que estas linhas estejam descomentadas:

```apache
LoadModule rewrite_module modules/mod_rewrite.so
LoadModule ssl_module modules/mod_ssl.so
```

#### 2.4. Testar configuração:

```bash
# Testar sintaxe
sudo httpd -t

# Se OK, reiniciar
sudo systemctl restart httpd
```

---

### Se estiver usando NGINX:

#### 2.1. Editar configuração do site:

```bash
sudo nano /etc/nginx/conf.d/esic.conf
```

**Configuração para AlmaLinux 9:**

```nginx
server {
    listen 80;
    listen [::]:80;

    server_name rioclaro.rj.gov.br www.rioclaro.rj.gov.br;

    root /var/www/html/esic;
    index index.php index.html;

    # Logs
    access_log /var/log/nginx/esic-access.log;
    error_log /var/log/nginx/esic-error.log;

    # Bloquear acesso a arquivos sensíveis
    location ~ /\. {
        deny all;
    }

    location ~ \.(sql|md|json|lock)$ {
        deny all;
    }

    # PHP processing
    location ~ \.php$ {
        try_files $uri =404;
        fastcgi_pass unix:/run/php-fpm/www.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Remover .php das URLs
    location / {
        try_files $uri $uri/ $uri.php?$query_string;
    }

    # Cache de arquivos estáticos
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}

# HTTPS (configurar depois do SSL)
server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;

    server_name rioclaro.rj.gov.br www.rioclaro.rj.gov.br;

    root /var/www/html/esic;
    index index.php index.html;

    ssl_certificate /etc/letsencrypt/live/rioclaro.rj.gov.br/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/rioclaro.rj.gov.br/privkey.pem;

    # O restante é igual ao bloco HTTP acima
}
```

#### 2.2. Testar e reiniciar:

```bash
sudo nginx -t
sudo systemctl restart nginx
```

---

## 🔒 **PASSO 3: RESOLVER PROBLEMAS DE SELINUX**

AlmaLinux 9 vem com SELinux ativo por padrão, que pode bloquear o Apache.

### 3.1. Verificar status do SELinux:

```bash
sudo getenforce
# Resultado esperado: Enforcing
```

### 3.2. Ajustar permissões do SELinux:

```bash
# Permitir que Apache leia os arquivos
sudo chcon -R -t httpd_sys_content_t /var/www/html/esic

# Permitir escrita em uploads
sudo chcon -R -t httpd_sys_rw_content_t /var/www/html/esic/uploads

# Permitir que Apache execute scripts
sudo setsebool -P httpd_can_network_connect on
sudo setsebool -P httpd_can_network_connect_db on
sudo setsebool -P httpd_unified on
sudo setsebool -P httpd_enable_homedirs on

# Se usar envio de email
sudo setsebool -P httpd_can_sendmail on
```

### 3.3. Se continuar com problema, verificar logs do SELinux:

```bash
sudo tail -f /var/log/audit/audit.log | grep denied

# Gerar política automaticamente para permitir
sudo grep httpd /var/log/audit/audit.log | audit2allow -M httpd_esic
sudo semodule -i httpd_esic.pp
```

---

## 📁 **PASSO 4: CORRIGIR PERMISSÕES DE ARQUIVOS**

```bash
cd /var/www/html/esic

# Proprietário correto (Apache no AlmaLinux)
sudo chown -R apache:apache .

# Permissões de diretórios
sudo find . -type d -exec chmod 755 {} \;

# Permissões de arquivos
sudo find . -type f -exec chmod 644 {} \;

# Diretório de uploads (precisa escrita)
sudo chmod 775 uploads
sudo chown apache:apache uploads

# Logs (se houver)
sudo mkdir -p logs
sudo chmod 775 logs
sudo chown apache:apache logs
```

---

## 🌐 **PASSO 5: CRIAR/CORRIGIR .htaccess**

Se estiver usando Apache, crie o arquivo `.htaccess` na raiz:

```bash
sudo nano /var/www/html/esic/.htaccess
```

**Conteúdo básico (sem banco de dados ainda):**

```apache
# Habilitar RewriteEngine
RewriteEngine On
RewriteBase /esic/

# Redirecionar para index.php se arquivo não existir
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]

# Página padrão
DirectoryIndex index.php login.php

# Desabilitar listagem de diretórios
Options -Indexes

# Bloquear acesso a arquivos sensíveis
<FilesMatch "\.(sql|md|env|json|lock)$">
    Require all denied
</FilesMatch>

# Bloquear acesso a pastas do sistema
RedirectMatch 404 /config/
RedirectMatch 404 /database/
RedirectMatch 404 /app/
RedirectMatch 404 /\.git
```

**Salvar e definir permissão:**

```bash
sudo chmod 644 /var/www/html/esic/.htaccess
sudo chown apache:apache /var/www/html/esic/.htaccess
```

---

## 🔥 **PASSO 6: CONFIGURAR FIREWALL**

AlmaLinux 9 usa `firewalld`:

```bash
# Verificar status
sudo firewall-cmd --state

# Permitir HTTP e HTTPS
sudo firewall-cmd --permanent --add-service=http
sudo firewall-cmd --permanent --add-service=https

# Se SSH não estiver aberto
sudo firewall-cmd --permanent --add-service=ssh

# Recarregar firewall
sudo firewall-cmd --reload

# Verificar regras
sudo firewall-cmd --list-all
```

---

## 🧪 **PASSO 7: TESTES E DIAGNÓSTICO**

### 7.1. Verificar se arquivos existem:

```bash
ls -la /var/www/html/esic/index.php
ls -la /var/www/html/esic/login.php
ls -la /var/www/html/esic/transparencia.php
```

### 7.2. Testar acesso direto aos arquivos:

```bash
# No navegador, tente acessar:
http://rioclaro.rj.gov.br/esic/login.php
http://rioclaro.rj.gov.br/esic/transparencia.php
http://rioclaro.rj.gov.br/esic/index.php
```

### 7.3. Verificar logs em tempo real:

```bash
# Apache
sudo tail -f /var/log/httpd/esic-error.log
sudo tail -f /var/log/httpd/error_log

# Nginx
sudo tail -f /var/log/nginx/esic-error.log
sudo tail -f /var/log/nginx/error.log

# SELinux
sudo tail -f /var/log/audit/audit.log | grep denied
```

### 7.4. Testar se PHP está funcionando:

```bash
# Criar arquivo de teste
sudo nano /var/www/html/esic/info.php
```

Conteúdo:

```php
<?php
phpinfo();
?>
```

Acessar no navegador:

```
http://rioclaro.rj.gov.br/esic/info.php
```

**IMPORTANTE:** Deletar depois do teste!

```bash
sudo rm /var/www/html/esic/info.php
```

### 7.5. Verificar PHP-FPM:

```bash
sudo systemctl status php-fpm
sudo systemctl restart php-fpm
```

---

## 🗄️ **PASSO 8: CONFIGURAR BANCO DE DADOS (QUANDO ESTIVER PRONTO)**

### 8.1. Instalar MariaDB:

```bash
sudo dnf install mariadb-server -y
sudo systemctl start mariadb
sudo systemctl enable mariadb

# Configurar segurança
sudo mysql_secure_installation
```

### 8.2. Criar banco e usuário:

```bash
sudo mysql -u root -p
```

```sql
CREATE DATABASE esic_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'esic_user'@'localhost' IDENTIFIED BY 'SenhaForteSegura123!';
GRANT ALL PRIVILEGES ON esic_db.* TO 'esic_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 8.3. Importar schema:

```bash
sudo mysql -u esic_user -p esic_db < /var/www/html/esic/database/schema_novo.sql
```

### 8.4. Atualizar configurações:

```bash
sudo nano /var/www/html/esic/config/database.php
```

---

## 📊 **PASSO 9: COMANDOS DE DIAGNÓSTICO RÁPIDO**

Execute este script para diagnóstico completo:

```bash
#!/bin/bash
echo "=== DIAGNÓSTICO E-SIC ==="
echo ""

echo "1. Arquivos existem?"
ls -la /var/www/html/esic/*.php | head -5

echo ""
echo "2. Permissões corretas?"
ls -ld /var/www/html/esic

echo ""
echo "3. Apache/Nginx rodando?"
sudo systemctl status httpd 2>/dev/null || sudo systemctl status nginx

echo ""
echo "4. PHP-FPM rodando?"
sudo systemctl status php-fpm

echo ""
echo "5. SELinux contexto correto?"
ls -Z /var/www/html/esic | head -3

echo ""
echo "6. Firewall configurado?"
sudo firewall-cmd --list-services

echo ""
echo "7. Últimos erros Apache:"
sudo tail -5 /var/log/httpd/error_log 2>/dev/null || sudo tail -5 /var/log/nginx/error.log

echo ""
echo "8. Últimas negações SELinux:"
sudo grep denied /var/log/audit/audit.log | tail -3

echo ""
echo "=== FIM DO DIAGNÓSTICO ==="
```

**Salvar como:**

```bash
sudo nano /root/diagnostico-esic.sh
sudo chmod +x /root/diagnostico-esic.sh
sudo /root/diagnostico-esic.sh
```

---

## ✅ **CHECKLIST DE RESOLUÇÃO DO 404**

```
☐ Arquivos estão em /var/www/html/esic/
☐ VirtualHost configurado corretamente
☐ DocumentRoot aponta para /var/www/html/esic
☐ AllowOverride All está definido
☐ mod_rewrite habilitado (Apache)
☐ .htaccess criado e com permissões corretas
☐ SELinux configurado (httpd_sys_content_t)
☐ Permissões: apache:apache, 755/644
☐ Firewall liberou HTTP (80) e HTTPS (443)
☐ Apache/Nginx reiniciado após mudanças
☐ PHP-FPM ativo e funcionando
☐ Logs não mostram erros críticos
```

---

## 🔧 **SOLUÇÃO RÁPIDA - COMANDOS EM SEQUÊNCIA**

Execute estes comandos em ordem (ajuste o caminho se necessário):

```bash
# 1. Ir para o diretório
cd /var/www/html/esic

# 2. Corrigir permissões
sudo chown -R apache:apache .
sudo find . -type d -exec chmod 755 {} \;
sudo find . -type f -exec chmod 644 {} \;
sudo chmod 775 uploads

# 3. Ajustar SELinux
sudo chcon -R -t httpd_sys_content_t .
sudo chcon -R -t httpd_sys_rw_content_t uploads
sudo setsebool -P httpd_unified on

# 4. Criar .htaccess básico
cat > .htaccess << 'EOF'
RewriteEngine On
RewriteBase /esic/
DirectoryIndex index.php login.php
Options -Indexes
EOF

# 5. Reiniciar serviços
sudo systemctl restart httpd
sudo systemctl restart php-fpm

# 6. Liberar firewall
sudo firewall-cmd --permanent --add-service=http
sudo firewall-cmd --permanent --add-service=https
sudo firewall-cmd --reload

# 7. Testar
curl -I http://rioclaro.rj.gov.br/esic/login.php
```

---

## 📞 **AINDA COM ERRO 404?**

Se ainda estiver com erro, envie-me a saída destes comandos:

```bash
# Executar todos e copiar resultado:
pwd
ls -la /var/www/html/esic/*.php | head -10
sudo cat /etc/httpd/conf.d/esic.conf
sudo httpd -t
sudo httpd -M | grep rewrite
sudo getenforce
ls -Z /var/www/html/esic | head -5
sudo tail -20 /var/log/httpd/error_log
sudo firewall-cmd --list-all
curl -I http://rioclaro.rj.gov.br/esic/login.php
```

---

## 🎯 **RESULTADO ESPERADO**

Após seguir estes passos, você deve conseguir acessar:

- ✅ **http://rioclaro.rj.gov.br/esic/login.php** → Página de login
- ✅ **http://rioclaro.rj.gov.br/esic/transparencia.php** → Portal da transparência
- ✅ **http://rioclaro.rj.gov.br/esic/** → Redireciona para login

**O banco de dados NÃO é necessário** para corrigir o erro 404. O erro 404 é problema de configuração do servidor, não do banco!

---

## 📚 **DOCUMENTAÇÃO ALMALINUX 9**

- Apache: https://httpd.apache.org/docs/2.4/
- SELinux: https://access.redhat.com/documentation/en-us/red_hat_enterprise_linux/9/html/using_selinux/
- Firewalld: https://firewalld.org/documentation/

---

✅ **Siga este guia passo a passo e o erro 404 será resolvido!**
