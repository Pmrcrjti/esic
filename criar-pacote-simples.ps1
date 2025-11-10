# Script simples para criar pacote de produção
$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$sourceDir = "C:\xampp\htdocs\esic"
$destDir = "C:\xampp\htdocs\esic_producao_$timestamp"
$zipFile = "C:\xampp\htdocs\esic_producao_$timestamp.zip"

Write-Host "Criando pacote de producao..." -ForegroundColor Green

# Criar pasta destino
New-Item -ItemType Directory -Path $destDir -Force | Out-Null

# Copiar arquivos essenciais
Write-Host "Copiando arquivos..." -ForegroundColor Yellow

# Criar estrutura de pastas
$folders = @("app", "assets", "includes", "database", "uploads", "logs", "cache", "auth", "vendor")
foreach ($folder in $folders) {
    $path = Join-Path $destDir $folder
    New-Item -ItemType Directory -Path $path -Force | Out-Null
}

# Copiar arquivos PHP principais
$phpFiles = @(
    "index.php", "login.php", "logout.php", "dashboard.php",
    "perfil.php", "novo-pedido-v2.php", "enviar-pedido.php",
    "meus-pedidos.php", "detalhes-pedido.php", "acompanhar-v2.php",
    "recurso.php", "transparencia.php", "sobre.php", "home.php",
    "admin.php", "admin-pedidos.php", "admin-usuarios.php",
    "admin-relatorios.php", "admin-configuracoes.php",
    "bootstrap.php", "recuperar-senha.php"
)

foreach ($file in $phpFiles) {
    $source = Join-Path $sourceDir $file
    if (Test-Path $source) {
        Copy-Item $source -Destination $destDir -Force
    }
}

# Copiar pastas completas
$copyFolders = @("app", "assets", "includes", "auth", "vendor")
foreach ($folder in $copyFolders) {
    $source = Join-Path $sourceDir $folder
    $dest = Join-Path $destDir $folder
    if (Test-Path $source) {
        Copy-Item -Path $source -Destination $dest -Recurse -Force -ErrorAction SilentlyContinue
    }
}

# Copiar arquivos SQL
if (Test-Path "$sourceDir\database") {
    Copy-Item "$sourceDir\database\*.sql" -Destination "$destDir\database\" -Force -ErrorAction SilentlyContinue
}

# Copiar arquivos de configuração
$configFiles = @(".env.example", ".env.production.example", ".htaccess", "composer.json", "composer.lock", ".gitignore")
foreach ($file in $configFiles) {
    $source = Join-Path $sourceDir $file
    if (Test-Path $source) {
        Copy-Item $source -Destination $destDir -Force
    }
}

# Copiar documentação
$docs = @("README.md", "LICENSE", "DEPLOY_ALMALINUX9.md")
foreach ($doc in $docs) {
    $source = Join-Path $sourceDir $doc
    if (Test-Path $source) {
        Copy-Item $source -Destination $destDir -Force
    }
}

# Criar arquivos vazios em pastas importantes
New-Item -ItemType File -Path "$destDir\uploads\.gitkeep" -Force | Out-Null
New-Item -ItemType File -Path "$destDir\logs\.gitkeep" -Force | Out-Null
New-Item -ItemType File -Path "$destDir\cache\.gitkeep" -Force | Out-Null

# Criar arquivo de instruções
$instructions = @"
INSTALACAO E-SIC - PRODUCAO
===========================

1. Transfira os arquivos para: /home/esic.rioclaro.rj.gov.br/public_html/

2. Configure permissoes:
   sudo chown -R lsadm:lsadm /home/esic.rioclaro.rj.gov.br/
   sudo find public_html -type d -exec chmod 755 {} \;
   sudo find public_html -type f -exec chmod 644 {} \;
   sudo chmod 775 uploads logs cache

3. Configure .env:
   cp .env.production.example .env
   nano .env

4. Crie o banco de dados e importe a estrutura

5. Configure o Virtual Host no OpenLiteSpeed

6. Configure SSL com Let's Encrypt

Ver DEPLOY_ALMALINUX9.md para detalhes completos.
"@

Set-Content -Path "$destDir\INSTALL.txt" -Value $instructions -Force

# Criar ZIP
Write-Host "Criando arquivo ZIP..." -ForegroundColor Yellow
Compress-Archive -Path "$destDir\*" -DestinationPath $zipFile -CompressionLevel Optimal -Force

# Estatísticas
$fileCount = (Get-ChildItem -Path $destDir -Recurse -File | Measure-Object).Count
$zipSize = [math]::Round((Get-Item $zipFile).Length / 1MB, 2)

Write-Host ""
Write-Host "========================================" -ForegroundColor Green
Write-Host "PACOTE CRIADO COM SUCESSO!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""
Write-Host "Pasta: $destDir" -ForegroundColor Cyan
Write-Host "ZIP: $zipFile" -ForegroundColor Cyan
Write-Host "Arquivos: $fileCount" -ForegroundColor Cyan
Write-Host "Tamanho ZIP: $zipSize MB" -ForegroundColor Cyan
Write-Host ""
Write-Host "Abrindo pasta..." -ForegroundColor Yellow
explorer (Split-Path $destDir)
