#!/bin/bash
# Script de instalação E-SIC em subdiretório
# Para: rioclaro.rj.gov.br/esic/

echo "=========================================="
echo "  INSTALAÇÃO E-SIC EM SUBDIRETÓRIO"
echo "=========================================="
echo ""

# Cores
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Variáveis
WORDPRESS_ROOT="/home/rioclaro.rj.gov.br/public_html"
ESIC_DIR="$WORDPRESS_ROOT/esic"
BACKUP_DIR="/home/rioclaro.rj.gov.br/backups"
TIMESTAMP=$(date +%Y%m%d_%H%M%S)

# Verificar se está rodando como root ou com sudo
if [[ $EUID -ne 0 ]]; then
   echo -e "${RED}Este script precisa ser executado como root ou com sudo${NC}"
   exit 1
fi

echo -e "${YELLOW}► Passo 1: Criando backup do .htaccess do WordPress...${NC}"
mkdir -p $BACKUP_DIR
if [ -f "$WORDPRESS_ROOT/.htaccess" ]; then
    cp "$WORDPRESS_ROOT/.htaccess" "$BACKUP_DIR/.htaccess_backup_$TIMESTAMP"
    echo -e "${GREEN}✓ Backup criado: $BACKUP_DIR/.htaccess_backup_$TIMESTAMP${NC}"
else
    echo -e "${YELLOW}! Arquivo .htaccess não encontrado (será criado)${NC}"
fi
echo ""

echo -e "${YELLOW}► Passo 2: Criando estrutura de pastas...${NC}"
mkdir -p $ESIC_DIR/{uploads,logs,cache}
echo -e "${GREEN}✓ Pastas criadas:${NC}"
echo "  - $ESIC_DIR/"
echo "  - $ESIC_DIR/uploads/"
echo "  - $ESIC_DIR/logs/"
echo "  - $ESIC_DIR/cache/"
echo ""

echo -e "${YELLOW}► Passo 3: Ajustando .htaccess do WordPress...${NC}"
cat > "$WORDPRESS_ROOT/.htaccess" << 'EOF'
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
EOF
echo -e "${GREEN}✓ .htaccess do WordPress atualizado${NC}"
echo ""

echo -e "${YELLOW}► Passo 4: Criando .htaccess do E-SIC...${NC}"
cat > "$ESIC_DIR/.htaccess" << 'EOF'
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

# Desabilitar listagem de diretórios
Options -Indexes

# Proteger arquivos sensíveis
<FilesMatch "\.(env|sql|log|ini|sh|md|git|json|lock)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# Desabilitar PHP em uploads
<Directory uploads>
    php_flag engine off
    Options -ExecCGI
    AddHandler cgi-script .php .php3 .php4 .phtml .pl .py .jsp .asp .htm .shtml .sh .cgi
</Directory>

# PHP Settings
<IfModule mod_php.c>
    php_value upload_max_filesize 10M
    php_value post_max_size 10M
    php_value max_execution_time 300
    php_value memory_limit 256M
    php_flag display_errors Off
    php_flag log_errors On
</IfModule>

# Segurança adicional
<IfModule mod_headers.c>
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set X-XSS-Protection "1; mode=block"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"
</IfModule>
EOF
echo -e "${GREEN}✓ .htaccess do E-SIC criado${NC}"
echo ""

echo -e "${YELLOW}► Passo 5: Criando arquivo .env...${NC}"
cat > "$ESIC_DIR/.env" << 'EOF'
# Sistema E-SIC - Configurações de Ambiente
# Ambiente de produção

# CONFIGURAÇÕES DA APLICAÇÃO
APP_NAME="Sistema E-SIC"
APP_URL=https://rioclaro.rj.gov.br/esic
APP_ENV=production
APP_DEBUG=false
APP_TIMEZONE=America/Sao_Paulo

# BANCO DE DADOS
DB_HOST=localhost
DB_NAME="esic_db"
DB_USER="esic_user"
DB_PASS="SenhaForte123!@#"

WORDPRESS_ROOT="/home/rioclaro.rj.gov.br/public_html"
ESIC_DIR="/var/www/html/esic"
BACKUP_DIR="/var/www/backups"
DB_PORT=3306
DB_CHARSET=utf8mb4

# SEGURANÇA E AUTENTICAÇÃO
JWT_SECRET=GERAR_CHAVE_SECRETA_256_BITS_AQUI
SESSION_NAME=esic_session
ENCRYPTION_KEY=GERAR_CHAVE_32_CARACTERES_AQUI

# EMAIL/SMTP
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=esic@rioclaro.rj.gov.br
MAIL_FROM_NAME="Sistema E-SIC"

# CONFIGURAÇÕES DE ARQUIVO
UPLOAD_MAX_SIZE=10485760
UPLOAD_PATH=uploads/
ALLOWED_EXTENSIONS=pdf,doc,docx,jpg,jpeg,png,txt,rtf

# CONFIGURAÇÕES DO ÓRGÃO
ORGAO_NOME="Prefeitura Municipal de Rio Claro"
ORGAO_ENDERECO="Endereço da Prefeitura"
ORGAO_CIDADE="Rio Claro"
ORGAO_UF=RJ
ORGAO_CEP=27460-000
ORGAO_TELEFONE="(24) 3354-xxxx"
ORGAO_EMAIL=esic@rioclaro.rj.gov.br
ORGAO_SITE=https://rioclaro.rj.gov.br

# PRAZOS LEGAIS (em dias úteis)
PRAZO_RESPOSTA_PRIMEIRA_INSTANCIA=20
PRAZO_RESPOSTA_SEGUNDA_INSTANCIA=10
PRAZO_RECURSO_CGU=15

# CONFIGURAÇÕES DE LOGS
LOG_LEVEL=error
LOG_PATH=logs/
EOF
echo -e "${GREEN}✓ Arquivo .env criado${NC}"
echo -e "${YELLOW}  ⚠ IMPORTANTE: Edite o arquivo .env e configure as senhas!${NC}"
echo ""

echo -e "${YELLOW}► Passo 6: Ajustando permissões...${NC}"
chown -R lsadm:lsadm $ESIC_DIR
find $ESIC_DIR -type d -exec chmod 755 {} \;
find $ESIC_DIR -type f -exec chmod 644 {} \;
chmod 775 $ESIC_DIR/{uploads,logs,cache}
chmod 600 $ESIC_DIR/.env
echo -e "${GREEN}✓ Permissões ajustadas${NC}"
echo ""

echo -e "${YELLOW}► Passo 7: Criando banco de dados...${NC}"
echo -e "${YELLOW}Execute os seguintes comandos no MySQL:${NC}"
echo ""
echo "mysql -u root -p << 'EOSQL'"
echo "CREATE DATABASE IF NOT EXISTS esic_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
echo "CREATE USER IF NOT EXISTS 'esic_user'@'localhost' IDENTIFIED BY 'SenhaForte123!@#';"
echo "GRANT ALL PRIVILEGES ON esic_db.* TO 'esic_user'@'localhost';"
echo "FLUSH PRIVILEGES;"
echo "EOSQL"
echo ""
read -p "Pressione ENTER após criar o banco de dados..."
echo ""

echo -e "${YELLOW}► Passo 8: Criando arquivo de informações...${NC}"
cat > "$ESIC_DIR/INSTALACAO_INFO.txt" << EOF
========================================
INSTALAÇÃO E-SIC - INFORMAÇÕES
========================================

Data de Instalação: $(date)
Servidor: $(hostname)
Diretório: $ESIC_DIR

URLs:
- Sistema: https://rioclaro.rj.gov.br/esic/
- Login: https://rioclaro.rj.gov.br/esic/login.php
- Acompanhar: https://rioclaro.rj.gov.br/esic/acompanhar-v2.php

Banco de Dados:
- Nome: esic_db
- Usuário: esic_user
- Senha: [configurar no .env]

PRÓXIMOS PASSOS:
1. Editar $ESIC_DIR/.env e configurar senhas
2. Importar estrutura do banco: mysql -u esic_user -p esic_db < database/esic.sql
3. Instalar dependências: cd $ESIC_DIR && composer install --no-dev
4. Testar: https://rioclaro.rj.gov.br/esic/

BACKUP:
- .htaccess original: $BACKUP_DIR/.htaccess_backup_$TIMESTAMP

========================================
EOF
echo -e "${GREEN}✓ Informações salvas em: $ESIC_DIR/INSTALACAO_INFO.txt${NC}"
echo ""

echo "=========================================="
echo -e "${GREEN}  ✓ INSTALAÇÃO CONCLUÍDA!${NC}"
echo "=========================================="
echo ""
echo -e "${YELLOW}IMPORTANTE - PRÓXIMOS PASSOS:${NC}"
echo ""
echo "1. Transfira os arquivos do projeto para:"
echo "   $ESIC_DIR/"
echo ""
echo "2. Configure o arquivo .env:"
echo "   nano $ESIC_DIR/.env"
echo ""
echo "3. Importe o banco de dados:"
echo "   mysql -u esic_user -p esic_db < $ESIC_DIR/database/esic.sql"
echo ""
echo "4. Instale dependências (se usar Composer):"
echo "   cd $ESIC_DIR && composer install --no-dev"
echo ""
echo "5. Teste o sistema:"
echo "   https://rioclaro.rj.gov.br/esic/"
echo ""
echo -e "${GREEN}WordPress continuará funcionando normalmente!${NC}"
echo ""
