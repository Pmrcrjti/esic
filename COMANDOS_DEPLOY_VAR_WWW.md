# Comandos Rápidos - Deploy E-SIC em /var/www/html

## 🚀 Instalação Nova (Recomendado)

```bash
# 1. Conectar no servidor via SSH
ssh root@SEU_IP

# 2. Criar diretório
sudo mkdir -p /var/www/html/esic/{uploads,logs,cache,database}

# 3. Upload dos arquivos (do seu PC)
# Via SCP:
scp -r C:\xampp\htdocs\esic\* root@SEU_IP:/tmp/esic/

# Ou via SFTP (FileZilla):
# Host: sftp://SEU_IP | User: root | Port: 22
# Upload para: /tmp/esic/

# 4. Mover para destino final
sudo cp -r /tmp/esic/* /var/www/html/esic/

# 5. Ajustar permissões
sudo chown -R nobody:nobody /var/www/html/esic
sudo find /var/www/html/esic -type d -exec chmod 755 {} \;
sudo find /var/www/html/esic -type f -exec chmod 644 {} \;
sudo chmod 775 /var/www/html/esic/{uploads,logs,cache}

# 6. Configurar banco de dados
sudo nano /var/www/html/esic/app/config/Database.php

# 7. Importar schema
mysql -u esic_user -p esic_db < /var/www/html/esic/database/esic_db.sql

# 8. Criar .htaccess
sudo nano /var/www/html/esic/.htaccess
# (copiar conteúdo do arquivo DEPLOY_VAR_WWW_HTML.md)

# 9. Reiniciar OpenLiteSpeed
sudo systemctl restart lsws

# 10. Testar
curl -I http://SEU_IP/esic/
# ou acessar no navegador
```

---

## 🔄 Migração do Diretório Antigo

Se já tem E-SIC em `/home/rioclaro.rj.gov.br/public_html/esic`:

```bash
# 1. Upload do script de migração
scp migrar-para-var-www.sh root@SEU_IP:/tmp/

# 2. No servidor, dar permissão de execução
chmod +x /tmp/migrar-para-var-www.sh

# 3. Executar script
sudo /tmp/migrar-para-var-www.sh

# 4. Seguir instruções na tela
```

---

## 🌐 Configurar Virtual Host (Subdomínio)

### Via Painel OpenLiteSpeed (Recomendado)

1. Acessar: `https://SEU_IP:7080`
2. Login: admin / senha_admin
3. Virtual Hosts → Add
4. Configurar:
   - **Virtual Host Name:** `esic`
   - **Virtual Host Root:** `/var/www/html/esic/`
   - **Config File:** `/usr/local/lsws/conf/vhosts/esic/vhconf.conf`
   - **Document Root:** `/var/www/html/esic/`
5. Listeners → Add (ou editar Default)
   - **Virtual Host Mappings:**
     - Virtual Host: `esic`
     - Domains: `esic.rioclaro.rj.gov.br`
6. Graceful Restart

### Via Linha de Comando

```bash
# Criar diretório de configuração
sudo mkdir -p /usr/local/lsws/conf/vhosts/esic/html

# Criar arquivo de configuração
sudo nano /usr/local/lsws/conf/vhosts/esic/vhconf.conf
```

Conteúdo:

```apache
docRoot                   /var/www/html/esic
enableGzip                1
enableIpGeo               1

errorlog /usr/local/lsws/logs/$VH_NAME/error.log {
  useServer               0
  logLevel                ERROR
  rollingSize             10M
}

accesslog /usr/local/lsws/logs/$VH_NAME/access.log {
  useServer               0
  logFormat               "%h %l %u %t \"%r\" %>s %b"
  logHeaders              5
  rollingSize             10M
  keepDays                30
}

index  {
  useServer               0
  indexFiles              index.php, index.html
}

scripthandler  {
  add                     lsapi:lsphp82 php
}

rewrite  {
  enable                  1
  autoLoadHtaccess        1
}
```

Editar httpd_config.conf:

```bash
sudo nano /usr/local/lsws/conf/httpd_config.conf
```

Adicionar:

```apache
virtualhost esic {
  vhRoot                  /usr/local/lsws/conf/vhosts/esic/
  configFile              /usr/local/lsws/conf/vhosts/esic/vhconf.conf
  allowSymbolLink         1
  enableScript            1
  restrained              1
  setUIDMode              2
}
```

E no listener Default:

```apache
map                       esic esic.rioclaro.rj.gov.br
```

Reiniciar:

```bash
sudo systemctl restart lsws
```

---

## 🔐 Configurar SSL (Let's Encrypt)

```bash
# Instalar Certbot (se não instalado)
sudo dnf install certbot python3-certbot-apache -y

# Obter certificado para subdomínio
sudo certbot certonly --webroot -w /var/www/html/esic -d esic.rioclaro.rj.gov.br

# Configurar no OpenLiteSpeed Admin Panel:
# - Virtual Hosts > esic > SSL
# - Private Key File: /etc/letsencrypt/live/esic.rioclaro.rj.gov.br/privkey.pem
# - Certificate File: /etc/letsencrypt/live/esic.rioclaro.rj.gov.br/cert.pem
# - Chained Certificate: /etc/letsencrypt/live/esic.rioclaro.rj.gov.br/chain.pem

# Testar renovação automática
sudo certbot renew --dry-run
```

---

## 🔍 Diagnóstico de Problemas

### Tela em Branco

```bash
# Verificar logs PHP
tail -f /var/www/html/esic/logs/error.log

# Verificar logs OpenLiteSpeed
tail -f /usr/local/lsws/logs/error.log

# Ativar display_errors temporariamente
sudo nano /var/www/html/esic/index.php
# Adicionar no início:
# error_reporting(E_ALL);
# ini_set('display_errors', 1);

# Verificar sintaxe PHP
/usr/local/lsws/lsphp82/bin/php -l /var/www/html/esic/index.php
```

### Erro 404

```bash
# Verificar .htaccess
cat /var/www/html/esic/.htaccess

# Verificar permissões
ls -la /var/www/html/esic/

# Testar URL direta
curl -I http://esic.rioclaro.rj.gov.br/index.php

# Verificar se mod_rewrite está ativo no OpenLiteSpeed
# Admin Panel > Configuration > Server > Modules
```

### Erro de Banco de Dados

```bash
# Testar conexão
mysql -u esic_user -p esic_db -e "SELECT 1;"

# Verificar configuração
grep -A 5 "private \$host" /var/www/html/esic/app/config/Database.php

# Verificar se tabelas existem
mysql -u esic_user -p esic_db -e "SHOW TABLES;"
```

### Permissões Incorretas

```bash
# Corrigir todas as permissões
sudo chown -R nobody:nobody /var/www/html/esic
sudo find /var/www/html/esic -type d -exec chmod 755 {} \;
sudo find /var/www/html/esic -type f -exec chmod 644 {} \;
sudo chmod 775 /var/www/html/esic/{uploads,logs,cache}

# SELinux (se ativo)
sudo semanage fcontext -a -t httpd_sys_content_t "/var/www/html/esic(/.*)?"
sudo semanage fcontext -a -t httpd_sys_rw_content_t "/var/www/html/esic/uploads(/.*)?"
sudo restorecon -Rv /var/www/html/esic
```

---

## 📋 Checklist Rápido

- [ ] Criar `/var/www/html/esic`
- [ ] Upload dos arquivos
- [ ] Permissões (755/644/775)
- [ ] Configurar `Database.php`
- [ ] Importar `esic_db.sql`
- [ ] Criar `.htaccess`
- [ ] Virtual Host configurado
- [ ] DNS apontando (se subdomínio)
- [ ] SSL instalado
- [ ] Teste de acesso
- [ ] Login admin funcionando
- [ ] Criar pedido teste

---

## 🔗 URLs de Acesso

**Subdomínio (Recomendado):**

- `https://esic.rioclaro.rj.gov.br`

**Path Alternativo:**

- `https://rioclaro.rj.gov.br/esic`

**Admin Panel OpenLiteSpeed:**

- `https://SEU_IP:7080`

**phpMyAdmin (se instalado):**

- `https://SEU_IP/phpmyadmin`

---

## 📞 Informações de Contato

**Sistema:** E-SIC Rio Claro
**Email:** dalmo@rioclaro.rj.gov.br
**Versão:** 1.0
**Data:** 17/11/2025
