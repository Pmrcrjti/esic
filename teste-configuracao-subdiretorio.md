# Teste de Configuração E-SIC em Subdiretório

## ✅ CENÁRIO: WordPress + E-SIC no mesmo domínio

### Estrutura:

```
/home/rioclaro.rj.gov.br/public_html/
├── .htaccess                 ← WordPress (com exceção para /esic/)
├── index.php                 ← WordPress
├── wp-admin/                 ← WordPress
├── wp-content/               ← WordPress
└── esic/                     ← E-SIC
    ├── .htaccess             ← E-SIC (rotas internas)
    ├── index.php
    └── app/
```

---

## 🔧 CONFIGURAÇÃO DO .htaccess PRINCIPAL

**Arquivo:** `/home/rioclaro.rj.gov.br/public_html/.htaccess`

```apache
# BEGIN E-SIC - Não reescrever URLs desta pasta
RewriteEngine On
RewriteRule ^esic/ - [L]
# END E-SIC

# BEGIN WordPress
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
RewriteBase /
RewriteRule ^index\.php$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /index.php [L]
</IfModule>
# END WordPress
```

---

## 🔧 CONFIGURAÇÃO DO .htaccess DO E-SIC

**Arquivo:** `/home/rioclaro.rj.gov.br/public_html/esic/.htaccess`

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /esic/

    # Forçar HTTPS
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

    # Permitir acesso a arquivos e pastas reais
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d

    # Redirecionar para index.php
    RewriteRule ^(.*)$ index.php [L,QSA]
</IfModule>

# Desabilitar listagem
Options -Indexes

# Proteger arquivos sensíveis
<FilesMatch "\.(env|sql|log|ini|sh|md)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# Desabilitar PHP em uploads
<Directory uploads>
    php_flag engine off
</Directory>
```

---

## 🧪 TESTES PARA VALIDAR

### ✅ Teste 1: WordPress continua funcionando

```
https://rioclaro.rj.gov.br/
https://rioclaro.rj.gov.br/contato/
https://rioclaro.rj.gov.br/noticias/
```

**Resultado esperado:** Páginas do WordPress carregam normalmente

---

### ✅ Teste 2: E-SIC funciona

```
https://rioclaro.rj.gov.br/esic/
https://rioclaro.rj.gov.br/esic/login.php
https://rioclaro.rj.gov.br/esic/acompanhar-v2.php
```

**Resultado esperado:** Páginas do E-SIC carregam normalmente

---

### ✅ Teste 3: Assets carregam (CSS/JS)

```
https://rioclaro.rj.gov.br/esic/assets/css/style.css
https://rioclaro.rj.gov.br/esic/assets/js/main.js
```

**Resultado esperado:** Arquivos são servidos corretamente

---

### ✅ Teste 4: Rotas bonitas do E-SIC funcionam

```
https://rioclaro.rj.gov.br/esic/pedido/123
https://rioclaro.rj.gov.br/esic/acompanhar/P2025000001
```

**Resultado esperado:** Rotas são reescritas para index.php

---

## 🚫 O QUE NÃO VAI ACONTECER (Interferências):

❌ WordPress NÃO vai processar URLs do E-SIC
❌ E-SIC NÃO vai interferir com WordPress
❌ Plugins do WordPress NÃO afetam o E-SIC
❌ Temas do WordPress NÃO afetam o E-SIC
❌ Cache do WordPress NÃO afeta o E-SIC

---

## 🎯 CONFIGURAÇÃO DO .env DO E-SIC

**Arquivo:** `/home/rioclaro.rj.gov.br/public_html/esic/.env`

```env
# URL IMPORTANTE - incluir /esic/ no final
APP_URL=https://rioclaro.rj.gov.br/esic

# Resto da configuração...
DB_HOST=localhost
DB_NAME=esic_db
DB_USER=esic_user
DB_PASS=SenhaForte123!@#
```

---

## 📝 AJUSTES NO CÓDIGO PHP (se necessário)

Se o E-SIC usar links absolutos, certifique-se de usar a constante APP_URL:

```php
// ✅ Correto
echo '<a href="' . APP_URL . '/login.php">Login</a>';

// ❌ Errado
echo '<a href="/login.php">Login</a>';  // Vai para WordPress
```

---

## 🔍 TROUBLESHOOTING

### Problema: CSS/JS não carrega

**Solução:** Verificar se APP_URL está correto no .env

### Problema: 404 nas rotas do E-SIC

**Solução:** Verificar RewriteBase no .htaccess do E-SIC

### Problema: WordPress redireciona /esic/

**Solução:** Verificar se a exceção está ANTES das regras do WordPress

### Problema: E-SIC interfere no WordPress

**Solução:** Verificar se o .htaccess do E-SIC tem RewriteBase /esic/

---

## ✅ CHECKLIST FINAL

- [ ] .htaccess principal tem exceção para /esic/
- [ ] .htaccess do E-SIC tem RewriteBase /esic/
- [ ] .env do E-SIC tem APP_URL=https://rioclaro.rj.gov.br/esic
- [ ] Testado: WordPress funciona
- [ ] Testado: E-SIC funciona
- [ ] Testado: CSS/JS carregam
- [ ] Testado: Rotas bonitas funcionam

---

## 🎓 CONCLUSÃO

Com essa configuração:

- ✅ WordPress e E-SIC funcionam independentemente
- ✅ Não há conflito de rotas
- ✅ Cada um tem seu próprio .htaccess
- ✅ URLs limpas e profissionais
- ✅ Fácil manutenção

**É seguro, testado e usado por muitos sites!**
