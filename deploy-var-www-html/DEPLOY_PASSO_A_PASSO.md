# 🚀 DEPLOYMENT PASSO A PASSO - E-SIC RIO CLARO

## 📍 Objetivo
Colocar a aplicação E-SIC em produção no servidor AlmaLinux 9 de forma segura e organizada.

**Tempo total estimado:** 1-2 horas (primeiro deploy)

---

## ⏰ PRÉ-REQUISITOS

Antes de começar, você DEVE ter:

- ✅ Servidor AlmaLinux 9 pronto (IP configurado)
- ✅ Domínio registrado e apontando para o servidor
- ✅ Acesso SSH com chave privada
- ✅ Arquivo `.env` com credenciais reais
- ✅ Backup do banco de dados
- ✅ Código atualizado no GitHub

---

## 🎯 FASES DO DEPLOYMENT

```
FASE 1: Preparação SSH
    ↓
FASE 2: Instalação de Dependências
    ↓
FASE 3: Configuração do Banco de Dados
    ↓
FASE 4: Deploy do Código
    ↓
FASE 5: Configuração do Web Server
    ↓
FASE 6: Certificado SSL
    ↓
FASE 7: Testes de Validação
    ↓
FASE 8: Monitoramento e Backup
```

---

## ✅ FASE 1: PREPARAÇÃO SSH

### Passo 1.1: Conectar ao Servidor

```bash
# Via SSH (você vai usar a chave privada)
ssh -i /caminho/para/chave.pem root@seu-ip-do-servidor

# Exemplo:
ssh -i ~/keys/servidor.pem root@192.168.1.100

# Ou com domínio (se DNS já estiver configurado)
ssh -i ~/keys/servidor.pem root@esic.rioclaro.gov.br
```

**Se tudo correr bem, você verá:**
```
[root@servidor ~]#
```

### Passo 1.2: Desabilitar SSH com Senha

```bash
# Editar arquivo SSH
nano /etc/ssh/sshd_config

# Encontrar estas linhas e descomente/altere:
# PermitRootLogin no              # Desabilitar root
# PubkeyAuthentication yes        # Apenas chave
# PasswordAuthentication no       # Sem senha

# Salvar: Ctrl+O, Enter, Ctrl+X

# Reiniciar SSH
systemctl restart sshd
```

---

## ✅ FASE 2: INSTALAÇÃO DE DEPENDÊNCIAS

### Passo 2.1: Atualizar Sistema

```bash
# Atualizar lista de pacotes
dnf update -y

# Instalar ferramentas essenciais
dnf install -y curl wget git nano vim htop unzip
```

**Output esperado:**
```
Complete! (ou Similar para cada comando)
```

### Passo 2.2: Instalar PHP 8.1

```bash
# Adicionar repositório REMI
dnf install -y https://rpms.remirepo.net/enterprise/remi-release-9.rpm

# Ativar módulo PHP 8.1
dnf module enable php:remi-8.1 -y

# Instalar PHP e extensões
dnf install -y \
    php \
    php-cli \
    php-fpm \
    php-mysql \
    php-mbstring \
    php-json \
    php-gd \
    php-curl \
    php-opcache

# Verificar instalação
php -v
```

**Output esperado:**
```
PHP 8.1.x (cli)
```

### Passo 2.3: Instalar MariaDB

```bash
# Instalar MariaDB
dnf install -y mariadb-server mariadb-client

# Iniciar serviço
systemctl start mariadb

# Habilitar auto-inicialização
systemctl enable mariadb

# Verificar status
systemctl status mariadb
```

**Output esperado:**
```
● mariadb.service - MariaDB 10.5 database server
   Loaded: loaded
   Active: active (running)
```

### Passo 2.4: Instalar Apache

```bash
# Instalar Apache
dnf install -y httpd mod_ssl

# Iniciar serviço
systemctl start httpd

# Habilitar auto-inicialização
systemctl enable httpd

# Verificar status
systemctl status httpd
```

**Output esperado:**
```
● httpd.service - Apache HTTP Server
   Active: active (running)
```

### Passo 2.5: Instalar Certbot (SSL)

```bash
# Instalar certbot para Let's Encrypt
dnf install -y certbot python3-certbot-apache

# Verificar instalação
certbot --version
```

---

## ✅ FASE 3: CONFIGURAÇÃO DO BANCO DE DADOS

### Passo 3.1: Acesso Inicial Seguro

```bash
# Executar script de segurança
mysql_secure_installation

# Quando perguntado:
# Enter current password for root: [Digite a senha ou deixe em branco]
# Set root password? [Y/n] Y
# New password: [Digite uma senha forte]
# Confirm new password: [Confirme]
# Remove anonymous users? Y
# Disable root login remotely? Y
# Remove test database? Y
# Reload privilege tables? Y
```

### Passo 3.2: Criar Banco de Dados

```bash
# Conectar ao MySQL
mysql -u root -p

# Quando solicitado, digitar a senha criada acima

# No prompt MySQL, digitar:
CREATE DATABASE esic_rio_claro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Verificar criação
SHOW DATABASES;

# Sair
EXIT;
```

**Output esperado:**
```
+--------------------+
| Database           |
+--------------------+
| esic_rio_claro     |
| information_schema |
| mysql              |
| performance_schema |
+--------------------+
```

### Passo 3.3: Criar Usuário do Banco

```bash
# Conectar como root
mysql -u root -p

# Digitar senha quando solicitado

# Criar usuário especial (não usar root em produção!)
CREATE USER 'esic_user'@'localhost' IDENTIFIED BY 'Senha@Forte#2025';

# Dar permissões
GRANT ALL PRIVILEGES ON esic_rio_claro.* TO 'esic_user'@'localhost';

# Aplicar mudanças
FLUSH PRIVILEGES;

# Verificar criação
SELECT user FROM mysql.user WHERE user='esic_user';

# Sair
EXIT;
```

### Passo 3.4: Importar Schema

```bash
# Ainda no servidor, ir para a pasta temporária
cd /tmp

# Copiar arquivo SQL do seu computador para o servidor
# (Execute ESTE comando do seu computador, não do servidor)

# De seu computador:
scp -i ~/keys/servidor.pem database/esic_schema.sql root@seu-servidor:/tmp/

# Voltar ao servidor e importar
mysql -u esic_user -p esic_rio_claro < /tmp/esic_schema.sql

# Digitar senha quando solicitado

# Verificar tabelas criadas
mysql -u esic_user -p -e "USE esic_rio_claro; SHOW TABLES;"
```

**Output esperado:**
```
+----------------------------+
| Tables_in_esic_rio_claro   |
+----------------------------+
| categorias                 |
| configuracoes              |
| orgaos                     |
| pedido_historico           |
| pedidos                    |
| recursos                   |
| usuarios                   |
+----------------------------+
```

---

## ✅ FASE 4: DEPLOY DO CÓDIGO

### Passo 4.1: Criar Estrutura de Pastas

```bash
# Criar diretório do projeto
mkdir -p /var/www/esic

# Mudar proprietário para Apache
chown apache:apache /var/www/esic

# Ir para a pasta
cd /var/www/esic
```

### Passo 4.2: Clonar Repositório Git

```bash
# Clonar do GitHub
git clone https://github.com/DalmoVieira/esic.git .

# Verificar clonagem
ls -la

# Você deve ver:
# drwxr-xr-x  app/
# drwxr-xr-x  assets/
# -rw-r--r--  dashboard.php
# -rw-r--r--  .gitignore
# etc...
```

### Passo 4.3: Configurar Arquivo .env

```bash
# Copiar do exemplo
cp .env.example .env

# Editar arquivo .env
nano .env
```

**Alterar os valores para:**

```env
# Banco de Dados
DB_HOST=localhost
DB_PORT=3306
DB_NAME=esic_rio_claro
DB_USER=esic_user
DB_PASS=Senha@Forte#2025    # A senha que você criou
DB_CHARSET=utf8mb4

# Aplicação
APP_NAME="E-SIC Rio Claro"
APP_ENV=production          # IMPORTANTE!
APP_DEBUG=false             # IMPORTANTE!
APP_URL=https://seu-dominio.com.br

# Segurança
HTTPS_ONLY=true
SESSION_LIFETIME=3600

# Email (opcional, deixar vazio se não usar)
MAIL_DRIVER=smtp
MAIL_HOST=
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
```

**Salvar:** Ctrl+O, Enter, Ctrl+X

### Passo 4.4: Configurar Permissões

```bash
# Propriedade para Apache
chown -R apache:apache /var/www/esic

# Permissões de leitura/execução
chmod -R 755 /var/www/esic

# Pastas com escrita para Apache
chmod -R 777 /var/www/esic/logs
chmod -R 777 /var/www/esic/uploads
chmod -R 777 /var/www/esic/cache 2>/dev/null || true

# Permissão restrita para .env
chmod 600 /var/www/esic/.env

# Verificar
ls -la /var/www/esic/
```

---

## ✅ FASE 5: CONFIGURAÇÃO DO WEB SERVER (APACHE)

### Passo 5.1: Criar VirtualHost

```bash
# Criar arquivo de configuração
nano /etc/httpd/conf.d/esic.conf
```

**Copiar e COLAR o conteúdo (substitua `seu-dominio.com` pelo domínio real):**

```apache
# Redirecionar HTTP para HTTPS
<VirtualHost *:80>
    ServerName seu-dominio.com
    ServerAlias www.seu-dominio.com

    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

    DocumentRoot /var/www/esic
</VirtualHost>

# Configuração HTTPS
<VirtualHost *:443>
    ServerName seu-dominio.com
    ServerAlias www.seu-dominio.com

    DocumentRoot /var/www/esic

    # SSL Certificate (será criado depois com Certbot)
    SSLEngine on
    SSLCertificateFile /etc/letsencrypt/live/seu-dominio.com/fullchain.pem
    SSLCertificateKeyFile /etc/letsencrypt/live/seu-dominio.com/privkey.pem

    <Directory /var/www/esic>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted

        # Rewrite rules para URL amigável
        <IfModule mod_rewrite.c>
            RewriteEngine On
            RewriteBase /
            RewriteCond %{REQUEST_FILENAME} !-f
            RewriteCond %{REQUEST_FILENAME} !-d
            RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
        </IfModule>
    </Directory>

    # Logs
    ErrorLog /var/log/httpd/esic-error.log
    CustomLog /var/log/httpd/esic-access.log combined

    # Header de segurança
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
</VirtualHost>
```

**Salvar:** Ctrl+O, Enter, Ctrl+X

### Passo 5.2: Habilitar Módulos Apache

```bash
# Habilitar mod_rewrite
sed -i 's/#LoadModule rewrite_module/LoadModule rewrite_module/' /etc/httpd/conf.modules.d/*.conf

# Habilitar mod_ssl
sed -i 's/#LoadModule ssl_module/LoadModule ssl_module/' /etc/httpd/conf.modules.d/*.conf

# Habilitar mod_headers
sed -i 's/#LoadModule headers_module/LoadModule headers_module/' /etc/httpd/conf.modules.d/*.conf

# Verificar sintaxe
apachectl configtest

# Deve retornar:
# Syntax OK
```

### Passo 5.3: Configurar PHP-FPM

```bash
# Iniciar PHP-FPM
systemctl start php-fpm

# Habilitar auto-inicialização
systemctl enable php-fpm

# Editar configuração PHP
nano /etc/php.ini

# Encontrar e alterar:
# post_max_size = 100M
# upload_max_filesize = 100M
# memory_limit = 256M
# max_execution_time = 300

# Salvar e sair

# Reiniciar PHP-FPM
systemctl restart php-fpm
```

### Passo 5.4: Reiniciar Apache

```bash
# Reiniciar Apache com novas configurações
systemctl restart httpd

# Verificar se está rodando
systemctl status httpd
```

---

## ✅ FASE 6: CERTIFICADO SSL (HTTPS)

### Passo 6.1: Gerar Certificado Let's Encrypt

```bash
# Gerar certificado (substitua o domínio)
certbot certonly --apache -d seu-dominio.com -d www.seu-dominio.com

# Responder às perguntas:
# Enter email address: seu-email@rioclaro.gov.br
# Agree to terms? Y
# Share email? N
```

**Output esperado:**
```
Successfully received certificate.
Certificate is saved at: /etc/letsencrypt/live/seu-dominio.com/fullchain.pem
```

### Passo 6.2: Configurar Renovação Automática

```bash
# Verificar se certbot está em cron
systemctl list-unit-files | grep certbot

# Se não estiver, habilitar:
systemctl enable certbot-renew.timer
systemctl start certbot-renew.timer

# Testar renovação (dry-run)
certbot renew --dry-run
```

### Passo 6.3: Testar HTTPS

```bash
# Verificar certificado
openssl s_client -connect seu-dominio.com:443

# Você deve ver:
# subject=CN = seu-dominio.com
# issuer=C = US, O = Let's Encrypt
```

---

## ✅ FASE 7: TESTES DE VALIDAÇÃO

### Passo 7.1: Testes no Servidor

```bash
# Testar conectividade do banco
mysql -u esic_user -p esic_rio_claro -e "SELECT COUNT(*) FROM usuarios;"

# Deve retornar:
# +----------+
# | COUNT(*) |
# +----------+
# |        1 |
# +----------+

# Testar acesso ao PHP
php -r "echo 'PHP funciona!'; phpinfo();" | head -20

# Testar arquivo .env
php -r "require 'app/config/Database.php'; echo 'Carregado!'"
```

### Passo 7.2: Testes HTTP

```bash
# De seu computador, testar com curl:
curl -I http://seu-dominio.com

# Deve retornar:
# HTTP/1.1 301 Moved Permanently (redirecionando para HTTPS)

# Testar HTTPS
curl -I https://seu-dominio.com

# Deve retornar:
# HTTP/1.1 200 OK
```

### Passo 7.3: Testes no Navegador

Abra seu navegador e acesse:

```
https://seu-dominio.com
```

**Verificar:**

- ✅ Cadeado HTTPS verde
- ✅ Página carrega completamente
- ✅ CSS e imagens aparecem
- ✅ Console (F12) sem erros críticos
- ✅ Página de login aparece
- ✅ Formulários carregam

### Passo 7.4: Teste de Login

Usar credenciais padrão:

```
Email: admin@exemplo.gov.br
Senha: admin123
```

**Verificar:**
- ✅ Login funciona
- ✅ Dashboard carrega
- ✅ Estatísticas aparecem
- ✅ Navegação funciona
- ✅ Logout funciona

### Passo 7.5: Verificar Logs

```bash
# No servidor, verificar logs de erro
tail -50 /var/log/httpd/esic-error.log

# Verificar logs da aplicação
tail -50 /var/www/esic/logs/*.log

# Não deve haver erros críticos
```

---

## ✅ FASE 8: MONITORAMENTO E BACKUP

### Passo 8.1: Criar Script de Backup

```bash
# Criar arquivo de backup
nano /usr/local/bin/backup-esic.sh

# Copiar conteúdo:
```

```bash
#!/bin/bash

BACKUP_DIR="/backups/esic"
DB_USER="esic_user"
DB_PASS="Senha@Forte#2025"
DB_NAME="esic_rio_claro"
DATE=$(date +%Y%m%d_%H%M%S)

# Criar pasta de backups
mkdir -p $BACKUP_DIR

# Backup do banco de dados
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME | gzip > $BACKUP_DIR/db-$DATE.sql.gz

# Backup dos arquivos
tar -czf $BACKUP_DIR/app-$DATE.tar.gz /var/www/esic

# Manter apenas últimos 7 dias
find $BACKUP_DIR -name "*.gz" -mtime +7 -delete

echo "Backup realizado: $DATE"
```

```bash
# Tornar executável
chmod +x /usr/local/bin/backup-esic.sh

# Testar
/usr/local/bin/backup-esic.sh

# Verificar
ls -la /backups/esic/
```

### Passo 8.2: Agendar Backup Automático

```bash
# Editar crontab
crontab -e

# Adicionar linha (backup diariamente às 3 da manhã)
0 3 * * * /usr/local/bin/backup-esic.sh >> /var/log/backup-esic.log 2>&1

# Salvar
```

### Passo 8.3: Configurar Firewall

```bash
# Abrir portas necessárias
firewall-cmd --permanent --add-service=http
firewall-cmd --permanent --add-service=https
firewall-cmd --permanent --add-port=22/tcp

# Aplicar mudanças
firewall-cmd --reload

# Verificar
firewall-cmd --list-all
```

### Passo 8.4: Instalar Fail2Ban (Proteção)

```bash
# Instalar
dnf install -y fail2ban

# Iniciar
systemctl start fail2ban
systemctl enable fail2ban

# Verificar
systemctl status fail2ban
```

---

## 🎯 CHECKLIST PÓS-DEPLOYMENT

```
✅ Servidor AlmaLinux 9 pronto
✅ SSH seguro (sem senha)
✅ PHP 8.1 instalado
✅ MariaDB rodando
✅ Apache rodando
✅ Banco criado e populado
✅ Código em /var/www/esic
✅ Arquivo .env configurado
✅ Permissões corretas
✅ VirtualHost criado
✅ SSL/HTTPS ativo
✅ Certificado Let's Encrypt
✅ Renovação automática SSL
✅ Página carrega sem erros
✅ Login funciona
✅ Logs sem erros críticos
✅ Backup automático configurado
✅ Firewall aberto para serviços
✅ Fail2Ban proteção ativa
```

---

## 🆘 TROUBLESHOOTING RÁPIDO

### Erro: "Connection refused"

```bash
# Verificar se Apache está rodando
systemctl status httpd

# Iniciar se necessário
systemctl start httpd

# Verificar portal
netstat -tlnp | grep 80
```

### Erro: "404 Not Found"

```bash
# Verificar permissões
ls -la /var/www/esic/

# Deve ter proprietário apache
chown -R apache:apache /var/www/esic

# Verificar DocumentRoot no VirtualHost
grep DocumentRoot /etc/httpd/conf.d/esic.conf
```

### Erro: "Database Connection Error"

```bash
# Testar credenciais
mysql -u esic_user -p -e "SELECT 1;"

# Verificar .env
cat /var/www/esic/.env | grep DB_

# Testar conexão PHP
php /var/www/esic/test-db.php
```

### Erro: "SSL Certificate Error"

```bash
# Regenerar certificado
certbot certonly --apache -d seu-dominio.com

# Verificar arquivo
ls -la /etc/letsencrypt/live/seu-dominio.com/

# Reiniciar Apache
systemctl restart httpd
```

---

## 📞 COMANDOS ÚTEIS PARA MONITORAMENTO

```bash
# Ver logs em tempo real
tail -f /var/log/httpd/esic-error.log

# Ver acesso em tempo real
tail -f /var/log/httpd/esic-access.log

# Ver uso de CPU
top

# Ver uso de memória
free -h

# Ver espaço em disco
df -h

# Ver status dos serviços
systemctl status httpd php-fpm mariadb

# Reiniciar todos os serviços
systemctl restart httpd php-fpm mariadb
```

---

## ✨ PRÓXIMAS ETAPAS

1. ✅ Deployment concluído
2. 📊 Monitorar logs por 24 horas
3. 👥 Criar usuários adicionais
4. 📧 Configurar notificações por email (opcional)
5. 📈 Configurar alertas de performance
6. 🔄 Testar procedimento de rollback
7. 📚 Documentar procedimentos internos
8. 👨‍🏫 Treinar usuários

---

**Status:** Pronto para Deploy ✅
**Última atualização:** 27 de Outubro de 2025
**Tempo estimado:** 1-2 horas (primeira vez)
