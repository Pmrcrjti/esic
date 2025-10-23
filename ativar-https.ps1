# Script para ativar HTTPS no E-SIC
# Execute como Administrador

Write-Host "==================================" -ForegroundColor Cyan
Write-Host "  Configurando HTTPS para E-SIC  " -ForegroundColor Cyan
Write-Host "==================================" -ForegroundColor Cyan
Write-Host ""

$vhostsFile = "C:\xampp\apache\conf\extra\httpd-vhosts.conf"
$backupFile = "C:\xampp\apache\conf\extra\httpd-vhosts.conf.backup-" + (Get-Date -Format "yyyyMMdd-HHmmss")

# Verificar se já existe configuração SSL para esic.local
$conteudo = Get-Content $vhostsFile -Raw
if ($conteudo -match "<VirtualHost \*:443>[\s\S]*?ServerName esic\.local") {
    Write-Host "✓ Configuração SSL para esic.local já existe!" -ForegroundColor Green
    Write-Host ""
    Write-Host "Acesse: https://esic.local" -ForegroundColor Yellow
    exit
}

# Fazer backup
Write-Host "1. Criando backup..." -ForegroundColor Yellow
Copy-Item $vhostsFile $backupFile
Write-Host "   Backup salvo em: $backupFile" -ForegroundColor Gray
Write-Host ""

# Adicionar configuração SSL
Write-Host "2. Adicionando configuração SSL..." -ForegroundColor Yellow
$sslConfig = @"

##
## E-SIC - Virtual Host HTTPS
##
<VirtualHost *:443>
    ServerName esic.local
    DocumentRoot "C:/xampp/htdocs/esic"

    SSLEngine on
    SSLCertificateFile "conf/ssl.crt/server.crt"
    SSLCertificateKeyFile "conf/ssl.key/server.key"

    <Directory "C:/xampp/htdocs/esic">
        Options Indexes FollowSymLinks MultiViews
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog "logs/esic-ssl-error.log"
    CustomLog "logs/esic-ssl-access.log" combined
</VirtualHost>
"@

Add-Content -Path $vhostsFile -Value $sslConfig
Write-Host "   ✓ Configuração adicionada" -ForegroundColor Green
Write-Host ""

# Reiniciar Apache
Write-Host "3. Reiniciando Apache..." -ForegroundColor Yellow
try {
    net stop Apache2.4 2>$null
    Start-Sleep -Seconds 2
    net start Apache2.4
    Write-Host "   ✓ Apache reiniciado com sucesso" -ForegroundColor Green
}
catch {
    Write-Host "   ⚠ Erro ao reiniciar Apache. Reinicie manualmente pelo Painel XAMPP" -ForegroundColor Red
}

Write-Host ""
Write-Host "==================================" -ForegroundColor Green
Write-Host "  HTTPS ATIVADO COM SUCESSO!     " -ForegroundColor Green
Write-Host "==================================" -ForegroundColor Green
Write-Host ""
Write-Host "Acesse agora:" -ForegroundColor Cyan
Write-Host "  • HTTP:  http://esic.local" -ForegroundColor White
Write-Host "  • HTTPS: https://esic.local" -ForegroundColor White
Write-Host ""
Write-Host "NOTA: Seu navegador mostrará aviso de certificado" -ForegroundColor Yellow
Write-Host "      não confiável (certificado auto-assinado)." -ForegroundColor Yellow
Write-Host "      Clique em 'Avançado' e 'Continuar para o site'." -ForegroundColor Yellow
Write-Host ""
