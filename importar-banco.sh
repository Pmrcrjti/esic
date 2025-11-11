#!/bin/bash
# Script para importar banco de dados E-SIC
# Execute no servidor via SSH

echo "=========================================="
echo "  IMPORTAÇÃO BANCO DE DADOS E-SIC"
echo "=========================================="
echo ""

ESIC_DIR="/home/rioclaro.rj.gov.br/public_html/esic"
DB_USER="esic_user"
DB_PASS="SenhaForte123!@#"  # Altere se necessário
DB_NAME="esic_db"

# Cores
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m'

echo -e "${YELLOW}► Procurando arquivo SQL...${NC}"
SQL_FILE=$(find $ESIC_DIR/database -name "*.sql" 2>/dev/null | head -1)

if [ -z "$SQL_FILE" ]; then
    echo -e "${RED}✗ Nenhum arquivo SQL encontrado em $ESIC_DIR/database/${NC}"
    echo ""
    echo "Arquivos disponíveis:"
    ls -la $ESIC_DIR/database/ 2>/dev/null || echo "Pasta não existe!"
    exit 1
fi

echo -e "${GREEN}✓ Arquivo encontrado: $SQL_FILE${NC}"
echo ""

echo -e "${YELLOW}► Verificando banco de dados...${NC}"
mysql -u $DB_USER -p$DB_PASS -e "SELECT database();" 2>/dev/null

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Conectado ao MySQL${NC}"
else
    echo -e "${RED}✗ Erro ao conectar no MySQL${NC}"
    echo "Verifique:"
    echo "  - Se MySQL está rodando: sudo systemctl status mariadb"
    echo "  - Se o usuário existe: mysql -u root -p"
    echo "  - Se a senha está correta"
    exit 1
fi

echo ""
echo -e "${YELLOW}► Importando estrutura do banco...${NC}"
echo "Arquivo: $SQL_FILE"
echo "Banco: $DB_NAME"
echo ""

# Importar
mysql -u $DB_USER -p$DB_PASS $DB_NAME < $SQL_FILE

if [ $? -eq 0 ]; then
    echo ""
    echo -e "${GREEN}✓ Importação concluída com sucesso!${NC}"
    echo ""

    # Verificar tabelas
    echo -e "${YELLOW}► Tabelas criadas:${NC}"
    mysql -u $DB_USER -p$DB_PASS $DB_NAME -e "SHOW TABLES;" | tail -n +2 | nl

    echo ""
    echo -e "${GREEN}✓ Banco de dados pronto para usar!${NC}"
else
    echo ""
    echo -e "${RED}✗ Erro ao importar banco de dados${NC}"
    echo "Verifique:"
    echo "  - Se o arquivo SQL está correto"
    echo "  - Se o banco está vazio: mysql -u $DB_USER -p$DB_PASS $DB_NAME -e 'DROP DATABASE $DB_NAME; CREATE DATABASE $DB_NAME;'"
    exit 1
fi

echo ""
