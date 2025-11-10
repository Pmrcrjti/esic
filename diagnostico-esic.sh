#!/bin/bash
# Script de Diagnóstico E-SIC

echo "=========================================="
echo "  DIAGNÓSTICO E-SIC"
echo "=========================================="
echo ""

# Cores
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m'

WORDPRESS_ROOT="/home/rioclaro.rj.gov.br/public_html"
ESIC_DIR="$WORDPRESS_ROOT/esic"

echo "► Verificando estrutura de pastas..."
echo ""

# 1. Verificar se pasta do WordPress existe
if [ -d "$WORDPRESS_ROOT" ]; then
    echo -e "${GREEN}✓${NC} Pasta WordPress existe: $WORDPRESS_ROOT"
else
    echo -e "${RED}✗${NC} Pasta WordPress NÃO existe: $WORDPRESS_ROOT"
    echo -e "${YELLOW}  → Verifique o caminho correto${NC}"
fi

# 2. Verificar se pasta E-SIC existe
if [ -d "$ESIC_DIR" ]; then
    echo -e "${GREEN}✓${NC} Pasta E-SIC existe: $ESIC_DIR"

    # Contar arquivos
    FILE_COUNT=$(find $ESIC_DIR -type f | wc -l)
    echo -e "  → Arquivos encontrados: $FILE_COUNT"

    if [ $FILE_COUNT -eq 0 ]; then
        echo -e "${RED}  → PASTA VAZIA! Precisa copiar os arquivos do projeto${NC}"
    fi
else
    echo -e "${RED}✗${NC} Pasta E-SIC NÃO existe: $ESIC_DIR"
    echo -e "${YELLOW}  → Execute o script de instalação primeiro${NC}"
fi

echo ""
echo "► Verificando arquivos importantes..."
echo ""

# 3. Verificar index.php
if [ -f "$ESIC_DIR/index.php" ]; then
    echo -e "${GREEN}✓${NC} index.php existe"
else
    echo -e "${RED}✗${NC} index.php NÃO encontrado"
fi

# 4. Verificar .htaccess
if [ -f "$ESIC_DIR/.htaccess" ]; then
    echo -e "${GREEN}✓${NC} .htaccess existe"
else
    echo -e "${RED}✗${NC} .htaccess NÃO encontrado"
fi

# 5. Verificar .env
if [ -f "$ESIC_DIR/.env" ]; then
    echo -e "${GREEN}✓${NC} .env existe"
else
    echo -e "${RED}✗${NC} .env NÃO encontrado"
fi

# 6. Verificar .htaccess do WordPress
if [ -f "$WORDPRESS_ROOT/.htaccess" ]; then
    echo -e "${GREEN}✓${NC} .htaccess do WordPress existe"

    # Verificar se tem exceção para /esic/
    if grep -q "^esic/" "$WORDPRESS_ROOT/.htaccess" 2>/dev/null; then
        echo -e "${GREEN}  → Exceção para /esic/ encontrada${NC}"
    else
        echo -e "${RED}  → Exceção para /esic/ NÃO encontrada${NC}"
        echo -e "${YELLOW}  → WordPress pode estar interceptando as URLs${NC}"
    fi
else
    echo -e "${RED}✗${NC} .htaccess do WordPress NÃO encontrado"
fi

echo ""
echo "► Verificando permissões..."
echo ""

if [ -d "$ESIC_DIR" ]; then
    OWNER=$(stat -c '%U:%G' $ESIC_DIR 2>/dev/null || stat -f '%Su:%Sg' $ESIC_DIR)
    PERMS=$(stat -c '%a' $ESIC_DIR 2>/dev/null || stat -f '%Lp' $ESIC_DIR)

    echo -e "Dono: $OWNER"
    echo -e "Permissões: $PERMS"

    if [ "$OWNER" = "lsadm:lsadm" ]; then
        echo -e "${GREEN}✓${NC} Dono correto (lsadm:lsadm)"
    else
        echo -e "${YELLOW}⚠${NC} Dono: $OWNER (esperado: lsadm:lsadm)"
    fi
fi

echo ""
echo "► Verificando OpenLiteSpeed..."
echo ""

if systemctl is-active --quiet lsws; then
    echo -e "${GREEN}✓${NC} OpenLiteSpeed está rodando"
else
    echo -e "${RED}✗${NC} OpenLiteSpeed NÃO está rodando"
    echo -e "${YELLOW}  → Execute: sudo systemctl start lsws${NC}"
fi

echo ""
echo "=========================================="
echo "  RESUMO"
echo "=========================================="
echo ""

# Determinar o problema
if [ ! -d "$ESIC_DIR" ]; then
    echo -e "${YELLOW}PROBLEMA:${NC} Pasta /esic/ não existe"
    echo ""
    echo "SOLUÇÃO:"
    echo "1. Execute o script de instalação:"
    echo "   sudo /tmp/instalar-esic-subdiretorio.sh"
    echo ""
    echo "2. Copie os arquivos do projeto para:"
    echo "   $ESIC_DIR/"

elif [ $(find $ESIC_DIR -type f | wc -l) -eq 0 ]; then
    echo -e "${YELLOW}PROBLEMA:${NC} Pasta /esic/ está vazia"
    echo ""
    echo "SOLUÇÃO:"
    echo "1. Descompacte o arquivo ZIP:"
    echo "   cd /tmp"
    echo "   unzip esic_producao_*.zip -d esic_temp"
    echo ""
    echo "2. Copie os arquivos:"
    echo "   cp -r esic_temp/* $ESIC_DIR/"
    echo ""
    echo "3. Ajuste permissões:"
    echo "   sudo chown -R lsadm:lsadm $ESIC_DIR/"

elif [ ! -f "$ESIC_DIR/index.php" ]; then
    echo -e "${YELLOW}PROBLEMA:${NC} Arquivos não foram copiados corretamente"
    echo ""
    echo "SOLUÇÃO:"
    echo "Copie novamente os arquivos do projeto"

else
    echo -e "${GREEN}✓${NC} Estrutura parece OK"
    echo ""
    echo "Se ainda der 404, verifique:"
    echo "1. Logs do OpenLiteSpeed:"
    echo "   tail -f /usr/local/lsws/logs/error.log"
    echo ""
    echo "2. Reinicie o OpenLiteSpeed:"
    echo "   sudo systemctl restart lsws"
    echo ""
    echo "3. Verifique o .htaccess do WordPress"
fi

echo ""
