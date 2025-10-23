# 🔧 Script de Preparação para Deploy na Hostinger
# Execute este script no PowerShell antes de fazer o upload

Write-Host "╔══════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║  🚀 E-SIC - Preparação para Deploy na Hostinger        ║" -ForegroundColor Cyan
Write-Host "╚══════════════════════════════════════════════════════════╝" -ForegroundColor Cyan
Write-Host ""

# Definir diretório de trabalho
$sourceDir = "C:\xampp\htdocs\esic"
$deployDir = "C:\temp\esic-hostinger"

Write-Host "📁 Diretórios:" -ForegroundColor Yellow
Write-Host "   Origem: $sourceDir"
Write-Host "   Destino: $deployDir"
Write-Host ""

# Criar diretório de deploy
if (Test-Path $deployDir) {
    Write-Host "⚠️  Diretório de deploy já existe. Deseja substituir? (S/N)" -ForegroundColor Yellow
    $response = Read-Host
    if ($response -eq 'S' -or $response -eq 's') {
        Remove-Item -Path $deployDir -Recurse -Force
        Write-Host "✅ Diretório anterior removido" -ForegroundColor Green
    }
    else {
        Write-Host "❌ Operação cancelada" -ForegroundColor Red
        exit
    }
}

Write-Host "📦 Criando diretório de deploy..." -ForegroundColor Cyan
New-Item -ItemType Directory -Path $deployDir -Force | Out-Null

# Copiar arquivos (excluindo desnecessários)
Write-Host "📋 Copiando arquivos..." -ForegroundColor Cyan

$exclude = @(
    ".git",
    "node_modules",
    "vendor",
    ".vscode",
    "cache",
    "logs",
    "tmp",
    "*.zip",
    "*.tar.gz",
    "*.log",
    "esic-dev-macos.zip"
)

Get-ChildItem -Path $sourceDir | Where-Object {
    $item = $_
    $shouldExclude = $false
    foreach ($pattern in $exclude) {
        if ($item.Name -like $pattern) {
            $shouldExclude = $true
            break
        }
    }
    -not $shouldExclude
} | Copy-Item -Destination $deployDir -Recurse -Force

Write-Host "✅ Arquivos copiados" -ForegroundColor Green

# Criar diretórios vazios necessários
Write-Host "📁 Criando diretórios necessários..." -ForegroundColor Cyan
$dirs = @("uploads", "logs", "cache", "tmp", "database/backups")
foreach ($dir in $dirs) {
    $fullPath = Join-Path $deployDir $dir
    New-Item -ItemType Directory -Path $fullPath -Force | Out-Null
    # Criar .gitkeep
    New-Item -ItemType File -Path (Join-Path $fullPath ".gitkeep") -Force | Out-Null
}
Write-Host "✅ Diretórios criados" -ForegroundColor Green

# Verificar arquivo .env
Write-Host ""
Write-Host "⚙️  Configurando arquivo .env..." -ForegroundColor Cyan
$envPath = Join-Path $deployDir ".env"

if (-not (Test-Path $envPath)) {
    Write-Host "📝 Arquivo .env não encontrado. Vamos criar um:" -ForegroundColor Yellow
    Write-Host ""

    # Solicitar informações
    Write-Host "🗄️  INFORMAÇÕES DO BANCO DE DADOS:" -ForegroundColor Yellow
    Write-Host "   (Você pode editar depois manualmente)"
    Write-Host ""

    $dbHost = Read-Host "   Host do banco (Enter para 'localhost')"
    if ([string]::IsNullOrWhiteSpace($dbHost)) { $dbHost = "localhost" }

    $dbName = Read-Host "   Nome do banco (ex: u123456789_esic)"
    if ([string]::IsNullOrWhiteSpace($dbName)) { $dbName = "esic_db" }

    $dbUser = Read-Host "   Usuário do banco"
    if ([string]::IsNullOrWhiteSpace($dbUser)) { $dbUser = "esic_user" }

    $dbPass = Read-Host "   Senha do banco"

    Write-Host ""
    $domain = Read-Host "   Domínio do site (ex: https://seudominio.com.br)"
    if ([string]::IsNullOrWhiteSpace($domain)) { $domain = "https://seudominio.com.br" }

    # Criar arquivo .env
    $envContent = @"
# Ambiente
APP_ENV=production
APP_DEBUG=false
APP_URL=$domain

# Informações da Organização
ORG_NAME=Prefeitura Municipal de Rio Claro - RJ
ORG_LOGO=/assets/images/logo-pmrcrj.png
ORG_EMAIL=ouvidoria@rioclaro.rj.gov.br

# Banco de Dados
DB_HOST=$dbHost
DB_PORT=3306
DB_NAME=$dbName
DB_USER=$dbUser
DB_PASS=$dbPass
DB_CHARSET=utf8mb4

# Email (configure depois)
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=587
MAIL_USER=noreply@seudominio.com.br
MAIL_PASS=
MAIL_FROM=noreply@seudominio.com.br
MAIL_FROM_NAME=E-SIC Rio Claro

# Sessão
SESSION_LIFETIME=7200
SESSION_COOKIE_NAME=esic_session

# Upload
UPLOAD_MAX_SIZE=10485760
UPLOAD_ALLOWED_TYPES=pdf,doc,docx,jpg,jpeg,png,zip

# Timezone
TIMEZONE=America/Sao_Paulo

# Debug (desabilitar em produção)
DEBUG_MODE=false
LOG_LEVEL=error
"@

    $envContent | Out-File -FilePath $envPath -Encoding UTF8
    Write-Host "✅ Arquivo .env criado" -ForegroundColor Green
}
else {
    Write-Host "✅ Arquivo .env já existe" -ForegroundColor Green
}

# Verificar .htaccess
Write-Host ""
Write-Host "🔧 Verificando .htaccess..." -ForegroundColor Cyan
$htaccessPath = Join-Path $deployDir ".htaccess"
if (Test-Path $htaccessPath) {
    Write-Host "✅ Arquivo .htaccess encontrado" -ForegroundColor Green
}
else {
    Write-Host "⚠️  Arquivo .htaccess não encontrado!" -ForegroundColor Red
}

# Estatísticas
Write-Host ""
Write-Host "📊 Estatísticas:" -ForegroundColor Cyan
$fileCount = (Get-ChildItem -Path $deployDir -Recurse -File).Count
$dirCount = (Get-ChildItem -Path $deployDir -Recurse -Directory).Count
$totalSize = (Get-ChildItem -Path $deployDir -Recurse -File | Measure-Object -Property Length -Sum).Sum
$totalSizeMB = [math]::Round($totalSize / 1MB, 2)

Write-Host "   Arquivos: $fileCount"
Write-Host "   Diretórios: $dirCount"
Write-Host "   Tamanho total: $totalSizeMB MB"

# Criar ZIP para upload (opcional)
Write-Host ""
Write-Host "📦 Deseja criar um arquivo ZIP para upload? (S/N)" -ForegroundColor Yellow
$createZip = Read-Host
if ($createZip -eq 'S' -or $createZip -eq 's') {
    $zipPath = "C:\temp\esic-hostinger.zip"
    Write-Host "🗜️  Criando arquivo ZIP..." -ForegroundColor Cyan

    if (Test-Path $zipPath) {
        Remove-Item $zipPath -Force
    }

    Compress-Archive -Path "$deployDir\*" -DestinationPath $zipPath -CompressionLevel Optimal
    $zipSize = [math]::Round((Get-Item $zipPath).Length / 1MB, 2)

    Write-Host "✅ ZIP criado: $zipPath ($zipSize MB)" -ForegroundColor Green
}

# Resumo final
Write-Host ""
Write-Host "╔══════════════════════════════════════════════════════════╗" -ForegroundColor Green
Write-Host "║            ✅ PREPARAÇÃO CONCLUÍDA! ✅                  ║" -ForegroundColor Green
Write-Host "╚══════════════════════════════════════════════════════════╝" -ForegroundColor Green
Write-Host ""
Write-Host "📂 Arquivos prontos em: $deployDir" -ForegroundColor Cyan
Write-Host ""
Write-Host "🚀 PRÓXIMOS PASSOS:" -ForegroundColor Yellow
Write-Host ""
Write-Host "1. Criar banco de dados no hPanel da Hostinger" -ForegroundColor White
Write-Host "   - Anote as credenciais (host, banco, usuário, senha)" -ForegroundColor Gray
Write-Host ""
Write-Host "2. Obter credenciais FTP/SFTP no hPanel" -ForegroundColor White
Write-Host "   - Arquivos → Gerenciador FTP" -ForegroundColor Gray
Write-Host ""
Write-Host "3. Conectar FileZilla ao servidor" -ForegroundColor White
Write-Host "   - Host: ftp.seudominio.com.br" -ForegroundColor Gray
Write-Host "   - Porta: 21 (FTP) ou 22 (SFTP)" -ForegroundColor Gray
Write-Host ""
Write-Host "4. Fazer upload dos arquivos de:" -ForegroundColor White
Write-Host "   $deployDir" -ForegroundColor Gray
Write-Host "   para: /public_html" -ForegroundColor Gray
Write-Host ""
Write-Host "5. Importar schema SQL no phpMyAdmin" -ForegroundColor White
Write-Host "   - Arquivo: database/schema_novo.sql" -ForegroundColor Gray
Write-Host ""
Write-Host "6. Ajustar permissões:" -ForegroundColor White
Write-Host "   - uploads/ → 777" -ForegroundColor Gray
Write-Host "   - logs/ → 777" -ForegroundColor Gray
Write-Host "   - cache/ → 777" -ForegroundColor Gray
Write-Host ""
Write-Host "7. Configurar SSL (Let's Encrypt gratuito)" -ForegroundColor White
Write-Host "   - Segurança → SSL no hPanel" -ForegroundColor Gray
Write-Host ""
Write-Host "8. Testar o sistema:" -ForegroundColor White
Write-Host "   - Acessar: https://seudominio.com.br/login.php" -ForegroundColor Gray
Write-Host ""
Write-Host "📚 Documentação completa: DEPLOY-HOSTINGER.md" -ForegroundColor Cyan
Write-Host "✅ Checklist rápido: DEPLOY-CHECKLIST.md" -ForegroundColor Cyan
Write-Host ""
Write-Host "🎉 Boa sorte com o deploy!" -ForegroundColor Green
Write-Host ""

# Abrir diretório de deploy
Write-Host "Deseja abrir o diretório de deploy no Explorer? (S/N)" -ForegroundColor Yellow
$openDir = Read-Host
if ($openDir -eq 'S' -or $openDir -eq 's') {
    explorer $deployDir
}
