# E-SIC - Guia de Instalação para /var/www/html/esic

## 📋 Pré-requisitos

- OpenLiteSpeed Web Server
- PHP 8.0 ou superior (lsphp82)
- MySQL/MariaDB 5.7 ou superior
- Acesso SSH ao servidor
- Domínio configurado: rioclaro.rj.gov.br

## 🚀 Instalação Rápida

### Passo 1: Upload dos Arquivos

Via SCP do Windows:

```powershell
cd C:\xampp\htdocs\esic\deploy-var-www-html
scp -r * root@45.152.44.142:/tmp/esic-novo/
```

Ou via FileZilla:

- Host: sftp://45.152.44.142
- Usuário: root
- Senha: [sua senha]
- Diretório remoto: /tmp/esic-novo/

### Passo 2: Copiar Arquivos para Destino

```bash
# Conectar via SSH
ssh root@45.152.44.142

# Criar diretório de destino
sudo mkdir -p /var/www/html/esic

# Copiar arquivos
sudo cp -r /tmp/esic-novo/* /var/www/html/esic/

# Corrigir permissões
sudo chown -R nobody:nobody /var/www/html/esic
sudo find /var/www/html/esic -type d -exec chmod 755 {} \;
sudo find /var/www/html/esic -type f -exec chmod 644 {} \;

# Permissões especiais para diretórios graváveis
sudo chmod 775 /var/www/html/esic/{uploads,logs,cache,tmp}
```

### Passo 3: Configurar OpenLiteSpeed Context

1. Acesse o painel admin: `https://45.152.44.142:7080`

2. Navegue: **Virtual Hosts** → **rioclaro.rj.gov.br** → **Context** → **Add**

3. Configure:

   - **Type:** Static
   - **URI:** /esic
   - **Location:** /var/www/html/esic/
   - **Accessible:** Yes
   - **Enable Rewrite:** Yes
   - **Rewrite Rules:** Inherit

4. Clique em **Save** e depois em **Graceful Restart**

### Passo 4: Configurar Banco de Dados

```bash
# Criar banco e usuário
mysql -u root -p

CREATE DATABASE esic_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'esic_user'@'localhost' IDENTIFIED BY 'Rio@Claro2025!';
GRANT ALL PRIVILEGES ON esic_db.* TO 'esic_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Importar estrutura do banco
mysql -u esic_user -p esic_db < /var/www/html/esic/database/esic_db.sql
```

### Passo 5: Configurar Variáveis de Ambiente

```bash
# Copiar arquivo de exemplo
cd /var/www/html/esic
cp .env.example .env

# Editar com suas credenciais
nano .env
```

Configurar:

```env
DB_HOST=localhost
DB_NAME=esic_db
DB_USER=esic_user
DB_PASS=Rio@Claro2025!

SITE_URL=https://rioclaro.rj.gov.br/esic
ADMIN_EMAIL=esic@rioclaro.rj.gov.br

# Gerar JWT_SECRET forte (32+ caracteres)
JWT_SECRET=sua_chave_jwt_super_secreta_aqui
```

### Passo 6: Testar Instalação

Acesse: `http://rioclaro.rj.gov.br/esic`

Você deve ver a página inicial do E-SIC.

## 🔒 Segurança

### 1. Proteger arquivo .env

```bash
sudo chmod 600 /var/www/html/esic/.env
```

### 2. Verificar permissões

```bash
# Arquivos: 644 (rw-r--r--)
# Diretórios: 755 (rwxr-xr-x)
# Uploads/logs/cache: 775 (rwxrwxr-x)
# Proprietário: nobody:nobody
```

### 3. Configurar SSL/HTTPS

Edite o Virtual Host para habilitar SSL (porta 443) e redirecionar HTTP → HTTPS.

## 🛠️ Troubleshooting

### Erro 404 "Not Found"

1. Verificar Context no OpenLiteSpeed:

```bash
cat /usr/local/lsws/conf/vhosts/rioclaro/vhconf.conf | grep -A 10 "context"
```

2. Verificar arquivos:

```bash
ls -la /var/www/html/esic/
```

3. Verificar logs:

```bash
tail -f /usr/local/lsws/logs/error.log
```

### Erro de Permissões

```bash
sudo chown -R nobody:nobody /var/www/html/esic
sudo find /var/www/html/esic -type d -exec chmod 755 {} \;
sudo find /var/www/html/esic -type f -exec chmod 644 {} \;
sudo chmod 775 /var/www/html/esic/{uploads,logs,cache,tmp}
```

### Erro de Banco de Dados

1. Verificar credenciais em `.env`
2. Testar conexão:

```bash
mysql -u esic_user -p esic_db -e "SHOW TABLES;"
```

### Página em Branco

1. Verificar logs PHP:

```bash
tail -f /var/www/html/esic/logs/error.log
```

2. Verificar configuração PHP:

```bash
/usr/local/lsws/lsphp82/bin/php -i | grep "display_errors"
```

## 📊 Estrutura de Diretórios

```
/var/www/html/esic/
├── index.php                 # Página inicial
├── login.php                 # Login do sistema
├── admin-pedidos.php         # Gestão de pedidos
├── admin-relatorios.php      # Relatórios
├── novo-pedido.php           # Criar novo pedido
├── acompanhar.php            # Acompanhar pedido
├── .htaccess                 # Regras de rewrite
├── .env                      # Configurações (não versionar!)
├── bootstrap.php             # Bootstrap da aplicação
├── app/
│   ├── config/
│   │   └── Database.php      # Conexão DB
│   ├── services/
│   │   └── EmailService.php  # Envio de emails
│   ├── middleware/           # Autenticação
│   └── controllers/          # Controladores
├── api/
│   ├── pedidos-admin.php     # API admin
│   └── pedidos-filtro.php    # API filtros
├── assets/
│   ├── css/                  # Estilos
│   ├── js/                   # JavaScript
│   └── images/               # Imagens
├── database/
│   └── esic_db.sql           # Schema do banco
├── uploads/                  # Arquivos anexos (775)
├── logs/                     # Logs do sistema (775)
├── cache/                    # Cache (775)
└── tmp/                      # Temporários (775)
```

## 📞 Suporte

Para problemas ou dúvidas:

- Email: esic@rioclaro.rj.gov.br
- Documentação completa: Ver arquivos DEPLOY_VAR_WWW_HTML.md

## ✅ Checklist Pós-Instalação

- [ ] Arquivos copiados para `/var/www/html/esic/`
- [ ] Permissões corretas (nobody:nobody, 755/644)
- [ ] Context criado no OpenLiteSpeed
- [ ] Banco de dados criado e importado
- [ ] Arquivo `.env` configurado
- [ ] Site acessível via navegador
- [ ] Login funcionando
- [ ] Envio de pedidos funcionando
- [ ] Upload de arquivos funcionando
- [ ] Emails sendo enviados
- [ ] SSL/HTTPS configurado

## 🔄 Atualizações Futuras

Para atualizar o sistema:

```bash
# Backup antes de atualizar
cd /var/www/html
sudo tar -czf esic_backup_$(date +%Y%m%d).tar.gz esic/

# Copiar novos arquivos
sudo cp -r /tmp/esic-atualizado/* /var/www/html/esic/

# Manter .env existente
# Não sobrescrever uploads/ e logs/

# Corrigir permissões
sudo chown -R nobody:nobody /var/www/html/esic
sudo find /var/www/html/esic -type d -exec chmod 755 {} \;
sudo find /var/www/html/esic -type f -exec chmod 644 {} \;
sudo chmod 775 /var/www/html/esic/{uploads,logs,cache,tmp}

# Reiniciar OpenLiteSpeed
sudo systemctl restart lsws
```
