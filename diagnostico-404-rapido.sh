#!/bin/bash

# ============================================================
# Script de Diagnóstico E-SIC - Erro 404
# ============================================================
# Verifica todos os possíveis problemas que causam erro 404
# ============================================================

echo "=============================================="
echo "  DIAGNÓSTICO E-SIC - ERRO 404"
echo "=============================================="
echo ""

# Cores
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
BLUE='\033[0;34m'
NC='\033[0m'

PROBLEMAS=0

# ============================================================
echo -e "${BLUE}► 1. Verificando se E-SIC existe...${NC}"
# ============================================================

if [ -d "/var/www/html/esic" ]; then
    echo -e "${GREEN}✓ E-SIC encontrado em /var/www/html/esic${NC}"
    ESIC_PATH="/var/www/html/esic"
elif [ -d "/home/rioclaro.rj.gov.br/public_html/esic" ]; then
    echo -e "${YELLOW}⚠ E-SIC encontrado em localização antiga${NC}"
    echo -e "${YELLOW}  Caminho: /home/rioclaro.rj.gov.br/public_html/esic${NC}"
    echo -e "${YELLOW}  Recomendação: Migrar para /var/www/html/esic${NC}"
    ESIC_PATH="/home/rioclaro.rj.gov.br/public_html/esic"
    PROBLEMAS=$((PROBLEMAS + 1))
else
    echo -e "${RED}✗ E-SIC NÃO ENCONTRADO em nenhum local!${NC}"
    echo -e "${RED}  Você precisa fazer upload dos arquivos${NC}"
    echo ""
    echo "Soluções:"
    echo "1. Do seu PC, executar: scp -r C:\xampp\htdocs\esic\* root@SEU_IP:/tmp/esic/"
    echo "2. No servidor: sudo cp -r /tmp/esic/* /var/www/html/esic/"
    echo "3. Ver guia: DEPLOY_VAR_WWW_HTML.md"
    exit 1
fi

# ============================================================
echo ""
echo -e "${BLUE}► 2. Verificando arquivos principais...${NC}"
# ============================================================

ARQUIVOS_OK=0
ARQUIVOS_FALTANDO=0

for arquivo in "index.php" "app/config/Database.php" ".htaccess"; do
    if [ -f "$ESIC_PATH/$arquivo" ]; then
        echo -e "${GREEN}✓ $arquivo${NC}"
        ARQUIVOS_OK=$((ARQUIVOS_OK + 1))
    else
        echo -e "${RED}✗ $arquivo NÃO ENCONTRADO${NC}"
        ARQUIVOS_FALTANDO=$((ARQUIVOS_FALTANDO + 1))
        PROBLEMAS=$((PROBLEMAS + 1))
    fi
done

if [ $ARQUIVOS_FALTANDO -gt 0 ]; then
    echo -e "${RED}Faltam $ARQUIVOS_FALTANDO arquivo(s) importantes!${NC}"
fi

# ============================================================
echo ""
echo -e "${BLUE}► 3. Verificando permissões...${NC}"
# ============================================================

PERMS=$(stat -c '%a' "$ESIC_PATH" 2>/dev/null)
OWNER=$(stat -c '%U:%G' "$ESIC_PATH" 2>/dev/null)

echo "Diretório: $ESIC_PATH"
echo "Permissões: $PERMS"
echo "Proprietário: $OWNER"

if [ "$OWNER" != "nobody:nobody" ]; then
    echo -e "${YELLOW}⚠ Proprietário incorreto (deveria ser nobody:nobody)${NC}"
    echo "Corrigir com: sudo chown -R nobody:nobody $ESIC_PATH"
    PROBLEMAS=$((PROBLEMAS + 1))
fi

# ============================================================
echo ""
echo -e "${BLUE}► 4. Verificando configuração OpenLiteSpeed...${NC}"
# ============================================================

VHOST_CONF="/usr/local/lsws/conf/vhosts/rioclaro/vhconf.conf"

if [ -f "$VHOST_CONF" ]; then
    echo -e "${GREEN}✓ Arquivo de configuração encontrado${NC}"
    
    # Verificar se existe context para /esic
    if grep -q "context /esic" "$VHOST_CONF"; then
        echo -e "${GREEN}✓ Context /esic configurado${NC}"
    else
        echo -e "${RED}✗ Context /esic NÃO configurado${NC}"
        echo "Você precisa adicionar o context no OpenLiteSpeed"
        echo "Ver: DIAGNOSTICO_404_ESIC.md seção 5"
        PROBLEMAS=$((PROBLEMAS + 1))
    fi
else
    echo -e "${YELLOW}⚠ Arquivo de configuração não encontrado${NC}"
fi

# ============================================================
echo ""
echo -e "${BLUE}► 5. Testando acesso HTTP...${NC}"
# ============================================================

if command -v curl &> /dev/null; then
    HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" http://rioclaro.rj.gov.br/esic/index.php)
    echo "Código HTTP: $HTTP_CODE"
    
    if [ "$HTTP_CODE" = "200" ]; then
        echo -e "${GREEN}✓ index.php acessível${NC}"
    else
        echo -e "${RED}✗ Retornou código $HTTP_CODE${NC}"
        PROBLEMAS=$((PROBLEMAS + 1))
    fi
fi

# ============================================================
echo ""
echo "=============================================="
echo "  RESUMO: $PROBLEMAS problema(s) detectado(s)"
echo "=============================================="
echo ""
echo "Ver documentação: DIAGNOSTICO_404_ESIC.md"
echo ""
