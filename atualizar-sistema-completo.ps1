# Script PowerShell para atualização completa do sistema E-SIC
# Data: 21/10/2025

param(
    [string]$Servidor = "rioclaro.rj.gov.br",
    [string]$Usuario = "dalmo",
    [string]$Senha = "123456789",
    [string]$CaminhoLocal = "C:\xampp\htdocs\esic",
    [string]$CaminhoRemoto = "/var/www/html/esic"
)

$ErrorActionPreference = "Continue"

Write-Host "=== ATUALIZAÇÃO COMPLETA DO SISTEMA E-SIC ===" -ForegroundColor Green
Write-Host "Servidor: $Servidor" -ForegroundColor Yellow
Write-Host "Usuário: $Usuario" -ForegroundColor Yellow
Write-Host "Caminho Local: $CaminhoLocal" -ForegroundColor Yellow
Write-Host "Caminho Remoto: $CaminhoRemoto" -ForegroundColor Yellow
Write-Host ""

# Verificar se estamos no diretório correto
if (-not (Test-Path $CaminhoLocal)) {
    Write-Host "ERRO: Diretório local não encontrado: $CaminhoLocal" -ForegroundColor Red
    exit 1
}

Set-Location $CaminhoLocal

# 1. Criar pacote atualizado
$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$nomePacote = "esic_atualizacao_completa_$timestamp.zip"

Write-Host "1. Criando pacote de atualização: $nomePacote" -ForegroundColor Cyan

# Excluir arquivos desnecessários antes de compactar
$exclusoes = @(
    "*.zip",
    "*.log",
    ".git",
    "node_modules",
    "vendor",
    "tmp",
    ".vscode"
)

# Criar arquivo temporário com lista de exclusões
$listaExclusoes = @()
foreach ($exclusao in $exclusoes) {
    $arquivos = Get-ChildItem -Path $exclusao -Recurse -ErrorAction SilentlyContinue
    $listaExclusoes += $arquivos.FullName
}

# Compactar todos os arquivos exceto os excluídos
try {
    Compress-Archive -Path "./*" -DestinationPath $nomePacote -Force -CompressionLevel Optimal
    $tamanho = (Get-ChildItem $nomePacote).Length / 1MB
    Write-Host "   Pacote criado com sucesso: $([math]::Round($tamanho, 2)) MB" -ForegroundColor Green
}
catch {
    Write-Host "   ERRO ao criar pacote: $_" -ForegroundColor Red
    exit 1
}

# 2. Criar script de instalação para o servidor
Write-Host "2. Criando script de instalação para o servidor..." -ForegroundColor Cyan

$scriptInstalacao = @"
#!/bin/bash

# Script de instalação automática - Sistema E-SIC
# Gerado em: $(Get-Date)

TIMESTAMP=`$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/tmp/esic-backup-`$TIMESTAMP"
ESIC_DIR="$CaminhoRemoto"
PACOTE_ZIP="/tmp/$nomePacote"

echo "=== INSTALAÇÃO AUTOMÁTICA E-SIC ==="
echo "Timestamp: `$TIMESTAMP"
echo "Backup: `$BACKUP_DIR"
echo ""

# Verificar se arquivo existe
if [ ! -f "`$PACOTE_ZIP" ]; then
    echo "ERRO: Arquivo não encontrado: `$PACOTE_ZIP"
    exit 1
fi

# Criar backup
echo "Criando backup..."
sudo mkdir -p `$BACKUP_DIR
sudo cp -r `$ESIC_DIR/* `$BACKUP_DIR/ 2>/dev/null || true

# Preservar configurações
echo "Preservando configurações..."
[ -f "`$ESIC_DIR/.env" ] && sudo cp `$ESIC_DIR/.env /tmp/env_backup_`$TIMESTAMP
[ -d "`$ESIC_DIR/uploads" ] && sudo cp -r `$ESIC_DIR/uploads /tmp/uploads_backup_`$TIMESTAMP
[ -d "`$ESIC_DIR/logs" ] && sudo cp -r `$ESIC_DIR/logs /tmp/logs_backup_`$TIMESTAMP

# Parar serviços
echo "Parando LiteSpeed..."
sudo systemctl stop litespeed

# Limpar diretório
echo "Removendo arquivos antigos..."
sudo rm -rf `$ESIC_DIR/*

# Extrair novo sistema
echo "Extraindo novo sistema..."
cd /tmp
unzip -q `$PACOTE_ZIP -d esic_novo/
sudo cp -r esic_novo/* `$ESIC_DIR/

# Restaurar configurações
echo "Restaurando configurações..."
[ -f "/tmp/env_backup_`$TIMESTAMP" ] && sudo cp /tmp/env_backup_`$TIMESTAMP `$ESIC_DIR/.env
[ -d "/tmp/uploads_backup_`$TIMESTAMP" ] && sudo cp -r /tmp/uploads_backup_`$TIMESTAMP/* `$ESIC_DIR/uploads/ 2>/dev/null || true
[ -d "/tmp/logs_backup_`$TIMESTAMP" ] && sudo cp -r /tmp/logs_backup_`$TIMESTAMP/* `$ESIC_DIR/logs/ 2>/dev/null || true

# Ajustar permissões
echo "Ajustando permissões..."
sudo chown -R dalmo:dalmo `$ESIC_DIR
sudo chmod -R 755 `$ESIC_DIR
sudo chmod -R 777 `$ESIC_DIR/uploads 2>/dev/null || true
sudo chmod -R 777 `$ESIC_DIR/logs 2>/dev/null || true
sudo chmod -R 777 `$ESIC_DIR/cache 2>/dev/null || true
sudo chmod -R 777 `$ESIC_DIR/storage 2>/dev/null || true

# Iniciar serviços
echo "Iniciando LiteSpeed..."
sudo systemctl start litespeed

# Limpeza
rm -rf /tmp/esic_novo/

echo "=== INSTALAÇÃO CONCLUÍDA ==="
echo "Sistema atualizado com sucesso!"
echo "Backup em: `$BACKUP_DIR"
echo "Teste: https://$Servidor/esic"
"@

Set-Content -Path "instalacao_automatica.sh" -Value $scriptInstalacao -Encoding UTF8

Write-Host "   Script de instalação criado: instalacao_automatica.sh" -ForegroundColor Green

# 3. Instruções detalhadas
Write-Host "3. Preparando instruções de execução..." -ForegroundColor Cyan

$instrucoes = @"
=== INSTRUÇÕES PARA ATUALIZAÇÃO COMPLETA ===

PASSO 1: Transferir arquivos para o servidor
Execute no PowerShell (Windows) ou Terminal (Mac/Linux):

scp $nomePacote ${Usuario}@${Servidor}:/tmp/
scp instalacao_automatica.sh ${Usuario}@${Servidor}:/tmp/

PASSO 2: Conectar ao servidor
ssh ${Usuario}@${Servidor}

PASSO 3: Executar instalação automática
chmod +x /tmp/instalacao_automatica.sh
bash /tmp/instalacao_automatica.sh

PASSO 4: Verificar funcionamento
https://${Servidor}/esic

=== COMANDOS MANUAIS (caso precise) ===

# Verificar status do LiteSpeed
sudo systemctl status litespeed

# Ver logs em tempo real
sudo tail -f /var/log/litespeed/error.log

# Verificar permissões
ls -la $CaminhoRemoto

# Restaurar backup (se necessário)
BACKUP_DIR=`$(ls -td /tmp/esic-backup-* | head -1)
sudo cp -r `$BACKUP_DIR/* $CaminhoRemoto/

=== ARQUIVOS CRIADOS ===
- $nomePacote (sistema completo)
- instalacao_automatica.sh (script de instalação)
- instrucoes_atualizacao.txt (este arquivo)

=== INFORMAÇÕES IMPORTANTES ===
- Backup automático será criado antes da instalação
- Configurações (.env) serão preservadas
- Uploads e logs serão mantidos
- Permissões serão ajustadas automaticamente

Data: $(Get-Date)
Servidor: $Servidor
Usuário: $Usuario
"@

Set-Content -Path "instrucoes_atualizacao.txt" -Value $instrucoes -Encoding UTF8

Write-Host "   Instruções salvas em: instrucoes_atualizacao.txt" -ForegroundColor Green

# 4. Exibir resumo
Write-Host ""
Write-Host "=== ARQUIVOS PREPARADOS ===" -ForegroundColor Green
Write-Host "Pacote do sistema: $nomePacote ($([math]::Round($tamanho, 2)) MB)" -ForegroundColor White
Write-Host "Script de instalação: instalacao_automatica.sh" -ForegroundColor White
Write-Host "Instruções: instrucoes_atualizacao.txt" -ForegroundColor White
Write-Host ""

Write-Host "=== PRÓXIMOS PASSOS ===" -ForegroundColor Yellow
Write-Host "1. Transfira os arquivos:" -ForegroundColor White
Write-Host "   scp $nomePacote ${Usuario}@${Servidor}:/tmp/" -ForegroundColor Cyan
Write-Host "   scp instalacao_automatica.sh ${Usuario}@${Servidor}:/tmp/" -ForegroundColor Cyan
Write-Host ""
Write-Host "2. Execute no servidor:" -ForegroundColor White
Write-Host "   ssh ${Usuario}@${Servidor}" -ForegroundColor Cyan
Write-Host "   chmod +x /tmp/instalacao_automatica.sh" -ForegroundColor Cyan
Write-Host "   bash /tmp/instalacao_automatica.sh" -ForegroundColor Cyan
Write-Host ""
Write-Host "3. Teste o sistema:" -ForegroundColor White
Write-Host "   https://${Servidor}/esic" -ForegroundColor Cyan

Write-Host ""
Write-Host "Processo de preparacao concluido!" -ForegroundColor Green
Write-Host "Todos os arquivos estao prontos para transferencia." -ForegroundColor Green
