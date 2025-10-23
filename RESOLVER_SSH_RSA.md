# RESOLVER: Handshake failed: signature format unsupported: rsa-sha2-256

## 🔴 PROBLEMA IDENTIFICADO
**Erro:** `Handshake failed: signature format unsupported: rsa-sha2-256`
**Causa:** Incompatibilidade entre versão SSH do cliente (Windows) e servidor (Linux)
**Contexto:** OpenSSH versão antiga não suporta RSA-SHA2-256

## 🔍 DIAGNÓSTICO

### O que está acontecendo:
- Windows PowerShell SSH: versão antiga de OpenSSH
- Servidor Linux: usando chave RSA mais segura (SHA2-256)
- Incompatibilidade: versões não se comunicam corretamente

## ✅ SOLUÇÃO 1: Atualizar OpenSSH no Windows (RECOMENDADO)

### Windows 10/11:
```powershell
# 1. Abrir PowerShell como Administrador
# 2. Verificar versão atual
ssh -V

# 3. Se versão < 7.8, fazer update:
# Opção A: via Windows Update
Settings → Update & Security → Windows Update → Check for updates

# Opção B: Instalar OpenSSH mais novo via Chocolatey
choco install openssh -y
refreshenv

# 4. Reiniciar PowerShell
# 5. Verificar nova versão
ssh -V
```

## ✅ SOLUÇÃO 2: Usar PuTTY/PLink (Alternativa Rápida)

### Instalação:
1. Baixar PuTTY: https://www.putty.org/
2. Instalar versão completa (inclui plink)
3. Usar no VS Code

### Configurar VS Code para usar PLink:
```json
// settings.json do VS Code
"remote.SSH.enableDynamicForwarding": true,
"remote.SSH.useFlock": false,
"remote.SSH.askPassProvider": "native",
"remote.SSH.path": "C:\\Program Files\\PuTTY\\plink.exe"
```

## ✅ SOLUÇÃO 3: Configurar OpenSSH com Algoritmos Compatíveis

### Editar config SSH:
```bash
# Arquivo: C:\Users\[seu-usuario]\.ssh\config

Host rioclaro.rj.gov.br
    HostName rioclaro.rj.gov.br
    User dalmo
    Port 22
    PubkeyAcceptedAlgorithms +ssh-rsa
    HostKeyAlgorithms +ssh-rsa
    PreferredAuthentications password
    StrictHostKeyChecking no
    UserKnownHostsFile=/dev/null
```

## ✅ SOLUÇÃO 4: Usar Git Bash (Workaround Rápido)

Git Bash vem com OpenSSH mais atualizado:

```bash
# Abrir Git Bash
# Executar commands SSH normalmente
ssh dalmo@rioclaro.rj.gov.br

# Ou scp
scp arquivo.zip dalmo@rioclaro.rj.gov.br:/tmp/
```

## 🛠️ SOLUÇÕES POR MÉTODO DE DEPLOY

### Se usando SFTP Extension:
**Problema:** SFTP usa SSH internamente
**Solução:** Atualizar OpenSSH (Solução 1)

### Se usando Remote-SSH:
**Problema:** Direto no SSH
**Solução:** Usar PLink (Solução 2) ou Git Bash (Solução 4)

### Se usando Terminal PowerShell:
**Problema:** SSH nativo com problema
**Solução:** Abrir Git Bash em vez de PowerShell

## 📋 PASSOS RÁPIDOS PARA RESOLVER

### Opção A (Melhor - 5 minutos):
1. Atualizar Windows (Settings → Windows Update)
2. Reiniciar computador
3. Tentar SSH novamente

### Opção B (Alternativa - 10 minutos):
1. Instalar Git (se não tiver): https://git-scm.com/
2. Usar Git Bash em vez de PowerShell
3. Executar `ssh dalmo@rioclaro.rj.gov.br`

### Opção C (Rápida - 2 minutos):
1. Instalar PuTTY: https://www.putty.org/
2. Configurar VS Code para usar PLink
3. Reconectar

## 🔧 TESTE A SOLUÇÃO

Depois de aplicar qualquer solução:

```bash
# Teste de conectividade
ssh -v dalmo@rioclaro.rj.gov.br

# Se funcionou, deve aparecer:
# "Authentication succeeded"
```

## 📞 RESUMO

| Problema | Solução | Tempo |
|----------|---------|-------|
| SSH incompatível | Atualizar Windows | 5 min |
| VS Code SFTP falha | Git Bash + Atualizar | 10 min |
| Remote-SSH não conecta | Usar PuTTY | 5 min |
| Terminal SSH erro | Abrir Git Bash | 1 min |

**Comece pela Solução 1 (Atualizar Windows) - é a mais eficaz!** ✅
