# 📖 Guia de Acesso ao Sistema E-SIC Rio Claro

## 🌐 Como Acessar o Sistema

### Passo 1: Abra o Navegador

1. Abra seu navegador (Chrome, Firefox, Edge, Safari)
2. Na barra de endereço, digite:
   ```
   http://localhost/esic/login.php
   ```
   ou simplesmente:
   ```
   http://localhost/esic
   ```

### Passo 2: Você Verá a Página de Login

A página mostrará um formulário dividido em **2 abas**:

- 👤 **Cidadão** (padrão/selecionada)
- 🏢 **Interno** (para funcionários)

---

## 👤 Opção 1: Login como Cidadão

### Se Você JÁ TEM CADASTRO:

**Aba Cidadão → Preencha:**

| Campo              | Informação                                            |
| ------------------ | ----------------------------------------------------- |
| **Tipo de Pessoa** | Selecione: "Pessoa Física" ou "Pessoa Jurídica"       |
| **CPF/CNPJ**       | Digite seu documento (será formatado automaticamente) |
| **Nome Completo**  | Digite seu nome completo                              |
| **E-mail**         | Digite seu e-mail registrado                          |

**Exemplo:**

```
Tipo de Pessoa: Pessoa Física
CPF/CNPJ: 123.456.789-00
Nome: João Silva
E-mail: joao@email.com
```

✅ Clique em "Acessar como Cidadão"

---

### Se Você NÃO TEM CADASTRO:

**Opção A: Registre-se agora**

1. Na aba Cidadão, clique em **"Cadastrar Cidadão"** (botão verde)
2. Preencha o formulário:
   - Tipo de Pessoa
   - CPF ou CNPJ
   - Nome Completo
   - Telefone (opcional)
   - E-mail
   - Senha (mín. 8 caracteres)
   - Confirmar Senha
3. Aceite os Termos de Uso e Política de Privacidade
4. Clique em "Criar Conta"
5. Volte e faça login com seus dados

**Opção B: Crie conta primeiro**

```
http://localhost/esic/auth/registro.php
```

---

## 🏢 Opção 2: Login como Interno (Funcionário)

**Aba Interno → Preencha:**

| Campo                | Informação             |
| -------------------- | ---------------------- |
| **Usuário (E-mail)** | Seu e-mail corporativo |
| **Senha**            | Sua senha de acesso    |

**Exemplo:**

```
Usuário: joao.silva@pmrc.rj.gov.br
Senha: SuaSenhaSegura123
```

💡 **Clique no ícone do olho** para mostrar/ocultar a senha

✅ Clique em "Acessar Sistema Interno"

---

## 🔑 Esqueci Minha Senha

### Para Cidadãos:

1. Na aba **Cidadão**, clique em **"Esqueci minha senha"** (link em azul)
2. Você será redirecionado para: `http://localhost/esic/recuperar-senha.php`
3. Informe seu **e-mail cadastrado**
4. Clique em "Enviar Link de Recuperação"
5. **Verifique seu e-mail** (caixa de entrada ou spam)
6. **Clique no link** do e-mail
7. **Defina uma nova senha:**
   - Mínimo 8 caracteres
   - Inclua maiúsculas, minúsculas e números
   - Barra de força da senha ajuda
8. Confirme a senha
9. Clique em "Redefinir Senha"
10. ✅ Faça login com a nova senha

### Para Funcionários Internos:

Contacte o administrador do sistema:

- 📧 Email: admin@exemplo.com
- 📞 Telefone: (24) XXXX-XXXX

---

## ✅ Após o Login - O Que Fazer

### 🏠 Dashboard / Página Inicial

Você verá um painel com:

- ✉️ **Novo Pedido** - Fazer uma solicitação de informação
- 📋 **Meus Pedidos** - Ver seus pedidos anteriores
- 🔍 **Acompanhar** - Consultar status de um pedido
- 📊 **Estatísticas** - Dados sobre solicitações

---

## 📝 Fazer um Novo Pedido

1. Clique em **"Novo Pedido"** ou **"Enviar Solicitação"**
2. Preencha os dados (seu nome, email já virão preenchidos):
   - **Título da Solicitação**: Assunto do seu pedido
   - **Descrição Detalhada**: Explique o que você precisa
   - **Órgão Destino**: Selecione o órgão público
   - **Forma de Recebimento**: Email, postal ou presencial
3. ✅ Clique em "Enviar Solicitação"
4. **Você receberá um PROTOCOLO** para acompanhamento

---

## 🔍 Acompanhar Seu Pedido

### Opção 1: Sendo Cidadão Logado

1. Clique em **"Meus Pedidos"**
2. Veja a lista de todos seus pedidos
3. Clique em um pedido para ver detalhes
4. Acompanhe o status em tempo real

### Opção 2: Sem Fazer Login

1. Clique em **"Acompanhar"**
2. Informe seu **Protocolo** (recebido por e-mail)
3. Clique em "Buscar"
4. Veja o status da sua solicitação

---

## 📧 E-mails que Você Receberá

### 1️⃣ Confirmação de Login

```
De: noreply@rioclaro.rj.gov.br
Assunto: Confirmação de Acesso - E-SIC Rio Claro

Contém: Data/hora, IP e dados do acesso
```

### 2️⃣ Pedido Registrado

```
De: noreply@rioclaro.rj.gov.br
Assunto: Pedido Registrado - Protocolo: ESIC-XXXX-XXXXXX

Contém: Protocolo, data e prazo de resposta (20 dias)
```

### 3️⃣ Resposta do Órgão

```
De: noreply@rioclaro.rj.gov.br
Assunto: Resposta ao Seu Pedido - Protocolo: ESIC-XXXX-XXXXXX

Contém: Informações solicitadas ou motivo da negação
```

### 4️⃣ Recuperação de Senha

```
De: noreply@rioclaro.rj.gov.br
Assunto: Recuperação de Senha - E-SIC Rio Claro

Contém: Link único com botão "Redefinir Senha"
```

---

## 🆘 Problemas Comuns

### ❌ "E-mail ou CPF inválido"

- Verifique se digitou corretamente
- Certifique-se de que está registrado no sistema
- Se não está registrado, clique em "Cadastrar Cidadão"

### ❌ "As senhas não coincidem"

- Digite a mesma senha nos dois campos
- Verifique se o CAPS LOCK não está ativado
- A senha é sensível a maiúsculas/minúsculas

### ❌ "Senha muito fraca"

- Use no mínimo 8 caracteres
- Inclua pelo menos uma maiúscula
- Inclua pelo menos um número
- Inclua um caractere especial (!@#$%^&\*)

### ❌ "Link expirado"

- Links de recuperação expiram em 1 hora
- Solicite um novo link clicando em "Esqueci minha senha" novamente

### ❌ "Não recebo o e-mail"

- Verifique a caixa de spam/lixo
- Adicione `noreply@rioclaro.rj.gov.br` aos contatos
- Aguarde alguns minutos
- Tente solicitar novo link

### ❌ "Página em branco"

- Atualize a página (F5 ou Ctrl+R)
- Limpe o cache do navegador (Ctrl+Shift+Delete)
- Tente outro navegador
- Verifique a conexão de internet

---

## 🔐 Dicas de Segurança

✅ **FAÇA:**

- ✓ Use uma senha forte e única
- ✓ Nunca compartilhe seu link de recuperação
- ✓ Desconecte quando terminar (botão "Sair")
- ✓ Use computadores que você confia
- ✓ Atualize sua senha regularmente

❌ **NÃO FAÇA:**

- ✗ Não compartilhe sua senha com ninguém
- ✗ Não use a mesma senha em outros sites
- ✗ Não clique em links de e-mail suspeitos
- ✗ Não acesse em computadores públicos
- ✗ Não deixe seu navegador aberto sem supervisão

---

## 📞 Contato e Suporte

Se precisar de ajuda:

| Tipo de Problema         | Contato                    |
| ------------------------ | -------------------------- |
| **Pedido/Solicitação**   | 📧 esic@rioclaro.rj.gov.br |
| **Técnico/Sistema**      | 📞 (24) 99828-1427         |
| **Recuperação de Senha** | 🔗 recuperar-senha.php     |
| **Registrar-se**         | 🔗 auth/registro.php       |

---

## 🗺️ Mapa de URLs

| Página               | URL                                         |
| -------------------- | ------------------------------------------- |
| 🔓 Login             | `http://localhost/esic/login.php`           |
| 📝 Registrar         | `http://localhost/esic/auth/registro.php`   |
| 🔑 Recuperar Senha   | `http://localhost/esic/recuperar-senha.php` |
| 🏠 Dashboard Cidadão | `http://localhost/esic/index.php`           |
| 📋 Meus Pedidos      | `http://localhost/esic/meus-pedidos.php`    |
| 📄 Novo Pedido       | `http://localhost/esic/novo-pedido.php`     |
| 🔍 Acompanhar        | `http://localhost/esic/acompanhar.php`      |
| 📊 Dashboard Admin   | `http://localhost/esic/dashboard.php`       |

---

## 🎯 Fluxo Rápido (5 Minutos)

```
1. Acesse: http://localhost/esic/login.php
                    ↓
2. Clique em: "Cadastrar Cidadão"
                    ↓
3. Preencha: Nome, CPF, Email, Senha
                    ↓
4. Clique em: "Criar Conta"
                    ↓
5. Volte e: Faça login com seus dados
                    ↓
6. Clique em: "Novo Pedido"
                    ↓
7. Preencha: Título e descrição
                    ↓
8. Clique em: "Enviar Solicitação"
                    ↓
✅ PRONTO! Você tem um protocolo de pedido
```

---

## 📱 Responsivo em Mobile

O sistema funciona perfeitamente em:

- 📱 iPhone/iPad
- 🤖 Android
- 💻 Desktop/Laptop
- ⌨️ Tablets

A interface se adapta automaticamente ao tamanho da tela!

---

**Última atualização**: Novembro 3, 2025
**Sistema**: E-SIC Rio Claro v3.0.0
**Status**: ✅ Operacional
