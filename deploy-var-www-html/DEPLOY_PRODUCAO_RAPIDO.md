# DEPLOY DE PRODUÇÃO - INSTRUÇÕES RÁPIDAS

## 📦 PACOTE PRONTO
**Arquivo:** `esic_producao_20251021_144952.zip` (0.72 MB)
**Conteúdo:** APENAS arquivos essenciais para produção

## 🚀 DEPLOY EM 5 PASSOS

### 1️⃣ BACKUP
```bash
ssh dalmo@rioclaro.rj.gov.br
sudo mkdir -p /tmp/backup-$(date +%Y%m%d_%H%M%S)
sudo cp -r /var/www/html/esic/* /tmp/backup-$(date +%Y%m%d_%H%M%S)/
sudo systemctl stop litespeed
```

### 2️⃣ UPLOAD
- **FileZilla:** rioclaro.rj.gov.br (dalmo/123456789)
- **Extrair:** `esic_producao_20251021_144952.zip`
- **Destino:** `/var/www/html/esic/`

### 3️⃣ CONFIGURAR
```bash
cd /var/www/html/esic
sudo cp .htaccess-litespeed .htaccess
sudo chown -R dalmo:dalmo /var/www/html/esic
sudo chmod -R 755 /var/www/html/esic
sudo chmod -R 777 /var/www/html/esic/{uploads,cache,storage}
```

### 4️⃣ INICIAR
```bash
sudo systemctl start litespeed
sudo systemctl status litespeed
```

### 5️⃣ TESTAR
- **URL:** https://rioclaro.rj.gov.br/esic
- **Login:** admin@rioclaro.rj.gov.br / admin123

## ✅ VANTAGENS DESTE PACOTE

- 🎯 **Somente produção** - sem arquivos desnecessários
- 📦 **Menor tamanho** - 0.72 MB vs 0.77 MB (6.5% redução)
- 🔒 **Seguro** - sem docs, scripts ou arquivos de desenvolvimento
- ⚡ **Otimizado** - para OpenLiteSpeed
- 🧹 **Limpo** - sem logs, backups ou temporários

## 📋 CONTEÚDO INCLUÍDO

### Arquivos PHP (11):
✅ index.php, login.php, dashboard.php, novo-pedido.php, acompanhar.php, recurso.php, transparencia.php, admin.php, admin-pedidos.php, admin-configuracoes.php, bootstrap.php

### Configurações (3):
✅ .env, .htaccess-litespeed, .user.ini

### Diretórios (9):
✅ api/, app/, assets/, config/, database/, public/, storage/, uploads/, cache/

## 🚫 EXCLUÍDO

❌ Documentação (*.md)
❌ Scripts (*.ps1, *.bat, *.sh)
❌ Backups (*.zip, *.bak)
❌ Logs (*.log)
❌ Debug/Teste
❌ .git/, .vscode/

**PRONTO PARA PRODUÇÃO!** 🎯
