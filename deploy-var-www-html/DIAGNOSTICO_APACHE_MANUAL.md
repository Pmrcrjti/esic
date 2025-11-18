# 🔍 DIAGNÓSTICO MANUAL - APACHE HOSTINGER VPS

## Execute estes comandos no servidor via SSH

### 1️⃣ CONECTAR AO SERVIDOR

```bash
ssh root@srv1018505.hstgr.cloud
```

Quando perguntar sobre fingerprint, digite: **yes**

---

## 2️⃣ VERIFICAR SE OPENLITESPEED ESTÁ USANDO AS PORTAS

```bash
# Verificar todos os processos usando portas 80 e 443
sudo ss -tulpn | grep -E ':80|:443'

# OU usar lsof
sudo lsof -i :80
sudo lsof -i :443

# Verificar status do OpenLiteSpeed
sudo systemctl status lsws

# Verificar processos litespeed
ps aux | grep litespeed
```

**RESULTADO ESPERADO:**

- Se aparecer `litespeed` ou `lsws` nas portas 80/443, então o OpenLiteSpeed está bloqueando o Apache
- Se não aparecer nada, o problema é outro

---

## 3️⃣ SE OPENLITESPEED ESTIVER RODANDO

### Opção A: USAR OPENLITESPEED (Recomendado para Hostinger)

```bash
# Parar e desabilitar Apache
sudo systemctl stop httpd
sudo systemctl disable httpd

# Garantir que OpenLiteSpeed está ativo
sudo systemctl start lsws
sudo systemctl enable lsws

# Verificar status
sudo systemctl status lsws
```

**Seguir o guia:** `DEPLOY_HOSTINGER_VPS_OPENLITESPEED.md`

### Opção B: USAR APACHE (Menos performático)

```bash
# Parar e desabilitar OpenLiteSpeed
sudo systemctl stop lsws
sudo systemctl disable lsws

# Iniciar Apache
sudo systemctl start httpd
sudo systemctl enable httpd

# Verificar status
sudo systemctl status httpd
```

---

## 4️⃣ VERIFICAR LOGS DO APACHE

```bash
# Ver últimas 50 linhas do log de erro
sudo tail -50 /var/log/httpd/error_log

# Ver log em tempo real
sudo tail -f /var/log/httpd/error_log

# Verificar mensagens do sistema
sudo journalctl -xeu httpd.service --no-pager
```

---

## 5️⃣ VERIFICAR CONFIGURAÇÃO DO APACHE

```bash
# Testar sintaxe
sudo httpd -t

# Ver configuração do VirtualHost
sudo cat /etc/httpd/conf/httpd.conf | grep -A 20 "VirtualHost"

# Ver arquivos de configuração disponíveis
ls -la /etc/httpd/conf.d/
```

---

## 6️⃣ VERIFICAR MÓDULOS DO APACHE

```bash
# Ver todos os módulos carregados
sudo httpd -M

# Verificar se mod_ssl está instalado
sudo httpd -M | grep ssl

# Se mod_ssl não estiver instalado
sudo dnf install -y mod_ssl
sudo systemctl restart httpd
```

---

## 7️⃣ VERIFICAR FIREWALL

```bash
# Ver regras ativas
sudo firewall-cmd --list-all

# Liberar HTTP e HTTPS (se não estiverem)
sudo firewall-cmd --permanent --add-service=http
sudo firewall-cmd --permanent --add-service=https
sudo firewall-cmd --reload
```

---

## 8️⃣ TESTAR PORTAS EXTERNAMENTE

```bash
# Testar se porta 80 está acessível
curl -I http://31.97.83.187

# Testar se porta 443 está acessível
curl -I https://31.97.83.187
```

---

## 9️⃣ VERIFICAR SELINUX

```bash
# Status do SELinux
sudo getenforce

# Ver negações recentes
sudo ausearch -m avc -ts recent

# Temporariamente colocar em modo permissivo (APENAS PARA TESTE)
sudo setenforce 0

# Testar se Apache inicia
sudo systemctl start httpd

# Se funcionar, o problema é SELinux
# Voltar para enforcing
sudo setenforce 1
```

---

## 🔟 SCRIPT DE DIAGNÓSTICO COMPLETO

Copie e cole este script para diagnóstico automático:

```bash
#!/bin/bash
echo "=========================================="
echo "DIAGNÓSTICO COMPLETO - APACHE vs OPENLITESPEED"
echo "=========================================="
echo ""

echo "1. PORTAS 80 E 443:"
echo "-------------------"
sudo ss -tulpn | grep -E ':80|:443'
echo ""

echo "2. STATUS OPENLITESPEED:"
echo "------------------------"
sudo systemctl status lsws --no-pager || echo "OpenLiteSpeed não instalado"
echo ""

echo "3. STATUS APACHE:"
echo "-----------------"
sudo systemctl status httpd --no-pager
echo ""

echo "4. PROCESSOS WEB:"
echo "-----------------"
ps aux | grep -E 'httpd|litespeed|lsws' | grep -v grep
echo ""

echo "5. MÓDULOS APACHE:"
echo "------------------"
sudo httpd -M | grep -E 'ssl|rewrite'
echo ""

echo "6. TESTE SINTAXE APACHE:"
echo "------------------------"
sudo httpd -t
echo ""

echo "7. ÚLTIMOS ERROS APACHE:"
echo "------------------------"
sudo tail -20 /var/log/httpd/error_log
echo ""

echo "8. FIREWALL:"
echo "------------"
sudo firewall-cmd --list-services
echo ""

echo "9. SELINUX:"
echo "-----------"
sudo getenforce
echo ""

echo "=========================================="
echo "FIM DO DIAGNÓSTICO"
echo "=========================================="
```

**Salvar e executar:**

```bash
# Salvar script
cat > /tmp/diagnostico.sh << 'EOF'
[cole o script acima]
EOF

# Dar permissão de execução
chmod +x /tmp/diagnostico.sh

# Executar
sudo /tmp/diagnostico.sh
```

---

## ✅ PRÓXIMOS PASSOS APÓS DIAGNÓSTICO

### Se encontrar OpenLiteSpeed rodando:

1. **OPÇÃO RECOMENDADA:** Usar OpenLiteSpeed

   - Seguir: `DEPLOY_HOSTINGER_VPS_OPENLITESPEED.md`
   - Desabilitar Apache: `sudo systemctl disable httpd`

2. **OPÇÃO ALTERNATIVA:** Usar Apache
   - Parar OpenLiteSpeed: `sudo systemctl stop lsws`
   - Desabilitar: `sudo systemctl disable lsws`
   - Iniciar Apache: `sudo systemctl start httpd`

### Se Apache não iniciar mesmo sem OpenLiteSpeed:

1. Verificar logs detalhadamente
2. Verificar módulo SSL
3. Verificar SELinux
4. Verificar sintaxe da configuração

---

## 📋 COMANDOS RÁPIDOS

```bash
# Ver qual processo usa porta 80
sudo lsof -i :80

# Ver qual processo usa porta 443
sudo lsof -i :443

# Matar processo que está bloqueando
# sudo kill -9 [PID]

# Reiniciar tudo
sudo systemctl restart httpd
sudo systemctl restart lsws
```

---

## 🆘 SE NADA FUNCIONAR

Entre em contato com o suporte da Hostinger:

- O VPS deles geralmente vem com OpenLiteSpeed pré-configurado
- Eles podem ter bloqueios ou configurações específicas
- Peça para verificar se há outro serviço usando as portas 80/443

---

**💡 DICA:** A Hostinger geralmente usa OpenLiteSpeed por padrão em seus VPS AlmaLinux. É mais performático que Apache e já vem otimizado. Recomendo usar o OpenLiteSpeed seguindo o guia `DEPLOY_HOSTINGER_VPS_OPENLITESPEED.md`.
