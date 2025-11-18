<#
===============================================================================
  Script de atualização do E-SIC para produção
  Este script envia apenas os arquivos alterados usando git + rsync
===============================================================================
#>

[CmdletBinding()]
param(
    [Parameter()]
    [string]$Servidor = "45.152.44.142",

    [Parameter()]
    [string]$Usuario = "root",

    [Parameter()]
    [string]$CaminhoRemoto = "/var/www/html/esic",

    [Parameter()]
    [switch]$DryRun,

    [Parameter()]
    [switch]$Force,

    [Parameter()]
    [switch]$Backup
)

function Write-Info {
    param([string]$Message)
    Write-Host "[INFO] $Message" -ForegroundColor Cyan
}

function Write-WarningMessage {
    param([string]$Message)
    Write-Host "[WARN] $Message" -ForegroundColor Yellow
}

function Write-Success {
    param([string]$Message)
    Write-Host "[ OK ] $Message" -ForegroundColor Green
}

function Write-ErrorMessage {
    param([string]$Message)
    Write-Host "[FAIL] $Message" -ForegroundColor Red
}

Write-Host ""
Write-Host "==============================================================" -ForegroundColor Cyan
Write-Host " Atualização do E-SIC" -ForegroundColor Cyan
Write-Host " Destino: $Usuario@$Servidor" -ForegroundColor Cyan
Write-Host "==============================================================" -ForegroundColor Cyan
Write-Host ""

if (-not (Test-Path ".git")) {
    Write-ErrorMessage "Este script deve ser executado na raiz do projeto (onde está o diretório .git)."
    exit 1
}

Write-Info "Verificando status do git"
$gitStatus = git status --porcelain
if ($gitStatus -and -not $Force) {
    Write-WarningMessage "Existem alterações não commitadas:"
    $gitStatus | ForEach-Object { Write-Host "  $_" }
    $continuar = Read-Host "Continuar mesmo assim? (s/N)"
    if ($continuar -notin @('s', 'S')) {
        Write-WarningMessage "Operação cancelada."
        exit 0
    }
}

Write-Info "Coletando arquivos modificados"
$gitStatusDetalhado = git status --porcelain

$todosArquivos = @()
foreach ($linha in $gitStatusDetalhado) {
    if ([string]::IsNullOrWhiteSpace($linha)) { continue }

    $entrada = $linha
    if ($entrada.Length -lt 4) { continue }

    $codigo = $entrada.Substring(0, 2)
    if ($codigo -match "D") { continue }

    $caminho = $entrada.Substring(3)
    if ($codigo -match "R" -and $caminho -match " -> ") {
        $caminho = $caminho.Split(" -> ")[-1]
    }

    if ($caminho) {
        $todosArquivos += $caminho
    }
}

$todosArquivos = $todosArquivos | Where-Object { $_ -and $_.Trim().Length -gt 0 } | Sort-Object -Unique

if (-not $todosArquivos -or $todosArquivos.Count -eq 0) {
    Write-WarningMessage "Nenhum arquivo alterado foi encontrado."
    Write-Info "Use -Force para enviar tudo ou faça um commit antes de executar o script."
    exit 0
}

Write-Success "Foram encontrados $($todosArquivos.Count) arquivo(s) alterado(s)."
$todosArquivos | ForEach-Object { Write-Host "  - $_" }

$excludeList = @(
    ".git",
    ".gitignore",
    ".vscode",
    "node_modules",
    ".env",
    "composer.lock",
    "package-lock.json",
    "*.ps1",
    "*.sh",
    "*.bat",
    "*.md",
    ".dockerignore",
    "Dockerfile",
    "docker-compose*.yml",
    "uploads/*",
    "logs/*",
    "cache/*",
    "tmp/*",
    "diagnostico*.php",
    "debug*.php",
    "test*.php"
)

$arquivosParaEnviar = $todosArquivos | Where-Object {
    $item = $_
    $permitido = $true
    foreach ($ex in $excludeList) {
        if ($item -like $ex) {
            $permitido = $false
            break
        }
    }
    $permitido
}

if (-not $arquivosParaEnviar -or $arquivosParaEnviar.Count -eq 0) {
    Write-WarningMessage "Após a filtragem, nenhum arquivo elegível para produção restou."
    exit 0
}

Write-Info "Arquivos que serão enviados ($($arquivosParaEnviar.Count))"
$arquivosParaEnviar | ForEach-Object { Write-Host "  - $_" }

$tempFileList = [System.IO.Path]::GetTempFileName()
$arquivosParaEnviar | Set-Content -Path $tempFileList -Encoding UTF8

$rsyncCmd = Get-Command rsync -ErrorAction SilentlyContinue
if (-not $rsyncCmd) {
    Write-WarningMessage "rsync não encontrado."
    $choco = Get-Command choco -ErrorAction SilentlyContinue
    if (-not $choco) {
        Write-ErrorMessage "Chocolatey não está instalado. Instale manualmente ou copie os arquivos manualmente."
        Remove-Item $tempFileList -Force
        exit 1
    }

    Write-Info "Instalando rsync via Chocolatey"
    choco install rsync -y
    $rsyncCmd = Get-Command rsync -ErrorAction SilentlyContinue
    if (-not $rsyncCmd) {
        Write-ErrorMessage "Não foi possível instalar o rsync."
        Remove-Item $tempFileList -Force
        exit 1
    }
}

if (-not $DryRun -and -not $Force) {
    Write-WarningMessage "A operação irá atualizar o servidor de produção."
    $confirmacao = Read-Host "Confirmar envio para $Usuario@$Servidor? (s/N)"
    if ($confirmacao -notin @('s', 'S')) {
        Write-WarningMessage "Operação cancelada."
        Remove-Item $tempFileList -Force
        exit 0
    }
}

if ($Backup) {
    $dataBackup = Get-Date -Format "yyyyMMdd_HHmmss"
    $comandoBackup = "mkdir -p /var/backups/esic && tar -czf /var/backups/esic/esic_backup_$dataBackup.tar.gz -C /var/www/html esic"

    if ($DryRun) {
        Write-Info "[DryRun] ssh $Usuario@$Servidor '$comandoBackup'"
    }
    else {
        Write-Info "Criando backup no servidor"
        ssh $Usuario@$Servidor $comandoBackup
        if ($LASTEXITCODE -eq 0) {
            Write-Success "Backup criado em /var/backups/esic/esic_backup_$dataBackup.tar.gz"
        }
        else {
            Write-WarningMessage "Não foi possível criar o backup. Prosseguindo mesmo assim."
        }
    }
}

Write-Info "Preparando comando rsync"
$destino = "{0}@{1}:{2}" -f $Usuario, $Servidor, $CaminhoRemoto

$rsyncOptions = @(
    "--archive",
    "--verbose",
    "--compress",
    "--progress",
    "--relative",
    "--files-from=$tempFileList"
)

foreach ($ex in $excludeList) {
    $rsyncOptions += "--exclude=$ex"
}

if ($DryRun) {
    $rsyncOptions = @("--dry-run") + $rsyncOptions
}

$rsyncOptions += @(".", $destino)

Write-Info "Comando: rsync $($rsyncOptions -join ' ')"

& rsync @rsyncOptions
$rsyncExit = $LASTEXITCODE

if ($rsyncExit -eq 0) {
    Write-Success "Transferência concluída."
    Write-Info "Arquivos enviados: $($arquivosParaEnviar.Count)"
    Write-Info "Servidor: $Servidor"
    Write-Info "Destino: $CaminhoRemoto"

    Write-Info "Sugestões pós-deploy:"
    Write-Host "  1) ssh $Usuario@$Servidor"
    Write-Host "  2) cd $CaminhoRemoto"
    Write-Host "  3) chown -R nobody:nobody ."
    Write-Host "  4) find . -type d -exec chmod 755 {} \;"
    Write-Host "  5) find . -type f -exec chmod 644 {} \;"
    Write-Host "  6) chmod 775 uploads logs cache tmp"
    Write-Host "  7) tail -n 50 logs/app.log"
    Write-Host "  8) Acesse https://rioclaro.rj.gov.br/esic"
}
else {
    Write-ErrorMessage "Falha ao executar rsync (código $rsyncExit)."
    Write-WarningMessage "Verifique conexão SSH, permissões e credenciais."
}

Remove-Item $tempFileList -Force

$logFile = "deploy-log.txt"
$timestamp = Get-Date -Format "yyyy-MM-dd HH:mm:ss"
$logEntry = "[$timestamp] Deploy para $Servidor - Arquivos: $($arquivosParaEnviar.Count) - Status: $rsyncExit"
Add-Content -Path $logFile -Value $logEntry

Write-Info "Log registrado em $logFile"
