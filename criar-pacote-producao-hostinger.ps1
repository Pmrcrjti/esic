     # CRIAR PACOTE DE PRODUCAO - E-SIC HOSTINGER
# ==========================================

$ErrorActionPreference = "Stop"

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "CRIAR PACOTE DE PRODUCAO - E-SIC" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Configuracoes
$sourceDir = "C:\xampp\htdocs\esic"
$tempDir = "C:\xampp\htdocs\esic-producao-temp"
$outputDir = "C:\xampp\htdocs"
$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$zipName = "esic-producao-hostinger-$timestamp.zip"
$zipPath = Join-Path $outputDir $zipName

# Verificar diretorio fonte
if (-not (Test-Path $sourceDir)) {
    Write-Host "ERRO: Diretorio fonte nao encontrado" -ForegroundColor Red
    exit 1
}

Write-Host "Preparando pacote de producao..." -ForegroundColor Yellow
Write-Host ""

# Criar diretorio temporario
if (Test-Path $tempDir) {
    Write-Host "Removendo diretorio temporario anterior..." -ForegroundColor Gray
    Remove-Item -Path $tempDir -Recurse -Force
}

New-Item -ItemType Directory -Path $tempDir -Force | Out-Null

# Lista de arquivos e diretorios a EXCLUIR
$excludePatterns = @(
    "*.ps1", "*.bat", "*.cmd", "*.sh",
    ".git*", ".vscode", ".idea", "node_modules",
    "*DEPLOY*.md", "*DIAGNOSTICO*.md", "*CORRECAO*.md",
    "*CORRIGIR*.md", "*CRIAR*.md", "*CHECKLIST*.md",
    "*COMANDOS*.txt", "*CAMINHO*.md", "*.code-workspace",
    "*.conf", "*.log", "*.tmp", "*.bak", "*.swp",
    "*test*.php", "*debug*.php", "*exemplo*.php",
    "central-testes.html", "*.zip", "*.tar.gz", "*.rar"
)

Write-Host "Copiando arquivos..." -ForegroundColor Yellow

# Copiar todos os arquivos
Copy-Item -Path "$sourceDir\*" -Destination $tempDir -Recurse -Force

# Remover arquivos excluidos
Write-Host "Removendo arquivos desnecessarios..." -ForegroundColor Yellow

foreach ($pattern in $excludePatterns) {
    $filesToRemove = Get-ChildItem -Path $tempDir -Recurse -Include $pattern -Force -ErrorAction SilentlyContinue
    foreach ($file in $filesToRemove) {
        Remove-Item -Path $file.FullName -Recurse -Force -ErrorAction SilentlyContinue
    }
}

# Criar diretorios necessarios
$requiredDirs = @("uploads", "logs", "uploads/anexos", "uploads/temp")

foreach ($dir in $requiredDirs) {
    $dirPath = Join-Path $tempDir $dir
    if (-not (Test-Path $dirPath)) {
        New-Item -ItemType Directory -Path $dirPath -Force | Out-Null
    }
    $gitkeepPath = Join-Path $dirPath ".gitkeep"
    New-Item -ItemType File -Path $gitkeepPath -Force | Out-Null
}

# Criar README de instalacao
$readmeContent = @"
E-SIC - PACOTE DE PRODUCAO
Hostinger VPS - AlmaLinux 9 + OpenLiteSpeed

Data: $(Get-Date -Format "dd/MM/yyyy HH:mm:ss")

INSTALACAO:

1. Upload via SCP:
   scp -r * root@srv1018505.hstgr.cloud:/home/rioclaro.rj.gov.br/public_html/esic/

2. Configurar permissoes:
   cd /home/rioclaro.rj.gov.br/public_html/esic
   sudo chown -R nobody:nobody .
   sudo find . -type d -exec chmod 755 {} \;
   sudo find . -type f -exec chmod 644 {} \;
   sudo chmod 775 uploads logs

3. Configurar banco de dados:
   sudo nano app/config/Database.php
   mysql -u esic_user -p esic_db < database/esic_schema.sql

4. Testar: https://rioclaro.rj.gov.br/esic/

Consulte: DEPLOY_HOSTINGER_VPS_OPENLITESPEED.md
"@

$readmeContent | Out-File -FilePath (Join-Path $tempDir "INSTALACAO.txt") -Encoding UTF8

# Criar checklist
$checklistContent = @"
CHECKLIST DE INSTALACAO

[ ] OpenLiteSpeed rodando
[ ] MariaDB configurado
[ ] PHP 8.2 instalado
[ ] Banco esic_db criado
[ ] Arquivos enviados
[ ] Permissoes configuradas
[ ] Database.php configurado
[ ] Schema SQL importado
[ ] Sistema testado

CONCLUIDO EM: ___/___/___
"@

$checklistContent | Out-File -FilePath (Join-Path $tempDir "CHECKLIST.txt") -Encoding UTF8

# Estatisticas
Write-Host ""
Write-Host "CONTEUDO DO PACOTE:" -ForegroundColor Cyan
$totalFiles = (Get-ChildItem -Path $tempDir -Recurse -File).Count
$totalSize = (Get-ChildItem -Path $tempDir -Recurse -File | Measure-Object -Property Length -Sum).Sum / 1MB
Write-Host "Arquivos: $totalFiles" -ForegroundColor White
Write-Host "Tamanho: $([math]::Round($totalSize, 2)) MB" -ForegroundColor White
Write-Host ""

# Criar ZIP
Write-Host "Criando arquivo ZIP..." -ForegroundColor Yellow

try {
    Add-Type -AssemblyName System.IO.Compression.FileSystem
    [System.IO.Compression.ZipFile]::CreateFromDirectory($tempDir, $zipPath, [System.IO.Compression.CompressionLevel]::Optimal, $false)

    Write-Host ""
    Write-Host "PACOTE CRIADO COM SUCESSO!" -ForegroundColor Green
    Write-Host ""
    Write-Host "Arquivo: $zipName" -ForegroundColor Cyan
    Write-Host "Local: $zipPath" -ForegroundColor Cyan

    $zipSize = (Get-Item $zipPath).Length / 1MB
    Write-Host "Tamanho ZIP: $([math]::Round($zipSize, 2)) MB" -ForegroundColor Cyan
    Write-Host ""

}
catch {
    Write-Host "ERRO ao criar ZIP: $_" -ForegroundColor Red
    exit 1
}

# Limpar temporario
Remove-Item -Path $tempDir -Recurse -Force

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "PROXIMOS PASSOS" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. Extrair o ZIP" -ForegroundColor Yellow
Write-Host "2. Enviar para o servidor via SCP" -ForegroundColor Yellow
Write-Host "3. Configurar permissoes e banco" -ForegroundColor Yellow
Write-Host ""

# Abrir Explorer
$openExplorer = Read-Host "Abrir Explorer? (S/N)"
if ($openExplorer -eq "S" -or $openExplorer -eq "s") {
    explorer.exe "/select,$zipPath"
}

Write-Host ""
Write-Host "Concluido!" -ForegroundColor Green
