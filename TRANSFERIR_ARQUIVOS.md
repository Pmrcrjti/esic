# 📤 TRANSFERÊNCIA DE ARQUIVOS PARA O SERVIDOR

## 🎯 Objetivo
Transferir código, banco de dados e configurações do seu computador para o servidor AlmaLinux 9.

---

## 📋 MÉTODOS DISPONÍVEIS

```
1. Via Git (RECOMENDADO)
   ↓
2. Via SCP (Seguro)
   ↓
3. Via SFTP (Gráfico)
   ↓
4. Via Tar + SSH (Rápido)
```

---

## ✅ MÉTODO 1: VIA GIT (RECOMENDADO ⭐)

### Por que usar Git?
- ✅ Mais rápido
- ✅ Histórico de mudanças
- ✅ Fácil rollback
- ✅ Controle de versão
- ✅ Menos propenso a erros

### Passo 1: Configurar Repositório GitHub

```bash
# De seu computador, no diretório do projeto
cd c:\xampp\htdocs\esic

# Adicionar todos os arquivos
git add .

# Fazer commit
git commit -m "Deploy inicial - versão production"

# Enviar para GitHub
git push origin main
```

### Passo 2: Clonar no Servidor

```bash
# Conectar ao servidor
ssh -i ~/keys/servidor.pem root@seu-ip-do-servidor

# Criar pasta do projeto
mkdir -p /var/www/esic
cd /var/www/esic

# Clonar repositório
git clone https://github.com/DalmoVieira/esic.git .

# Verificar clonagem
ls -la

# Você deve ver:
# drwxr-xr-x app/
# drwxr-xr-x assets/
# -rw-r--r-- dashboard.php
# -rw-r--r-- .gitignore
# etc...
```

### Passo 3: Configurar Permissões

```bash
# Mudar proprietário para Apache
chown -R apache:apache /var/www/esic

# Permissões corretas
chmod -R 755 /var/www/esic

# Pastas com escrita
chmod -R 777 /var/www/esic/logs
chmod -R 777 /var/www/esic/uploads
chmod 777 /var/www/esic/cache 2>/dev/null || true
```

### ✅ Pronto!
O código está no servidor via Git.

---

## ✅ MÉTODO 2: VIA SCP (SEGURO)

### Use quando:
- Não tem acesso GitHub
- Quer transferir pasta específica
- Precisa enviar arquivo .env

### Passo 1: Preparar Pasta Localmente

```bash
# De seu computador
cd c:\xampp\htdocs

# Criar arquivo ZIP (Windows PowerShell)
Compress-Archive -Path esic -DestinationPath esic.zip

# Ou via Git Bash:
# zip -r esic.zip esic/
```

### Passo 2: Transferir via SCP

```bash
# De seu computador
scp -i ~/keys/servidor.pem esic.zip root@seu-ip-do-servidor:/tmp/

# Você verá o progresso:
# esic.zip             100% 45MB  2.5MB/s   00:18
```

### Passo 3: Extrair no Servidor

```bash
# Conectar ao servidor
ssh -i ~/keys/servidor.pem root@seu-ip-do-servidor

# Ir para pasta temporária
cd /tmp

# Extrair arquivo
unzip -q esic.zip

# Mover para local correto
mv esic /var/www/

# Verificar
ls -la /var/www/esic/
```

### Passo 4: Configurar Permissões

```bash
# Mudar proprietário
chown -R apache:apache /var/www/esic

# Permissões
chmod -R 755 /var/www/esic
chmod -R 777 /var/www/esic/logs
```

### ✅ Pronto!
Arquivos transferidos via SCP.

---

## ✅ MÉTODO 3: VIA SFTP (GRÁFICO)

### Use quando:
- Prefere interface gráfica
- Quer editar arquivos remotamente

### Passo 1: Instalar WinSCP (Windows)

```bash
# Baixar em: https://winscp.net/

# Ou via Chocolatey:
choco install winscp
```

### Passo 2: Configurar Conexão

1. Abrir WinSCP
2. Clicar "New Session"
3. Preencher:
   - **Protocol:** SFTP
   - **Host name:** seu-ip-do-servidor
   - **Port:** 22
   - **User name:** root
   - **Private key file:** /caminho/para/chave.pem

4. Clicar "Login"

### Passo 3: Transferir Arquivos

1. No lado esquerdo: seu computador
2. No lado direito: servidor
3. Navegar até: `c:\xampp\htdocs\esic`
4. Arrastar pasta para `/var/www/`

### ✅ Pronto!
Arquivos transferidos via SFTP.

---

## ✅ MÉTODO 4: VIA TAR + SSH (RÁPIDO)

### Use quando:
- Quer mais velocidade
- Máquinas Unix-like

### Passo 1: Compactar Pasta

```bash
# De seu computador (Git Bash ou WSL)
cd c:\xampp\htdocs

# Compactar
tar -czf esic.tar.gz esic/

# Verificar
ls -lh esic.tar.gz
```

### Passo 2: Transferir

```bash
# Usar tar + ssh (pipe direto)
tar -czf - esic/ | ssh -i ~/keys/servidor.pem root@seu-ip /bin/tar -xzf - -C /var/www/

# Ou com SCP:
scp -i ~/keys/servidor.pem esic.tar.gz root@seu-ip:/tmp/
```

### Passo 3: Extrair no Servidor

```bash
# Se usou SCP, extrair:
ssh -i ~/keys/servidor.pem root@seu-ip

cd /tmp
tar -xzf esic.tar.gz
mv esic /var/www/

# Se usou pipe, já está extraído em /var/www/
```

### ✅ Pronto!
Arquivos transferidos via Tar.

---

## 🔄 TRANSFERIR BANCO DE DADOS

### Opção 1: Exportar SQL Completo

```bash
# De seu computador
# Primeiro, criar pasta no servidor
ssh -i ~/keys/servidor.pem root@seu-ip mkdir -p /tmp/backup

# Transferir arquivo SQL
scp -i ~/keys/servidor.pem database/esic_schema.sql root@seu-ip:/tmp/

# No servidor, importar
ssh -i ~/keys/servidor.pem root@seu-ip

mysql -u esic_user -p esic_rio_claro < /tmp/esic_schema.sql

# Digitar senha quando solicitado
```

### Opção 2: Exportar do MySQL Diretamente

```bash
# De seu computador com MySQL instalado
# Executar este comando:
mysqldump -h localhost -u root -p seu_banco_local > backup.sql

# Transferir arquivo
scp -i ~/keys/servidor.pem backup.sql root@seu-ip:/tmp/

# Importar no servidor
ssh -i ~/keys/servidor.pem root@seu-ip

mysql -u esic_user -p esic_rio_claro < /tmp/backup.sql
```

### Opção 3: Usar Comando Remoto

```bash
# De seu computador, fazer dump diretamente no servidor
mysqldump -h seu-banco-remoto -u usuario -p banco | \
  ssh -i ~/keys/servidor.pem root@seu-ip \
  'mysql -u esic_user -p esic_rio_claro'

# Digitar senhas quando solicitado
```

---

## 📄 TRANSFERIR ARQUIVO .ENV

⚠️ **IMPORTANTE:** Nunca enviar .env pelo Git!

### Passo 1: Criar .env Local

```bash
# De seu computador
cd c:\xampp\htdocs\esic

# Criar ou editar .env com credenciais REAIS de produção
nano .env

# Preencher com:
DB_HOST=localhost
DB_PORT=3306
DB_NAME=esic_rio_claro
DB_USER=esic_user
DB_PASS=SuaSenhaForte#2025
APP_ENV=production
APP_DEBUG=false
APP_URL=https://seu-dominio.com
HTTPS_ONLY=true
SESSION_LIFETIME=3600
```

### Passo 2: Transferir .env Seguro

```bash
# Via SCP com SSH
scp -i ~/keys/servidor.pem .env root@seu-ip:/var/www/esic/

# Verificar permissões no servidor
ssh -i ~/keys/servidor.pem root@seu-ip

chmod 600 /var/www/esic/.env
chown apache:apache /var/www/esic/.env

# Verificar
cat /var/www/esic/.env
```

---

## 🔐 CHECKLIST DE SEGURANÇA

Após transferir arquivos:

```bash
# No servidor:

# 1. Verificar .env existe e tem permissão restrita
ls -la /var/www/esic/.env
# Deve mostrar: -rw------- (600)

# 2. Verificar .gitignore contém .env
grep -w "\.env" /var/www/esic/.gitignore

# 3. Verificar proprietário
ls -la /var/www/esic/ | head
# Deve ser: apache apache

# 4. Verificar .git (se usar Git)
ls -la /var/www/esic/.git

# 5. Remover .git em produção (opcional, mais seguro)
rm -rf /var/www/esic/.git

# 6. Testar conexão PHP
php -r "require '/var/www/esic/app/config/Database.php'; echo 'OK';"
```

---

## 🚀 VERIFICAR TRANSFERÊNCIA

Após transferir, validar tudo está correto:

### Verificação 1: Estrutura

```bash
# No servidor
cd /var/www/esic

# Listar estrutura principal
ls -la

# Deve conter:
# drwxr-xr-x app/
# drwxr-xr-x assets/
# drwxr-xr-x includes/
# -rw-r--r-- dashboard.php
# -rw-r--r-- login.php
# -rw-r--r-- .env
```

### Verificação 2: Permissões

```bash
# Testar escrita em logs
touch /var/www/esic/logs/test.log
rm /var/www/esic/logs/test.log

# Testar leitura PHP
php -l /var/www/esic/dashboard.php

# Deve retornar:
# No syntax errors detected
```

### Verificação 3: Banco de Dados

```bash
# Testar conectividade
mysql -u esic_user -p esic_rio_claro -e "SELECT COUNT(*) FROM usuarios;"

# Deve retornar:
# +----------+
# | COUNT(*) |
# +----------+
# |        1 |
# +----------+
```

### Verificação 4: Apache

```bash
# Verificar se Apache consegue acessar arquivo
sudo -u apache php /var/www/esic/dashboard.php > /dev/null 2>&1

# Se tudo OK, não deve retornar erro
```

---

## 📊 TABELA COMPARATIVA DOS MÉTODOS

| Método | Velocidade | Facilidade | Segurança | Melhor Para |
|--------|-----------|-----------|-----------|------------|
| **Git** | ⚡⚡⚡ | ⭐⭐⭐ | ⭐⭐⭐ | Histórico completo |
| **SCP** | ⚡⚡ | ⭐⭐ | ⭐⭐⭐⭐ | Sem Git |
| **SFTP** | ⚡ | ⭐⭐⭐⭐ | ⭐⭐⭐ | Gráfico/edição |
| **Tar** | ⚡⚡⚡ | ⭐⭐ | ⭐⭐⭐ | Velocidade pura |

---

## 🆘 TROUBLESHOOTING

### Erro: "Permission denied"

```bash
# Verificar permissões da chave SSH
ls -la ~/keys/servidor.pem

# Deve ser: -rw------- (600)
chmod 600 ~/keys/servidor.pem

# Tentar novamente
scp -i ~/keys/servidor.pem arquivo.txt root@seu-ip:/tmp/
```

### Erro: "Connection timed out"

```bash
# Verificar conectividade
ping seu-ip-do-servidor

# Verificar firewall
telnet seu-ip-do-servidor 22

# Se não funcionar, verificar firewall no servidor
```

### Erro: "No space left on device"

```bash
# No servidor, verificar espaço
df -h

# Verificar pasta específica
du -sh /var/www/

# Limpar cache se necessário
rm -rf /var/www/esic/cache/*
```

### Erro: "File exists"

```bash
# Se pasta já existe
rm -rf /var/www/esic

# Ou renomear
mv /var/www/esic /var/www/esic-backup

# Depois transferir novamente
```

---

## ✨ FLUXO COMPLETO (PASSO A PASSO)

```bash
# 1️⃣ DE SEU COMPUTADOR - Preparar código

cd c:\xampp\htdocs\esic
git add .
git commit -m "Preparando para production"
git push origin main


# 2️⃣ DE SEU COMPUTADOR - Transferir .env

scp -i ~/keys/servidor.pem .env root@seu-ip:/tmp/


# 3️⃣ NO SERVIDOR - Conectar

ssh -i ~/keys/servidor.pem root@seu-ip


# 4️⃣ NO SERVIDOR - Clonar código

mkdir -p /var/www/esic
cd /var/www/esic
git clone https://github.com/DalmoVieira/esic.git .


# 5️⃣ NO SERVIDOR - Mover .env

cp /tmp/.env /var/www/esic/
chmod 600 /var/www/esic/.env


# 6️⃣ NO SERVIDOR - Permissões

chown -R apache:apache /var/www/esic
chmod -R 755 /var/www/esic
chmod 777 /var/www/esic/logs
chmod 777 /var/www/esic/uploads


# 7️⃣ NO SERVIDOR - Importar banco

mysql -u esic_user -p esic_rio_claro < /tmp/esic_schema.sql


# 8️⃣ NO SERVIDOR - Verificar

php -r "require '/var/www/esic/app/config/Database.php'; echo 'OK';"
ls -la /var/www/esic/
```

---

## 📞 RESUMO RÁPIDO

| Ação | Comando |
|------|---------|
| Copiar pasta inteira | `scp -i chave.pem -r folder/ root@ip:/destino/` |
| Copiar arquivo único | `scp -i chave.pem arquivo.txt root@ip:/destino/` |
| Baixar do servidor | `scp -i chave.pem root@ip:/arquivo /local/` |
| Clone via Git | `git clone https://github.com/usuario/repo.git .` |
| Testar conexão SSH | `ssh -i chave.pem root@ip "echo OK"` |

---

## ✅ PRÓXIMO PASSO

Após transferir todos os arquivos, execute:

```bash
# Verificar tudo está funcionando
./DEPLOY_PASSO_A_PASSO.md (Fase 7: Testes de Validação)
```

---

**Status:** Guia Completo ✅
**Última atualização:** 27 de Outubro de 2025
**Métodos disponíveis:** 4
**Tempo estimado:** 5-15 minutos (depende da velocidade)
