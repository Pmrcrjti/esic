# GUIA RÁPIDO - INSTALAÇÃO E-SIC EM SUBDIRETÓRIO

## 📦 PACOTE GERADO

- **Arquivo**: `esic_producao_20251110_113009.zip`
- **Tamanho**: 0.77 MB
- **Arquivos**: 108

---

## 🚀 INSTALAÇÃO NO SERVIDOR

### **PASSO 1: Transferir arquivos**

**Via FileZilla:**

1. Conectar na VPS via SFTP
2. Enviar o ZIP para `/tmp/`
3. Enviar o script: `instalar-esic-subdiretorio.sh` para `/tmp/`

**Ou via SCP:**

```powershell
scp C:\xampp\htdocs\esic_producao_20251110_113009.zip root@ip-vps:/tmp/
scp C:\xampp\htdocs\esic\instalar-esic-subdiretorio.sh root@ip-vps:/tmp/
```

---

### **PASSO 2: Executar instalação automática**

Conecte via SSH no servidor:

```bash
# Dar permissão de execução ao script
chmod +x /tmp/instalar-esic-subdiretorio.sh

# Executar script (como root ou sudo)
sudo /tmp/instalar-esic-subdiretorio.sh
```

**O script vai:**

- ✅ Fazer backup do .htaccess do WordPress
- ✅ Criar estrutura de pastas
- ✅ Configurar .htaccess (WordPress + E-SIC)
- ✅ Criar arquivo .env
- ✅ Ajustar permissões
- ✅ Preparar banco de dados

---

### **PASSO 3: Descompactar e copiar arquivos**

```bash
# Descompactar
cd /tmp
unzip esic_producao_20251110_113009.zip -d esic_temp

# Copiar para o destino
cp -r esic_temp/* /home/rioclaro.rj.gov.br/public_html/esic/

# Ajustar permissões novamente
sudo chown -R lsadm:lsadm /home/rioclaro.rj.gov.br/public_html/esic/
```

---

### **PASSO 4: Configurar .env**

```bash
# Editar .env
nano /home/rioclaro.rj.gov.br/public_html/esic/.env
```

**Configurações importantes:**

```env
APP_URL=https://rioclaro.rj.gov.br/esic

DB_HOST=localhost
DB_NAME=esic_db
DB_USER=esic_user
DB_PASS=SuaSenhaForte123!@#

JWT_SECRET=gerar-chave-aleatoria-256-bits
ENCRYPTION_KEY=gerar-chave-32-caracteres
```

**Gerar chaves:**

```bash
# JWT_SECRET (256 bits = 32 caracteres)
openssl rand -base64 32

# ENCRYPTION_KEY
openssl rand -hex 16
```

---

### **PASSO 5: Criar e importar banco de dados**

```bash
# Conectar ao MySQL
mysql -u root -p
```

```sql
CREATE DATABASE esic_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'esic_user'@'localhost' IDENTIFIED BY 'SuaSenhaForte123!@#';
GRANT ALL PRIVILEGES ON esic_db.* TO 'esic_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

```bash
# Importar estrutura (se tiver arquivo SQL)
mysql -u esic_user -p esic_db < /home/rioclaro.rj.gov.br/public_html/esic/database/esic.sql
```

---

### **PASSO 6: Instalar dependências (se necessário)**

```bash
cd /home/rioclaro.rj.gov.br/public_html/esic/
composer install --no-dev --optimize-autoloader
```

---

### **PASSO 7: Reiniciar OpenLiteSpeed**

```bash
sudo systemctl restart lsws
```

---

## ✅ TESTAR

### **URLs para testar:**

1. **WordPress (deve continuar funcionando):**

   ```
   https://rioclaro.rj.gov.br/
   ```

2. **E-SIC (novo sistema):**
   ```
   https://rioclaro.rj.gov.br/esic/
   https://rioclaro.rj.gov.br/esic/login.php
   https://rioclaro.rj.gov.br/esic/acompanhar-v2.php
   ```

---

## 🔧 TROUBLESHOOTING

### Erro 404 no E-SIC

```bash
# Verificar .htaccess do WordPress
cat /home/rioclaro.rj.gov.br/public_html/.htaccess
# Deve ter: RewriteRule ^esic/ - [L]

# Verificar .htaccess do E-SIC
cat /home/rioclaro.rj.gov.br/public_html/esic/.htaccess
# Deve ter: RewriteBase /esic/
```

### CSS/JS não carrega

```bash
# Verificar APP_URL no .env
grep APP_URL /home/rioclaro.rj.gov.br/public_html/esic/.env
# Deve ser: APP_URL=https://rioclaro.rj.gov.br/esic
```

### Erro de permissão

```bash
# Ajustar permissões
sudo chown -R lsadm:lsadm /home/rioclaro.rj.gov.br/public_html/esic/
sudo chmod 775 /home/rioclaro.rj.gov.br/public_html/esic/{uploads,logs,cache}
```

### Ver logs de erro

```bash
# Logs do E-SIC
tail -f /home/rioclaro.rj.gov.br/public_html/esic/logs/error.log

# Logs do OpenLiteSpeed
tail -f /usr/local/lsws/logs/error.log
```

---

## 📋 CHECKLIST FINAL

- [ ] Script de instalação executado
- [ ] Arquivos do projeto copiados para `/esic/`
- [ ] .env configurado com senhas corretas
- [ ] Banco de dados criado e importado
- [ ] Dependências instaladas (Composer)
- [ ] Permissões ajustadas
- [ ] OpenLiteSpeed reiniciado
- [ ] WordPress testado e funcionando
- [ ] E-SIC testado e funcionando
- [ ] CSS/JS carregando corretamente

---

## 🎉 PRONTO!

Seu sistema E-SIC está funcionando em:
**https://rioclaro.rj.gov.br/esic/**

E o WordPress continua funcionando normalmente em:
**https://rioclaro.rj.gov.br/**

Sem conflitos, sem problemas! 🚀
