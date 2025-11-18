#!/bin/bash

# Script de diagnóstico rápido para E-SIC em /var/www/html/esic

echo "======================================"
echo "  Diagnóstico E-SIC"
echo "======================================"
echo ""

INSTALL_DIR="/var/www/html/esic"

# Cores
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

check_ok() {
    echo -e "${GREEN}✓${NC} $1"
}

check_fail() {
    echo -e "${RED}✗${NC} $1"
}

check_warn() {
    echo -e "${YELLOW}!${NC} $1"
}

# 1. Verificar se diretório existe
echo "1. Diretório de instalação:"
if [ -d "$INSTALL_DIR" ]; then
    check_ok "Diretório existe: $INSTALL_DIR"

    # Mostrar proprietário e permissões
    STAT_OUTPUT=$(stat -c "%U:%G %a" "$INSTALL_DIR" 2>/dev/null || stat -f "%Su:%Sg %Lp" "$INSTALL_DIR" 2>/dev/null)
    echo "   Proprietário/Permissões: $STAT_OUTPUT"

    # Contar arquivos
    FILE_COUNT=$(find "$INSTALL_DIR" -type f | wc -l)
    echo "   Total de arquivos: $FILE_COUNT"
else
    check_fail "Diretório não existe: $INSTALL_DIR"
fi

echo ""

# 2. Verificar arquivos críticos
echo "2. Arquivos críticos:"
CRITICAL_FILES=("index.php" "login.php" "bootstrap.php" ".htaccess" "app/config/Database.php" "database/esic_db.sql")

for file in "${CRITICAL_FILES[@]}"; do
    if [ -f "$INSTALL_DIR/$file" ]; then
        check_ok "$file"
    else
        check_fail "$file (não encontrado)"
    fi
done

echo ""

# 3. Verificar diretórios graváveis
echo "3. Diretórios graváveis:"
WRITABLE_DIRS=("uploads" "logs" "cache" "tmp")

for dir in "${WRITABLE_DIRS[@]}"; do
    if [ -d "$INSTALL_DIR/$dir" ]; then
        if [ -w "$INSTALL_DIR/$dir" ]; then
            check_ok "$dir (gravável)"
        else
            check_warn "$dir (não gravável)"
        fi
    else
        check_fail "$dir (não existe)"
    fi
done

echo ""

# 4. Verificar PHP
echo "4. PHP:"
PHP_BIN="/usr/local/lsws/lsphp82/bin/php"
if [ -f "$PHP_BIN" ]; then
    PHP_VERSION=$($PHP_BIN -v | head -n 1 | awk '{print $2}')
    check_ok "PHP $PHP_VERSION"
else
    check_fail "PHP não encontrado em $PHP_BIN"
fi

echo ""

# 5. Verificar MySQL
echo "5. MySQL/MariaDB:"
if command -v mysql &> /dev/null; then
    check_ok "MySQL instalado"

    # Tentar conectar (se credenciais estiverem no .env)
    if [ -f "$INSTALL_DIR/.env" ]; then
        DB_NAME=$(grep "^DB_NAME=" "$INSTALL_DIR/.env" | cut -d'=' -f2)
        DB_USER=$(grep "^DB_USER=" "$INSTALL_DIR/.env" | cut -d'=' -f2)

        if [ ! -z "$DB_NAME" ]; then
            echo "   Banco configurado: $DB_NAME"
        fi
    fi
else
    check_fail "MySQL não encontrado"
fi

echo ""

# 6. Verificar configuração OpenLiteSpeed
echo "6. OpenLiteSpeed:"
VHOST_CONF="/usr/local/lsws/conf/vhosts/rioclaro/vhconf.conf"
if [ -f "$VHOST_CONF" ]; then
    check_ok "VHost config encontrado"

    if grep -q "/var/www/html/esic" "$VHOST_CONF"; then
        check_ok "Context para /esic configurado"
    else
        check_warn "Context para /esic não encontrado no config"
    fi
else
    check_warn "VHost config não encontrado em $VHOST_CONF"
fi

echo ""

# 7. Verificar logs recentes
echo "7. Logs OpenLiteSpeed (últimas 5 linhas):"
LSWS_ERROR_LOG="/usr/local/lsws/logs/error.log"
if [ -f "$LSWS_ERROR_LOG" ]; then
    tail -5 "$LSWS_ERROR_LOG"
else
    check_warn "Log não encontrado"
fi

echo ""

# 8. Testar acesso HTTP
echo "8. Teste de acesso HTTP:"
HTTP_TEST=$(curl -s -o /dev/null -w "%{http_code}" http://localhost/esic/ 2>/dev/null || echo "000")

if [ "$HTTP_TEST" = "200" ]; then
    check_ok "HTTP 200 OK"
elif [ "$HTTP_TEST" = "404" ]; then
    check_fail "HTTP 404 Not Found"
elif [ "$HTTP_TEST" = "000" ]; then
    check_warn "Não foi possível testar (curl não instalado ou servidor offline)"
else
    check_warn "HTTP $HTTP_TEST"
fi

echo ""
echo "======================================"
echo "Diagnóstico concluído!"
echo "======================================"
