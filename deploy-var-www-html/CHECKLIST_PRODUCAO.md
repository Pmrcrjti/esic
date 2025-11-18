# ✅ CHECKLIST DE DEPLOYMENT - ALMALINUX 9

## 🎯 Objetivo
Guia rápido para verificar se tudo está configurado corretamente no servidor de produção.

---

## 📋 PRÉ-REQUISITOS (Antes do Deploy)

- [ ] Servidor AlmaLinux 9 preparado
- [ ] Acesso SSH root confirmado
- [ ] Domínio apontando para o IP do servidor
- [ ] DNS propagado (ping domínio.com funciona)
- [ ] Backup do banco anterior realizado
- [ ] Team informado sobre janela de manutenção

---

## 🔧 INSTALAÇÃO DE DEPENDÊNCIAS

### Sistema
- [ ] `dnf update -y` executado
- [ ] `git` instalado
- [ ] `curl` e `wget` instalados
- [ ] `nano` ou `vim` disponível

### PHP
- [ ] PHP 8.1 instalado (`php -v`)
- [ ] Extensões instaladas:
  - [ ] php-cli
  - [ ] php-fpm
  - [ ] php-mysql
  - [ ] php-mbstring
  - [ ] php-json
  - [ ] php-gd
  - [ ] php-curl

### Banco de Dados
- [ ] MariaDB/MySQL instalado
- [ ] Serviço iniciado (`systemctl status mariadb`)
- [ ] Banco `esic_rio_claro` criado
- [ ] Usuário `esic_user` criado
- [ ] Permissões concedidas

### Web Server
- [ ] Apache httpd instalado
- [ ] Módulo `mod_rewrite` habilitado
- [ ] Módulo `mod_ssl` habilitado
- [ ] PHP-FPM integrado com Apache

### SSL/HTTPS
- [ ] Certbot instalado
- [ ] Certificado Let's Encrypt gerado
- [ ] Renovação automática configurada

---

## 📁 ESTRUTURA DE ARQUIVOS

- [ ] Pasta `/var/www/esic` criada
- [ ] Arquivos clonados do Git
- [ ] Arquivo `.env` criado e configurado
- [ ] Pasta `logs/` com permissão 777
- [ ] Pasta `uploads/` com permissão 777
- [ ] Pasta `cache/` com permissão 777
- [ ] Arquivo `.env` com permissão 600

---

## 🌐 CONFIGURAÇÃO APACHE

### VirtualHost
- [ ] Arquivo `/etc/httpd/conf.d/esic.conf` criado
- [ ] ServerName correto
- [ ] DocumentRoot apontando para `/var/www/esic`
- [ ] Redirecionamento HTTP→HTTPS configurado
- [ ] Certificado SSL apontado corretamente

### Módulos
- [ ] `a2enmod rewrite` (ou equivalente AlmaLinux)
- [ ] `a2enmod ssl`
- [ ] `apachectl configtest` retorna "Syntax OK"

### Permissões
- [ ] Apache pode ler arquivos
- [ ] Apache pode escrever em logs e uploads
- [ ] SELinux não bloqueia (se ativo)

---

## 🗄️ BANCO DE DADOS

### Conexão
- [ ] `mysql -u esic_user -p` funciona
- [ ] `USE esic_rio_claro;` funciona
- [ ] `SHOW TABLES;` mostra tabelas

### Tabelas
- [ ] Tabela `usuarios` existe
- [ ] Tabela `pedidos` existe
- [ ] Dados de teste inseridos (opcional)

### Backups
- [ ] Script de backup criado
- [ ] Cron job agendado para backup diário
- [ ] Backup anterior armazenado seguramente

---

## 🔒 SEGURANÇA

### Firewall
- [ ] Porta 22 (SSH) aberta
- [ ] Porta 80 (HTTP) aberta
- [ ] Porta 443 (HTTPS) aberta
- [ ] Outras portas fechadas
- [ ] `firewall-cmd --reload` executado

### Fail2Ban
- [ ] `fail2ban` instalado
- [ ] Serviço ativo
- [ ] Proteção contra brute force ativa

### Arquivos
- [ ] `.env` não é acessível via web
- [ ] `logs/` não listável publicamente
- [ ] `uploads/` não executável
- [ ] Arquivo `.htaccess` (ou nginx equivalente) configurado

### PHP
- [ ] `display_errors` desabilitado em produção
- [ ] `error_reporting` configurado
- [ ] Erros logados em arquivo
- [ ] Funções perigosas desabilitadas

---

## 🚀 DEPLOYMENT

- [ ] Código atualizado do GitHub
- [ ] Arquivo `.env` com credenciais reais
- [ ] Permissões configuradas
- [ ] Serviços reiniciados

```bash
# Comando de deploy
ssh root@seu-servidor << 'EOF'
cd /var/www/esic
git fetch origin
git reset --hard origin/main
chown -R apache:apache /var/www/esic
systemctl restart php-fpm httpd
EOF
```

---

## 🧪 TESTES APÓS DEPLOY

### Conectividade
- [ ] `ping seu-dominio.com` funciona
- [ ] `curl -I http://seu-dominio.com` retorna 301/302 (redirect para HTTPS)
- [ ] `curl -I https://seu-dominio.com` retorna 200 (com --insecure se cert auto-assinado)

### Web Browser
- [ ] HTTPS funciona (cadeado verde)
- [ ] Sem erros de certificado
- [ ] Página carrega completamente
- [ ] CSS/JS carregam (F12 → Console sem erros)

### Aplicação
- [ ] Login page aparece
- [ ] Login com usuário de teste funciona
- [ ] Dashboard carrega com dados
- [ ] Navegação entre páginas funciona
- [ ] Formulários funcionam

### Logs
- [ ] `/var/log/httpd/access_log` mostra requisições
- [ ] `/var/log/httpd/error_log` sem erros críticos
- [ ] `/var/www/esic/logs/` recebe erros da aplicação

---

## 📊 MONITORAMENTO

### Performance
- [ ] `top` mostra CPU < 50%
- [ ] `free -h` mostra memória disponível
- [ ] `df -h` mostra espaço em disco > 20%

### Uptime
- [ ] `uptime` mostra tempo ativo
- [ ] Apache/PHP-FPM sem crashes

### Logs Rotativos
- [ ] `/etc/logrotate.d/esic` criado
- [ ] Logs antigos comprimidos automaticamente

---

## 📧 EMAIL (Opcional)

- [ ] SMTP configurado (se houver notificações)
- [ ] Domínio SPF/DKIM/DMARC configurado
- [ ] Email de teste enviado

---

## 📞 PÓS-DEPLOYMENT

### Informar
- [ ] URL em produção: `https://seu-dominio.com`
- [ ] Credenciais de acesso aos usuários
- [ ] Documentação disponível
- [ ] Suporte técnico configurado

### Documentar
- [ ] IP do servidor
- [ ] Credenciais SSH (em local seguro)
- [ ] Credenciais banco de dados
- [ ] Certificado SSL (renovação agendada)
- [ ] Contatos emergência

### Procedimentos
- [ ] Deploy recorrente documentado
- [ ] Rollback procedure definido
- [ ] Backup procedure testado
- [ ] Alertas configurados

---

## 🆘 TROUBLESHOOTING RÁPIDO

### Erro 404
```bash
# Verificar DocumentRoot
grep DocumentRoot /etc/httpd/conf.d/esic.conf

# Verificar permissões
ls -la /var/www/esic/index.php

# Verificar SELinux
getenforce  # Se estiver 'Enforcing', pode estar bloqueando
```

### Erro 500
```bash
# Verificar logs
tail -50 /var/log/httpd/error_log
tail -50 /var/www/esic/logs/pedidos-admin.log

# Testar PHP
php -i | grep -E "loaded|error"
```

### Banco não conecta
```bash
# Testar conexão
mysql -u esic_user -p -h localhost

# Verificar credenciais .env
grep DB_ /var/www/esic/.env
```

### HTTPS não funciona
```bash
# Verificar certificado
openssl x509 -in /etc/letsencrypt/live/seu-dominio/fullchain.pem -text

# Renovar
certbot renew --force-renewal
```

---

## 📝 COMANDOS ÚTEIS

```bash
# Status dos serviços
systemctl status apache2 php-fpm mariadb

# Reiniciar todos
systemctl restart apache2 php-fpm mariadb

# Ver erros em tempo real
tail -f /var/log/httpd/error_log

# Ver acesso em tempo real
tail -f /var/log/httpd/access_log

# Atualizar código
cd /var/www/esic && git pull origin main

# Fazer backup manual
mysqldump -u esic_user -p esic_rio_claro > backup-$(date +%Y%m%d).sql
```

---

## ✅ CONCLUSÃO

Se todos os itens acima forem verificados:
- ✅ Ambiente em produção está seguro
- ✅ Performance otimizada
- ✅ Backups configurados
- ✅ Monitoramento ativo
- ✅ Pronto para usuários

---

**Última atualização: 27 de Outubro de 2025**
**Status: Pronto para Verificação** ✅
