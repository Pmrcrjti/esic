# DEPLOY E-SIC VIA VS CODE

## 🚀 MÉTODOS DISPONÍVEIS NO VS CODE

### **MÉTODO 1: SSH Remote (Recomendado)**
Usar extensão Remote-SSH para conectar diretamente ao servidor

### **MÉTODO 2: SFTP Extension**
Upload automático de arquivos via SFTP

### **MÉTODO 3: Terminal Integrado**
Usar terminal do VS Code com comandos SSH/SCP

---

## 🔧 MÉTODO 1: Remote-SSH (MELHOR OPÇÃO)

### 1. Instalar Extensão
1. **Ctrl+Shift+X** (Extensions)
2. Pesquisar: **"Remote - SSH"**
3. Instalar da Microsoft

### 2. Configurar Conexão
1. **Ctrl+Shift+P** → **"Remote-SSH: Connect to Host"**
2. **"Add New SSH Host"**
3. Digite: `ssh dalmo@rioclaro.rj.gov.br`
4. Escolha arquivo config (geralmente primeiro)

### 3. Conectar
1. **Ctrl+Shift+P** → **"Remote-SSH: Connect to Host"**
2. Selecione: **rioclaro.rj.gov.br**
3. Digite senha: **123456789**
4. Nova janela VS Code abrirá conectada ao servidor

### 4. Abrir Diretório Remoto
1. **File** → **Open Folder**
2. Digite: `/var/www/html/esic`
3. **OK**

### 5. Deploy os Arquivos
1. Na janela local, selecione todos os arquivos do projeto
2. **Ctrl+C** (copiar)
3. Na janela remota, **Ctrl+V** (colar)
4. Confirme sobrescrita

---

## 🔧 MÉTODO 2: SFTP Extension

### 1. Instalar Extensão SFTP
1. **Ctrl+Shift+X**
2. Pesquisar: **"SFTP"** (por liximomo)
3. Instalar

### 2. Configurar SFTP
1. **Ctrl+Shift+P** → **"SFTP: Config"**
2. Criar arquivo `.vscode/sftp.json`:

```json
{
    "name": "Rio Claro E-SIC",
    "host": "rioclaro.rj.gov.br",
    "protocol": "sftp",
    "port": 22,
    "username": "dalmo",
    "password": "123456789",
    "remotePath": "/var/www/html/esic/",
    "uploadOnSave": false,
    "useTempFile": false,
    "openSsh": false,
    "ignore": [
        ".vscode",
        ".git",
        "*.md",
        "*.zip",
        "*.log",
        "*.ps1",
        "*.bat",
        "*.sh"
    ]
}
```

### 3. Upload via SFTP
1. **Ctrl+Shift+P** → **"SFTP: Upload Project"**
2. Ou clique direito na pasta → **"Upload Folder"**
3. Aguardar upload completo

---

## 🔧 MÉTODO 3: Terminal Integrado

### 1. Abrir Terminal
1. **Ctrl+`** (backtick) ou **View** → **Terminal**
2. Usar PowerShell ou Command Prompt

### 2. Upload via SCP
```powershell
# Navegar para pasta do projeto
cd C:\xampp\htdocs\esic

# Upload de arquivos específicos
scp -r *.php dalmo@rioclaro.rj.gov.br:/var/www/html/esic/
scp -r api app assets config database public dalmo@rioclaro.rj.gov.br:/var/www/html/esic/
scp .env .htaccess-litespeed dalmo@rioclaro.rj.gov.br:/var/www/html/esic/
```

### 3. Conectar via SSH
```powershell
# Conectar ao servidor
ssh dalmo@rioclaro.rj.gov.br

# Configurar permissões
cd /var/www/html/esic
sudo cp .htaccess-litespeed .htaccess
sudo chown -R dalmo:dalmo /var/www/html/esic
sudo chmod -R 755 /var/www/html/esic
sudo systemctl restart litespeed
```

---

## 📋 PASSO A PASSO COMPLETO (Remote-SSH)

### Preparação (1x só):
1. **Instalar Remote-SSH** no VS Code
2. **Configurar conexão** SSH
3. **Testar conexão** com o servidor

### Deploy (sempre que precisar):
1. **Conectar** ao servidor remoto via VS Code
2. **Abrir pasta** `/var/www/html/esic`
3. **Deletar** arquivos antigos (se necessário)
4. **Copiar** arquivos locais para pasta remota
5. **Configurar** permissões via terminal remoto
6. **Testar** site no navegador

---

## 🛠️ COMANDOS ÚTEIS NO TERMINAL REMOTO

### Após conectar via Remote-SSH:
```bash
# Verificar status
ls -la /var/www/html/esic/
sudo systemctl status litespeed

# Configurar .htaccess
sudo cp .htaccess-litespeed .htaccess

# Ajustar permissões
sudo chown -R dalmo:dalmo /var/www/html/esic
sudo chmod -R 755 /var/www/html/esic
sudo chmod -R 777 /var/www/html/esic/uploads
sudo chmod -R 777 /var/www/html/esic/cache

# Reiniciar servidor
sudo systemctl restart litespeed

# Criar arquivo teste
echo "<?php echo 'E-SIC OK: ' . date('Y-m-d H:i:s'); ?>" > teste.php
```

---

## ✅ VANTAGENS DE CADA MÉTODO

### Remote-SSH:
- ✅ **Melhor experiência** - como trabalhar localmente
- ✅ **Terminal integrado** no servidor
- ✅ **Edição direta** nos arquivos remotos
- ✅ **IntelliSense** funciona normalmente

### SFTP:
- ✅ **Upload automático** on save
- ✅ **Sincronização** bidirecional
- ✅ **Configuração simples**
- ✅ **Funciona com qualquer projeto**

### Terminal:
- ✅ **Controle total** via comandos
- ✅ **Flexibilidade** máxima
- ✅ **Scripts customizados**
- ✅ **Sem dependências** de extensões

---

## 🎯 RECOMENDAÇÃO

**Use Remote-SSH** para melhor experiência de desenvolvimento!

1. **Conecte** ao servidor remoto
2. **Trabalhe** como se fosse local
3. **Execute** comandos diretamente no servidor
4. **Teste** imediatamente no navegador

---

## 🔗 LINKS ÚTEIS

- **Remote-SSH:** [ms-vscode-remote.remote-ssh](https://marketplace.visualstudio.com/items?itemName=ms-vscode-remote.remote-ssh)
- **SFTP:** [liximomo.sftp](https://marketplace.visualstudio.com/items?itemName=liximomo.sftp)
- **Documentação:** [VS Code Remote Development](https://code.visualstudio.com/docs/remote/remote-overview)
