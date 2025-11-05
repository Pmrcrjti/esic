# 🐳 Guia de Deploy Docker - E-SIC Produção

## 📋 Pré-requisitos

- Docker Engine 20.10+
- Docker Compose 2.0+
- Domínio configurado (esic.rioclaro.rj.gov.br)
- Certificado SSL (Let's Encrypt recomendado)

## 🚀 Instalação em Servidor Linux

### 1. Instalar Docker

```bash
# Ubuntu/Debian
curl -fsSL https://get.docker.com -o get-docker.sh
sudo sh get-docker.sh
sudo usermod -aG docker $USER
```

### 2. Clonar Repositório

```bash
git clone https://github.com/DalmoVieira/esic.git
cd esic
```

### 3. Configurar Variáveis de Ambiente

```bash
# Copiar exemplo
cp .env.production.example .env

# Editar com valores reais
nano .env
```

**⚠️ IMPORTANTE:** Configure senhas fortes!

```env
MYSQL_ROOT_PASSWORD=SuaSenhaRootMuitoSegura123!@#
DB_PASSWORD=SenhaBancoEsicSegura456!@#
```

### 4. Configurar SSL

**Opção A: Let's Encrypt (Recomendado)**

```bash
# Instalar Certbot
sudo apt install certbot

# Gerar certificado
sudo certbot certonly --standalone -d esic.rioclaro.rj.gov.br

# Copiar certificados
sudo cp /etc/letsencrypt/live/esic.rioclaro.rj.gov.br/fullchain.pem nginx/ssl/
sudo cp /etc/letsencrypt/live/esic.rioclaro.rj.gov.br/privkey.pem nginx/ssl/
```

**Opção B: Certificado Próprio**

```bash
# Criar diretório
mkdir -p nginx/ssl

# Copiar seus certificados
cp seu-certificado.pem nginx/ssl/fullchain.pem
cp sua-chave.pem nginx/ssl/privkey.pem
```

### 5. Preparar Banco de Dados Inicial

```bash
# Se tiver backup SQL
cp seu-backup.sql database/init.sql

# Ou criar estrutura vazia (será criada automaticamente)
```

### 6. Build e Deploy

```bash
# Build da imagem
docker compose -f docker-compose.prod.yml build

# Iniciar serviços
docker compose -f docker-compose.prod.yml up -d

# Ver logs
docker compose -f docker-compose.prod.yml logs -f
```

## 🔧 Comandos Úteis

### Gerenciamento

```bash
# Parar serviços
docker compose -f docker-compose.prod.yml stop

# Reiniciar serviços
docker compose -f docker-compose.prod.yml restart

# Ver status
docker compose -f docker-compose.prod.yml ps

# Ver logs de serviço específico
docker compose -f docker-compose.prod.yml logs -f esic-app
```

### Manutenção

```bash
# Entrar no container da aplicação
docker exec -it esic-app bash

# Entrar no MySQL
docker exec -it esic-db mysql -u root -p

# Aplicar migrations
docker exec esic-app php /var/www/html/database/apply_migrations.php
```

### Backup

```bash
# Backup manual do banco
docker compose -f docker-compose.prod.yml --profile backup run backup

# Backup automático via cron (adicionar ao crontab)
0 2 * * * cd /caminho/esic && docker compose -f docker-compose.prod.yml --profile backup run backup
```

### Atualização

```bash
# Pull nova versão
git pull origin main

# Rebuild e restart
docker compose -f docker-compose.prod.yml build
docker compose -f docker-compose.prod.yml up -d

# Limpar imagens antigas
docker image prune -a
```

## 📊 Monitoramento

### Healthcheck

```bash
# Verificar saúde dos containers
docker ps

# Status: healthy / unhealthy / starting
```

### Logs

```bash
# Todos os logs
docker compose -f docker-compose.prod.yml logs -f

# Apenas erros
docker compose -f docker-compose.prod.yml logs -f | grep -i error

# Logs do Nginx
tail -f logs/nginx/esic-error.log
```

### Recursos

```bash
# Uso de recursos
docker stats

# Espaço em disco
docker system df
```

## 🔒 Segurança

### Firewall

```bash
# UFW (Ubuntu)
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw allow 22/tcp
sudo ufw enable

# Bloquear acesso direto ao MySQL (opcional)
sudo ufw deny 3306/tcp
```

### Atualizações

```bash
# Atualizar sistema
sudo apt update && sudo apt upgrade -y

# Atualizar Docker
sudo apt install docker-ce docker-ce-cli containerd.io
```

## 🎯 Performance

### Otimizações

```bash
# Limpar cache do Docker
docker system prune -a

# Otimizar banco de dados
docker exec esic-db mysqlcheck -u root -p --optimize --all-databases
```

## 🆘 Troubleshooting

### Container não inicia

```bash
# Ver erros detalhados
docker compose -f docker-compose.prod.yml logs esic-app

# Verificar configuração
docker compose -f docker-compose.prod.yml config
```

### Banco não conecta

```bash
# Verificar se MySQL está rodando
docker exec esic-db mysqladmin ping -u root -p

# Testar conexão
docker exec esic-app php -r "new PDO('mysql:host=esic-db;dbname=esic', 'esic_user', 'senha');"
```

### Certificado SSL inválido

```bash
# Verificar certificados
openssl x509 -in nginx/ssl/fullchain.pem -text -noout

# Renovar Let's Encrypt
sudo certbot renew
```

## 📱 Acesso

- **Sistema**: https://esic.rioclaro.rj.gov.br
- **PHPMyAdmin**: http://servidor:8080 (apenas com `--profile tools`)

## 🔄 Rollback

```bash
# Voltar para versão anterior
docker compose -f docker-compose.prod.yml down
git checkout TAG_ANTERIOR
docker compose -f docker-compose.prod.yml up -d
```

## 📞 Suporte

Em caso de problemas:

1. Verificar logs: `docker compose logs -f`
2. Verificar status: `docker compose ps`
3. Verificar recursos: `docker stats`

## ✅ Checklist Deploy

- [ ] Docker instalado e funcionando
- [ ] Variáveis de ambiente configuradas (`.env`)
- [ ] Certificado SSL configurado
- [ ] Domínio apontando para servidor
- [ ] Firewall configurado
- [ ] Backup configurado
- [ ] Monitoramento ativo
- [ ] Documentação revisada
- [ ] Teste de acesso realizado
