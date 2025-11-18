# DEPLOY E-SIC VIA FILEZILLA - GUIA COMPLETO
**Data:** 21/10/2025
**Pacote:** esic_deploy_134240.zip (0.77 MB)

## 📋 PRÉ-REQUISITOS
- FileZilla instalado
- Acesso SFTP ao servidor rioclaro.rj.gov.br
- Usuário: dalmo
- Senha: 123456789

## 🚀 PASSO 1: CONFIGURAR FILEZILLA

### Conectar ao Servidor:
1. Abra o FileZilla
2. Configure nova conexão:
   - **Host:** rioclaro.rj.gov.br
   - **Protocolo:** SFTP
   - **Porta:** 22
   - **Usuário:** dalmo
   - **Senha:** 123456789

3. Conecte-se ao servidor

## 📦 PASSO 2: FAZER BACKUP DO SISTEMA ATUAL

### No painel remoto do FileZilla:
1. Navegue até: `/var/www/html/esic/`
2. Selecione todos os arquivos (Ctrl+A)
3. Clique com botão direito → **Download**
4. Salve numa pasta local como backup (ex: `backup_esic_atual`)

### Via SSH (Alternativo):
```bash
ssh dalmo@rioclaro.rj.gov.br
sudo mkdir -p /tmp/backup-esic-$(date +%Y%m%d_%H%M%S)
sudo cp -r /var/www/html/esic/* /tmp/backup-esic-$(date +%Y%m%d_%H%M%S)/
```

## 🔄 PASSO 3: EXTRAIR E PREPARAR NOVOS ARQUIVOS

### Na sua máquina local:
1. Extraia o arquivo `esic_litespeed_134954.zip` numa pasta temporária
2. Verifique se contém os arquivos principais:
   - `index.php`
   - `login.php`
   - `dashboard.php`
   - `.htaccess-litespeed` (para /esic/)
   - `.htaccess-litespeed-raiz` (se for raiz)
   - Pastas: `assets/`, `api/`, `app/`, `config/`, etc.

### ⚠️ IMPORTANTE - Configuração de Domínio:
**URL final será:** `https://rioclaro.rj.gov.br/esic` (subdiretório)
**Diretório servidor:** `/var/www/html/esic/`
**Arquivo .htaccess:** Use `.htaccess-litespeed` (RewriteBase /esic/)## ⬆️ PASSO 4: UPLOAD VIA FILEZILLA

### Parar serviços (via SSH):
```bash
ssh dalmo@rioclaro.rj.gov.br
sudo systemctl stop litespeed
```

### Upload dos arquivos:
1. No FileZilla, navegue até `/var/www/html/esic/` no painel remoto
2. **IMPORTANTE:** Preserve os arquivos importantes:
   - Baixe `.env` se existir
   - Baixe pasta `uploads/` se tiver conteúdo
   - Baixe pasta `logs/` se tiver logs importantes

3. Selecione todos os arquivos extraídos do ZIP na sua máquina
4. Arraste para o painel remoto ou use botão direito → **Upload**
5. Confirme sobrescrita dos arquivos

## ⚙️ PASSO 5: CONFIGURAR PERMISSÕES E HTACCESS VIA SSH

```bash
# Conectar ao servidor
ssh dalmo@rioclaro.rj.gov.br

# IMPORTANTE: Configurar .htaccess para LiteSpeed
# O servidor usa OpenLiteSpeed, que tem diferenças do Apache
cd /var/www/html/esic

# Fazer backup do .htaccess atual se existir
[ -f .htaccess ] && sudo cp .htaccess .htaccess.backup

# Usar a versão específica para LiteSpeed (se foi incluída no pacote)
if [ -f .htaccess-litespeed ]; then
    sudo cp .htaccess-litespeed .htaccess
    echo "✅ .htaccess configurado para LiteSpeed"
else
    echo "⚠️ Usando .htaccess padrão - pode precisar de ajustes"
fi

# Ajustar propriedade dos arquivos
sudo chown -R dalmo:dalmo /var/www/html/esic

# Definir permissões corretas
sudo chmod -R 755 /var/www/html/esic

# Permissões especiais para diretórios de escrita
sudo chmod -R 777 /var/www/html/esic/uploads
sudo chmod -R 777 /var/www/html/esic/logs
sudo chmod -R 777 /var/www/html/esic/cache
sudo chmod -R 777 /var/www/html/esic/storage

# Iniciar serviços
sudo systemctl start litespeed

# Verificar status
sudo systemctl status litespeed
```## 🔍 PASSO 6: VERIFICAR FUNCIONAMENTO

### Testar o site:
1. Acesse: **https://rioclaro.rj.gov.br/esic**
2. Deve exibir a página de login atualizada
3. Teste as abas "Cidadão" e "Interno"
4. Verifique se os modais funcionam (recuperar senha, cadastro)

### Login administrativo:
- **Email:** admin@rioclaro.rj.gov.br
- **Senha:** admin123

## 🛠️ SOLUÇÃO DE PROBLEMAS

### Se o site não carregar:
```bash
# Verificar logs do LiteSpeed
sudo tail -f /var/log/litespeed/error.log

# Verificar permissões
ls -la /var/www/html/esic/

# Reiniciar serviço
sudo systemctl restart litespeed
```

### Se aparecer erro 500:
```bash
# Verificar arquivo .env
cat /var/www/html/esic/.env

# Verificar se PHP está funcionando
echo "<?php phpinfo(); ?>" | sudo tee /var/www/html/esic/test.php
# Acesse: https://rioclaro.rj.gov.br/esic/test.php
```

### Restaurar backup:
```bash
# Se algo der errado, restaurar do backup
sudo cp -r /tmp/backup-esic-TIMESTAMP/* /var/www/html/esic/
sudo systemctl restart litespeed
```

## 📁 ESTRUTURA DE ARQUIVOS ESPERADA

Após o upload, a estrutura deve ser:
```
/var/www/html/esic/
├── index.php
├── login.php
├── dashboard.php
├── .env
├── .htaccess
├── assets/
├── api/
├── app/
├── config/
├── database/
├── public/
├── storage/
├── uploads/
├── cache/
└── logs/
```

## ✅ CHECKLIST FINAL

- [ ] Backup do sistema atual criado
- [ ] Serviços parados antes do upload
- [ ] Arquivos enviados via FileZilla
- [ ] Permissões ajustadas
- [ ] Serviços reiniciados
- [ ] Site acessível
- [ ] Login funcionando
- [ ] Modais operacionais

## 📞 SUPORTE

Em caso de problemas:
1. Verifique os logs: `sudo tail -f /var/log/litespeed/error.log`
2. Confirme permissões: `ls -la /var/www/html/esic/`
3. Teste conectividade: `ping rioclaro.rj.gov.br`
4. Restaure backup se necessário

**Sistema pronto para deploy via FileZilla!** 🚀
