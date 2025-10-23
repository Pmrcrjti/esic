# Script para corrigir Virtual Host do E-SIC
Write-Host "=== CORRIGINDO VIRTUAL HOST ===" -ForegroundColor Green

$vhostFile = "C:\xampp\apache\conf\extra\httpd-vhosts.conf"
$backupFile = "C:\xampp\apache\conf\extra\httpd-vhosts.conf.backup"

# Fazer backup
Write-Host "`nFazendo backup..." -ForegroundColor Cyan
Copy-Item $vhostFile $backupFile -Force
Write-Host "Backup criado: $backupFile" -ForegroundColor Green

# Ler conteúdo atual
$content = Get-Content $vhostFile -Raw

# Substituir configuração incorreta pela correta
$oldConfig = @"
# Virtual Host para E-SIC
<VirtualHost \*:80>
    ServerName esic\.local
    ServerAlias www\.esic\.local
    DocumentRoot "C:/xampp/htdocs/e-sic/public"

    <Directory "C:/xampp/htdocs/e-sic/public">
"@

$newConfig = @"
# Virtual Host para E-SIC
<VirtualHost *:80>
    ServerName esic.local
    ServerAlias www.esic.local
    DocumentRoot "C:/xampp/htdocs/esic"

    <Directory "C:/xampp/htdocs/esic">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
        DirectoryIndex index.php
    </Directory>

    ErrorLog "logs/esic-error.log"
    CustomLog "logs/esic-access.log" common
</VirtualHost>

# Manter localhost padrão
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs"
    ServerName localhost
"@

# Tentar substituição por regex
$pattern = '# Virtual Host para E-SIC.*?</VirtualHost>'
$replacement = $newConfig

if ($content -match $pattern) {
    $content = $content -replace $pattern, $replacement
    Set-Content $vhostFile $content -NoNewline
    Write-Host "`n✅ Virtual Host corrigido com sucesso!" -ForegroundColor Green
}
else {
    Write-Host "`n⚠️  Não foi possível encontrar a seção. Vou adicionar no final..." -ForegroundColor Yellow
    Add-Content $vhostFile "`n$newConfig"
    Write-Host "✅ Configuração adicionada!" -ForegroundColor Green
}

Write-Host "`n=== PRÓXIMOS PASSOS ===" -ForegroundColor Cyan
Write-Host "1. Reinicie o Apache no XAMPP Control Panel" -ForegroundColor White
Write-Host "2. Acesse: http://esic.local" -ForegroundColor Yellow
Write-Host "`nSe nao funcionar, restaure o backup:" -ForegroundColor Cyan
Write-Host "Copy-Item $backupFile $vhostFile -Force" -ForegroundColor White
