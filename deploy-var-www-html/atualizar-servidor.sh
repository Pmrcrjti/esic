#!/bin/bash

# Script de atualização completa do sistema E-SIC
# Data: 21/10/2025
# Servidor: rioclaro.rj.gov.br

TIMESTAMP=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/tmp/esic-backup-$TIMESTAMP"
ESIC_DIR="/var/www/html/esic"
TEMP_ZIP="/tmp/esic_sync_20251021_105408.zip"

echo "=== ATUALIZAÇÃO COMPLETA DO SISTEMA E-SIC ==="
echo "Timestamp: $TIMESTAMP"
echo "Backup será salvo em: $BACKUP_DIR"
echo ""

# 1. Criar backup do sistema atual
echo "1. Criando backup do sistema atual..."
sudo mkdir -p $BACKUP_DIR
sudo cp -r $ESIC_DIR/* $BACKUP_DIR/
echo "Backup criado em: $BACKUP_DIR"

# 2. Verificar se o arquivo ZIP foi transferido
echo "2. Verificando arquivo transferido..."
if [ -f "$TEMP_ZIP" ]; then
    echo "Arquivo encontrado: $TEMP_ZIP"
    ls -lh $TEMP_ZIP
else
    echo "ERRO: Arquivo não encontrado: $TEMP_ZIP"
    echo "Transfira o arquivo primeiro com:"
    echo "scp esic_sync_20251021_105408.zip dalmo@rioclaro.rj.gov.br:/tmp/"
    exit 1
fi

# 3. Parar serviços web
echo "3. Parando serviços web..."
sudo systemctl stop litespeed
echo "LiteSpeed parado"

# 4. Extrair novo sistema
echo "4. Extraindo novo sistema..."
cd /tmp
unzip -q $TEMP_ZIP -d esic_new/
echo "Sistema extraído em: /tmp/esic_new/"

# 5. Preservar arquivos importantes
echo "5. Preservando configurações importantes..."
if [ -f "$ESIC_DIR/.env" ]; then
    sudo cp $ESIC_DIR/.env /tmp/env_backup_$TIMESTAMP
    echo "Arquivo .env preservado"
fi

if [ -d "$ESIC_DIR/uploads" ]; then
    sudo cp -r $ESIC_DIR/uploads /tmp/uploads_backup_$TIMESTAMP
    echo "Diretório uploads preservado"
fi

if [ -d "$ESIC_DIR/logs" ]; then
    sudo cp -r $ESIC_DIR/logs /tmp/logs_backup_$TIMESTAMP
    echo "Diretório logs preservado"
fi

# 6. Remover sistema antigo
echo "6. Removendo sistema antigo..."
sudo rm -rf $ESIC_DIR/*
echo "Sistema antigo removido"

# 7. Instalar novo sistema
echo "7. Instalando novo sistema..."
sudo cp -r /tmp/esic_new/* $ESIC_DIR/
echo "Novo sistema instalado"

# 8. Restaurar arquivos preservados
echo "8. Restaurando configurações..."
if [ -f "/tmp/env_backup_$TIMESTAMP" ]; then
    sudo cp /tmp/env_backup_$TIMESTAMP $ESIC_DIR/.env
    echo "Arquivo .env restaurado"
fi

if [ -d "/tmp/uploads_backup_$TIMESTAMP" ]; then
    sudo cp -r /tmp/uploads_backup_$TIMESTAMP/* $ESIC_DIR/uploads/
    echo "Uploads restaurados"
fi

if [ -d "/tmp/logs_backup_$TIMESTAMP" ]; then
    sudo cp -r /tmp/logs_backup_$TIMESTAMP/* $ESIC_DIR/logs/
    echo "Logs restaurados"
fi

# 9. Ajustar permissões
echo "9. Ajustando permissões..."
sudo chown -R dalmo:dalmo $ESIC_DIR
sudo chmod -R 755 $ESIC_DIR
sudo chmod -R 777 $ESIC_DIR/uploads
sudo chmod -R 777 $ESIC_DIR/logs
sudo chmod -R 777 $ESIC_DIR/cache
sudo chmod -R 777 $ESIC_DIR/storage
echo "Permissões ajustadas"

# 10. Iniciar serviços
echo "10. Iniciando serviços web..."
sudo systemctl start litespeed
sudo systemctl status litespeed --no-pager

# 11. Verificação final
echo "11. Verificação final..."
echo "Arquivos no diretório principal:"
ls -la $ESIC_DIR | head -20

echo ""
echo "=== ATUALIZAÇÃO CONCLUÍDA ==="
echo "Sistema atualizado com sucesso!"
echo "Backup anterior: $BACKUP_DIR"
echo "Teste o sistema em: https://rioclaro.rj.gov.br/esic"
echo ""

# 12. Limpeza
echo "12. Limpeza de arquivos temporários..."
rm -rf /tmp/esic_new/
echo "Arquivos temporários removidos"

echo "=== PROCESSO FINALIZADO ==="
