# Script para sincronização completa do sistema E-SIC com o servidor remoto
# Data: 21/10/2025

$servidor = "rioclaro.rj.gov.br"
$usuario = "dalmo"
$senha = "123456789"
$caminhoLocal = "c:\xampp\htdocs\esic"
$caminhoRemoto = "/var/www/html/esic"

Write-Host "=== SINCRONIZAÇÃO COMPLETA DO SISTEMA E-SIC ===" -ForegroundColor Green
Write-Host "Servidor: $servidor" -ForegroundColor Yellow
Write-Host "Caminho Local: $caminhoLocal" -ForegroundColor Yellow
Write-Host "Caminho Remoto: $caminhoRemoto" -ForegroundColor Yellow
Write-Host ""

# 1. Criar backup do sistema remoto atual
Write-Host "1. Criando backup do sistema atual no servidor..." -ForegroundColor Cyan
$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$backupPath = "/tmp/esic-backup-completo-$timestamp"

$sshCommand = @"
mkdir -p $backupPath
cp -r $caminhoRemoto/* $backupPath/
echo "Backup criado em: $backupPath"
ls -la $backupPath
"@

# 2. Listar arquivos que serão sincronizados
Write-Host "2. Preparando lista de arquivos para sincronização..." -ForegroundColor Cyan

# Arquivos essenciais do sistema
$arquivosEssenciais = @(
    ".env",
    ".htaccess",
    "index.php",
    "login.php",
    "login-admin.php",
    "dashboard.php",
    "novo-pedido.php",
    "acompanhar.php",
    "admin.php",
    "admin-pedidos.php",
    "admin-configuracoes.php",
    "recurso.php",
    "transparencia.php",
    "bootstrap.php"
)

# Diretórios essenciais
$diretoriosEssenciais = @(
    "app",
    "api",
    "assets",
    "config",
    "database",
    "includes",
    "public",
    "storage",
    "uploads",
    "cache",
    "logs"
)

Write-Host "Arquivos essenciais identificados:" -ForegroundColor Green
$arquivosEssenciais | ForEach-Object { Write-Host "  - $_" -ForegroundColor White }

Write-Host "Diretórios essenciais identificados:" -ForegroundColor Green
$diretoriosEssenciais | ForEach-Object { Write-Host "  - $_" -ForegroundColor White }

# 3. Criar pacote de sincronização
Write-Host "3. Criando pacote de sincronização..." -ForegroundColor Cyan
$pacoteSync = "esic_sync_completo_$timestamp.tar.gz"

# Comando para criar o pacote incluindo todos os arquivos necessários
$criarPacoteCmd = @"
cd $caminhoLocal
tar --exclude='.git' --exclude='node_modules' --exclude='vendor' --exclude='*.log' --exclude='tmp' --exclude='*.zip' -czf $pacoteSync .
echo "Pacote criado: $pacoteSync"
ls -lh $pacoteSync
"@

Write-Host "Executando criação do pacote..." -ForegroundColor Yellow
Invoke-Expression $criarPacoteCmd

# 4. Transferir pacote via SCP
Write-Host "4. Transferindo pacote para o servidor..." -ForegroundColor Cyan
$scpCommand = "scp -o StrictHostKeyChecking=no $caminhoLocal\$pacoteSync ${usuario}@${servidor}:/tmp/"

# 5. Comandos para execução no servidor
$comandosServidor = @"
# Parar serviços se necessário
sudo systemctl status litespeed

# Criar backup completo
sudo mkdir -p /tmp/esic-backup-completo-$timestamp
sudo cp -r $caminhoRemoto/* /tmp/esic-backup-completo-$timestamp/

# Extrair novo sistema
cd /tmp
tar -xzf $pacoteSync

# Parar serviços web temporariamente
sudo systemctl stop litespeed

# Fazer backup das configurações importantes
sudo cp $caminhoRemoto/.env /tmp/esic-env-backup-$timestamp
sudo cp $caminhoRemoto/.htaccess /tmp/esic-htaccess-backup-$timestamp

# Remover arquivos antigos (exceto uploads e logs)
sudo find $caminhoRemoto -type f -not -path "*/uploads/*" -not -path "*/logs/*" -not -path "*/storage/*" -delete

# Copiar novos arquivos
sudo cp -r esic/* $caminhoRemoto/

# Restaurar configurações se necessário
if [ -f /tmp/esic-env-backup-$timestamp ]; then
    sudo cp /tmp/esic-env-backup-$timestamp $caminhoRemoto/.env
fi

# Ajustar permissões
sudo chown -R dalmo:dalmo $caminhoRemoto
sudo chmod -R 755 $caminhoRemoto
sudo chmod -R 777 $caminhoRemoto/uploads
sudo chmod -R 777 $caminhoRemoto/logs
sudo chmod -R 777 $caminhoRemoto/cache
sudo chmod -R 777 $caminhoRemoto/storage

# Reiniciar serviços
sudo systemctl start litespeed
sudo systemctl status litespeed

# Verificar instalação
ls -la $caminhoRemoto
echo "Sistema sincronizado com sucesso!"
echo "Backup anterior em: /tmp/esic-backup-completo-$timestamp"
"@

# Salvar comandos em arquivo para execução manual se necessário
Set-Content -Path "$caminhoLocal\comandos-sincronizacao.sh" -Value $comandosServidor

Write-Host ""
Write-Host "=== INSTRUÇÕES PARA EXECUÇÃO ===" -ForegroundColor Green
Write-Host "1. Execute este script PowerShell para criar o pacote" -ForegroundColor Yellow
Write-Host "2. Transfira o pacote: $scpCommand" -ForegroundColor Yellow
Write-Host "3. Execute os comandos salvos em: comandos-sincronizacao.sh" -ForegroundColor Yellow
Write-Host "4. Verifique o funcionamento em: https://rioclaro.rj.gov.br/esic" -ForegroundColor Yellow

Write-Host ""
Write-Host "Pacote criado: $pacoteSync" -ForegroundColor Green
Write-Host "Comandos salvos em: comandos-sincronizacao.sh" -ForegroundColor Green
Write-Host ""
Write-Host "Pressione qualquer tecla para continuar com a transferência..."
Read-Host

# Executar transferência
Write-Host "Iniciando transferência..." -ForegroundColor Cyan
try {
    Invoke-Expression $scpCommand
    Write-Host "Transferência concluída!" -ForegroundColor Green
}
catch {
    Write-Host "Erro na transferência: $_" -ForegroundColor Red
    Write-Host "Execute manualmente: $scpCommand" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "=== PRÓXIMOS PASSOS ===" -ForegroundColor Green
Write-Host "1. Conecte-se ao servidor: ssh dalmo@rioclaro.rj.gov.br" -ForegroundColor Yellow
Write-Host "2. Execute: bash /tmp/comandos-sincronizacao.sh" -ForegroundColor Yellow
Write-Host "3. Teste o sistema: https://rioclaro.rj.gov.br/esic" -ForegroundColor Yellow
