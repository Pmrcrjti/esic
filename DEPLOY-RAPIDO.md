# 🚀 DEPLOY HOSTINGER - INÍCIO RÁPIDO

## ⚡ 3 PASSOS PRINCIPAIS

### 1️⃣ PREPARAR ARQUIVOS (10 min)

```powershell
# Executar script de preparação
cd C:\xampp\htdocs\esic
.\scripts\preparar-deploy-hostinger.ps1
```

O script vai:
- Copiar arquivos necessários para C:\temp\esic-hostinger
- Criar arquivo .env
- Criar diretórios necessários
- Opcionalmente criar ZIP

### 2️⃣ CONFIGURAR HOSTINGER (15 min)

1. **Criar Banco de Dados**
   - hPanel → Avançado → Bases de Dados MySQL
   - Criar banco: `u123456789_esic`
   - Criar usuário: `u123456789_esic_user`
   - **ANOTAR CREDENCIAIS!**

2. **Upload via FTP**
   - Baixar FileZilla: https://filezilla-project.org
   - Obter credenciais FTP no hPanel
   - Conectar e enviar arquivos para `/public_html`

3. **Importar SQL**
   - hPanel → phpMyAdmin
   - Selecionar banco criado
   - Importar: `database/schema_novo.sql`

### 3️⃣ CONFIGURAR E TESTAR (10 min)

1. **Ajustar Permissões** (no hPanel ou FileZilla)
   - uploads/ → 777
   - logs/ → 777
   - cache/ → 777

2. **Ativar SSL**
   - hPanel → Segurança → SSL
   - Instalar Let's Encrypt (gratuito)

3. **Testar**
   - Acessar: `https://seudominio.com.br/login.php`
   - Login: admin / admin123

---

## 📚 DOCUMENTAÇÃO COMPLETA

- **Guia Passo a Passo:** [DEPLOY-HOSTINGER.md](DEPLOY-HOSTINGER.md)
- **Checklist:** [DEPLOY-CHECKLIST.md](DEPLOY-CHECKLIST.md)
- **Script de Preparação:** `scripts/preparar-deploy-hostinger.ps1`

---

## 🆘 PROBLEMAS COMUNS

| Erro | Solução |
|------|---------|
| Erro BD | Verificar .env com credenciais corretas |
| 500 Error | Verificar permissões e .htaccess |
| CSS não carrega | Limpar cache do navegador |
| Upload falha | Pasta uploads/ em 777 |

---

## ⏱️ TEMPO TOTAL: ~35 minutos

✅ Siga o guia completo em **DEPLOY-HOSTINGER.md** para instruções detalhadas!
