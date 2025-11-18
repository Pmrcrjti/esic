# E-SIC - Guia Rápido de Deploy

## 🚀 Instalação em 5 Passos

### 1️⃣ Upload dos Arquivos

**Do Windows (PowerShell):**

```powershell
cd C:\xampp\htdocs\esic\deploy-var-www-html
scp -r * root@45.152.44.142:/tmp/esic-novo/
```

### 2️⃣ Instalação no Servidor

**Via SSH:**

```bash
ssh root@45.152.44.142
cd /tmp/esic-novo
chmod +x instalar.sh
sudo ./instalar.sh
```

### 3️⃣ Configurar OpenLiteSpeed Context

**Acesse:** https://45.152.44.142:7080

**Navegue:** Virtual Hosts → rioclaro.rj.gov.br → Context → Add

**Configure:**

- Type: `Static`
- URI: `/esic`
- Location: `/var/www/html/esic/`
- Accessible: `Yes`
- Enable Rewrite: `Yes`

**Salve e reinicie:** Graceful Restart

### 4️⃣ Banco de Dados

```bash
# Criar banco
mysql -u root -p

CREATE DATABASE esic_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'esic_user'@'localhost' IDENTIFIED BY 'Rio@Claro2025!';
GRANT ALL PRIVILEGES ON esic_db.* TO 'esic_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Importar
mysql -u esic_user -p esic_db < /var/www/html/esic/database/esic_db.sql
```

### 5️⃣ Configurar .env

```bash
cd /var/www/html/esic
nano .env
```

**Edite:**

```env
DB_HOST=localhost
DB_NAME=esic_db
DB_USER=esic_user
DB_PASS=Rio@Claro2025!

SITE_URL=https://rioclaro.rj.gov.br/esic
JWT_SECRET=gere_uma_chave_aleatoria_forte_32_caracteres_minimo
```

**Salve:** Ctrl+O, Enter, Ctrl+X

## ✅ Teste

Acesse: **http://rioclaro.rj.gov.br/esic**

## 🔧 Comandos Úteis

### Verificar Status

```bash
cd /tmp/esic-novo
chmod +x diagnostico.sh
./diagnostico.sh
```

### Corrigir Permissões

```bash
sudo chown -R nobody:nobody /var/www/html/esic
sudo find /var/www/html/esic -type d -exec chmod 755 {} \;
sudo find /var/www/html/esic -type f -exec chmod 644 {} \;
sudo chmod 775 /var/www/html/esic/{uploads,logs,cache,tmp}
sudo chmod 600 /var/www/html/esic/.env
```

### Ver Logs

```bash
tail -f /usr/local/lsws/logs/error.log
tail -f /var/www/html/esic/logs/error.log
```

### Reiniciar Servidor

```bash
sudo systemctl restart lsws
```

## 🆘 Problemas Comuns

### 404 Not Found

1. Verificar Context no OpenLiteSpeed
2. Verificar arquivos: `ls -la /var/www/html/esic/`
3. Verificar logs: `tail -20 /usr/local/lsws/logs/error.log`

### Página em Branco

1. Verificar `.env` está configurado
2. Verificar banco de dados conecta
3. Ver logs de erro do PHP

### Permissões Negadas

Execute o comando de correção de permissões acima

## 📁 Arquivos Incluídos

```
deploy-var-www-html/
├── README-INSTALACAO.md    # Guia completo
├── GUIA-RAPIDO.md          # Este arquivo
├── instalar.sh             # Script automático
├── diagnostico.sh          # Verificação
├── .htaccess               # Regras URL
├── .env.example            # Exemplo config
├── index.php               # Página inicial
├── login.php               # Login
├── admin-*.php             # Páginas admin
├── app/                    # Classes PHP
├── api/                    # Endpoints API
├── assets/                 # CSS/JS/Imagens
├── auth/                   # Autenticação
├── config/                 # Configurações
├── database/               # SQL
├── uploads/                # Anexos
├── logs/                   # Logs
├── cache/                  # Cache
└── tmp/                    # Temporários
```

## 📞 Suporte

**Email:** esic@rioclaro.rj.gov.br

**Documentação:** README-INSTALACAO.md (guia completo)

---

**Servidor:** 45.152.44.142
**Domínio:** rioclaro.rj.gov.br
**Path:** /var/www/html/esic
**URL:** https://rioclaro.rj.gov.br/esic
