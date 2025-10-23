# ✅ CHECKLIST RÁPIDO - DEPLOY HOSTINGER

## 📋 PRÉ-DEPLOY

```
☐ Conta Hostinger ativa
☐ Domínio configurado
☐ FileZilla instalado
☐ Código E-SIC baixado do GitHub
```

## 🗄️ BANCO DE DADOS

```
☐ Criar banco MySQL no hPanel
☐ Anotar credenciais:
   - Host: _______________
   - Banco: _______________
   - Usuário: _______________
   - Senha: _______________
☐ Acessar phpMyAdmin
☐ Importar schema_novo.sql
☐ Verificar tabelas criadas
```

## 📦 ARQUIVOS

```
☐ Criar arquivo .env com credenciais do banco
☐ Atualizar config/constants.php
☐ Obter credenciais FTP do hPanel
☐ Conectar FileZilla ao servidor
☐ Navegar para /public_html
☐ Limpar arquivos padrão (se houver)
☐ Upload de TODOS os arquivos
☐ Verificar .htaccess foi enviado
```

## 🔧 PERMISSÕES

```
☐ uploads/ → 777
☐ logs/ → 777
☐ cache/ → 777
☐ Arquivos .php → 644
☐ public_html → 755
```

## 🔐 SSL

```
☐ Ativar Let's Encrypt no hPanel
☐ Aguardar instalação do SSL
☐ Descomentar redirecionamento HTTPS no .htaccess
☐ Testar acesso via HTTPS
```

## ✅ TESTES

```
☐ Acessar https://seudominio.com.br
☐ Página de login carrega
☐ CSS e imagens aparecem
☐ Logo visível
☐ Login funciona (admin/admin123)
☐ Dashboard carrega
☐ Novo pedido funciona
☐ Upload de arquivos funciona
```

## 🔒 SEGURANÇA

```
☐ Alterar senha do admin
☐ Criar usuários operacionais
☐ Proteger arquivo .env no .htaccess
☐ Configurar backups automáticos
☐ Desativar display_errors em produção
```

## 📧 EMAIL (OPCIONAL)

```
☐ Criar conta noreply@seudominio.com.br
☐ Configurar SMTP no .env
☐ Testar envio de email
```

---

## 🚀 ORDEM DE EXECUÇÃO

1. **Criar banco de dados** (5 min)
2. **Preparar arquivos** (10 min)
3. **Upload FTP** (10 min)
4. **Importar schema** (2 min)
5. **Ajustar permissões** (3 min)
6. **Configurar SSL** (5 min)
7. **Testar sistema** (10 min)
8. **Segurança** (5 min)

**Total:** ~50 minutos

---

## ⚡ COMANDO RÁPIDO - PREPARAR ARQUIVOS

```powershell
# Windows PowerShell

# 1. Baixar do GitHub
cd C:\temp
git clone https://github.com/DalmoVieira/esic.git esic-hostinger
cd esic-hostinger

# 2. Criar .env (edite as credenciais!)
Copy-Item .env.example .env
notepad .env

# 3. Criar diretórios necessários
New-Item -ItemType Directory -Path uploads, logs, cache -Force

# 4. Compactar para upload (opcional)
Compress-Archive -Path * -DestinationPath ..\esic-hostinger.zip

# Pronto para upload!
```

---

## 🐛 PROBLEMAS COMUNS

| Problema | Solução Rápida |
|----------|----------------|
| Erro conexão BD | Verificar .env e credenciais |
| 500 Error | Verificar .htaccess e permissões |
| 404 páginas | Verificar mod_rewrite e .htaccess |
| CSS não carrega | Limpar cache, verificar assets/ |
| Upload falha | uploads/ em 777 |
| Caracteres errados | Banco em utf8mb4_unicode_ci |

---

## 📞 CONTATOS IMPORTANTES

**Hostinger:**
- hPanel: https://hpanel.hostinger.com
- Suporte: Chat ao vivo no hPanel
- Docs: https://www.hostinger.com.br/ajuda

**E-SIC:**
- GitHub: https://github.com/DalmoVieira/esic
- Guia Completo: DEPLOY-HOSTINGER.md

---

✅ **Use este checklist durante o deploy!**

Marque cada item conforme avança. Em caso de dúvida, consulte o guia completo: `DEPLOY-HOSTINGER.md`
