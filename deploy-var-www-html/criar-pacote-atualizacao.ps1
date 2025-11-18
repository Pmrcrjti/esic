$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$nomePacote = "esic_completo_$timestamp.zip"

Write-Host "=== ATUALIZACAO SISTEMA E-SIC ===" -ForegroundColor Green
Write-Host "Criando pacote: $nomePacote" -ForegroundColor Yellow

# Criar pacote do sistema
Compress-Archive -Path "./*" -DestinationPath $nomePacote -Force

$tamanho = (Get-ChildItem $nomePacote).Length / 1MB
Write-Host "Pacote criado: $([math]::Round($tamanho, 2)) MB" -ForegroundColor Green

# Criar script de instalacao
$scriptBash = @"
#!/bin/bash
TIMESTAMP=`$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/tmp/esic-backup-`$TIMESTAMP"
ESIC_DIR="/var/www/html/esic"
PACOTE="/tmp/$nomePacote"

echo "=== INSTALACAO E-SIC ==="
echo "Criando backup..."
sudo mkdir -p `$BACKUP_DIR
sudo cp -r `$ESIC_DIR/* `$BACKUP_DIR/ 2>/dev/null || true

echo "Preservando configuracoes..."
[ -f "`$ESIC_DIR/.env" ] && sudo cp `$ESIC_DIR/.env /tmp/env_backup
[ -d "`$ESIC_DIR/uploads" ] && sudo cp -r `$ESIC_DIR/uploads /tmp/uploads_backup

echo "Parando LiteSpeed..."
sudo systemctl stop litespeed

echo "Instalando novo sistema..."
sudo rm -rf `$ESIC_DIR/*
cd /tmp
unzip -q `$PACOTE -d esic_novo/
sudo cp -r esic_novo/* `$ESIC_DIR/

echo "Restaurando configuracoes..."
[ -f "/tmp/env_backup" ] && sudo cp /tmp/env_backup `$ESIC_DIR/.env
[ -d "/tmp/uploads_backup" ] && sudo cp -r /tmp/uploads_backup/* `$ESIC_DIR/uploads/ 2>/dev/null || true

echo "Ajustando permissoes..."
sudo chown -R dalmo:dalmo `$ESIC_DIR
sudo chmod -R 755 `$ESIC_DIR
sudo chmod -R 777 `$ESIC_DIR/uploads 2>/dev/null || true
sudo chmod -R 777 `$ESIC_DIR/logs 2>/dev/null || true

echo "Iniciando LiteSpeed..."
sudo systemctl start litespeed

echo "Limpando arquivos temporarios..."
rm -rf /tmp/esic_novo/

echo "=== INSTALACAO CONCLUIDA ==="
echo "Backup em: `$BACKUP_DIR"
echo "Teste: https://rioclaro.rj.gov.br/esic"
"@

Set-Content -Path "instalar.sh" -Value $scriptBash

Write-Host ""
Write-Host "=== ARQUIVOS CRIADOS ===" -ForegroundColor Green
Write-Host "1. $nomePacote - Sistema completo" -ForegroundColor White
Write-Host "2. instalar.sh - Script de instalacao" -ForegroundColor White

Write-Host ""
Write-Host "=== COMANDOS PARA EXECUTAR ===" -ForegroundColor Yellow
Write-Host "1. Transferir arquivos:" -ForegroundColor White
Write-Host "   scp $nomePacote dalmo@rioclaro.rj.gov.br:/tmp/" -ForegroundColor Cyan
Write-Host "   scp instalar.sh dalmo@rioclaro.rj.gov.br:/tmp/" -ForegroundColor Cyan
Write-Host ""
Write-Host "2. Executar no servidor:" -ForegroundColor White
Write-Host "   ssh dalmo@rioclaro.rj.gov.br" -ForegroundColor Cyan
Write-Host "   chmod +x /tmp/instalar.sh" -ForegroundColor Cyan
Write-Host "   bash /tmp/instalar.sh" -ForegroundColor Cyan

Write-Host ""
Write-Host "Pacote pronto para transferencia!" -ForegroundColor Green
