# 🚀 DEPLOY AUTOMÁTICO E-SIC NO ALMALINUX 9

## 📋 **INFORMAÇÕES DO SERVIDOR**

- **Servidor:** rioclaro.rj.gov.br (62.72.11.207)
- **Sistema:** AlmaLinux 9
- **Caminho:** /var/www/html
- **URL:** https://rioclaro.rj.gov.br
- **SSH:** Porta 22

---

## ⚡ **DEPLOY AUTOMÁTICO - 3 PASSOS**

### PASSO 1: PREPARAR ARQUIVOS LOCALMENTE

```powershell
# No PowerShell (Windows)
cd C:\xampp\htdocs\esic

# Criar pacote para deploy
.\scripts\preparar-deploy-almalinux.ps1
```

Este script vai criar em `C:\temp\esic-almalinux\` todos os arquivos prontos.

---

### PASSO 2: ENVIAR ARQUIVOS PARA O SERVIDOR

**Opção A: Via SCP (Recomendado)**

```powershell
# Enviar todos os arquivos
scp -r C:\temp\esic-almalinux\* root@rioclaro.rj.gov.br:/var/www/html/

# Ou criar ZIP e enviar
Compress-Archive -Path C:\temp\esic-almalinux\* -DestinationPath C:\temp\esic.zip
scp C:\temp\esic.zip root@rioclaro.rj.gov.br:/tmp/
```

**Opção B: Via SFTP (FileZilla)**

1. Conectar ao servidor:
   - Host: `sftp://rioclaro.rj.gov.br`
   - Porta: 22
   - Usuário: root
   - Senha: [sua senha]

2. Navegar para: `/var/www/html`

3. Fazer upload de tudo em: `C:\temp\esic-almalinux\`

---

### PASSO 3: CONFIGURAR NO SERVIDOR

```bash
# Conectar ao servidor
ssh root@rioclaro.rj.gov.br

# Se enviou ZIP, extrair
cd /tmp
unzip esic.zip -d /var/www/html/

# Ajustar permissões
cd /var/www/html
chown -R apache:apache .
find . -type d -exec chmod 755 {} \;
find . -type f -exec chmod 644 {} \;
chmod 775 uploads logs cache

# Configurar SELinux
chcon -R -t httpd_sys_content_t /var/www/html
chcon -R -t httpd_sys_rw_content_t /var/www/html/uploads
chcon -R -t httpd_sys_rw_content_t /var/www/html/logs
setsebool -P httpd_unified on
setsebool -P httpd_can_network_connect_db on

# Reiniciar Apache
systemctl restart httpd

# Testar
curl -I http://localhost/login.php
```

---

## 🤖 **SCRIPT AUTOMÁTICO COMPLETO**

Vou criar um script que faz tudo automaticamente no servidor:

```bash
# Salvar como: deploy-auto.sh no servidor

#!/bin/bash
echo "🚀 Deploy Automático E-SIC no AlmaLinux 9"
echo ""

# Variáveis
DEPLOY_DIR="/var/www/html"
BACKUP_DIR="/var/backups/esic"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")

# 1. Fazer backup
echo "📦 Fazendo backup..."
mkdir -p $BACKUP_DIR
if [ -d "$DEPLOY_DIR" ]; then
    tar -czf $BACKUP_DIR/esic_backup_$TIMESTAMP.tar.gz $DEPLOY_DIR
    echo "✅ Backup salvo em: $BACKUP_DIR/esic_backup_$TIMESTAMP.tar.gz"
fi

# 2. Criar diretórios necessários
echo "📁 Criando estrutura de diretórios..."
mkdir -p $DEPLOY_DIR/uploads
mkdir -p $DEPLOY_DIR/logs
mkdir -p $DEPLOY_DIR/cache
mkdir -p $DEPLOY_DIR/database/backups

# 3. Ajustar permissões
echo "🔧 Ajustando permissões..."
cd $DEPLOY_DIR
chown -R apache:apache .
find . -type d -exec chmod 755 {} \;
find . -type f -exec chmod 644 {} \;
chmod 775 uploads logs cache

# 4. Configurar SELinux
echo "🔐 Configurando SELinux..."
chcon -R -t httpd_sys_content_t $DEPLOY_DIR
chcon -R -t httpd_sys_rw_content_t $DEPLOY_DIR/uploads
chcon -R -t httpd_sys_rw_content_t $DEPLOY_DIR/logs
chcon -R -t httpd_sys_rw_content_t $DEPLOY_DIR/cache
setsebool -P httpd_unified on
setsebool -P httpd_can_network_connect_db on

# 5. Configurar Apache
echo "⚙️  Configurando Apache..."

# Verificar se VirtualHost já existe
if [ ! -f /etc/httpd/conf.d/rioclaro.conf ]; then
    cat > /etc/httpd/conf.d/rioclaro.conf << 'EOF'
<VirtualHost *:80>
    ServerName rioclaro.rj.gov.br
    ServerAlias www.rioclaro.rj.gov.br
    DocumentRoot /var/www/html

    <Directory /var/www/html>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog /var/log/httpd/rioclaro_error.log
    CustomLog /var/log/httpd/rioclaro_access.log combined
</VirtualHost>
EOF
    echo "✅ VirtualHost criado"
else
    echo "✅ VirtualHost já existe"
fi

# 6. Testar configuração do Apache
echo "🔍 Testando configuração do Apache..."
httpd -t
if [ $? -eq 0 ]; then
    echo "✅ Configuração do Apache OK"
else
    echo "❌ Erro na configuração do Apache!"
    exit 1
fi

# 7. Reiniciar Apache
echo "🔄 Reiniciando Apache..."
systemctl restart httpd
systemctl status httpd --no-pager

# 8. Configurar Firewall
echo "🔥 Configurando Firewall..."
firewall-cmd --permanent --add-service=http
firewall-cmd --permanent --add-service=https
firewall-cmd --reload
echo "✅ Firewall configurado"

# 9. Testar aplicação
echo "🧪 Testando aplicação..."
HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" http://localhost/login.php)
if [ "$HTTP_CODE" = "200" ]; then
    echo "✅ Aplicação respondendo (HTTP $HTTP_CODE)"
else
    echo "⚠️  Aplicação retornou HTTP $HTTP_CODE"
fi

# 10. Verificações finais
echo ""
echo "📊 VERIFICAÇÕES FINAIS:"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

# Verificar arquivos
echo "📁 Arquivos principais:"
[ -f "$DEPLOY_DIR/login.php" ] && echo "  ✅ login.php" || echo "  ❌ login.php"
[ -f "$DEPLOY_DIR/dashboard.php" ] && echo "  ✅ dashboard.php" || echo "  ❌ dashboard.php"
[ -f "$DEPLOY_DIR/.htaccess" ] && echo "  ✅ .htaccess" || echo "  ❌ .htaccess"
[ -f "$DEPLOY_DIR/config/constants.php" ] && echo "  ✅ config/constants.php" || echo "  ❌ config/constants.php"

# Verificar permissões
echo ""
echo "🔐 Permissões:"
ls -ld $DEPLOY_DIR/uploads | awk '{print "  uploads: " $1 " " $3 ":" $4}'
ls -ld $DEPLOY_DIR/logs | awk '{print "  logs:    " $1 " " $3 ":" $4}'
ls -ld $DEPLOY_DIR/cache | awk '{print "  cache:   " $1 " " $3 ":" $4}'

# Verificar SELinux
echo ""
echo "🔐 SELinux:"
ls -Z $DEPLOY_DIR | head -3

# Status dos serviços
echo ""
echo "⚙️  Serviços:"
systemctl is-active httpd &>/dev/null && echo "  ✅ Apache: ativo" || echo "  ❌ Apache: inativo"
systemctl is-active mariadb &>/dev/null && echo "  ✅ MariaDB: ativo" || echo "  ❌ MariaDB: inativo"

echo ""
echo "╔══════════════════════════════════════════════════════════╗"
echo "║            ✅ DEPLOY CONCLUÍDO! ✅                      ║"
echo "╚══════════════════════════════════════════════════════════╝"
echo ""
echo "🌐 Acesse: http://rioclaro.rj.gov.br/login.php"
echo "📁 Diretório: $DEPLOY_DIR"
echo "📦 Backup: $BACKUP_DIR/esic_backup_$TIMESTAMP.tar.gz"
echo ""
echo "🔑 PRÓXIMOS PASSOS:"
echo "  1. Configurar banco de dados (se ainda não foi feito)"
echo "  2. Editar arquivo .env com credenciais"
echo "  3. Importar schema SQL"
echo "  4. Configurar SSL/HTTPS"
echo "  5. Testar todas as funcionalidades"
echo ""
```

---

## 📝 **COMO USAR O SCRIPT AUTOMÁTICO:**

### 1. Criar o script no servidor:

```bash
# Conectar ao servidor
ssh root@rioclaro.rj.gov.br

# Criar o script
nano /root/deploy-auto.sh

# Colar o conteúdo acima
# Salvar: Ctrl+O, Enter, Ctrl+X

# Dar permissão de execução
chmod +x /root/deploy-auto.sh
```

### 2. Enviar arquivos primeiro:

```powershell
# No Windows
scp -r C:\xampp\htdocs\esic\* root@rioclaro.rj.gov.br:/var/www/html/
```

### 3. Executar o script:

```bash
# No servidor
sudo /root/deploy-auto.sh
```

---

## 🔄 **FLUXO COMPLETO DE DEPLOY:**

```
Windows (Local)                    AlmaLinux 9 (Servidor)
───────────────                    ──────────────────────

1. Preparar arquivos
   ├─ cd C:\xampp\htdocs\esic
   └─ Compress-Archive...
                │
                │ SCP
                ▼
2. Receber arquivos ◄───────────── /tmp/esic.zip
                                    │
                                    ▼
3. Extrair                         unzip -d /var/www/html
                                    │
                                    ▼
4. Configurar                      ./deploy-auto.sh
   ├─ Permissões
   ├─ SELinux
   ├─ Apache
   └─ Firewall
                                    │
                                    ▼
5. Testar                          ✅ http://rioclaro.rj.gov.br
```

---

## ✅ **CHECKLIST DE DEPLOY ALMALINUX 9:**

```
☐ Arquivos preparados localmente
☐ Conectado ao servidor via SSH
☐ Backup do sistema atual feito
☐ Arquivos enviados para /var/www/html
☐ Script deploy-auto.sh criado
☐ Script executado com sucesso
☐ Permissões ajustadas (apache:apache)
☐ SELinux configurado
☐ Apache reiniciado
☐ Firewall configurado (HTTP/HTTPS)
☐ Aplicação acessível
☐ Banco de dados configurado
☐ SSL/HTTPS configurado (opcional)
☐ Testes completos realizados
```

---

## 🐛 **TROUBLESHOOTING:**

### Erro: "Permission denied"
```bash
# Verificar e corrigir permissões
chown -R apache:apache /var/www/html
chmod 755 /var/www/html
chmod 775 /var/www/html/uploads
```

### Erro: "SELinux is preventing"
```bash
# Verificar contexto SELinux
ls -Z /var/www/html

# Corrigir
restorecon -Rv /var/www/html
setsebool -P httpd_unified on
```

### Erro 404 ou 403
```bash
# Verificar VirtualHost
cat /etc/httpd/conf.d/rioclaro.conf

# Verificar logs
tail -50 /var/log/httpd/error_log
tail -50 /var/log/httpd/rioclaro_error.log
```

### Apache não inicia
```bash
# Ver erros
systemctl status httpd -l
journalctl -xe

# Testar configuração
httpd -t
```

---

## 📞 **DOCUMENTAÇÃO RELACIONADA:**

- `DEPLOY_ALMALINUX9.md` - Guia completo detalhado
- `RESOLVER-404-ALMALINUX.md` - Resolver erros 404
- `diagnostico-almalinux.sh` - Script de diagnóstico
- `CAMINHO-CORRETO-ALMALINUX.md` - Estrutura de diretórios
- `CONFIGURAR-SSH.md` - Configuração SSH

---

## 🎉 **PRONTO!**

Com esses passos, o E-SIC estará implantado automaticamente no AlmaLinux 9!

**Tempo estimado:** 15-20 minutos

**Precisa de ajuda?** Consulte os guias detalhados ou execute o script de diagnóstico:
```bash
bash diagnostico-almalinux.sh
```
