# RESOLVER ERRO 404 - GUIA RÁPIDO

## 🚨 PROBLEMA IDENTIFICADO
**URL:** https://rioclaro.rj.gov.br/esic → **404 Not Found**
**Causa:** Deploy não foi realizado ou arquivos não estão no local correto

## 🔧 SOLUÇÃO RÁPIDA (5 PASSOS)

### 1️⃣ CONECTAR AO SERVIDOR
```bash
ssh dalmo@rioclaro.rj.gov.br
# Senha: 123456789
```

### 2️⃣ VERIFICAR SITUAÇÃO ATUAL
```bash
# Verificar se diretório existe
ls -la /var/www/html/esic/

# Se não existir ou estiver vazio:
sudo mkdir -p /var/www/html/esic
```

### 3️⃣ FAZER DEPLOY VIA FILEZILLA
**Arquivo:** `esic_producao_20251021_144952.zip`

1. **FileZilla:** rioclaro.rj.gov.br (dalmo/123456789)
2. **Extrair** o ZIP localmente
3. **Upload** todos os arquivos para `/var/www/html/esic/`

### 4️⃣ CONFIGURAR NO SERVIDOR
```bash
# Ir para diretório
cd /var/www/html/esic

# Configurar .htaccess
sudo cp .htaccess-litespeed .htaccess

# Ajustar permissões
sudo chown -R dalmo:dalmo /var/www/html/esic
sudo chmod -R 755 /var/www/html/esic
sudo chmod -R 777 /var/www/html/esic/uploads
sudo chmod -R 777 /var/www/html/esic/cache

# Reiniciar LiteSpeed
sudo systemctl restart litespeed
```

### 5️⃣ TESTAR
```bash
# Criar arquivo teste
echo "<?php echo 'E-SIC OK: ' . date('Y-m-d H:i:s'); ?>" > /var/www/html/esic/teste.php

# Testar no navegador:
# https://rioclaro.rj.gov.br/esic/teste.php
# https://rioclaro.rj.gov.br/esic/
```

## 🔍 DIAGNÓSTICO AUTOMÁTICO

Se tiver acesso SSH, execute:
```bash
# Baixar script de diagnóstico
wget -O diagnostico.sh https://raw.githubusercontent.com/DalmoVieira/esic/main/diagnostico-404.sh

# Executar
chmod +x diagnostico.sh
bash diagnostico.sh
```

## 📋 CHECKLIST DE VERIFICAÇÃO

### No Servidor:
- [ ] Diretório `/var/www/html/esic/` existe
- [ ] Arquivo `index.php` está presente
- [ ] Arquivo `.htaccess` configurado corretamente
- [ ] Permissões corretas (755 para diretórios, 644 para arquivos)
- [ ] LiteSpeed rodando (`sudo systemctl status litespeed`)

### URLs para Testar:
- [ ] https://rioclaro.rj.gov.br/esic/teste.php
- [ ] https://rioclaro.rj.gov.br/esic/
- [ ] https://rioclaro.rj.gov.br/esic/login.php

## 🚨 SE AINDA NÃO FUNCIONAR

### Problema: SSH não conecta
```bash
# Tentar com IP direto
ssh dalmo@62.72.11.207

# Verificar se porta SSH está aberta
telnet rioclaro.rj.gov.br 22
```

### Problema: Permissões negadas
```bash
# Ajustar proprietário
sudo chown -R www-data:www-data /var/www/html/esic

# Ou usar dalmo
sudo chown -R dalmo:dalmo /var/www/html/esic
```

### Problema: LiteSpeed não inicia
```bash
# Ver logs
sudo tail -f /usr/local/lsws/logs/error.log

# Verificar configuração
sudo /usr/local/lsws/bin/lshttpd -t

# Restart forçado
sudo killall lshttpd
sudo systemctl start litespeed
```

## 📞 PRÓXIMOS PASSOS

1. **Execute os 5 passos acima**
2. **Teste as URLs**
3. **Se ainda não funcionar, execute o diagnóstico**
4. **Documente erros encontrados**

**O sistema deve funcionar após estes passos!** 🎯
