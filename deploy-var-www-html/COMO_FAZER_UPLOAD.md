# UPLOAD PARA SERVIDOR REMOTO - GUIA RÁPIDO

## 🚀 MÉTODO 1: Via Extensão SFTP (RECOMENDADO)

### Passo 1: Instalar Extensão SFTP
1. Pressione **`Ctrl+Shift+X`** (abre Extensions)
2. Pesquise: **"SFTP"** (by Natizyskunk)
3. Clique em **Install**

### Passo 2: Upload do Projeto Completo
1. Pressione **`Ctrl+Shift+P`** (Command Palette)
2. Digite: **"SFTP: Upload Project"**
3. Selecione: **"Rio Claro E-SIC Production"**
4. Aguarde o upload (pode levar 1-2 minutos)

### Passo 3: Verificar Upload
Abra o terminal integrado (`Ctrl+``) e execute:
```powershell
ssh dalmo@rioclaro.rj.gov.br "ls -la /var/www/html/esic/ | head -20"
```

---

## 🚀 MÉTODO 2: Upload de Arquivos Específicos

### Upload de 1 Arquivo:
1. Clique com botão **direito** no arquivo
2. Selecione: **"SFTP: Upload File"**

### Upload de 1 Pasta:
1. Clique com botão **direito** na pasta
2. Selecione: **"SFTP: Upload Folder"**

### Upload Múltiplo:
1. Selecione vários arquivos/pastas (Ctrl+clique)
2. Botão direito → **"SFTP: Upload"**

---

## 🚀 MÉTODO 3: Via Terminal Integrado (SCP)

### Upload de Todo o Projeto:
```powershell
# Criar pacote temporário
Compress-Archive -Path "*.php", "api", "app", "assets", "config", "database", "public", "storage", "uploads", "cache", ".env", ".htaccess-litespeed" -DestinationPath "temp_deploy.zip" -Force

# Enviar para servidor
scp temp_deploy.zip dalmo@rioclaro.rj.gov.br:/tmp/

# Conectar via SSH e extrair
ssh dalmo@rioclaro.rj.gov.br
```

No servidor:
```bash
cd /tmp
unzip -o temp_deploy.zip -d esic_new/
sudo cp -r esic_new/* /var/www/html/esic/
sudo chown -R dalmo:dalmo /var/www/html/esic
sudo chmod -R 755 /var/www/html/esic
rm -rf esic_new temp_deploy.zip
```

---

## 🚀 MÉTODO 4: Via Remote-SSH (Para Edição Direta)

### Passo 1: Instalar Remote-SSH
1. **`Ctrl+Shift+X`**
2. Pesquise: **"Remote - SSH"** (Microsoft)
3. Install

### Passo 2: Conectar
1. **`Ctrl+Shift+P`** → **"Remote-SSH: Connect to Host"**
2. **"Add New SSH Host"**
3. Digite: `ssh dalmo@rioclaro.rj.gov.br`
4. Senha: `123456789`

### Passo 3: Abrir Pasta Remota
1. File → Open Folder
2. Digite: `/var/www/html/esic`
3. Trabalhe diretamente nos arquivos remotos

---

## ⚡ UPLOAD RÁPIDO (PASSO A PASSO)

### 1️⃣ Se extensão SFTP já está instalada:
```
Ctrl+Shift+P → "SFTP: Upload Project" → Enter
```

### 2️⃣ Se ainda não tem SFTP:
```
Ctrl+Shift+X → Pesquisar "SFTP" → Install
Ctrl+Shift+P → "SFTP: Upload Project" → Enter
```

### 3️⃣ Após upload, configurar no servidor:
```powershell
ssh dalmo@rioclaro.rj.gov.br

# Executar no servidor:
cd /var/www/html/esic
sudo cp .htaccess-litespeed .htaccess
sudo chown -R dalmo:dalmo /var/www/html/esic
sudo chmod -R 755 /var/www/html/esic
sudo chmod -R 777 uploads cache storage
sudo systemctl restart litespeed
exit
```

### 4️⃣ Testar:
```
https://rioclaro.rj.gov.br/esic
```

---

## 🔧 RESOLUÇÃO DE PROBLEMAS

### Erro: "SFTP: command not found"
- Instale a extensão SFTP primeiro
- Reinicie o VS Code

### Erro: "Permission denied"
- Verifique senha em `.vscode/sftp.json`
- Senha atual: `123456789`

### Erro: "Connection timeout"
- Verifique internet
- Teste: `ping rioclaro.rj.gov.br`

### Upload muito lento:
- Use método 3 (SCP com ZIP)
- Mais rápido para muitos arquivos

---

## 📋 CHECKLIST DE UPLOAD

- [ ] Extensão SFTP instalada
- [ ] Arquivo `.vscode/sftp.json` configurado
- [ ] Upload realizado com sucesso
- [ ] SSH no servidor para configurar
- [ ] .htaccess copiado
- [ ] Permissões ajustadas
- [ ] LiteSpeed reiniciado
- [ ] Site testado e funcionando

---

## 🎯 RECOMENDAÇÃO

**Use SFTP Extension (Método 1)** - É o mais fácil e rápido!

**Tempo total:** 2-3 minutos

1. Instalar extensão (30s)
2. Upload projeto (1-2min)
3. Configurar servidor (30s)
4. Testar (10s)

**Pronto!** 🚀
