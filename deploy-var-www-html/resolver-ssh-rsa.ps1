# Script rápido para resolver erro SSH RSA
# Execute como Administrador

Write-Host "=== RESOLVER ERRO SSH RSA ===" -ForegroundColor Green
Write-Host ""

# 1. Verificar versão OpenSSH
Write-Host "1. Verificando versão OpenSSH..." -ForegroundColor Yellow
ssh -V

# 2. Criar/editar arquivo config SSH
Write-Host "`n2. Criando arquivo de configuração SSH..." -ForegroundColor Yellow
$sshConfigPath = "$HOME\.ssh\config"

# Criar diretório se não existir
if (-not (Test-Path "$HOME\.ssh")) {
    New-Item -ItemType Directory -Path "$HOME\.ssh" -Force | Out-Null
    Write-Host "   ✅ Diretório .ssh criado" -ForegroundColor Green
}

# Conteúdo do arquivo config
$configContent = @"
Host rioclaro.rj.gov.br
    HostName rioclaro.rj.gov.br
    User dalmo
    Port 22
    PubkeyAcceptedAlgorithms +ssh-rsa
    HostKeyAlgorithms +ssh-rsa
    PreferredAuthentications password
    StrictHostKeyChecking no
    UserKnownHostsFile=nul
"@

# Salvar arquivo
Set-Content -Path $sshConfigPath -Value $configContent -Force
Write-Host "   ✅ Arquivo config criado em: $sshConfigPath" -ForegroundColor Green

# 3. Testar conexão
Write-Host "`n3. Testando conexão SSH..." -ForegroundColor Yellow
Write-Host "   Digite a senha quando solicitado (123456789)" -ForegroundColor Cyan
Write-Host ""

try {
    ssh -v dalmo@rioclaro.rj.gov.br "echo 'Conexao OK'" 2>&1 | Select-String "Authentication|failed|error" | ForEach-Object {
        if ($_ -match "succeeded|OK") {
            Write-Host "   ✅ CONEXÃO SUCESSO!" -ForegroundColor Green
        }
        else {
            Write-Host "   ❌ Erro: $_" -ForegroundColor Red
        }
    }
}
catch {
    Write-Host "   ⚠️ Teste com output: $_" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "=== OPÇÕES SE AINDA NÃO FUNCIONAR ===" -ForegroundColor Yellow
Write-Host ""
Write-Host "1. Instalar Git Bash (tem OpenSSH mais novo):" -ForegroundColor Cyan
Write-Host "   https://git-scm.com/download/win" -ForegroundColor White
Write-Host ""
Write-Host "2. Usar Git Bash em vez de PowerShell" -ForegroundColor Cyan
Write-Host "   Ou abrir Command Prompt normalmente" -ForegroundColor White
Write-Host ""
Write-Host "3. Instalar PuTTY (alternativa completa):" -ForegroundColor Cyan
Write-Host "   https://www.putty.org/" -ForegroundColor White
Write-Host ""
Write-Host "4. Atualizar Windows:" -ForegroundColor Cyan
Write-Host "   Settings → Update & Security → Windows Update" -ForegroundColor White
