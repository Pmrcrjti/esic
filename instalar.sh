#!/bin/bash
TIMESTAMP=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/tmp/esic-backup-$TIMESTAMP"
ESIC_DIR="/var/www/html/esic"
PACOTE="/tmp/esic_completo_20251021_105957.zip"

echo "=== INSTALACAO E-SIC ==="
echo "Criando backup..."
sudo mkdir -p $BACKUP_DIR
sudo cp -r $ESIC_DIR/* $BACKUP_DIR/ 2>/dev/null || true

echo "Preservando configuracoes..."
[ -f "$ESIC_DIR/.env" ] && sudo cp $ESIC_DIR/.env /tmp/env_backup
[ -d "$ESIC_DIR/uploads" ] && sudo cp -r $ESIC_DIR/uploads /tmp/uploads_backup

echo "Parando LiteSpeed..."
sudo systemctl stop litespeed

echo "Instalando novo sistema..."
sudo rm -rf $ESIC_DIR/*
cd /tmp
unzip -q $PACOTE -d esic_novo/
sudo cp -r esic_novo/* $ESIC_DIR/

echo "Restaurando configuracoes..."
[ -f "/tmp/env_backup" ] && sudo cp /tmp/env_backup $ESIC_DIR/.env
[ -d "/tmp/uploads_backup" ] && sudo cp -r /tmp/uploads_backup/* $ESIC_DIR/uploads/ 2>/dev/null || true

echo "Ajustando permissoes..."
sudo chown -R dalmo:dalmo $ESIC_DIR
sudo chmod -R 755 $ESIC_DIR
sudo chmod -R 777 $ESIC_DIR/uploads 2>/dev/null || true
sudo chmod -R 777 $ESIC_DIR/logs 2>/dev/null || true

echo "Iniciando LiteSpeed..."
sudo systemctl start litespeed

echo "Limpando arquivos temporarios..."
rm -rf /tmp/esic_novo/

echo "=== INSTALACAO CONCLUIDA ==="
echo "Backup em: $BACKUP_DIR"
echo "Teste: https://rioclaro.rj.gov.br/esic"
