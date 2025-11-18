# Guia de Uso - Script de Atualização do E-SIC

## 🚀 Como Usar o Script

### 1️⃣ Primeira Vez - Configuração Inicial

Antes de usar o script pela primeira vez, configure o SSH:

```powershell
# Gerar chave SSH (se ainda não tiver)
ssh-keygen -t rsa -b 4096

# Copiar chave para o servidor (facilita acesso)
ssh-copy-id root@45.152.44.142

# Testar conexão
ssh root@45.152.44.142
```

---

### 2️⃣ Uso Básico

#### **Atualização Simples (Recomendado)**

```powershell
# Na raiz do projeto esic
cd C:\xampp\htdocs\esic

# Executar atualização
.\atualizar-producao.ps1
```

**O que acontece:**

- ✅ Detecta arquivos modificados no Git
- ✅ Pede confirmação antes de enviar
- ✅ Envia apenas arquivos alterados
- ✅ Mostra progresso da transferência

---

### 3️⃣ Opções Avançadas

#### **Com Backup (Seguro)**

```powershell
.\atualizar-producao.ps1 -Backup
```

Cria backup em `/var/backups/esic/` antes de atualizar.

---

#### **Modo Teste (Dry-Run)**

```powershell
.\atualizar-producao.ps1 -DryRun
```

Simula a operação sem enviar nada (para testar).

---

#### **Sem Confirmação (Automático)**

```powershell
.\atualizar-producao.ps1 -Force
```

Pula todas as confirmações (útil para scripts automatizados).

---

#### **Servidor Diferente**

```powershell
.\atualizar-producao.ps1 -Servidor "192.168.1.100" -Usuario "admin"
```

---

### 4️⃣ Combinando Opções

```powershell
# Backup + Sem confirmação
.\atualizar-producao.ps1 -Backup -Force

# Teste com servidor diferente
.\atualizar-producao.ps1 -DryRun -Servidor "192.168.1.50"

# Backup + Forçar + Servidor customizado
.\atualizar-producao.ps1 -Backup -Force -Servidor "45.152.44.142" -Usuario "root"
```

---

### 5️⃣ Fluxo de Trabalho Recomendado

```powershell
# 1. Fazer alterações no código
# ... editar arquivos ...

# 2. Commitar no Git
git add .
git commit -m "Descrição das alterações"

# 3. Testar localmente
# Abrir http://localhost/esic no navegador

# 4. Enviar para o GitHub (opcional)
git push origin main

# 5. Testar o deploy (dry-run)
.\atualizar-producao.ps1 -DryRun

# 6. Deploy real com backup
.\atualizar-producao.ps1 -Backup

# 7. Verificar no servidor
# Abrir https://rioclaro.rj.gov.br/esic
```

---

### 6️⃣ Resolução de Problemas

#### ❌ **"rsync não encontrado"**

```powershell
# Instalar Chocolatey (se necessário)
Set-ExecutionPolicy Bypass -Scope Process -Force
[System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072
iex ((New-Object System.Net.WebClient).DownloadString('https://chocolatey.org/install.ps1'))

# Instalar rsync
choco install rsync -y
```

---

#### ❌ **"Permissão negada"**

```powershell
# Executar PowerShell como Administrador
# Clicar com botão direito > "Executar como Administrador"

# Permitir execução de scripts
Set-ExecutionPolicy RemoteSigned -Scope CurrentUser
```

---

#### ❌ **"Conexão SSH recusada"**

```powershell
# Verificar se consegue conectar manualmente
ssh root@45.152.44.142

# Se pedir senha toda vez, configure a chave SSH:
ssh-keygen -t rsa -b 4096
ssh-copy-id root@45.152.44.142
```

---

#### ❌ **"Nenhuma alteração detectada"**

```powershell
# Commitar as alterações primeiro
git add .
git commit -m "Suas alterações"

# Ou forçar envio de todos os arquivos
.\atualizar-producao.ps1 -Force
```

---

### 7️⃣ Após o Deploy

O script exibe comandos úteis para executar no servidor:

```bash
# Conectar ao servidor
ssh root@45.152.44.142

# Ajustar permissões
cd /var/www/html/esic
chown -R nobody:nobody .
find . -type d -exec chmod 755 {} \;
find . -type f -exec chmod 644 {} \;
chmod 775 uploads/ logs/ cache/ tmp/

# Limpar cache
rm -rf /var/www/html/esic/cache/*

# Ver logs
tail -f /var/www/html/esic/logs/app.log
```

---

### 8️⃣ Arquivos que NÃO são Enviados

O script exclui automaticamente:

- ❌ `.git`, `.gitignore`, `.vscode`
- ❌ `node_modules`, `vendor`
- ❌ `.env` (configurações locais)
- ❌ `*.ps1`, `*.sh`, `*.bat` (scripts)
- ❌ `*.md` (documentação)
- ❌ `Dockerfile`, `docker-compose.yml`
- ❌ `uploads/*`, `logs/*`, `cache/*` (dados dinâmicos)
- ❌ `diagnostico*.php`, `debug*.php`, `test*.php`

---

### 9️⃣ Logs

Todas as operações são registradas em:

```
C:\xampp\htdocs\esic\deploy-log.txt
```

Exemplo:

```
[2025-11-18 14:30:45] Deploy para 45.152.44.142 - 12 arquivos - Status: 0
[2025-11-18 15:22:10] Deploy para 45.152.44.142 - 3 arquivos - Status: 0
```

---

### 🔟 Exemplos Práticos

#### **Cenário 1: Corrigi um bug no login.php**

```powershell
# 1. Editar o arquivo
# 2. Commitar
git add login.php
git commit -m "fix: corrigido bug no login"

# 3. Deploy com backup
.\atualizar-producao.ps1 -Backup
```

---

#### **Cenário 2: Atualizei CSS e JavaScript**

```powershell
# 1. Commitar alterações
git add assets/css/ assets/js/
git commit -m "style: atualizado layout"

# 2. Testar primeiro
.\atualizar-producao.ps1 -DryRun

# 3. Deploy
.\atualizar-producao.ps1
```

---

#### **Cenário 3: Preciso reverter deploy**

```powershell
# Se fez backup, restaurar no servidor:
ssh root@45.152.44.142

# Listar backups disponíveis
ls -lh /var/backups/esic/

# Restaurar backup
cd /var/www/html
rm -rf esic
tar -xzf /var/backups/esic/esic_backup_20251118_143045.tar.gz
```

---

## ✅ Checklist Rápido

Antes de cada deploy:

- [ ] Código testado localmente
- [ ] Alterações commitadas no Git
- [ ] Conexão SSH funcionando
- [ ] Backup criado (opcional mas recomendado)
- [ ] Testado com `-DryRun` (primeira vez)

---

## 📞 Suporte

Se tiver problemas:

1. Verificar o arquivo `deploy-log.txt`
2. Testar conexão SSH manual: `ssh root@45.152.44.142`
3. Executar com `-DryRun` para debug
4. Verificar se Git está commitado

---

**Última atualização:** Novembro 18, 2025
