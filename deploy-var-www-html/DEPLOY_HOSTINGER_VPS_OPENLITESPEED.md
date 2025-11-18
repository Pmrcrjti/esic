,# 🚀 DEPLOY E-SIC - HOSTINGER VPS (AlmaLinux 9 + OpenLiteSpeed)

## Guia Completo para VPS Hostinger

**Caminho de instalação:** `/home/rioclaro.rj.gov.br/public_html/esic`

---

## 📋 INFORMAÇÕES DO AMBIENTE

- **Servidor:** VPS Hostinger
- **Sistema Operacional:** AlmaLinux 9
- **Servidor Web:** OpenLiteSpeed (já instalado com WordPress)
- **PHP:** 8.2 (lsphp82)
- **Banco de Dados:** MariaDB 10.5+
- **Domínio:** rioclaro.rj.gov.br
- **WordPress:** /home/rioclaro.rj.gov.br/ (já instalado)
- **E-SIC:** /home/rioclaro.rj.gov.br/public_html/esic (novo)

---

## 🎯 PASSO 1: VERIFICAR AMBIENTE EXISTENTE

### 1.1. Conectar via SSH

```bash
# No PowerShell do Windows
ssh root@srv1018505.hstgr.cloud
```

### 1.2. Verificar Estrutura Existente

```bash
# Ver estrutura atual
ls -la /home/rioclaro.rj.gov.br/

# Verificar se WordPress está funcionando
ls -la /home/rioclaro.rj.gov.br/public_html/

# Verificar proprietário dos arquivos
ls -ld /home/rioclaro.rj.gov.br/
```

### 1.3. Verificar Serviços em Execução

```bash
# OpenLiteSpeed deve estar rodando
sudo systemctl status lsws

# MariaDB deve estar rodando
sudo systemctl status mariadb

# Verificar PHP
/usr/local/lsws/lsphp82/bin/php -v
```

**IMPORTANTE:** Como o WordPress já está instalado, o OpenLiteSpeed, PHP e MariaDB já devem estar configurados. Vamos apenas adicionar o E-SIC como um subdiretório.

---

## 🎯 PASSO 2: VERIFICAR OPENLITESPEED E PHP (Já Instalados)

Como o WordPress já está funcionando, o OpenLiteSpeed e PHP já estão instalados. Vamos apenas verificar:

```bash
# Verificar versão do OpenLiteSpeed
sudo /usr/local/lsws/bin/lswsctrl version

# Verificar PHP instalado
/usr/local/lsws/lsphp82/bin/php -v

# Verificar módulos PHP necessários
/usr/local/lsws/lsphp82/bin/php -m | grep -E 'mysqli|pdo_mysql|mbstring|json|curl'
```

**Se algum módulo PHP estiver faltando:**

```bash
sudo dnf install -y lsphp82-mysqlnd lsphp82-mbstring lsphp82-json lsphp82-curl
sudo systemctl restart lsws
```

---

## 🎯 PASSO 3: CRIAR BANCO DE DADOS PARA O E-SIC

O MariaDB já está instalado (usado pelo WordPress). Vamos apenas criar um novo banco para o E-SIC:

```bash
sudo mysql -u root -p
```

**Executar no MySQL:**

```sql
CREATE DATABASE esic_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'esic_user'@'localhost' IDENTIFIED BY 'SuaSenhaSegura123!@#';
GRANT ALL PRIVILEGES ON esic_db.* TO 'esic_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

---

## 🎯 PASSO 4: CRIAR DIRETÓRIO DO E-SIC

### 4.1. Criar Subdiretório para o E-SIC

```bash
# Verificar proprietário atual do WordPress
ls -ld /home/rioclaro.rj.gov.br/public_html/

# Criar diretório esic (ajuste o caminho se necessário)
sudo mkdir -p /home/rioclaro.rj.gov.br/public_html/esic

# Manter o mesmo proprietário do WordPress
# Substitua USER:GROUP pelo proprietário mostrado acima
sudo chown -R nobody:nobody /home/rioclaro.rj.gov.br/public_html/esic
sudo chmod 755 /home/rioclaro.rj.gov.br/public_html/esic
```

**NOTA:** O WordPress normalmente usa `nobody:nobody` no OpenLiteSpeed. Confirme com `ls -ld /home/rioclaro.rj.gov.br/public_html/`

---

## ⚠️ IMPORTANTE: COEXISTÊNCIA COM WORDPRESS

### Estrutura de URLs:

- **WordPress:** `https://rioclaro.rj.gov.br/` (raiz do site)
- **E-SIC:** `https://rioclaro.rj.gov.br/esic/` (subdiretório)

### Configuração:

1. O WordPress já tem seu próprio `.htaccess` na raiz (`/home/rioclaro.rj.gov.br/public_html/`)
2. O E-SIC terá seu próprio `.htaccess` em (`/home/rioclaro.rj.gov.br/public_html/esic/`)
3. Os dois sistemas funcionam de forma independente
4. O Virtual Host do OpenLiteSpeed já está configurado para o WordPress

### Não é necessário:

- ❌ Criar novo Virtual Host (use o existente do WordPress)
- ❌ Modificar configuração do OpenLiteSpeed
- ❌ Alterar o `.htaccess` do WordPress

### É necessário apenas:

- ✅ Criar o diretório `/esic/`
- ✅ Fazer upload dos arquivos do E-SIC
- ✅ Criar `.htaccess` específico do E-SIC
- ✅ Criar banco de dados separado para o E-SIC
- ✅ Configurar permissões corretas

---

## 🎯 PASSO 5: FAZER UPLOAD DOS ARQUIVOS

### Opção A: Via Git (Recomendado)

```bash
# Clonar repositório diretamente no servidor
cd /tmp
git clone https://github.com/DalmoVieira/esic.git

# Mover arquivos para o local correto
sudo cp -r /tmp/esic/* /home/rioclaro.rj.gov.br/public_html/esic/
sudo rm -rf /tmp/esic
```

### Opção B: Via SCP (do seu computador Windows)

```powershell
# No PowerShell do Windows
scp -r C:\xampp\htdocs\esic\* root@seu-ip-vps:/home/rioclaro.rj.gov.br/public_html/esic/
```

### Opção C: Via FTP/SFTP (FileZilla)

1. Conectar via SFTP
2. Host: `seu-ip-vps`
3. Porta: 22
4. Upload dos arquivos para `/home/rioclaro.rj.gov.br/public_html/esic/`

---

## 🎯 PASSO 6: CONFIGURAR PERMISSÕES

```bash
# Ir para o diretório
cd /home/rioclaro.rj.gov.br/public_html/esic

# Definir proprietário (nobody:nobody no AlmaLinux 9)
sudo chown -R nobody:nobody .

# Permissões de diretórios
sudo find . -type d -exec chmod 755 {} \;

# Permissões de arquivos
sudo find . -type f -exec chmod 644 {} \;

# Permissões especiais para uploads e logs
sudo mkdir -p uploads logs
sudo chmod 775 uploads logs
sudo chown -R nobody:nobody uploads logs
```

---

## 🎯 PASSO 7: CONFIGURAR BANCO DE DADOS NO SISTEMA

### 7.1. Editar Arquivo de Configuração

```bash
sudo nano /home/rioclaro.rj.gov.br/public_html/esic/app/config/Database.php
```

**Ajustar credenciais:**

```php
<?php
class Database {
    private $host = "localhost";
    private $db_name = "esic_db";
    private $username = "esic_user";
    private $password = "SuaSenhaSegura123!@#";
    private $charset = "utf8mb4";

    // ... resto do código
}
```

### 7.2. Importar Estrutura do Banco

```bash
# Identificar qual arquivo SQL usar
ls -la /home/rioclaro.rj.gov.br/public_html/esic/database/

# Importar (ajuste o nome do arquivo conforme necessário)
mysql -u esic_user -p esic_db < /home/rioclaro.rj.gov.br/public_html/esic/database/esic_schema.sql

# OU se for o schema_novo.sql
mysql -u esic_user -p esic_db < /home/rioclaro.rj.gov.br/public_html/esic/database/schema_novo.sql
```

---

## 🎯 PASSO 8: VERIFICAR CONFIGURAÇÃO DO OPENLITESPEED

Como o WordPress já está funcionando, o Virtual Host já está configurado corretamente. **NÃO É NECESSÁRIO** criar um novo Virtual Host.

### 8.1. Verificar Virtual Host Existente (Opcional)

Acesse o painel admin apenas para confirmar:

```
URL: https://seu-ip-vps:7080
Usuário: admin
Senha: [senha do WordPress]
```

### 8.2. Confirmar Configuração

No painel, vá em **Virtual Hosts** e verifique:

- ✅ Virtual Host do WordPress existe
- ✅ Document Root aponta para `/home/rioclaro.rj.gov.br/public_html/`
- ✅ Domain Name inclui `rioclaro.rj.gov.br`

**O E-SIC funcionará automaticamente como subdiretório** (`/esic/`) dentro do Document Root do WordPress.

### 8.3. Nenhuma Mudança Necessária

O OpenLiteSpeed já está configurado para servir todo o conteúdo de `/home/rioclaro.rj.gov.br/public_html/`, incluindo subdiretórios como `/esic/`.

---

## 🎯 PASSO 9: CRIAR .htaccess PARA O E-SIC

### 9.1. Criar Arquivo

```bash
sudo nano /home/rioclaro.rj.gov.br/public_html/esic/.htaccess
```

### 9.2. Conteúdo

**IMPORTANTE:** Como o E-SIC está em um subdiretório do WordPress, a configuração do .htaccess deve ser adaptada:

```apache
# E-SIC - Configuração OpenLiteSpeed
# Instalado em subdiretório do WordPress
# /home/rioclaro.rj.gov.br/public_html/esic/

# ===== REWRITE RULES =====
<IfModule mod_rewrite.c>
    RewriteEngine On

    # Base do E-SIC (subdiretório)
    RewriteBase /esic/

    # Redirecionar para HTTPS (após configurar SSL)
    # RewriteCond %{HTTPS} off
    # RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

    # Bloquear acesso a arquivos/diretórios sensíveis
    RewriteRule ^app/ - [F,L]
    RewriteRule ^database/ - [F,L]
    RewriteRule ^config/ - [F,L]
    RewriteRule ^vendor/ - [F,L]
    RewriteRule ^\.env - [F,L]
    RewriteRule ^\.git - [F,L]

    # Remover .php das URLs (opcional)
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME}\.php -f
    RewriteRule ^(.+)$ $1.php [L]

    # Redirecionar tudo que não existir para index.php
    # IMPORTANTE: Não interferir com o WordPress
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
</IfModule>

# ===== SEGURANÇA =====

# Bloquear listagem de diretórios
Options -Indexes

# Bloquear acesso a arquivos sensíveis
<FilesMatch "\.(env|sql|md|json|lock|sh|yml|yaml|log)$">
    Require all denied
</FilesMatch>

<FilesMatch "^\.">
    Require all denied
</FilesMatch>

# ===== PHP SETTINGS =====

<IfModule mod_php.c>
    php_value upload_max_filesize 50M
    php_value post_max_size 50M
    php_value memory_limit 256M
    php_value max_execution_time 300
    php_value max_input_time 300
</IfModule>

# ===== ÍNDICE PADRÃO =====
DirectoryIndex index.php login.php index.html

# ===== CACHE (Arquivos Estáticos) =====
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/svg+xml "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType application/font-woff2 "access plus 1 year"
</IfModule>

# ===== COMPRESSÃO =====
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript application/json
</IfModule>
```

### 9.3. Definir Permissões

```bash
sudo chmod 644 /home/rioclaro.rj.gov.br/public_html/esic/.htaccess
sudo chown nobody:nobody /home/rioclaro.rj.gov.br/public_html/esic/.htaccess
```

---

## 🎯 PASSO 10: CONFIGURAR FIREWALL

```bash
# Verificar status
sudo firewall-cmd --state

# Permitir HTTP e HTTPS
sudo firewall-cmd --permanent --add-service=http
sudo firewall-cmd --permanent --add-service=https

# Permitir painel admin do OpenLiteSpeed (porta 7080)
sudo firewall-cmd --permanent --add-port=7080/tcp

# Permitir SSH (se não estiver)
sudo firewall-cmd --permanent --add-service=ssh

# Recarregar firewall
sudo firewall-cmd --reload

# Verificar regras
sudo firewall-cmd --list-all
```

---

## 🎯 PASSO 11: CONFIGURAR SELINUX

```bash
# Verificar status
sudo getenforce
# Resultado: Enforcing

# Configurar contexto correto
sudo semanage fcontext -a -t httpd_sys_content_t "/home/rioclaro.rj.gov.br/public_html(/.*)?"
sudo semanage fcontext -a -t httpd_sys_rw_content_t "/home/rioclaro.rj.gov.br/public_html/esic/uploads(/.*)?"
sudo semanage fcontext -a -t httpd_sys_rw_content_t "/home/rioclaro.rj.gov.br/public_html/esic/logs(/.*)?"

# Aplicar contexto
sudo restorecon -Rv /home/rioclaro.rj.gov.br

# Permitir conexões de rede
sudo setsebool -P httpd_can_network_connect 1
sudo setsebool -P httpd_can_network_connect_db 1
sudo setsebool -P httpd_unified 1
```

---

## 🎯 PASSO 12: TESTAR O SISTEMA

### 12.1. Verificar Serviços

```bash
# OpenLiteSpeed
sudo systemctl status lsws

# MariaDB
sudo systemctl status mariadb

# PHP
/usr/local/lsws/lsphp82/bin/php -v
```

### 12.2. Testar no Navegador

```
http://seu-ip-vps/esic/
http://rioclaro.rj.gov.br/esic/
```

### 12.3. Verificar Logs

```bash
# Logs do OpenLiteSpeed
sudo tail -f /usr/local/lsws/logs/error.log

# Logs do Virtual Host
sudo tail -f /usr/local/lsws/logs/rioclaro-error.log

# Logs PHP
sudo tail -f /usr/local/lsws/logs/stderr.log
```

---

## 🎯 PASSO 13: CONFIGURAR SSL/HTTPS (CERTBOT)

### 13.1. Instalar Certbot

```bash
sudo dnf install -y certbot
```

### 13.2. Obter Certificado

```bash
# Parar temporariamente o OpenLiteSpeed
sudo systemctl stop lsws

# Obter certificado
sudo certbot certonly --standalone \
    -d rioclaro.rj.gov.br \
    -d www.rioclaro.rj.gov.br \
    --agree-tos \
    --email seu-email@rioclaro.rj.gov.br

# Iniciar OpenLiteSpeed novamente
sudo systemctl start lsws
```

### 13.3. Configurar SSL no Painel Admin

#### Passo 1: Criar Listener HTTPS

**Listeners → Add**

- **Listener Name:** `SSL`
- **IP Address:** `ANY`
- **Port:** `443`
- **Secure:** `Yes`
- Click **Save**

#### Passo 2: Configurar SSL

Clique no listener **SSL** criado, aba **SSL**:

- **SSL Private Key:** `/etc/letsencrypt/live/rioclaro.rj.gov.br/privkey.pem`
- **SSL Certificate:** `/etc/letsencrypt/live/rioclaro.rj.gov.br/fullchain.pem`
- **Chained Certificate:** `Yes`
- **SSL Protocol:** `TLSv1.2, TLSv1.3`
- Click **Save**

#### Passo 3: Mapear Virtual Host

No listener **SSL**, seção **Virtual Host Mappings**, clique **Add**:

- **Virtual Host:** `rioclaro`
- **Domains:** `rioclaro.rj.gov.br, www.rioclaro.rj.gov.br`
- Click **Save**

#### Passo 4: Graceful Restart

### 13.4. Ativar Redirecionamento HTTPS no .htaccess

```bash
sudo nano /home/rioclaro.rj.gov.br/public_html/esic/.htaccess
```

**Descomentar as linhas:**

```apache
# Redirecionar para HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

### 13.5. Renovação Automática

```bash
# Testar renovação
sudo certbot renew --dry-run

# Adicionar ao crontab
sudo crontab -e
```

**Adicionar linha:**

```
0 3 * * * certbot renew --quiet --post-hook "systemctl reload lsws"
```

---

## 🎯 PASSO 14: OTIMIZAÇÕES DE PERFORMANCE

### 14.1. Configurar PHP OPcache

```bash
sudo nano /usr/local/lsws/lsphp82/etc/php.d/10-opcache.ini
```

**Conteúdo:**

```ini
[opcache]
opcache.enable=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=10000
opcache.revalidate_freq=60
opcache.fast_shutdown=1
opcache.enable_cli=1
```

### 14.2. Configurar LiteSpeed Cache

No Painel Admin:

- **Server Configuration → Modules**
- **Add:** `cache`
- **Enable Cache:** `Yes`

### 14.3. Reiniciar

```bash
sudo systemctl restart lsws
```

---

## 🎯 PASSO 15: BACKUP AUTOMATIZADO

### 15.1. Criar Script de Backup

```bash
sudo nano /usr/local/bin/backup-esic.sh
```

**Conteúdo:**

```bash
#!/bin/bash
# Backup E-SIC - Hostinger VPS

BACKUP_DIR="/backup/esic"
DATE=$(date +%Y%m%d_%H%M%S)
SITE_DIR="/home/rioclaro.rj.gov.br/public_html/esic"

# Criar diretório de backup
mkdir -p $BACKUP_DIR

# Backup dos arquivos
echo "Fazendo backup dos arquivos..."
tar -czf $BACKUP_DIR/esic-files-$DATE.tar.gz -C $SITE_DIR .

# Backup do banco de dados
echo "Fazendo backup do banco de dados..."
mysqldump -u esic_user -p'SuaSenhaSegura123!@#' esic_db > $BACKUP_DIR/esic-db-$DATE.sql
gzip $BACKUP_DIR/esic-db-$DATE.sql

# Manter apenas últimos 7 dias
find $BACKUP_DIR -name "esic-*" -mtime +7 -delete

echo "Backup concluído: $DATE"
echo "Localização: $BACKUP_DIR"
```

### 15.2. Dar Permissão

```bash
sudo chmod +x /usr/local/bin/backup-esic.sh
```

### 15.3. Agendar Backup Diário

```bash
sudo crontab -e
```

**Adicionar:**

```
0 2 * * * /usr/local/bin/backup-esic.sh >> /var/log/backup-esic.log 2>&1
```

---

## 📊 MONITORAMENTO E MANUTENÇÃO

### Verificar Status

```bash
# Status geral
sudo systemctl status lsws
sudo systemctl status mariadb

# Uso de recursos
htop
df -h

# Logs em tempo real
sudo tail -f /usr/local/lsws/logs/error.log
sudo tail -f /usr/local/lsws/logs/access.log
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

## 🔒 CHECKLIST DE SEGURANÇA

- [ ] Firewall configurado (portas 80, 443, 7080, 22)
- [ ] SELinux ativado e configurado
- [ ] SSL/HTTPS configurado e funcionando
- [ ] Senha forte para admin OpenLiteSpeed
- [ ] Senha forte para banco de dados
- [ ] Backup automatizado configurado
- [ ] Logs sendo monitorados
- [ ] Permissões de arquivo corretas (755/644)
- [ ] Diretórios sensíveis bloqueados
- [ ] .htaccess protegendo arquivos sensíveis
- [ ] Renovação automática SSL configurada

---

## 🆘 TROUBLESHOOTING

### Erro 404

```bash
# Verificar Virtual Host
cat /usr/local/lsws/conf/vhosts/rioclaro/vhconf.conf

# Verificar logs
sudo tail -50 /usr/local/lsws/logs/error.log
```

### Erro 403 (Permissão Negada)

```bash
# Ajustar permissões
sudo chown -R nobody:nobody /home/rioclaro.rj.gov.br/public_html/esic
sudo find /home/rioclaro.rj.gov.br/public_html/esic -type d -exec chmod 755 {} \;
sudo find /home/rioclaro.rj.gov.br/public_html/esic -type f -exec chmod 644 {} \;

# Verificar SELinux
sudo tail -50 /var/log/audit/audit.log | grep denied
```

### Erro 500 (Erro Interno)

```bash
# Ver logs de erro PHP
sudo tail -50 /usr/local/lsws/logs/stderr.log

# Verificar sintaxe PHP
/usr/local/lsws/lsphp82/bin/php -l /home/rioclaro.rj.gov.br/public_html/esic/index.php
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

### Painel Admin não Abre

```bash
# Verificar se porta 7080 está aberta
sudo firewall-cmd --list-ports

# Adicionar se necessário
sudo firewall-cmd --permanent --add-port=7080/tcp
sudo firewall-cmd --reload
```

---

## ✅ CHECKLIST FINAL

```
☑ VPS atualizado
☑ OpenLiteSpeed instalado e rodando
☑ PHP 8.2 instalado
☑ MariaDB instalado e configurado
☑ Banco de dados criado e importado
☑ Arquivos enviados para /home/rioclaro.rj.gov.br/public_html/esic
☑ Permissões configuradas
☑ Virtual Host criado no OpenLiteSpeed
☑ .htaccess criado
☑ Firewall configurado
☑ SELinux configurado
☑ SSL/HTTPS ativo
☑ Backup automatizado
☑ Sistema testado e funcionando
```

---

## 🎉 RESULTADO ESPERADO

Após seguir este guia, você terá:

- ✅ **https://rioclaro.rj.gov.br/esic/** funcionando
- ✅ SSL/HTTPS ativo e seguro
- ✅ Banco de dados conectado
- ✅ Sistema de backup automático
- ✅ Performance otimizada com OpenLiteSpeed
- ✅ Logs monitorados
- ✅ Segurança configurada

---

## 📞 SUPORTE

- **OpenLiteSpeed Docs:** https://openlitespeed.org/kb/
- **Hostinger Support:** https://www.hostinger.com/support
- **Email:** cpdinfo@rioclaro.rj.gov.br

---

**Desenvolvido para Prefeitura Municipal de Rio Claro - RJ**

_Última atualização: 06 de Novembro de 2025_
_Versão: 1.0.0_
