# 🎁 COMO OBTER O PACOTE E-SIC NO MAC

## 3 FORMAS DE OBTER O PROJETO

### 🟢 FORMA 1: Git Clone (RECOMENDADO)

**Mais simples e melhor para sincronização**

```bash
# Terminal do Mac
git clone https://github.com/DalmoVieira/esic.git
cd esic
bash setup-mac.sh
```

✅ Você terá:
- Código-fonte completo
- Histórico completo de commits
- Fácil sincronização com Windows
- Atualização automática (`git pull`)

---

### 🟡 FORMA 2: Download do ZIP

**Se não tiver Git ou preferir não usar**

1. Ir para: `https://github.com/DalmoVieira/esic`
2. Clicar em **"Code" → "Download ZIP"**
3. Descompactar no Mac:
```bash
unzip esic-main.zip
cd esic-main
bash setup-mac.sh
```

❌ Desvantagens:
- Sem histórico de commits
- Difícil sincronizar mudanças
- Não recomendado para colaboração

---

### 🔵 FORMA 3: Via Email/Cloud (Se enviarem)

**Se alguém te enviar um arquivo**

```bash
# Descompactar o arquivo recebido
unzip esic-project.zip
cd esic

# Ou descompactar TAR.GZ
tar -xzf esic-project.tar.gz
cd esic

# Executar setup
bash setup-mac.sh
```

---

## 📝 CHECKLIST APÓS BAIXAR

- [ ] Clonar ou descompactar o projeto
- [ ] Entrar na pasta: `cd esic`
- [ ] Executar setup: `bash setup-mac.sh`
- [ ] Editar `.env` com credenciais
- [ ] Criar banco de dados
- [ ] Iniciar servidor: `php -S localhost:8000`
- [ ] Abrir `http://localhost:8000`
- [ ] Abrir VS Code: `code .`

---

## 🎯 PRÓXIMO PASSO

Após ter o projeto no Mac, **abra este arquivo:**

```
📄 GUIA_RAPIDO_MAC.md
```

Ele tem tudo que você precisa para começar a desenvolver!

---

## 🚨 IMPORTANT NOTES

### Arquivo `.env`

⚠️ **NÃO incluído** no pacote por segurança

✅ **Copiar do template:**
```bash
cp .env.example .env
nano .env  # Editar suas credenciais
```

### Banco de Dados

Você precisará:
1. Ter MySQL rodando no Mac
2. Criar banco: `mysql -u root -e "CREATE DATABASE esic_rio_claro;"`
3. Importar schema: `mysql -u root esic_rio_claro < app/config/database.sql`

---

## ✨ O QUE VEM NO PACOTE

```
✅ Código-fonte completo (PHP, HTML, CSS, JS)
✅ Documentação em Markdown (leia primeiro!)
✅ Script setup-mac.sh (automatiza tudo)
✅ Arquivo .env.example (template de configuração)
✅ Git history (se clonar do GitHub)
✅ .gitignore (protege arquivos sensíveis)
✅ VS Code workspace (pré-configurado)
```

---

## 💻 DEPOIS DE INSTALAR

**Para iniciar desenvolvimento:**

```bash
# Terminal 1: Iniciar servidor
php -S localhost:8000

# Terminal 2: Abrir VS Code
code .

# Depois: Acesse http://localhost:8000
```

---

## 🆘 PROBLEMAS NA INSTALAÇÃO?

1. **Ler**: `SETUP_MAC.md` (guia detalhado)
2. **Ler**: `GUIA_RAPIDO_MAC.md` (troubleshooting)
3. **Ver**: Logs em `logs/`
4. **Fazer**: Screenshot de erros e compartilhar

---

## 📚 DOCUMENTAÇÃO PRINCIPAL

Após instalar, você terá acesso a:

| Arquivo | Leia Se... |
|---------|-----------|
| `PACOTE_RESUMO.md` | Quer ver o que foi criado |
| `GUIA_RAPIDO_MAC.md` | Quer começar em 5 passos |
| `SETUP_MAC.md` | Tiver problema na instalação |
| `README_PACOTE.md` | Quer documentação completa |
| `docs/FLASH_MESSAGES.md` | Quer entender o sistema |

---

**🎉 Pronto! Você tem tudo que precisa para continuar o desenvolvimento no Mac!**

