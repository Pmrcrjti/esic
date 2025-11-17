#!/bin/bash

# ============================================================
# Script de Migração E-SIC
# ============================================================
# Move E-SIC de /home/rioclaro.rj.gov.br/public_html/esic
# para /var/www/html/esic
# ============================================================

echo "=========================================="
echo "  MIGRAÇÃO E-SIC PARA /var/www/html"
echo "=========================================="
echo ""

# Cores
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m'

# Caminhos
OLD_PATH="/home/rioclaro.rj.gov.br/public_html/esic"
NEW_PATH="/var/www/html/esic"
BACKUP_PATH="/var/www/backups/esic-$(date +%Y%m%d-%H%M%S)"

# Verificar se está rodando como root
if [ "$EUID" -ne 0 ]; then
   echo -e "${RED}✗ Por favor, execute como root (sudo)${NC}"
   exit 1
fi

echo -e "${YELLOW}► Passo 1: Verificando diretórios...${NC}"

# Verificar se diretório antigo existe
if [ ! -d "$OLD_PATH" ]; then
    echo -e "${YELLOW}⚠ Diretório antigo não existe: $OLD_PATH${NC}"
    echo -e "${YELLOW}  Pulando migração. Instale E-SIC diretamente em /var/www/html/esic${NC}"
    exit 0
fi

echo -e "${GREEN}✓ Diretório antigo encontrado: $OLD_PATH${NC}"

# Verificar se diretório novo já existe
if [ -d "$NEW_PATH" ]; then
    echo -e "${RED}✗ Diretório destino já existe: $NEW_PATH${NC}"
    echo -e "${YELLOW}  Se deseja reinstalar, remova primeiro: sudo rm -rf $NEW_PATH${NC}"
    exit 1
fi

echo ""
echo -e "${YELLOW}► Passo 2: Criando backup...${NC}"
mkdir -p "$BACKUP_PATH"
cp -r "$OLD_PATH" "$BACKUP_PATH/"
echo -e "${GREEN}✓ Backup criado em: $BACKUP_PATH${NC}"

echo ""
echo -e "${YELLOW}► Passo 3: Criando estrutura de diretórios...${NC}"
mkdir -p "$NEW_PATH"
mkdir -p "$NEW_PATH"/{uploads,logs,cache}
echo -e "${GREEN}✓ Diretórios criados${NC}"

echo ""
echo -e "${YELLOW}► Passo 4: Copiando arquivos...${NC}"
cp -r "$OLD_PATH"/* "$NEW_PATH/"
echo -e "${GREEN}✓ Arquivos copiados${NC}"

echo ""
echo -e "${YELLOW}► Passo 5: Ajustando permissões...${NC}"

# Definir proprietário (nobody:nobody para OpenLiteSpeed)
chown -R nobody:nobody "$NEW_PATH"
echo -e "${GREEN}✓ Proprietário: nobody:nobody${NC}"

# Permissões de diretórios
find "$NEW_PATH" -type d -exec chmod 755 {} \;
echo -e "${GREEN}✓ Diretórios: 755${NC}"

# Permissões de arquivos
find "$NEW_PATH" -type f -exec chmod 644 {} \;
echo -e "${GREEN}✓ Arquivos: 644${NC}"

# Permissões especiais para diretórios de escrita
chmod 775 "$NEW_PATH"/uploads
chmod 775 "$NEW_PATH"/logs
chmod 775 "$NEW_PATH"/cache
echo -e "${GREEN}✓ Diretórios de escrita: 775${NC}"

echo ""
echo -e "${YELLOW}► Passo 6: Configurando SELinux (se ativo)...${NC}"
if command -v getenforce &> /dev/null; then
    SELINUX_STATUS=$(getenforce)
    if [ "$SELINUX_STATUS" == "Enforcing" ]; then
        echo -e "${YELLOW}  SELinux ativo. Configurando contextos...${NC}"
        semanage fcontext -a -t httpd_sys_content_t "/var/www/html/esic(/.*)?" 2>/dev/null
        semanage fcontext -a -t httpd_sys_rw_content_t "/var/www/html/esic/uploads(/.*)?" 2>/dev/null
        semanage fcontext -a -t httpd_sys_rw_content_t "/var/www/html/esic/logs(/.*)?" 2>/dev/null
        semanage fcontext -a -t httpd_sys_rw_content_t "/var/www/html/esic/cache(/.*)?" 2>/dev/null
        restorecon -Rv "$NEW_PATH" > /dev/null 2>&1
        echo -e "${GREEN}✓ Contextos SELinux configurados${NC}"
    else
        echo -e "${GREEN}✓ SELinux não está em modo Enforcing${NC}"
    fi
else
    echo -e "${GREEN}✓ SELinux não instalado${NC}"
fi

echo ""
echo -e "${YELLOW}► Passo 7: Verificando arquivos importantes...${NC}"

# Verificar Database.php
if [ -f "$NEW_PATH/app/config/Database.php" ]; then
    echo -e "${GREEN}✓ Database.php encontrado${NC}"
else
    echo -e "${RED}✗ Database.php NÃO encontrado!${NC}"
fi

# Verificar .htaccess
if [ -f "$NEW_PATH/.htaccess" ]; then
    echo -e "${GREEN}✓ .htaccess encontrado${NC}"
else
    echo -e "${YELLOW}⚠ .htaccess não encontrado. Você precisará criá-lo.${NC}"
fi

# Verificar index.php
if [ -f "$NEW_PATH/index.php" ]; then
    echo -e "${GREEN}✓ index.php encontrado${NC}"
else
    echo -e "${RED}✗ index.php NÃO encontrado!${NC}"
fi

echo ""
echo -e "${YELLOW}► Passo 8: Testando sintaxe PHP...${NC}"
if [ -f "$NEW_PATH/index.php" ]; then
    PHP_BIN="/usr/local/lsws/lsphp82/bin/php"
    if [ -f "$PHP_BIN" ]; then
        $PHP_BIN -l "$NEW_PATH/index.php" > /dev/null 2>&1
        if [ $? -eq 0 ]; then
            echo -e "${GREEN}✓ Sintaxe PHP válida${NC}"
        else
            echo -e "${RED}✗ Erro de sintaxe PHP!${NC}"
            $PHP_BIN -l "$NEW_PATH/index.php"
        fi
    else
        echo -e "${YELLOW}⚠ PHP CLI não encontrado em $PHP_BIN${NC}"
    fi
fi

echo ""
echo -e "${YELLOW}► Passo 9: Reiniciando OpenLiteSpeed...${NC}"
systemctl restart lsws
if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ OpenLiteSpeed reiniciado${NC}"
else
    echo -e "${RED}✗ Erro ao reiniciar OpenLiteSpeed${NC}"
fi

echo ""
echo "=========================================="
echo -e "${GREEN}✓ MIGRAÇÃO CONCLUÍDA COM SUCESSO!${NC}"
echo "=========================================="
echo ""
echo -e "${YELLOW}Próximos passos:${NC}"
echo ""
echo "1. Configure Virtual Host no OpenLiteSpeed:"
echo "   - Acesse: https://SEU_IP:7080"
echo "   - Virtual Hosts > Add"
echo "   - Name: esic"
echo "   - Document Root: /var/www/html/esic"
echo ""
echo "2. Configure DNS (se usar subdomínio):"
echo "   - Adicione registro A: esic → SEU_IP"
echo ""
echo "3. Teste o acesso:"
echo "   - Subdomínio: https://esic.rioclaro.rj.gov.br"
echo "   - Ou path: https://rioclaro.rj.gov.br/esic"
echo ""
echo "4. Verifique logs em caso de problemas:"
echo "   tail -f /var/www/html/esic/logs/error.log"
echo "   tail -f /usr/local/lsws/logs/error.log"
echo ""
echo -e "${GREEN}Backup do diretório antigo:${NC}"
echo "   $BACKUP_PATH"
echo ""
echo -e "${YELLOW}Após confirmar que tudo funciona, você pode remover o diretório antigo:${NC}"
echo "   sudo rm -rf $OLD_PATH"
echo ""
