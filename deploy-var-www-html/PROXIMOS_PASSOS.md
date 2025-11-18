# 🚀 PRÓXIMOS PASSOS - AMBIENTE DE PRODUÇÃO

## 📊 Status Atual

```
✅ Desenvolvimento: 100% concluído (Windows/Mac)
✅ Documentação: Completa
✅ Código: Pronto para produção
📍 Alvo: AlmaLinux 9 (Servidor Remoto)
```

---

## 🎯 PRÓXIMOS PASSOS (Ordem Recomendada)

### **1️⃣ INFRAESTRUTURA (Seu Tim de TI)**

**Responsabilidade: Equipe de Infraestrutura**

- [ ] Provisionar servidor AlmaLinux 9
- [ ] Configurar acesso SSH com chaves
- [ ] Configurar firewall básico
- [ ] Registrar domínio (esic.rioclaro.gov.br)
- [ ] Configurar DNS apontando para o servidor
- [ ] Adicionar você como sudo user (sem ser root)

**Arquivos de referência:**
- `DEPLOY_ALMALINUX9.md` - Guia técnico completo
- `CHECKLIST_PRODUCAO.md` - Checklist de verificação

---

### **2️⃣ INSTALAÇÃO E CONFIGURAÇÃO**

**Responsabilidade: Administrador de Sistemas ou você**

#### Opção A: Automática (Recomendado)
```bash
# Conectar ao servidor
ssh seu-usuario@seu-dominio

# Fazer sudo para root
sudo su -

# Executar script de deploy
bash <(curl -sSL https://raw.githubusercontent.com/DalmoVieira/esic/main/deploy.sh)
```

#### Opção B: Manual
Seguir passo a passo em `DEPLOY_ALMALINUX9.md`:
1. Instalar PHP 8.1
2. Instalar MariaDB
3. Instalar Apache
4. Configurar SSL
5. Clonar repositório
6. Configurar banco de dados

**Tempo estimado:** 30-60 minutos

---

### **3️⃣ CONFIGURAÇÃO DE PRODUÇÃO**

**Responsabilidade: Administrador da Aplicação**

Após instalação básica:

```bash
# 1. Editar .env com dados reais
nano /var/www/esic/.env

# 2. Criar banco de dados
mysql -u esic_user -p esic_rio_claro < /var/www/esic/app/config/database.sql

# 3. Inserir usuários de teste
mysql -u esic_user -p esic_rio_claro << 'EOF'
INSERT INTO usuarios (nome, email, senha, tipo) VALUES
('Admin', 'admin@rioclaro.gov.br', PASSWORD('senha123'), 'administrador'),
('Funcionário', 'func@rioclaro.gov.br', PASSWORD('senha123'), 'funcionario'),
('Cidadão', 'cidadao@test.com', PASSWORD('senha123'), 'cidadao');
EOF

# 4. Reiniciar serviços
systemctl restart apache2 php-fpm mariadb
```

**Checklist:** Ver `CHECKLIST_PRODUCAO.md`

---

### **4️⃣ TESTES E VALIDAÇÃO**

**Responsabilidade: QA/Tester**

Testes obrigatórios:

```bash
# Teste de conectividade
curl -I https://esic.rioclaro.gov.br

# Teste de login
# Abrir navegador: https://esic.rioclaro.gov.br
# Tentar login com credenciais de teste

# Teste de funcionalidades
# □ Dashboard carrega
# □ Criar novo pedido
# □ Acompanhar pedido
# □ Perfil de usuário
# □ Logout funciona
```

**Bugs encontrados?**
```bash
# Verificar logs
tail -50 /var/log/httpd/error_log
tail -50 /var/www/esic/logs/pedidos-admin.log
```

---

### **5️⃣ SEGURANÇA EM PRODUÇÃO**

**Responsabilidade: Segurança/Administrador**

Implementações críticas:

```bash
# 1. Remover arquivo .env.example
rm /var/www/esic/.env.example

# 2. Desabilitar acesso direto a pastas sensíveis
chmod 600 /var/www/esic/.env
chmod 750 /var/www/esic/app
chmod 750 /var/www/esic/logs

# 3. Configurar SELinux (se ativo)
semanage fcontext -a -t httpd_sys_rw_content_t "/var/www/esic/logs(/.*)?"
semanage fcontext -a -t httpd_sys_rw_content_t "/var/www/esic/uploads(/.*)?"
restorecon -Rv /var/www/esic

# 4. Ativar Fail2Ban
systemctl start fail2ban
systemctl enable fail2ban

# 5. Verificar permissões SSH
# Apenas chaves, sem senha
# Root login desabilitado
# Dois fatores (2FA) ativo
```

**Verificação:**
```bash
# Testar segredos
curl https://esic.rioclaro.gov.br/.env    # Deve dar 404
curl https://esic.rioclaro.gov.br/logs/   # Deve dar 403
```

---

### **6️⃣ BACKUP E RECUPERAÇÃO**

**Responsabilidade: Administrador**

```bash
# 1. Criar script de backup
cat > /usr/local/bin/backup-esic.sh << 'EOF'
#!/bin/bash
BACKUP_DIR="/backups/esic"
mkdir -p $BACKUP_DIR
mysqldump -u esic_user -p esic_rio_claro | gzip > $BACKUP_DIR/db-$(date +%Y%m%d).sql.gz
tar -czf $BACKUP_DIR/app-$(date +%Y%m%d).tar.gz /var/www/esic
EOF

chmod +x /usr/local/bin/backup-esic.sh

# 2. Agendar backup diário
crontab -e
# Adicionar: 2 * * * * /usr/local/bin/backup-esic.sh

# 3. Testar restauração
# Periodicamente, teste o restore completo
```

---

### **7️⃣ MONITORAMENTO**

**Responsabilidade: Infraestrutura/Operações**

```bash
# 1. Instalar ferramentas de monitoramento
dnf install -y nagios-nrpe-plugin munin-node

# 2. Configurar alertas
# - CPU > 80%
# - Memória > 90%
# - Disco < 10%
# - Apache down
# - MySQL down

# 3. Alertas de SSL
# - Certificado expirando em 30 dias
# - Certificado expirando em 7 dias
# - Certificado expirado (crítico!)
```

---

### **8️⃣ DOCUMENTAÇÃO FINAL**

**Responsabilidade: Documentador/Tech Lead**

Criar documentação interna incluindo:

- [ ] IP do servidor e credenciais SSH (em vault seguro)
- [ ] Credenciais do banco de dados
- [ ] Domínio e certificado SSL
- [ ] Procedimento de deploy
- [ ] Procedimento de rollback
- [ ] Contatos de suporte/emergência
- [ ] Horários de manutenção
- [ ] Backup schedule
- [ ] Alertas configurados

---

## 📈 CRONOGRAMA SUGERIDO

```
Semana 1:
├── Dia 1-2: Provisionar infraestrutura
├── Dia 3-4: Instalar dependências
└── Dia 5: Configuração básica

Semana 2:
├── Dia 1-2: Testes funcionais
├── Dia 3: Testes de segurança
├── Dia 4: Testes de carga
└── Dia 5: Ajustes

Semana 3:
├── Dia 1-2: UAT (User Acceptance Tests)
├── Dia 3: Treinamento de usuários
├── Dia 4: Suporte pre-launch
└── Dia 5: Go-live!
```

---

## 🎯 CRITÉRIOS DE SUCESSO

- ✅ Aplicação acessível via HTTPS
- ✅ Login funcionando
- ✅ Dashboard com dados reais
- ✅ Pedidos sendo criados e acompanhados
- ✅ Certificado SSL válido
- ✅ Sem erros no console do navegador
- ✅ Logs sendo gravados corretamente
- ✅ Backup automático funcionando
- ✅ Sem vulnerabilidades críticas
- ✅ Usuários conseguem usar aplicação

---

## 🆘 SUPORTE

### Durante a instalação:
- Consulte `DEPLOY_ALMALINUX9.md`
- Verifique logs em `/var/log/httpd/error_log`
- Abra issue no GitHub se necessário

### Em produção:
- Monitoramento 24/7
- Alertas automáticos
- Backup diário
- Plano de recuperação testado

---

## 📞 CONTATOS E ESCALAÇÃO

```
Problema de Infraestrutura?
└─ Equipe de TI/Infraestrutura

Problema da Aplicação?
└─ Dev/Administrador da Aplicação

Problema de Segurança?
└─ Equipe de Segurança

Problema de Performance?
└─ Administrador de Banco de Dados
```

---

## ✅ CHECKLIST FINAL

- [ ] Infraestrutura provisionada
- [ ] Código em produção
- [ ] Banco de dados criado
- [ ] SSL configurado
- [ ] Testes passando
- [ ] Segurança validada
- [ ] Backups funcionando
- [ ] Monitoramento ativo
- [ ] Documentação pronta
- [ ] Usuários treinados
- [ ] Go-live aprovado!

---

**Próximo passo para você?**

👉 **Entrar em contato com a equipe de infraestrutura com:**
- Arquivo: `DEPLOY_ALMALINUX9.md`
- Arquivo: `CHECKLIST_PRODUCAO.md`
- Link do repositório: `https://github.com/DalmoVieira/esic`

---

**Última atualização: 27 de Outubro de 2025**
**Status: Pronto para Produção** ✅
