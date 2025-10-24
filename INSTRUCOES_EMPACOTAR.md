# Instruções para Empacotar o Projeto E-SIC Rio Claro

## 📦 Como Criar o Pacote para Mac

### Opção 1: Usando Git Archive (Recomendado)

```bash
# Na raiz do projeto
cd ~/projects/esic  # ou seu diretório

# Criar arquivo ZIP apenas com arquivos no Git
git archive --format zip HEAD -o esic-project.zip

# Ou com um prefixo de pasta
git archive --format zip HEAD --prefix=esic/ -o esic-project.zip
```

### Opção 2: Usando Tar + Gzip

```bash
# Criar arquivo compactado
tar --exclude='.git' \
    --exclude='node_modules' \
    --exclude='vendor' \
    --exclude='uploads/*' \
    --exclude='logs/*' \
    --exclude='.DS_Store' \
    -czf esic-project.tar.gz esic/
```

### Opção 3: Manual com ZIP

```bash
# Instalar o-folder (se não tiver)
brew install zip

# Criar ZIP excluindo arquivos desnecessários
zip -r esic-project.zip esic/ \
    -x "esic/.git/*" \
    "esic/node_modules/*" \
    "esic/vendor/*" \
    "esic/uploads/*" \
    "esic/logs/*" \
    "esic/.DS_Store" \
    "esic/*.log"
```

## 📋 Checklist Antes de Empacotar

- [ ] Fazer último commit com `git commit`
- [ ] Verificar `.gitignore` está correto
- [ ] Remover arquivos de debug (testes, logs temporários)
- [ ] Atualizar `README.md` com versão atual
- [ ] Adicionar arquivo `SETUP_MAC.md` ao pacote
- [ ] Incluir arquivo `setup-mac.sh` executável
- [ ] Verificar se `.env` **NÃO** está incluído (segurança)
- [ ] Incluir `.env.example` no pacote

## 🚚 Enviando o Pacote

### Via Git
```bash
# Garantir que tudo está commitado
git status

# Push para o repositório
git push origin main

# No Mac, apenas clonar
git clone https://github.com/DalmoVieira/esic.git
```

### Via Email/Cloud
```bash
# Enviar arquivo ZIP ou TAR.GZ
# Usar Google Drive, Dropbox, OneDrive, etc.
```

### Via GitHub Releases
```bash
# Tag a versão
git tag -a v1.0.0 -m "Versão 1.0.0"

# Push da tag
git push origin v1.0.0

# Criar release no GitHub UI com o arquivo ZIP
```

## 📥 Desempacotando no Mac

### Se receber como ZIP

```bash
# Descompactar
unzip esic-project.zip

# Entrar na pasta
cd esic

# Executar setup
bash setup-mac.sh
```

### Se receber como TAR.GZ

```bash
# Descompactar
tar -xzf esic-project.tar.gz

# Entrar na pasta
cd esic

# Executar setup
bash setup-mac.sh
```

### Se for via Git

```bash
# Clonar
git clone https://github.com/DalmoVieira/esic.git
cd esic

# Executar setup
bash setup-mac.sh
```

## 🔐 Segurança

### Arquivos a NUNCA incluir no pacote

- `.env` (variáveis de ambiente, senhas)
- `/logs/*` (arquivos de log)
- `/uploads/*` (dados de usuários)
- `vendor/` (dependências locais do Composer)
- `node_modules/` (não usado, mas por segurança)
- `.git/` (histórico do repositório, opcionalmente)
- `*.log` (arquivos de log)

### Arquivos a SEMPRE incluir

- `.env.example` (template para .env)
- `.gitignore` (regras do Git)
- `README.md` (instruções principais)
- `SETUP_MAC.md` (guia de setup)
- `setup-mac.sh` (script de configuração)
- Todos os arquivos PHP, JS, CSS
- Arquivo SQL de schema do banco

## 💾 Estrutura Final do Pacote

```
esic/
├── .env.example            ✅ Incluir
├── .gitignore              ✅ Incluir
├── README.md               ✅ Incluir
├── README_PACOTE.md        ✅ Incluir
├── SETUP_MAC.md            ✅ Incluir
├── setup-mac.sh            ✅ Incluir
├── app/                    ✅ Incluir (todas as pastas)
├── assets/                 ✅ Incluir
├── docs/                   ✅ Incluir
├── includes/               ✅ Incluir
├── *.php                   ✅ Incluir
├── .git/                   ❌ Excluir (ou incluir se quiser histórico)
├── logs/                   ❌ Excluir (será criada no setup)
├── uploads/                ❌ Excluir (será criada no setup)
├── vendor/                 ❌ Excluir (instalado via Composer)
├── node_modules/           ❌ Excluir (não usado)
└── .env                    ❌ NUNCA INCLUIR (segurança)
```

## ✨ Tamanho Esperado do Pacote

- Com `.git`: ~5-10 MB
- Sem `.git`: ~2-3 MB

## 🎯 Próximo Passos

1. Executar `git archive` ou similar para criar o pacote
2. Testar o pacote desempacotando em pasta temporária
3. Executar `bash setup-mac.sh` para verificar se funciona
4. Enviar para o Mac (via email, cloud, GitHub, etc.)
5. No Mac, desempacotar e executar setup

---

**Dica Pro**: Use `git archive` + `git push` para manter tudo sincronizado!
