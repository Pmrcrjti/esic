#!/bin/bash

# Script de Setup para Mac
# Execute este script na raiz do projeto: bash setup-mac.sh

set -e

echo "🚀 Iniciando setup do E-SIC Rio Claro para Mac..."

# Cores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# 1. Verificar Homebrew
echo -e "${YELLOW}📦 Verificando Homebrew...${NC}"
if ! command -v brew &> /dev/null; then
    echo -e "${RED}Homebrew não está instalado. Instalando...${NC}"
    /bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
fi
echo -e "${GREEN}✅ Homebrew OK${NC}"

# 2. Verificar/Instalar PHP
echo -e "${YELLOW}🐘 Verificando PHP...${NC}"
if ! command -v php &> /dev/null; then
    echo -e "${RED}PHP não está instalado. Instalando PHP 8.1...${NC}"
    brew install php@8.1
    brew link php@8.1 --force
else
    echo -e "${GREEN}✅ PHP $(php -v | head -1)${NC}"
fi

# 3. Verificar/Instalar MySQL
echo -e "${YELLOW}🗄️  Verificando MySQL...${NC}"
if ! command -v mysql &> /dev/null; then
    echo -e "${RED}MySQL não está instalado. Instalando MySQL...${NC}"
    brew install mysql
    brew services start mysql
else
    echo -e "${GREEN}✅ MySQL OK${NC}"
fi

# 4. Verificar/Instalar Composer
echo -e "${YELLOW}🎵 Verificando Composer...${NC}"
if ! command -v composer &> /dev/null; then
    echo -e "${RED}Composer não está instalado. Instalando...${NC}"
    brew install composer
else
    echo -e "${GREEN}✅ Composer $(composer --version)${NC}"
fi

# 5. Criar arquivo .env se não existir
echo -e "${YELLOW}⚙️  Configurando .env...${NC}"
if [ ! -f .env ]; then
    echo -e "${YELLOW}Criando arquivo .env${NC}"
    cp .env.example .env
    echo -e "${GREEN}✅ Arquivo .env criado. Verifique e configure as credenciais do banco.${NC}"
else
    echo -e "${GREEN}✅ Arquivo .env já existe${NC}"
fi

# 6. Criar pastas necessárias
echo -e "${YELLOW}📁 Criando pastas necessárias...${NC}"
mkdir -p logs uploads
chmod 755 logs uploads
echo -e "${GREEN}✅ Pastas criadas${NC}"

# 7. Inicializar Git (se não estiver)
echo -e "${YELLOW}📚 Verificando repositório Git...${NC}"
if [ ! -d .git ]; then
    echo -e "${YELLOW}Inicializando Git${NC}"
    git init
else
    echo -e "${GREEN}✅ Repositório Git OK${NC}"
fi

# 8. Mensagem final
echo ""
echo -e "${GREEN}✅ Setup concluído com sucesso!${NC}"
echo ""
echo -e "${YELLOW}Próximos passos:${NC}"
echo "1. Edite o arquivo .env com as credenciais do seu banco de dados"
echo "2. Importe o schema do banco: mysql -u root esic_rio_claro < app/config/database.sql"
echo "3. Inicie o servidor: php -S localhost:8000"
echo "4. Acesse: http://localhost:8000"
echo ""
echo -e "${YELLOW}Para debugging com Xdebug:${NC}"
echo "1. Instale a extensão PHP Debug no VS Code"
echo "2. Coloque breakpoints no código"
echo "3. Pressione F5 para iniciar o debug"
echo ""
