  # 🔍 Diagnóstico - Erro 404 E-SIC

## Problema Atual

**URL:** `rioclaro.rj.gov.br/esic`
**Erro:** "OPS! ESSA PÁGINA NÃO FOI ENCONTRADA"
**Causa:** E-SIC não está instalado ou não está configurado no OpenLiteSpeed

---

## ✅ SOLUÇÃO RÁPIDA - Verificar e Instalar

### 1️⃣ Conectar no Servidor

```bash
ssh root@SEU_IP_VPS
```

### 2️⃣ Verificar se E-SIC Existe

```bash
# Verificar diretório antigo
ls -la /home/rioclaro.rj.gov.br/public_html/esic/

# Verificar diretório novo
ls -la /var/www/html/esic/

# Se nenhum existir, precisa fazer upload dos arquivos
```

### 3️⃣ Se E-SIC NÃO Existe - Fazer Upload

**Do seu PC Windows (PowerShell):**

```powershell
# Navegar até pasta do projeto
cd C:\xampp\htdocs\esic

# Criar pacote
.\criar-pacote-producao-hostinger.ps1

# Upload via SCP
scp -r * root@SEU_IP:/tmp/esic/
```

**No servidor:**

```bash
# Criar diretório
sudo mkdir -p /var/www/html/esic

# Copiar arquivos
sudo cp -r /tmp/esic/* /var/www/html/esic/

# Ajustar permissões
sudo chown -R nobody:nobody /var/www/html/esic
sudo find /var/www/html/esic -type d -exec chmod 755 {} \;
sudo find /var/www/html/esic -type f -exec chmod 644 {} \;
sudo chmod 775 /var/www/html/esic/{uploads,logs,cache}
```

### 4️⃣ Se E-SIC Existe em Diretório Antigo - Migrar

```bash
# Download e executar script de migração
wget https://raw.githubusercontent.com/DalmoVieira/esic/main/migrar-para-var-www.sh -O /tmp/migrar.sh

# Ou copiar do seu PC:
# scp migrar-para-var-www.sh root@SEU_IP:/tmp/

# Dar permissão e executar
chmod +x /tmp/migrar.sh
sudo /tmp/migrar.sh
```

### 5️⃣ Configurar Context no OpenLiteSpeed

**Opção A: Via Painel Admin (Recomendado)**

1. Acessar: `https://SEU_IP:7080`
2. Login: admin / sua_senha
3. **Virtual Hosts** → Selecionar `rioclaro.rj.gov.br`
4. **Context** → Add
5. Configurar:
   - **Type:** Static
   - **URI:** `/esic`
   - **Location:** `/var/www/html/esic/`
   - **Accessible:** Yes
   - **Enable Expires:** Yes
6. **Rewrite** → Add
7. Configurar:
   - **Enable Rewrite:** Yes
   - **Auto Load from .htaccess:** Yes
8. **Graceful Restart**

**Opção B: Via Linha de Comando**

```bash
# Editar configuração do virtual host
sudo nano /usr/local/lsws/conf/vhosts/rioclaro/vhconf.conf
```

Adicionar antes do fechamento do virtual host:

```apache
context /esic {
  type                    NULL
  location                /var/www/html/esic/
  allowBrowse             1
  indexFiles              index.php

  rewrite  {
    enable              1
    autoLoadHtaccess    1
  }

  addDefaultCharset       off

  phpIniOverride  {
    php_admin_value upload_max_filesize 10M
    php_admin_value post_max_size 10M
  }
}
```

Salvar e reiniciar:

```bash
sudo systemctl restart lsws
```

### 6️⃣ Criar .htaccess no E-SIC

```bash
sudo nano /var/www/html/esic/.htaccess
```

Conteúdo:

```apache
# E-SIC - Sistema Eletrônico de Informação ao Cidadão
RewriteEngine On
RewriteBase /esic/

# Bloquear acesso a diretórios sensíveis
RewriteRule ^app/ - [F,L]
RewriteRule ^database/ - [F,L]
RewriteRule ^logs/ - [F,L]
RewriteRule ^\.env - [F,L]

# Permitir arquivos estáticos
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d

# Redirecionar para index.php
RewriteRule ^(.*)$ index.php?/$1 [QSA,L]

# Desabilitar listagem
Options -Indexes

# Proteger arquivos
<FilesMatch "^\.">
    Require all denied
</FilesMatch>

<FilesMatch "\.(env|sql|sh|md)$">
    Require all denied
</FilesMatch>

# PHP Settings
<IfModule mod_php.c>
    php_value upload_max_filesize 10M
    php_value post_max_size 10M
    php_value memory_limit 256M
</IfModule>
```

Ajustar permissões:

```bash
sudo chmod 644 /var/www/html/esic/.htaccess
sudo chown nobody:nobody /var/www/html/esic/.htaccess
```

### 7️⃣ Configurar Banco de Dados

```bash
# Editar configuração
sudo nano /var/www/html/esic/app/config/Database.php
```

Verificar:

```php
private $host = "localhost";
private $db_name = "esic_db";
private $username = "esic_user";
private $password = "SUA_SENHA";
```

### 8️⃣ Importar Banco (se ainda não foi)

```bash
# Verificar se banco existe
mysql -u esic_user -p esic_db -e "SHOW TABLES;"

# Se retornar erro ou vazio, importar:
mysql -u esic_user -p esic_db < /var/www/html/esic/database/esic_db.sql
```

### 9️⃣ Testar Configuração

```bash
# Verificar sintaxe PHP
/usr/local/lsws/lsphp82/bin/php -l /var/www/html/esic/index.php

# Verificar permissões
ls -la /var/www/html/esic/

# Testar acesso direto
curl -I http://rioclaro.rj.gov.br/esic/index.php

# Ver logs de erro
tail -f /var/www/html/esic/logs/error.log
tail -f /usr/local/lsws/logs/error.log
```

### 🔟 Reiniciar Servidor Web

```bash
sudo systemctl restart lsws
```

### 1️⃣1️⃣ Testar no Navegador

Acessar: `http://rioclaro.rj.gov.br/esic`

---

## 🐛 Se Ainda Não Funcionar

### Verificar .htaccess do WordPress

```bash
# Ver conteúdo
cat /home/rioclaro.rj.gov.br/public_html/.htaccess
```

Se tiver regras do WordPress, adicionar ANTES delas:

```apache
# Excluir /esic das regras do WordPress
RewriteRule ^esic(/.*)?$ - [L]
```

Exemplo completo:

```apache
# BEGIN WordPress
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteBase /

# ADICIONAR ESTA LINHA:
RewriteRule ^esic(/.*)?$ - [L]

RewriteRule ^index\.php$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /index.php [L]
</IfModule>
# END WordPress
```

### Verificar Configuração do Virtual Host

```bash
# Ver configuração do site principal
cat /usr/local/lsws/conf/vhosts/rioclaro/vhconf.conf

# Procurar por:
grep -A 10 "docRoot" /usr/local/lsws/conf/vhosts/rioclaro/vhconf.conf
```

O `docRoot` deve ser: `/home/rioclaro.rj.gov.br/public_html`

### Logs Detalhados

```bash
# Habilitar debug no OpenLiteSpeed
# Admin Panel > Server > Log > Debug Level = HIGH

# Ver logs em tempo real
tail -f /usr/local/lsws/logs/error.log

# Depois de testar, voltar Debug Level para MEDIUM
```

---

## 📋 Checklist de Verificação

Marque cada item conforme for completando:

- [ ] E-SIC existe em `/var/www/html/esic/`
- [ ] Permissões: nobody:nobody, 755/644
- [ ] `.htaccess` existe em `/var/www/html/esic/.htaccess`
- [ ] Context `/esic` configurado no OpenLiteSpeed
- [ ] `Database.php` configurado corretamente
- [ ] Banco `esic_db` importado com tabelas
- [ ] WordPress `.htaccess` não bloqueia `/esic`
- [ ] OpenLiteSpeed reiniciado
- [ ] Logs não mostram erros
- [ ] Acesso funciona: `rioclaro.rj.gov.br/esic`

---

## 🎯 Solução Alternativa: Usar Subdomínio

Se continuar com problemas, recomendo usar subdomínio (evita conflitos):

```bash
# Criar Virtual Host separado
# Ver: DEPLOY_VAR_WWW_HTML.md seção "Configurar Virtual Host"
```

Acessar como: `esic.rioclaro.rj.gov.br`

---

## 📞 Suporte

Se precisar de ajuda, me envie:

```bash
# Coletar informações para diagnóstico
echo "=== Estrutura de Diretórios ===" > diagnostico.txt
ls -la /var/www/html/esic/ >> diagnostico.txt
echo "" >> diagnostico.txt
echo "=== Permissões ===" >> diagnostico.txt
ls -ld /var/www/html/esic >> diagnostico.txt
echo "" >> diagnostico.txt
echo "=== Banco de Dados ===" >> diagnostico.txt
mysql -u esic_user -p esic_db -e "SHOW TABLES;" >> diagnostico.txt 2>&1
echo "" >> diagnostico.txt
echo "=== Logs Recentes ===" >> diagnostico.txt
tail -20 /usr/local/lsws/logs/error.log >> diagnostico.txt
echo "" >> diagnostico.txt
echo "=== Configuração VHost ===" >> diagnostico.txt
cat /usr/local/lsws/conf/vhosts/rioclaro/vhconf.conf >> diagnostico.txt

# Enviar arquivo diagnostico.txt
```

**Email:** dalmo@rioclaro.rj.gov.br
