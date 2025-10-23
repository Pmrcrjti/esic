# DEPLOY RÁPIDO VIA VS CODE

## 🚀 OPÇÃO 1: SFTP (MAIS RÁPIDO)

### ✅ Já configurado!
O arquivo `.vscode/sftp.json` está pronto para usar.

### Passos:
1. **Instalar extensão SFTP:**
   - `Ctrl+Shift+X` → Pesquisar "SFTP" → Instalar

2. **Upload do projeto:**
   - `Ctrl+Shift+P` → "SFTP: Upload Project"
   - Aguardar upload completo

3. **Configurar no servidor (SSH):**
   ```bash
   ssh dalmo@rioclaro.rj.gov.br
   cd /var/www/html/esic
   sudo cp .htaccess-litespeed .htaccess
   sudo chown -R dalmo:dalmo /var/www/html/esic
   sudo chmod -R 755 /var/www/html/esic
   sudo systemctl restart litespeed
   ```

4. **Testar:**
   - https://rioclaro.rj.gov.br/esic

---

## 🚀 OPÇÃO 2: Remote-SSH (MELHOR EXPERIÊNCIA)

### Passos:
1. **Instalar Remote-SSH:**
   - `Ctrl+Shift+X` → "Remote - SSH" → Instalar

2. **Conectar:**
   - `Ctrl+Shift+P` → "Remote-SSH: Connect to Host"
   - "Add New SSH Host"
   - Digite: `ssh dalmo@rioclaro.rj.gov.br`
   - Senha: `123456789`

3. **Abrir pasta remota:**
   - File → Open Folder → `/var/www/html/esic`

4. **Copiar arquivos locais:**
   - Selecionar tudo na janela local
   - Ctrl+C → Ctrl+V na janela remota

5. **Configurar via terminal remoto:**
   - Terminal integrado já está no servidor
   - Executar comandos de configuração

---

## ⚡ DEPLOY EM 2 MINUTOS

### Via SFTP (Recomendado para primeira vez):
1. `Ctrl+Shift+X` → Instalar "SFTP"
2. `Ctrl+Shift+P` → "SFTP: Upload Project"
3. SSH para configurar permissões
4. Testar site

### Via Remote-SSH (Para desenvolvimento contínuo):
1. `Ctrl+Shift+X` → Instalar "Remote - SSH"
2. `Ctrl+Shift+P` → Conectar ao servidor
3. Copiar arquivos diretamente
4. Usar terminal integrado

**Escolha o método e siga o guia DEPLOY_VSCODE.md para instruções completas!**
