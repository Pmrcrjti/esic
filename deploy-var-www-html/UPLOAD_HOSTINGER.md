# 📤 Guia de Upload para Hostinger - Passo a Passo

## 🎯 Método Recomendado: FileZilla (FTP)

### Passo 1: Instalar FileZilla

1. **Download:** https://filezilla-project.org/download.php?type=client
2. Instale a versão **Client** (não Server)
3. Execute o FileZilla

---

### Passo 2: Obter Credenciais FTP da Hostinger

1. Acesse o **hPanel** da Hostinger
2. Vá em **Arquivos** → **Contas FTP**
3. Anote as informações:
   - **Host/Servidor:** `ftp.seudominio.com` ou IP fornecido
   - **Usuário:** `u123456789` (ou nome fornecido)
   - **Senha:** sua senha FTP
   - **Porta:** `21` (FTP) ou `22` (SFTP - mais seguro)

**💡 Dica:** Se disponível, use **SFTP** (porta 22) ao invés de FTP para mais segurança.

---

### Passo 3: Conectar FileZilla

1. Abra o **FileZilla**
2. No topo, preencha:
   - **Host:** `ftp.seudominio.com` (ou IP)
   - **Nome de usuário:** `u123456789`
   - **Senha:** sua senha
   - **Porta:** `21` (ou `22` para SFTP)
3. Clique em **Conexão Rápida**

**✅ Conectado com sucesso!** Você verá:

- **Lado Esquerdo:** Seus arquivos locais (seu PC)
- **Lado Direito:** Arquivos no servidor Hostinger

---

### Passo 4: Navegar até public_html

No **lado direito** (servidor):

1. Clique duas vezes em `public_html/`
2. **⚠️ IMPORTANTE:** Todo conteúdo vai DENTRO de `public_html/`

---

### Passo 5: Preparar Arquivos Locais

No **lado esquerdo** (seu PC):

1. Navegue até: `C:\xampp\htdocs\esic\`
2. Você verá todos os arquivos do projeto

---

### Passo 6: Selecionar Arquivos para Upload

**⚠️ NÃO envie estes arquivos/pastas:**

- ❌ `Dockerfile`
- ❌ `docker-compose.prod.yml`
- ❌ `.dockerignore`
- ❌ `deploy-docker.sh`
- ❌ `nginx/` (pasta inteira)
- ❌ `.git/` (pasta inteira)
- ❌ `node_modules/` (se existir)
- ❌ `DEPLOY_DOCKER.md`

**✅ ENVIE todos estes:**

- ✅ `login.php`
- ✅ `index.php`
- ✅ `dashboard.php`
- ✅ `enviar-pedido.php`
- ✅ `acompanhar.php`
- ✅ `meus-pedidos.php`
- ✅ `detalhes-pedido.php`
- ✅ `recurso.php`
- ✅ `recuperar-senha.php`
- ✅ `logout.php`
- ✅ `app/` (pasta completa)
- ✅ `assets/` (pasta completa)
- ✅ `config/` (pasta completa)
- ✅ `database/` (pasta completa)
- ✅ `uploads/` (pasta vazia - será usada)
- ✅ `logs/` (pasta vazia - será usada)
- ✅ `.htaccess.hostinger` (renomear para `.htaccess` depois)
- ✅ `GUIA_ACESSO_SISTEMA.md`
- ✅ `guia-acesso.html`

---

### Passo 7: Fazer Upload

**Opção A: Upload Seletivo (Recomendado)**

1. **Segure CTRL** e clique nos arquivos/pastas que quer enviar
2. Arraste para o lado direito (servidor)
3. Aguarde a transferência

**Opção B: Upload de Tudo (depois limpar)**

1. Selecione TUDO com **CTRL+A**
2. Arraste para o lado direito
3. Após upload, delete os arquivos Docker listados acima

---

### Passo 8: Monitorar Upload

Na parte inferior do FileZilla você verá:

- **Fila:** Arquivos aguardando
- **Transferências com falha:** Erros (se houver)
- **Transferências bem-sucedidas:** Concluídos

**⏱️ Tempo estimado:** 5-15 minutos (depende da velocidade da internet)

---

### Passo 9: Renomear .htaccess

Após upload completo:

1. No lado direito (servidor), localize: `.htaccess.hostinger`
2. Clique direito → **Renomear**
3. Renomeie para: `.htaccess`

**⚠️ Se já existir um `.htaccess`:**

- Delete o antigo ou faça backup
- Renomeie o novo

---

### Passo 10: Verificar Estrutura

No servidor (`public_html/`), você deve ter:

```
public_html/
├── login.php
├── index.php
├── dashboard.php
├── .htaccess
├── app/
│   ├── classes/
│   └── views/
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── config/
│   └── database.php
├── database/
│   └── esic.sql
├── uploads/ (vazia)
└── logs/ (vazia)
```

---

## 🔄 Método Alternativo: File Manager do hPanel

Se preferir não usar FTP:

### Passo 1: Compactar Projeto

No seu PC:

1. Vá em `C:\xampp\htdocs\esic\`
2. Selecione TODOS os arquivos (exceto os Docker)
3. Clique direito → **Enviar para** → **Pasta compactada (zip)**
4. Nome: `esic.zip`

### Passo 2: Upload via hPanel

1. Acesse **hPanel** → **Arquivos** → **Gerenciador de Arquivos**
2. Navegue até `public_html/`
3. Clique em **Upload**
4. Selecione `esic.zip`
5. Aguarde upload (pode demorar mais)

### Passo 3: Extrair no Servidor

1. No File Manager, clique direito em `esic.zip`
2. Escolha **Extrair**
3. Extrair para: `public_html/`
4. Aguarde extração
5. Delete `esic.zip` após extrair

### Passo 4: Limpar Arquivos Docker

Delete via File Manager:

- `Dockerfile`
- `docker-compose.prod.yml`
- `.dockerignore`
- `deploy-docker.sh`
- Pasta `nginx/`

---

## ✅ Checklist Pós-Upload

Verifique se no servidor existe:

- [ ] Arquivo `login.php` na raiz
- [ ] Arquivo `.htaccess` na raiz (renomeado)
- [ ] Pasta `app/` com subpastas `classes/` e `views/`
- [ ] Pasta `assets/` com `css/`, `js/`, `images/`
- [ ] Pasta `config/` com `database.php`
- [ ] Pasta `database/` com `esic.sql`
- [ ] Pasta `uploads/` (vazia, será usada)
- [ ] Pasta `logs/` (vazia, será usada)
- [ ] **NÃO** existe pasta `nginx/`
- [ ] **NÃO** existe `Dockerfile`
- [ ] **NÃO** existe `docker-compose.prod.yml`

---

## 🆘 Problemas Comuns

### ❌ "Conexão recusada" no FileZilla

**Solução:**

- Verifique se o **Firewall/Antivírus** não está bloqueando
- Tente usar **SFTP (porta 22)** ao invés de FTP
- Confirme credenciais no hPanel

### ❌ "Permissão negada" ao fazer upload

**Solução:**

- Certifique-se de estar em `public_html/`
- Verifique se tem permissões de escrita
- Contate suporte Hostinger se persistir

### ❌ Upload muito lento

**Solução:**

- Use **File Manager + ZIP** ao invés de FTP
- Divida upload em partes (enviar pastas separadas)
- Tente em horário diferente (menos tráfego)

### ❌ Arquivos não aparecem após upload

**Solução:**

- Pressione **F5** para atualizar FileZilla
- Verifique se foi para pasta correta (`public_html/`)
- Verifique fila de transferências com falha

---

## 📞 Próximos Passos

Após upload completo:

1. ✅ **Arquivos enviados** ← VOCÊ ESTÁ AQUI
2. 🗄️ **Configurar Banco de Dados** ← PRÓXIMO PASSO
3. ⚙️ **Ajustar config/database.php**
4. 🔐 **Ativar SSL/HTTPS**
5. ✅ **Testar sistema**

---

## 💡 Dicas Importantes

- **Backup:** Sempre mantenha backup local antes de modificar servidor
- **Permissões:** Não altere permissões ainda (faremos no próximo passo)
- **Teste:** Não teste ainda (falta configurar banco de dados)
- **Segurança:** Nunca compartilhe credenciais FTP

---

🎉 **Upload concluído com sucesso!**

Digite **2** quando estiver pronto para configurar o banco de dados.
