# DIAGNÓSTICO ERRO 404 - E-SIC
**Data:** 21/10/2025
**Problema:** https://rioclaro.rj.gov.br/esic retorna 404

## 🔍 DIAGNÓSTICO INICIAL

### ✅ Conectividade
- **Ping:** OK (9-10ms para 62.72.11.207)
- **Servidor:** Respondendo

### ❌ Problema Identificado
- **URL:** https://rioclaro.rj.gov.br/esic → **404 Not Found**
- **Causa Provável:** Deploy não foi feito ou diretório incorreto

## 🚨 POSSÍVEIS CAUSAS

### 1. **Deploy Não Realizado**
- Arquivos não foram enviados para o servidor
- Pacote não foi extraído corretamente

### 2. **Diretório Incorreto**
- Arquivos enviados para local errado
- Configuração virtual host incorreta

### 3. **Permissões**
- Diretório sem permissões corretas
- Servidor web não consegue acessar arquivos

### 4. **Configuração LiteSpeed**
- Virtual host não configurado para /esic/
- Rewrite rules não funcionando

### 5. **Arquivo index Missing**
- index.php não existe ou corrompido
- DirectoryIndex não configurado

## 🔧 SOLUÇÕES PASSO A PASSO

### SOLUÇÃO 1: Verificar Arquivos no Servidor
```bash
# Conectar ao servidor
ssh dalmo@rioclaro.rj.gov.br

# Verificar se diretório existe
ls -la /var/www/html/esic/

# Se não existir, criar
sudo mkdir -p /var/www/html/esic

# Verificar permissões
ls -la /var/www/html/
```

### SOLUÇÃO 2: Deploy Completo
```bash
# 1. Fazer upload do pacote via FileZilla
# Arquivo: esic_producao_20251021_144952.zip
# Destino: /tmp/

# 2. Extrair no servidor
cd /tmp
unzip esic_producao_20251021_144952.zip -d esic_temp/

# 3. Mover para local correto
sudo rm -rf /var/www/html/esic/*
sudo cp -r esic_temp/* /var/www/html/esic/

# 4. Configurar permissões
sudo chown -R dalmo:dalmo /var/www/html/esic
sudo chmod -R 755 /var/www/html/esic
sudo chmod -R 777 /var/www/html/esic/uploads
sudo chmod -R 777 /var/www/html/esic/cache
```

### SOLUÇÃO 3: Configurar .htaccess
```bash
cd /var/www/html/esic

# Verificar se arquivo existe
ls -la .htaccess*

# Configurar para subdiretório
sudo cp .htaccess-litespeed .htaccess

# Verificar conteúdo
cat .htaccess | grep RewriteBase
# Deve mostrar: RewriteBase /esic/
```

### SOLUÇÃO 4: Verificar LiteSpeed
```bash
# Status do serviço
sudo systemctl status litespeed

# Reiniciar se necessário
sudo systemctl restart litespeed

# Ver logs
sudo tail -f /usr/local/lsws/logs/error.log
```

### SOLUÇÃO 5: Teste Manual
```bash
# Criar arquivo teste simples
echo "<?php echo 'E-SIC Funcionando: ' . date('Y-m-d H:i:s'); ?>" | sudo tee /var/www/html/esic/teste.php

# Testar acesso
curl https://rioclaro.rj.gov.br/esic/teste.php
```

## 🔍 COMANDOS DE DIAGNÓSTICO

### No Servidor (SSH):
```bash
# Verificar estrutura de arquivos
find /var/www/html/esic -type f -name "*.php" | head -10

# Verificar logs do LiteSpeed
sudo tail -20 /usr/local/lsws/logs/error.log
sudo tail -20 /usr/local/lsws/logs/access.log

# Verificar configuração virtual host
sudo cat /usr/local/lsws/conf/httpd_config.conf | grep -A5 -B5 esic

# Testar permissões
sudo -u www-data ls /var/www/html/esic/
```

### Local (PowerShell):
```powershell
# Testar conectividade
Test-NetConnection rioclaro.rj.gov.br -Port 80
Test-NetConnection rioclaro.rj.gov.br -Port 443

# Testar DNS
nslookup rioclaro.rj.gov.br

# Testar URLs específicas
Invoke-WebRequest -Uri "https://rioclaro.rj.gov.br" -Method Head
```

## 📋 CHECKLIST DE RESOLUÇÃO

### Deploy Básico:
- [ ] Conectar SSH: `ssh dalmo@rioclaro.rj.gov.br`
- [ ] Verificar diretório: `ls /var/www/html/esic/`
- [ ] Upload pacote via FileZilla
- [ ] Extrair arquivos no local correto
- [ ] Configurar permissões
- [ ] Configurar .htaccess
- [ ] Reiniciar LiteSpeed

### Testes:
- [ ] https://rioclaro.rj.gov.br/esic/teste.php
- [ ] https://rioclaro.rj.gov.br/esic/
- [ ] https://rioclaro.rj.gov.br/esic/login.php

## 🚀 AÇÃO IMEDIATA RECOMENDADA

1. **SSH no servidor:** `ssh dalmo@rioclaro.rj.gov.br`
2. **Verificar:** `ls -la /var/www/html/esic/`
3. **Se vazio:** Fazer deploy do pacote `esic_producao_20251021_144952.zip`
4. **Configurar:** Permissões e .htaccess
5. **Testar:** URLs de acesso

**Status:** 🔴 Sistema indisponível - Deploy necessário
