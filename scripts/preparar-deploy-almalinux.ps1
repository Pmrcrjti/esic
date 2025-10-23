# 🚀 Script de Preparação para Deploy no AlmaLinux 9
# Execute este script no PowerShell antes de fazer o upload

Write-Host "╔══════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║  🚀 E-SIC - Preparação para Deploy no AlmaLinux 9      ║" -ForegroundColor Cyan
Write-Host "╚══════════════════════════════════════════════════════════╝" -ForegroundColor Cyan
Write-Host ""

# Definir diretórios
$sourceDir = "C:\xampp\htdocs\esic"
$deployDir = "C:\temp\esic-almalinux"

Write-Host "📁 Diretórios:" -ForegroundColor Yellow
Write-Host "   Origem: $sourceDir"
Write-Host "   Destino: $deployDir"
Write-Host ""

# Verificar se diretório de origem existe
if (-not (Test-Path $sourceDir)) {
    Write-Host "❌ Diretório de origem não encontrado: $sourceDir" -ForegroundColor Red
    exit 1
}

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
    "esic-dev-macos.zip",
    "esic-hostinger.zip"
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

# Configurar arquivo .env
Write-Host ""
Write-Host "⚙️  Configurando arquivo .env para AlmaLinux..." -ForegroundColor Cyan
$envPath = Join-Path $deployDir ".env"

if (-not (Test-Path $envPath)) {
    Write-Host "📝 Criando arquivo .env para produção:" -ForegroundColor Yellow
    Write-Host ""

    # Solicitar informações do banco
    Write-Host "🗄️  INFORMAÇÕES DO BANCO DE DADOS:" -ForegroundColor Yellow
    Write-Host "   (Pressione Enter para usar valores padrão)"
    Write-Host ""

    $dbHost = Read-Host "   Host do banco (Enter para 'localhost')"
    if ([string]::IsNullOrWhiteSpace($dbHost)) { $dbHost = "localhost" }

    $dbName = Read-Host "   Nome do banco (Enter para 'esic_db')"
    if ([string]::IsNullOrWhiteSpace($dbName)) { $dbName = "esic_db" }

    $dbUser = Read-Host "   Usuário do banco (Enter para 'esic_user')"
    if ([string]::IsNullOrWhiteSpace($dbUser)) { $dbUser = "esic_user" }

    $dbPass = Read-Host "   Senha do banco"
    if ([string]::IsNullOrWhiteSpace($dbPass)) {
        Write-Host "   ⚠️  Senha vazia - você precisará configurar depois" -ForegroundColor Yellow
        $dbPass = "ALTERAR_SENHA_AQUI"
    }

    Write-Host ""
    $domain = Read-Host "   Domínio do site (Enter para 'https://rioclaro.rj.gov.br')"
    if ([string]::IsNullOrWhiteSpace($domain)) { $domain = "https://rioclaro.rj.gov.br" }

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
MAIL_HOST=localhost
MAIL_PORT=25
MAIL_USER=
MAIL_PASS=
MAIL_FROM=noreply@rioclaro.rj.gov.br
MAIL_FROM_NAME=E-SIC Rio Claro

# Sessão
SESSION_LIFETIME=7200
SESSION_COOKIE_NAME=esic_session

# Upload
UPLOAD_MAX_SIZE=10485760
UPLOAD_ALLOWED_TYPES=pdf,doc,docx,jpg,jpeg,png,zip

# Timezone
TIMEZONE=America/Sao_Paulo

# Debug (DESABILITADO EM PRODUÇÃO)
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
    Write-Host "⚠️  Arquivo .htaccess não encontrado!" -ForegroundColor Yellow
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

# Criar arquivo ZIP
Write-Host ""
Write-Host "📦 Deseja criar um arquivo ZIP para upload? (S/N)" -ForegroundColor Yellow
$createZip = Read-Host
if ($createZip -eq 'S' -or $createZip -eq 's') {
    $zipPath = "C:\temp\esic-almalinux.zip"
    Write-Host "🗜️  Criando arquivo ZIP..." -ForegroundColor Cyan

    if (Test-Path $zipPath) {
        Remove-Item $zipPath -Force
    }

    Compress-Archive -Path "$deployDir\*" -DestinationPath $zipPath -CompressionLevel Optimal
    $zipSize = [math]::Round((Get-Item $zipPath).Length / 1MB, 2)

    Write-Host "✅ ZIP criado: $zipPath ($zipSize MB)" -ForegroundColor Green
}

# Criar script de deploy para o servidor
Write-Host ""
Write-Host "📜 Criando script de deploy para o servidor..." -ForegroundColor Cyan

$deployScriptPath = Join-Path $deployDir "deploy-auto.sh"
$deployScriptContent = @'
#!/bin/bash
# Script de deploy automático para AlmaLinux 9
# Execute como root: sudo bash deploy-auto.sh

echo "🚀 Deploy Automático E-SIC no AlmaLinux 9"
echo ""

DEPLOY_DIR="/var/www/html"
BACKUP_DIR="/var/backups/esic"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")

# Fazer backup
echo "📦 Fazendo backup..."
mkdir -p $BACKUP_DIR
if [ -d "$DEPLOY_DIR" ]; then
    tar -czf $BACKUP_DIR/esic_backup_$TIMESTAMP.tar.gz $DEPLOY_DIR 2>/dev/null
    echo "✅ Backup salvo"
fi

# Ajustar permissões
echo "🔧 Ajustando permissões..."
cd $DEPLOY_DIR
chown -R apache:apache .
find . -type d -exec chmod 755 {} \;
find . -type f -exec chmod 644 {} \;
chmod 775 uploads logs cache 2>/dev/null

# Configurar SELinux
echo "🔐 Configurando SELinux..."
chcon -R -t httpd_sys_content_t $DEPLOY_DIR
chcon -R -t httpd_sys_rw_content_t $DEPLOY_DIR/uploads 2>/dev/null
chcon -R -t httpd_sys_rw_content_t $DEPLOY_DIR/logs 2>/dev/null
chcon -R -t httpd_sys_rw_content_t $DEPLOY_DIR/cache 2>/dev/null
setsebool -P httpd_unified on
setsebool -P httpd_can_network_connect_db on

# Reiniciar Apache
echo "🔄 Reiniciando Apache..."
systemctl restart httpd

# Testar
echo "🧪 Testando..."
HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" http://localhost/login.php)
echo "   HTTP Response: $HTTP_CODE"

echo ""
echo "✅ Deploy concluído!"
echo "🌐 Acesse: http://rioclaro.rj.gov.br/login.php"
'@

$deployScriptContent | Out-File -FilePath $deployScriptPath -Encoding UTF8
Write-Host "✅ Script deploy-auto.sh criado" -ForegroundColor Green

# Resumo final
Write-Host ""
Write-Host "╔══════════════════════════════════════════════════════════╗" -ForegroundColor Green
Write-Host "║            ✅ PREPARAÇÃO CONCLUÍDA! ✅                  ║" -ForegroundColor Green
Write-Host "╚══════════════════════════════════════════════════════════╝" -ForegroundColor Green
Write-Host ""
Write-Host "📂 Arquivos prontos em: $deployDir" -ForegroundColor Cyan
if ($createZip -eq 'S' -or $createZip -eq 's') {
    Write-Host "📦 Arquivo ZIP: C:\temp\esic-almalinux.zip" -ForegroundColor Cyan
}
Write-Host ""
Write-Host "🚀 PRÓXIMOS PASSOS:" -ForegroundColor Yellow
Write-Host ""
Write-Host "OPÇÃO 1 - Upload via SCP:" -ForegroundColor White
Write-Host "  scp -r $deployDir\* root@rioclaro.rj.gov.br:/var/www/html/" -ForegroundColor Gray
Write-Host ""
Write-Host "OPÇÃO 2 - Upload do ZIP via SCP:" -ForegroundColor White
if ($createZip -eq 'S' -or $createZip -eq 's') {
    Write-Host "  scp C:\temp\esic-almalinux.zip root@rioclaro.rj.gov.br:/tmp/" -ForegroundColor Gray
    Write-Host "  ssh root@rioclaro.rj.gov.br 'cd /var/www/html && unzip -o /tmp/esic-almalinux.zip'" -ForegroundColor Gray
}
else {
    Write-Host "  (Você não criou o ZIP)" -ForegroundColor Gray
}
Write-Host ""
Write-Host "OPÇÃO 3 - Upload via FileZilla (SFTP):" -ForegroundColor White
Write-Host "  Host: sftp://rioclaro.rj.gov.br" -ForegroundColor Gray
Write-Host "  Porta: 22" -ForegroundColor Gray
Write-Host "  Usuário: root" -ForegroundColor Gray
Write-Host "  Destino: /var/www/html" -ForegroundColor Gray
Write-Host ""
Write-Host "Depois de fazer upload, execute no servidor:" -ForegroundColor White
Write-Host "  ssh root@rioclaro.rj.gov.br" -ForegroundColor Gray
Write-Host "  cd /var/www/html" -ForegroundColor Gray
Write-Host "  bash deploy-auto.sh" -ForegroundColor Gray
Write-Host ""
Write-Host "📚 Documentação completa: DEPLOY-ALMALINUX-AUTO.md" -ForegroundColor Cyan
Write-Host ""
Write-Host "🎉 Boa sorte com o deploy!" -ForegroundColor Green
Write-Host ""

# Abrir diretório de deploy
Write-Host "Deseja abrir o diretório de deploy no Explorer? (S/N)" -ForegroundColor Yellow
$openDir = Read-Host
if ($openDir -eq 'S' -or $openDir -eq 's') {
    explorer $deployDir
}
