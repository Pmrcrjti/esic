# DIFERENÇAS ENTRE APACHE .HTACCESS E OPENLITESPEED

## 🔄 COMPATIBILIDADE GERAL
OpenLiteSpeed tem **compatibilidade parcial** com .htaccess do Apache, mas há diferenças importantes.

## ✅ FUNCIONA IGUAL NO LITESPEED
```apache
# Rewrite Rules
RewriteEngine On
RewriteBase /
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Controle de Acesso
<Files "*.sql">
    Require all denied
</Files>

# Redirecionamentos
RedirectMatch 404 /config/

# Opções básicas
Options -Indexes
DirectoryIndex index.php
```

## ⚠️ FUNCIONA COM LIMITAÇÕES
```apache
# Headers - podem precisar de configuração adicional no LiteSpeed
<IfModule mod_headers.c>
    Header always set X-Frame-Options "DENY"
</IfModule>

# Expires - funciona, mas LiteSpeed tem cache nativo melhor
<IfModule mod_expires.c>
    ExpiresActive On
</IfModule>

# Deflate - funciona, mas LiteSpeed tem compressão nativa
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html
</IfModule>
```

## ❌ NÃO FUNCIONA / PROBLEMAS
```apache
# Algumas configurações PHP podem não funcionar via .htaccess
php_admin_value disable_functions "exec,system"

# Módulos específicos do Apache
<IfModule mod_security.c>
    # Configurações ModSecurity
</IfModule>

# Algumas variáveis de ambiente podem não funcionar igual
SetEnvIf Request_URI "\.pdf$" no-cache
```

## 🚀 RECOMENDAÇÕES PARA LITESPEED

### 1. Use o arquivo `.htaccess-litespeed` criado
```bash
# No servidor, copie o arquivo correto
cp .htaccess-litespeed .htaccess
```

### 2. Configurações no LiteSpeed Admin Panel
```
Actions > Virtual Hosts > Configurações:
- Enable Rewrite: Yes
- Auto Load from .htaccess: Yes
- Extra Headers: Configurar headers de segurança
- Cache: Enable LiteSpeed Cache
- Compression: Enable Brotli + Gzip
```

### 3. Configurações PHP via php.ini (preferível)
```ini
; /usr/local/lsws/lsphp81/etc/php/8.1/litespeed/php.ini
upload_max_filesize = 20M
post_max_size = 25M
max_execution_time = 300
memory_limit = 512M
disable_functions = exec,passthru,shell_exec,system
```

### 4. Configurações de Cache Nativas
```
LiteSpeed Cache Settings:
- Enable Object Cache
- Enable Browser Cache
- Enable CSS/JS Minification
- Enable Image Optimization
```

## 📋 CHECKLIST DE MIGRAÇÃO

### Antes do Deploy:
- [ ] Arquivo `.htaccess-litespeed` criado
- [ ] Configurações de segurança verificadas
- [ ] Limites PHP ajustados
- [ ] Cache configurado

### Durante o Deploy:
- [ ] Backup do .htaccess atual
- [ ] Copiar .htaccess-litespeed para .htaccess
- [ ] Testar rewrite rules
- [ ] Verificar headers de segurança

### Após o Deploy:
- [ ] Testar URLs limpas
- [ ] Verificar HTTPS redirect
- [ ] Confirmar cache funcionando
- [ ] Validar segurança (headers)

## 🔧 COMANDOS ÚTEIS NO SERVIDOR

```bash
# Testar configuração LiteSpeed
sudo /usr/local/lsws/bin/lshttpd -t

# Reiniciar LiteSpeed
sudo systemctl restart lsws

# Ver logs
sudo tail -f /usr/local/lsws/logs/error.log

# Verificar se rewrite está funcionando
curl -I https://rioclaro.rj.gov.br/esic/login
```

## 📊 PERFORMANCE ESPERADA
Com LiteSpeed configurado corretamente:
- **+50% mais rápido** que Apache
- **Menos uso de memória**
- **Cache nativo** mais eficiente
- **Compressão Brotli** melhor que Gzip

## 🔐 SEGURANÇA ADICIONAL

### Headers que podem precisar de configuração manual:
```
X-Frame-Options: DENY
X-XSS-Protection: 1; mode=block
X-Content-Type-Options: nosniff
Strict-Transport-Security: max-age=31536000
Content-Security-Policy: default-src 'self'
```

### Configurar via LiteSpeed Admin:
1. Virtual Hosts > Script Handler
2. Actions > Response Headers
3. Security > Access Control

## 📝 ARQUIVO FINAL PARA DEPLOY
Use o arquivo `.htaccess-litespeed` que foi criado - ele é otimizado para OpenLiteSpeed.
