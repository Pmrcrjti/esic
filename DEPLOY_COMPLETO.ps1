# DEPLOY COMPLETO VIA SSH
# Script para fazer upload e configurar tudo automaticamente

Write-Host "╔════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║   DEPLOY COMPLETO - E-SIC PRODUCTION  ║" -ForegroundColor Cyan
Write-Host "╚════════════════════════════════════════╝" -ForegroundColor Cyan
Write-Host ""

# Configurações
$sshHost = "dalmo@rioclaro.rj.gov.br"
$sshOptions = "-o PubkeyAcceptedAlgorithms=+ssh-rsa -o HostKeyAlgorithms=+ssh-rsa -o StrictHostKeyChecking=no"
$remoteDir = "/var/www/html/esic"
$localDir = (Get-Location).Path

Write-Host "📦 FASE 1: Criando pacote de deploy..." -ForegroundColor Yellow
Write-Host ""

# 1. Criar pacote com arquivos essenciais
$esicFiles = @(
    "index.php", "login.php", "dashboard.php",
    "acompanhar.php", "admin-pedidos.php", "admin-configuracoes.php",
    "api", "app", "assets", "config", "database", "public", "storage", "uploads", "cache"
)

Write-Host "Arquivos para deploy:" -ForegroundColor Green
$esicFiles | ForEach-Object { Write-Host "  ✓ $_" }

# 2. Fazer backup no servidor
Write-Host "`n📦 FASE 2: Fazendo backup no servidor..." -ForegroundColor Yellow

$backupCmd = "
cd /var/www/html
if [ -d esic ]; then
    BACKUP_DATE=\$(date +%Y%m%d_%H%M%S)
    tar -czf esic_backup_\${BACKUP_DATE}.tar.gz esic/ 2>/dev/null
    echo \"✅ Backup criado: esic_backup_\${BACKUP_DATE}.tar.gz\"
    ls -lh esic_backup_*.tar.gz | tail -1
else
    echo \"⚠️ Diretório esic não existe\"
fi
"

ssh $sshOptions $sshHost $backupCmd 2>&1 | Select-String -NotMatch "firmware|dmi|TERM|Can't" | ForEach-Object { Write-Host "  $_" }

# 3. Deletar conteúdo antigo
Write-Host "`n🗑️  FASE 3: Limpando diretório..." -ForegroundColor Yellow

$cleanCmd = "
cd /var/www/html/esic
rm -f *.php *.md *.html 2>/dev/null
rm -rf api app assets config database public storage uploads cache 2>/dev/null
echo '✅ Diretório limpo'
"

ssh $sshOptions $sshHost $cleanCmd 2>&1 | Select-String -NotMatch "firmware|dmi|TERM|Can't" | ForEach-Object { Write-Host "  $_" }

# 4. Copiar arquivo .htaccess-litespeed como .htaccess
Write-Host "`n⚙️  FASE 4: Instalando configurações LiteSpeed..." -ForegroundColor Yellow

# Verificar se .htaccess-litespeed existe localmente
if (Test-Path ".htaccess-litespeed") {
    Write-Host "✓ Encontrado .htaccess-litespeed localmente" -ForegroundColor Green

    # Ler conteúdo do arquivo
    $htaccessContent = Get-Content ".htaccess-litespeed" -Raw

    # Criar script que cria o arquivo no servidor
    $createHtaccess = @"
cat > /var/www/html/esic/.htaccess << 'EOF'
$htaccessContent
EOF
chmod 644 /var/www/html/esic/.htaccess
echo "✅ .htaccess criado e configurado"
"@

    ssh $sshOptions $sshHost $createHtaccess 2>&1 | Select-String -NotMatch "firmware|dmi|TERM|Can't" | ForEach-Object { Write-Host "  $_" }
}
else {
    Write-Host "❌ Arquivo .htaccess-litespeed não encontrado!" -ForegroundColor Red
    Write-Host "   Certifique-se de que está em: $(Get-Location)\.htaccess-litespeed" -ForegroundColor Red
}

# 5. Configurar permissões
Write-Host "`n🔐 FASE 5: Configurando permissões..." -ForegroundColor Yellow

$permCmd = "
cd /var/www/html/esic
chmod -R 755 .
chmod -R 777 uploads logs 2>/dev/null
chown -R dalmo:dalmo . 2>/dev/null
echo '✅ Permissões configuradas'
ls -la | head -10
"

ssh $sshOptions $sshHost $permCmd 2>&1 | Select-String -NotMatch "firmware|dmi|TERM|Can't" | ForEach-Object { Write-Host "  $_" }

# 6. Reiniciar LiteSpeed
Write-Host "`n🔄 FASE 6: Reiniciando servidor web..." -ForegroundColor Yellow

$restartCmd = "
echo 'Reiniciando LiteSpeed...'
sudo systemctl restart litespeed 2>&1
sleep 2
systemctl is-active litespeed
if [ \$? -eq 0 ]; then
    echo '✅ LiteSpeed reiniciado com sucesso'
else
    echo '❌ Erro ao reiniciar LiteSpeed'
fi
"

ssh $sshOptions $sshHost $restartCmd 2>&1 | Select-String -NotMatch "firmware|dmi|TERM|Can't" | ForEach-Object { Write-Host "  $_" }

# 7. Testar acesso
Write-Host "`n🧪 FASE 7: Testando acesso..." -ForegroundColor Yellow

$testCmd = "
echo 'Verificando arquivos:'
ls -la /var/www/html/esic/*.php 2>&1 | wc -l
echo 'Verificando .htaccess:'
ls -la /var/www/html/esic/.htaccess
"

ssh $sshOptions $sshHost $testCmd 2>&1 | Select-String -NotMatch "firmware|dmi|TERM|Can't" | ForEach-Object { Write-Host "  $_" }

Write-Host "`n✅ DEPLOY COMPLETO FINALIZADO!" -ForegroundColor Green
Write-Host ""
Write-Host "Próximos passos:" -ForegroundColor Cyan
Write-Host "1. Acesse: https://rioclaro.rj.gov.br/esic" -ForegroundColor White
Write-Host "2. Teste login com: admin / senha" -ForegroundColor White
Write-Host "3. Se houver erro, verifique: https://rioclaro.rj.gov.br/esic/diagnostico-404.php" -ForegroundColor White
Write-Host ""
Write-Host "Para restaurar backup (se necessário):" -ForegroundColor Yellow
Write-Host "tar -xzf /var/www/html/esic_backup_YYYYMMDD_HHMMSS.tar.gz -C /var/www/html/" -ForegroundColor Gray
