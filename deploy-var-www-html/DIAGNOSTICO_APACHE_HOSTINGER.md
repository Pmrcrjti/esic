# 🔧 DIAGNÓSTICO E CORREÇÃO - Apache no Hostinger VPS

## Problema Identificado

```
× httpd.service - The Apache HTTP Server
     Active: failed (Result: exit-code)
     Status: 1/FAILURE
```

O Apache está falhando ao iniciar. Vamos corrigir passo a passo.

---

## 🔍 PASSO 1: VERIFICAR LOGS DE ERRO

Execute no servidor:

```bash
# Ver os últimos erros do Apache
sudo journalctl -xeu httpd.service --no-pager | tail -50

# Ver log de erro do Apache
sudo tail -50 /var/log/httpd/error_log

# Testar configuração do Apache
sudo httpd -t
```

**O comando `sudo httpd -t` mostrará EXATAMENTE onde está o erro!**

---

## 🔧 PASSO 2: PROBLEMAS COMUNS E SOLUÇÕES

### Problema A: Porta 80 ou 443 já em uso (OpenLiteSpeed rodando)

Se você tem **OpenLiteSpeed instalado**, ele está usando as portas 80 e 443.

**SOLUÇÃO: Parar OpenLiteSpeed**

```bash
# Parar OpenLiteSpeed
sudo systemctl stop lsws
sudo systemctl disable lsws

# Iniciar Apache
sudo systemctl start httpd
sudo systemctl enable httpd
```

**OU configurar Apache em portas diferentes (não recomendado).**

---

### Problema B: Erro de configuração no VirtualHost

Se o erro for algo como `Invalid command 'SSLEngine'`:

```bash
# Instalar mod_ssl
sudo dnf install -y mod_ssl

# Reiniciar Apache
sudo systemctl restart httpd
```

Se o erro for sobre sintaxe no arquivo de configuração:

```bash
# Verificar qual arquivo tem erro
sudo httpd -t

# Exemplo de saída:
# Syntax error on line 15 of /etc/httpd/conf.d/esic.conf:
# Invalid command 'SSLEngine', perhaps misspelled...
```

---

### Problema C: Arquivo de configuração com erro de sintaxe

```bash
# Editar o arquivo com problema
sudo nano /etc/httpd/conf.d/esic.conf

# Verificar se há:
# - Diretivas SSL sem mod_ssl instalado
# - Paths incorretos
# - Sintaxe inválida
```

---

### Problema D: ServerName não configurado

O aviso `Could not reliably determine the server's fully qualified domain name` não impede o Apache de iniciar, mas há outro erro.

**Corrigir mesmo assim:**

```bash
sudo nano /etc/httpd/conf/httpd.conf
```

Adicionar no final do arquivo:

```apache
ServerName rioclaro.rj.gov.br
```

---

## 🎯 SOLUÇÃO RÁPIDA (MAIS PROVÁVEL)

Considerando que você está no **Hostinger VPS com AlmaLinux 9**, provavelmente você tem **OpenLiteSpeed e Apache tentando usar as mesmas portas**.

### Execute estes comandos em ordem:

```bash
# 1. Verificar o erro exato
sudo httpd -t

# 2. Se o erro for sobre porta em uso, verificar:
sudo netstat -tulpn | grep :80
sudo netstat -tulpn | grep :443

# 3. Se mostrar OpenLiteSpeed (lsws) usando as portas:
sudo systemctl stop lsws
sudo systemctl disable lsws

# 4. Tentar iniciar Apache novamente
sudo systemctl start httpd
sudo systemctl status httpd
```

---

## 🔥 SE VOCÊ QUER USAR OPENLITESPEED (RECOMENDADO)

OpenLiteSpeed é mais rápido que Apache. Se você quer usá-lo:

```bash
# 1. Parar e desabilitar Apache
sudo systemctl stop httpd
sudo systemctl disable httpd

# 2. Iniciar OpenLiteSpeed
sudo systemctl start lsws
sudo systemctl enable lsws

# 3. Verificar status
sudo systemctl status lsws

# 4. Acessar painel admin
https://seu-ip-vps:7080
# Usuário: admin
# Senha: (configurada anteriormente)
```

**Então siga o guia:** `DEPLOY_HOSTINGER_VPS_OPENLITESPEED.md`

---

## 🔥 SE VOCÊ QUER USAR APACHE

```bash
# 1. Remover OpenLiteSpeed completamente
sudo systemctl stop lsws
sudo systemctl disable lsws
sudo dnf remove -y openlitespeed lsphp*

# 2. Instalar Apache e PHP
sudo dnf install -y httpd mod_ssl php php-mysqlnd php-gd php-mbstring php-xml php-json

# 3. Criar configuração do VirtualHost
sudo nano /etc/httpd/conf.d/esic.conf
```

**Conteúdo básico (sem SSL por enquanto):**

```apache
<VirtualHost *:80>
    ServerName rioclaro.rj.gov.br
    ServerAlias www.rioclaro.rj.gov.br

    DocumentRoot /home/rioclaro.rj.gov.br/public_html/esic

    <Directory /home/rioclaro.rj.gov.br/public_html/esic>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog /var/log/httpd/esic-error.log
    CustomLog /var/log/httpd/esic-access.log combined
</VirtualHost>
```

```bash
# 4. Ajustar permissões
sudo chown -R apache:apache /home/rioclaro.rj.gov.br/public_html/esic
sudo find /home/rioclaro.rj.gov.br/public_html/esic -type d -exec chmod 755 {} \;
sudo find /home/rioclaro.rj.gov.br/public_html/esic -type f -exec chmod 644 {} \;

# 5. Configurar SELinux
sudo chcon -R -t httpd_sys_content_t /home/rioclaro.rj.gov.br/public_html/esic
sudo chcon -R -t httpd_sys_rw_content_t /home/rioclaro.rj.gov.br/public_html/esic/uploads
sudo setsebool -P httpd_unified on
sudo setsebool -P httpd_can_network_connect_db on

# 6. Testar configuração
sudo httpd -t

# 7. Iniciar Apache
sudo systemctl start httpd
sudo systemctl enable httpd
sudo systemctl status httpd
```

---

## 📊 COMANDOS DE DIAGNÓSTICO COMPLETO

Execute e me envie a saída:

```bash
#!/bin/bash
echo "=== DIAGNÓSTICO APACHE - HOSTINGER VPS ==="
echo ""

echo "1. Teste de configuração Apache:"
sudo httpd -t
echo ""

echo "2. Últimos erros do systemd:"
sudo journalctl -xeu httpd.service --no-pager | tail -20
echo ""

echo "3. Log de erro Apache:"
sudo tail -20 /var/log/httpd/error_log 2>/dev/null || echo "Log não encontrado"
echo ""

echo "4. Portas em uso:"
sudo netstat -tulpn | grep -E ':80|:443'
echo ""

echo "5. Serviços web rodando:"
sudo systemctl status httpd --no-pager
echo ""
sudo systemctl status lsws --no-pager 2>/dev/null || echo "OpenLiteSpeed não instalado"
echo ""

echo "6. Módulos Apache:"
sudo httpd -M | grep -E 'rewrite|ssl'
echo ""

echo "7. Arquivos de configuração:"
ls -la /etc/httpd/conf.d/*.conf
echo ""

echo "=== FIM DO DIAGNÓSTICO ==="
```

**Salvar como:**

```bash
sudo nano /root/diagnostico-apache.sh
sudo chmod +x /root/diagnostico-apache.sh
sudo /root/diagnostico-apache.sh
```

---

## 🎯 AÇÃO IMEDIATA

**Execute AGORA no servidor:**

```bash
# 1. Ver o erro exato
sudo httpd -t

# 2. Ver portas em uso
sudo netstat -tulpn | grep :80
```

**Me envie a saída desses dois comandos para eu poder ajudar melhor!**

---

## ✅ CHECKLIST DE DECISÃO

Você precisa decidir:

```
[ ] Usar OpenLiteSpeed (mais rápido, recomendado)
    → Seguir DEPLOY_HOSTINGER_VPS_OPENLITESPEED.md
    → Desabilitar Apache

OU

[ ] Usar Apache (mais tradicional)
    → Remover OpenLiteSpeed
    → Configurar Apache corretamente
```

**NÃO DÁ para rodar os dois na mesma porta!**

---

## 📞 PRÓXIMO PASSO

1. Execute: `sudo httpd -t`
2. Execute: `sudo netstat -tulpn | grep :80`
3. Me envie a saída dos comandos
4. Vou dar a solução exata!

---

**Status:** Aguardando saída do comando `sudo httpd -t`
