# 🚀 Deploy E-SIC no VPS Hostinger com Docker - Guia Completo

## 📋 Informações do seu VPS

Antes de começar, tenha em mãos:

- **IP do VPS:** `123.456.789.0` (exemplo)
- **Usuário SSH:** geralmente `root` ou `ubuntu`
- **Senha SSH:** fornecida pela Hostinger
- **Domínio:** `esic.rioclaro.rj.gov.br`

---

## 🔧 Passo 1: Conectar ao VPS via SSH

### No Windows (PowerShell):

```powershell
# Abra o PowerShell
ssh root@SEU_IP_VPS

# Exemplo:
ssh root@123.456.789.0

# Digite 'yes' se pedir para confirmar
# Digite a senha quando solicitado
```

**✅ Conectado!** Você verá algo como: `root@vps123456:~#`

---

## 🐳 Passo 2: Instalar Docker e Docker Compose

```bash
# 1. Atualizar sistema
apt update && apt upgrade -y

# 2. Instalar Docker
curl -fsSL https://get.docker.com -o get-docker.sh
sh get-docker.sh

# 3. Verificar instalação
docker --version
# Deve mostrar: Docker version 24.x.x

# 4. Instalar Docker Compose
apt install docker-compose-plugin -y

# 5. Verificar Docker Compose
docker compose version
# Deve mostrar: Docker Compose version v2.x.x

# 6. Habilitar Docker na inicialização
systemctl enable docker
systemctl start docker
```

**✅ Docker instalado com sucesso!**

---

## 📦 Passo 3: Clonar o Projeto

```bash
# 1. Instalar Git (se não tiver)
apt install git -y

# 2. Criar diretório
mkdir -p /var/www
cd /var/www

# 3. Clonar repositório
git clone https://github.com/DalmoVieira/esic.git
cd esic

# 4. Verificar arquivos
ls -la
# Você deve ver: Dockerfile, docker-compose.prod.yml, etc.
```

**✅ Projeto clonado!**

---

## ⚙️ Passo 4: Configurar Variáveis de Ambiente

```bash
# 1. Copiar exemplo
cp .env.production.example .env

# 2. Editar arquivo
nano .env
```

**Configure com SUAS informações:**

```env
# === Banco de Dados ===
MYSQL_ROOT_PASSWORD=SenhaRootMuitoForte123!@#ABC
DB_PASSWORD=SenhaEsicSegura456!@#XYZ

# === Aplicação ===
APP_ENV=production
APP_DEBUG=false
APP_URL=https://esic.rioclaro.rj.gov.br

# === Email ===
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USER=esic@rioclaro.rj.gov.br
SMTP_PASSWORD=sua-senha-app-gmail
SMTP_FROM=esic@rioclaro.rj.gov.br
SMTP_FROM_NAME=E-SIC Rio Claro

# === Segurança ===
SESSION_LIFETIME=7200
SESSION_SECURE=true
SESSION_HTTPONLY=true
SESSION_SAMESITE=Strict

# === Sistema ===
TIMEZONE=America/Sao_Paulo
MAX_UPLOAD_SIZE=20M
```

**⚠️ IMPORTANTE:** Use senhas FORTES e diferentes!

**Salvar e sair:**

- Pressione `CTRL + O` (salvar)
- Pressione `ENTER`
- Pressione `CTRL + X` (sair)

**✅ Variáveis configuradas!**

---

## 🔐 Passo 5: Configurar SSL (Let's Encrypt)

```bash
# 1. Instalar Certbot
apt install certbot -y

# 2. Parar serviços na porta 80 (se houver)
systemctl stop apache2 2>/dev/null
systemctl stop nginx 2>/dev/null

# 3. Gerar certificado SSL
certbot certonly --standalone -d esic.rioclaro.rj.gov.br

# Responda as perguntas:
# - Email: seu-email@rioclaro.rj.gov.br
# - Termos: A (Agree)
# - Compartilhar email: N (No)

# 4. Criar diretório SSL no projeto
mkdir -p nginx/ssl

# 5. Copiar certificados
cp /etc/letsencrypt/live/esic.rioclaro.rj.gov.br/fullchain.pem nginx/ssl/
cp /etc/letsencrypt/live/esic.rioclaro.rj.gov.br/privkey.pem nginx/ssl/

# 6. Dar permissões
chmod 644 nginx/ssl/*.pem

# 7. Verificar certificados
ls -lh nginx/ssl/
```

**✅ SSL configurado!**

### Renovação Automática do SSL

```bash
# Criar cron job para renovar a cada 60 dias
crontab -e

# Adicione esta linha no final:
0 0 1 */2 * certbot renew --quiet && cp /etc/letsencrypt/live/esic.rioclaro.rj.gov.br/*.pem /var/www/esic/nginx/ssl/ && docker compose -f /var/www/esic/docker-compose.prod.yml restart nginx

# Salvar: CTRL+O, ENTER, CTRL+X
```

---

## 🗄️ Passo 6: Preparar Banco de Dados Inicial (Opcional)

Se você já tem um backup SQL do sistema atual:

```bash
# 1. Fazer upload do backup para o servidor
# (Use FileZilla, SCP ou outro método)

# 2. Copiar para pasta de inicialização
cp seu-backup.sql database/init.sql

# Ou se não tiver backup, o banco será criado vazio
```

---

## 🚀 Passo 7: Build e Iniciar Sistema

```bash
# 1. Dar permissão ao script de deploy
chmod +x deploy-docker.sh

# 2. Build da imagem
docker compose -f docker-compose.prod.yml build

# Aguarde... pode demorar 5-10 minutos na primeira vez

# 3. Iniciar todos os serviços
./deploy-docker.sh start

# Ou manualmente:
docker compose -f docker-compose.prod.yml up -d

# 4. Verificar status
docker compose -f docker-compose.prod.yml ps
```

**Você deve ver algo como:**

```
NAME            IMAGE          STATUS          PORTS
esic-app        esic:latest    Up 30 seconds   0.0.0.0:80->80/tcp
esic-db         mysql:8.0      Up 30 seconds   0.0.0.0:3306->3306/tcp
esic-nginx      nginx:alpine   Up 30 seconds   0.0.0.0:80->80/tcp, 0.0.0.0:443->443/tcp
```

**✅ Sistema iniciado!**

---

## 🔥 Passo 8: Configurar Firewall

```bash
# 1. Instalar UFW (se não tiver)
apt install ufw -y

# 2. Configurar regras
ufw allow 22/tcp    # SSH
ufw allow 80/tcp    # HTTP
ufw allow 443/tcp   # HTTPS

# 3. Ativar firewall
ufw enable

# 4. Verificar status
ufw status
```

**✅ Firewall configurado!**

---

## 🌐 Passo 9: Configurar DNS do Domínio

No painel onde você gerencia seu domínio (Registro.br ou outro):

1. **Adicionar registro A:**

   - Tipo: `A`
   - Nome: `esic` (ou `@` se for domínio principal)
   - Valor: `SEU_IP_VPS` (ex: 123.456.789.0)
   - TTL: `3600`

2. **Adicionar registro CNAME (opcional):**
   - Tipo: `CNAME`
   - Nome: `www`
   - Valor: `esic.rioclaro.rj.gov.br`
   - TTL: `3600`

**⏱️ Aguarde propagação DNS:** 5 minutos a 48 horas (geralmente 30 min)

---

## ✅ Passo 10: Testar Sistema

### 10.1 Verificar Logs

```bash
# Ver logs de todos os serviços
./deploy-docker.sh logs

# Ou logs específicos:
docker compose -f docker-compose.prod.yml logs -f esic-app
docker compose -f docker-compose.prod.yml logs -f esic-db
docker compose -f docker-compose.prod.yml logs -f nginx
```

### 10.2 Verificar Saúde

```bash
# Status dos containers
./deploy-docker.sh status

# Healthcheck
./deploy-docker.sh healthcheck
```

### 10.3 Acessar Sistema

Abra no navegador:

- **https://esic.rioclaro.rj.gov.br**

**✅ Se carregar a página de login, está funcionando!**

---

## 🗄️ Passo 11: Importar Dados (Se necessário)

Se você tem dados de um sistema anterior:

```bash
# 1. Fazer upload do arquivo .sql para o VPS
# (Use FileZilla, SCP, etc)

# 2. Copiar para o container do banco
docker cp seu-backup.sql esic-db:/tmp/backup.sql

# 3. Importar no banco
docker exec esic-db mysql -u root -p esic < /tmp/backup.sql

# 4. Digite a senha do root quando solicitado
# (a senha que você configurou no .env)
```

---

## 🔧 Comandos Úteis

### Gerenciamento

```bash
# Iniciar serviços
./deploy-docker.sh start

# Parar serviços
./deploy-docker.sh stop

# Reiniciar serviços
./deploy-docker.sh restart

# Ver status
./deploy-docker.sh status

# Ver logs
./deploy-docker.sh logs
```

### Atualização

```bash
# Atualizar sistema (pull git + rebuild + restart)
./deploy-docker.sh update
```

### Backup

```bash
# Fazer backup manual
./deploy-docker.sh backup

# Configurar backup automático (cron)
crontab -e

# Adicionar linha (backup todo dia às 2h):
0 2 * * * cd /var/www/esic && ./deploy-docker.sh backup
```

### Manutenção

```bash
# Entrar no container da aplicação
docker exec -it esic-app bash

# Entrar no MySQL
docker exec -it esic-db mysql -u root -p

# Ver uso de recursos
docker stats

# Limpar recursos não usados
./deploy-docker.sh cleanup
```

---

## 📊 Passo 12: Monitoramento (Opcional)

### Instalar Portainer (Interface Web para Docker)

```bash
docker volume create portainer_data

docker run -d \
  -p 9000:9000 \
  --name=portainer \
  --restart=always \
  -v /var/run/docker.sock:/var/run/docker.sock \
  -v portainer_data:/data \
  portainer/portainer-ce:latest

# Acessar: http://SEU_IP_VPS:9000
# Criar conta admin na primeira vez
```

---

## 🆘 Troubleshooting

### ❌ Container não inicia

```bash
# Ver logs detalhados
docker compose -f docker-compose.prod.yml logs esic-app

# Verificar configuração
docker compose -f docker-compose.prod.yml config
```

### ❌ Erro de conexão com banco

```bash
# Verificar se MySQL está rodando
docker ps | grep esic-db

# Testar conexão
docker exec esic-db mysqladmin ping -h localhost -u root -p

# Ver logs do banco
docker compose -f docker-compose.prod.yml logs esic-db
```

### ❌ SSL não funciona

```bash
# Verificar certificados
ls -lh nginx/ssl/

# Verificar Nginx
docker compose -f docker-compose.prod.yml logs nginx

# Testar SSL
curl -I https://esic.rioclaro.rj.gov.br
```

### ❌ Porta 80/443 em uso

```bash
# Ver o que está usando
netstat -tulpn | grep :80
netstat -tulpn | grep :443

# Parar Apache/Nginx nativo (se houver)
systemctl stop apache2
systemctl stop nginx
systemctl disable apache2
systemctl disable nginx
```

---

## 🔒 Segurança Adicional

### Mudar porta SSH (Opcional mas recomendado)

```bash
# Editar configuração SSH
nano /etc/ssh/sshd_config

# Mudar linha:
Port 22
# Para:
Port 2222  # ou outra porta

# Reiniciar SSH
systemctl restart sshd

# Atualizar firewall
ufw allow 2222/tcp
ufw delete allow 22/tcp

# Próxima conexão:
ssh -p 2222 root@SEU_IP_VPS
```

### Desabilitar login root (Opcional)

```bash
# 1. Criar usuário admin
adduser admin
usermod -aG sudo admin
usermod -aG docker admin

# 2. Testar login com novo usuário
# (Abra OUTRA janela SSH - não feche a atual!)
ssh admin@SEU_IP_VPS

# 3. Se funcionou, desabilitar root
nano /etc/ssh/sshd_config

# Mudar:
PermitRootLogin yes
# Para:
PermitRootLogin no

# Reiniciar SSH
systemctl restart sshd
```

---

## ✅ Checklist Final

- [ ] Docker instalado e funcionando
- [ ] Projeto clonado em `/var/www/esic`
- [ ] Arquivo `.env` configurado com senhas fortes
- [ ] Certificado SSL Let's Encrypt gerado
- [ ] Containers rodando (esic-app, esic-db, nginx)
- [ ] Firewall configurado (portas 22, 80, 443)
- [ ] DNS apontando para o IP do VPS
- [ ] Sistema acessível via HTTPS
- [ ] Login funcionando
- [ ] Backup automático configurado
- [ ] Renovação SSL automática (cron)

---

## 📞 Resumo dos Comandos Principais

```bash
# Conectar VPS
ssh root@SEU_IP_VPS

# Navegar para projeto
cd /var/www/esic

# Iniciar sistema
./deploy-docker.sh start

# Ver logs
./deploy-docker.sh logs

# Parar sistema
./deploy-docker.sh stop

# Atualizar sistema
./deploy-docker.sh update

# Backup
./deploy-docker.sh backup

# Status
./deploy-docker.sh status
```

---

## 🎉 Sistema no Ar!

Acesse: **https://esic.rioclaro.rj.gov.br**

---

## 📱 Próximos Passos Recomendados

1. **Teste completo:** Login, envio de pedido, recuperação de senha
2. **Backup inicial:** `./deploy-docker.sh backup`
3. **Monitoramento:** Configurar alertas (email, WhatsApp)
4. **Documentação:** Treinar equipe com os guias
5. **Manutenção:** Agendar updates mensais

---

Precisa de ajuda com algum passo? Estou aqui! 🚀
