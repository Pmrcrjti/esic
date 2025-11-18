hj# Fluxo de Navegação - Sistema E-SIC Rio Claro

## 📊 Visão Geral do Sistema

O E-SIC possui **dois fluxos principais de navegação**:

1. **Fluxo do Cidadão** - Acesso público para solicitação de informações
2. **Fluxo Interno** - Acesso restrito para funcionários da Prefeitura

---

## 🌐 Estrutura de Páginas

### **Páginas Públicas** (Sem autenticação)

```
index.php                     # Página inicial pública
login.php                     # Portal de login (2 abas: Cidadão e Interno)
auth/registro.php             # Cadastro de novo cidadão
recuperar-senha.php           # Solicitar recuperação de senha
redefinir-senha.php           # Redefinir senha (via token)
acompanhar.php                # Acompanhar pedido por protocolo (público)
guia-acesso.html              # Guia de instruções
```

### **Páginas do Cidadão** (Requer autenticação)

```
dashboard.php                 # Dashboard do cidadão
novo-pedido.php               # Formulário de nova solicitação
meus-pedidos.php              # Lista de pedidos do cidadão
detalhes-pedido.php           # Detalhes de um pedido específico
acompanhar-v2.php             # Acompanhamento avançado
```

### **Páginas Administrativas** (Requer autenticação + perfil interno)

```
admin.php                     # Dashboard administrativo
admin-pedidos.php             # Gerenciar todos os pedidos
admin-usuarios.php            # Gerenciar usuários do sistema
admin-relatorios.php          # Relatórios e estatísticas
admin-configuracoes.php       # Configurações do sistema
```

---

## 🔄 Fluxo 1: Navegação do Cidadão

```mermaid
graph TD
    A[index.php<br/>Página Inicial] --> B{Usuário<br/>Autenticado?}

    B -->|Não| C[login.php<br/>Aba: Cidadão]
    B -->|Sim| D[dashboard.php<br/>Dashboard Cidadão]

    C -->|Não tem conta| E[auth/registro.php<br/>Cadastro]
    C -->|Esqueceu senha| F[recuperar-senha.php<br/>Solicitar Token]
    C -->|Login válido| D

    E -->|Cadastro OK| C
    F -->|Email enviado| G[redefinir-senha.php<br/>Token válido]
    G -->|Senha alterada| C

    D --> H[novo-pedido.php<br/>Nova Solicitação]
    D --> I[meus-pedidos.php<br/>Meus Pedidos]
    D --> J[acompanhar-v2.php<br/>Acompanhar]
    D --> K[Sair/Logout]

    H -->|Pedido criado| L[detalhes-pedido.php<br/>Protocolo: ESC-XXX]
    I -->|Clique em pedido| L
    J -->|Buscar protocolo| L

    L --> M{Ações disponíveis}
    M --> N[Ver anexos]
    M --> O[Ver respostas]
    M --> P[Histórico]
    M --> Q[Voltar para meus-pedidos.php]

    K --> A
```

---

## 🔐 Fluxo 2: Navegação Administrativa (Interno)

```mermaid
graph TD
    A[index.php<br/>Página Inicial] --> B[login.php<br/>Aba: Interno]

    B -->|Login válido| C[admin.php<br/>Dashboard Admin]
    B -->|Esqueceu senha| D[recuperar-senha.php<br/>Recuperação]

    C --> E[admin-pedidos.php<br/>Gerenciar Pedidos]
    C --> F[admin-usuarios.php<br/>Gerenciar Usuários]
    C --> G[admin-relatorios.php<br/>Relatórios]
    C --> H[admin-configuracoes.php<br/>Configurações]
    C --> I[Sair/Logout]

    E --> J{Filtros}
    J --> K[Por status]
    J --> L[Por órgão]
    J --> M[Por prazo]
    J --> N[Por cidadão]

    E --> O[detalhes-pedido.php<br/>Gerenciar Pedido]
    O --> P{Ações Admin}
    P --> Q[Atribuir a órgão]
    P --> R[Responder pedido]
    P --> S[Prorrogar prazo]
    P --> T[Negar acesso]
    P --> U[Adicionar anexos]

    F --> V[Criar usuário interno]
    F --> W[Editar permissões]
    F --> X[Desativar usuário]
    F --> Y[Listar todos usuários]

    G --> Z[Exportar relatórios]
    G --> AA[Estatísticas]
    G --> AB[Gráficos]

    I --> AC[index.php]
```

---

## 📋 Fluxo 3: Ciclo de Vida de um Pedido

```mermaid
stateDiagram-v2
    [*] --> Novo: Cidadão cria pedido<br/>(novo-pedido.php)

    Novo --> Pendente: Sistema gera protocolo<br/>Email: Confirmação

    Pendente --> EmAnalise: Admin atribui a órgão<br/>(admin-pedidos.php)

    EmAnalise --> Respondido: Órgão responde<br/>Email: Resposta
    EmAnalise --> Prorrogado: Admin prorroga<br/>Email: Prorrogação
    EmAnalise --> Negado: Acesso negado<br/>Email: Justificativa

    Prorrogado --> EmAnalise: Novo prazo iniciado

    Respondido --> Finalizado: Cidadão visualiza<br/>(detalhes-pedido.php)
    Negado --> Finalizado: Cidadão visualiza

    Finalizado --> [*]

    note right of Novo
        Status: novo
        Prazo: 20 dias
        Protocolo: ESC-YYYY-NNN
    end note

    note right of EmAnalise
        Status: em_analise
        Órgão: Definido
        Responsável: Atribuído
    end note

    note right of Respondido
        Status: respondido
        Resposta: Anexada
        Data: Timestamp
    end note
```

---

## 🎯 Mapa de Navegação Completo

### **Página: index.php**

```
→ Botões de ação:
  ├─ "Fazer Solicitação" → login.php (se não autenticado) ou novo-pedido.php
  ├─ "Acompanhar Pedido" → acompanhar.php
  ├─ "Login" → login.php
  └─ "Cadastrar" → auth/registro.php

→ Seções informativas:
  ├─ O que é E-SIC
  ├─ Como funciona
  ├─ Prazos de resposta
  └─ Contato
```

### **Página: login.php**

```
→ Aba Cidadão:
  ├─ Campos: Tipo Pessoa, CPF/CNPJ, Nome, Email
  ├─ Botão: "Acessar como Cidadão" → dashboard.php
  ├─ Link: "Cadastrar Cidadão" → auth/registro.php
  └─ Link: "Esqueci minha senha" → recuperar-senha.php

→ Aba Interno:
  ├─ Campos: Email, Senha
  ├─ Botão: "Acessar Sistema Interno" → admin.php
  └─ Link: "Esqueci minha senha" → recuperar-senha.php
```

### **Página: dashboard.php** (Cidadão)

```
→ Menu superior:
  ├─ Logo (clique) → dashboard.php
  ├─ "Início" → dashboard.php
  ├─ "Novo Pedido" → novo-pedido.php
  ├─ "Meus Pedidos" → meus-pedidos.php
  ├─ "Acompanhar" → acompanhar-v2.php
  └─ "Sair" → logout (volta para index.php)

→ Cards do dashboard:
  ├─ Total de Pedidos → meus-pedidos.php
  ├─ Pedidos Pendentes → meus-pedidos.php?status=pendente
  ├─ Pedidos Respondidos → meus-pedidos.php?status=respondido
  └─ "Novo Pedido" (botão) → novo-pedido.php

→ Últimos pedidos (lista):
  └─ Clique em pedido → detalhes-pedido.php?id={id}
```

### **Página: novo-pedido.php**

```
→ Formulário:
  ├─ Órgão destinatário (select)
  ├─ Título da solicitação
  ├─ Descrição detalhada
  ├─ Forma de recebimento
  ├─ Anexos (opcional)
  └─ Botão: "Enviar Solicitação"

→ Após envio:
  ├─ Sucesso → detalhes-pedido.php?id={novo_id}
  └─ Erro → Permanece na página com mensagem
```

### **Página: meus-pedidos.php**

```
→ Filtros:
  ├─ Por status (todos, pendente, em análise, respondido)
  ├─ Por data (período)
  └─ Por órgão

→ Tabela de pedidos:
  ├─ Protocolo | Título | Órgão | Status | Data | Prazo | Ações
  └─ Ação: "Ver Detalhes" → detalhes-pedido.php?id={id}

→ Paginação (se > 10 pedidos)
```

### **Página: detalhes-pedido.php** (Cidadão)

```
→ Informações do pedido:
  ├─ Protocolo
  ├─ Status (badge colorido)
  ├─ Data de criação
  ├─ Prazo restante (com barra de progresso)
  ├─ Órgão destinatário
  ├─ Título
  └─ Descrição

→ Anexos enviados:
  └─ Lista de arquivos (download)

→ Histórico/Timeline:
  ├─ Criação do pedido
  ├─ Atribuição a órgão
  ├─ Prorrogações (se houver)
  └─ Resposta (se houver)

→ Resposta do órgão (quando disponível):
  ├─ Texto da resposta
  ├─ Anexos da resposta (download)
  └─ Data da resposta

→ Botões:
  ├─ "Voltar" → meus-pedidos.php
  └─ "Imprimir" → Versão para impressão
```

### **Página: admin.php** (Administrativo)

```
→ Menu superior:
  ├─ Logo → admin.php
  ├─ "Dashboard" → admin.php
  ├─ "Pedidos" → admin-pedidos.php
  ├─ "Usuários" → admin-usuarios.php
  ├─ "Relatórios" → admin-relatorios.php
  ├─ "Configurações" → admin-configuracoes.php
  └─ "Sair" → logout

→ Cards estatísticos:
  ├─ Total de Pedidos
  ├─ Pendentes de resposta
  ├─ Vencidos (prazo expirado)
  ├─ Respondidos hoje
  └─ Média de resposta

→ Gráficos:
  ├─ Pedidos por status (pizza)
  ├─ Pedidos por mês (barras)
  └─ Pedidos por órgão (barras)

→ Últimos pedidos:
  └─ Clique → detalhes-pedido.php?id={id}
```

### **Página: admin-pedidos.php**

```
→ Filtros avançados:
  ├─ Status (novo, pendente, em análise, respondido, negado)
  ├─ Órgão
  ├─ Período (data início/fim)
  ├─ Prazo (no prazo, próximo do vencimento, vencido)
  ├─ Cidadão (CPF/nome)
  └─ Protocolo

→ Ações em lote:
  ├─ Atribuir a órgão (múltiplos)
  ├─ Exportar selecionados
  └─ Marcar como lido

→ Tabela de pedidos:
  ├─ Checkbox | Protocolo | Cidadão | Título | Órgão | Status | Data | Prazo | Ações
  └─ Ações:
      ├─ "Gerenciar" → detalhes-pedido.php?id={id}
      ├─ "Atribuir" → Modal de atribuição
      └─ "Responder" → Modal de resposta

→ Paginação
```

### **Página: detalhes-pedido.php** (Admin)

```
→ Informações completas (mesmo do cidadão) +

→ Painel administrativo:
  ├─ Atribuir a órgão (select + botão)
  ├─ Alterar status (select + botão)
  ├─ Adicionar resposta (textarea + anexos + botão)
  ├─ Prorrogar prazo (motivo + dias + botão)
  ├─ Negar acesso (motivo + base legal + botão)
  └─ Adicionar nota interna (não visível ao cidadão)

→ Dados do cidadão:
  ├─ Nome completo
  ├─ CPF/CNPJ
  ├─ Email
  ├─ Telefone
  └─ Histórico de pedidos (link)

→ Log de ações:
  ├─ Quem fez | Ação | Data/Hora
  └─ Todas as alterações no pedido
```

### **Página: admin-usuarios.php**

```
→ Abas:
  ├─ Cidadãos
  └─ Funcionários (internos)

→ Aba Cidadãos:
  ├─ Busca: Nome, CPF, Email
  ├─ Tabela: Nome | CPF | Email | Pedidos | Status | Ações
  └─ Ações:
      ├─ Ver detalhes
      ├─ Desativar/Ativar
      └─ Ver pedidos

→ Aba Funcionários:
  ├─ Botão: "Novo Usuário Interno"
  ├─ Tabela: Nome | Email | Órgão | Perfil | Status | Ações
  └─ Ações:
      ├─ Editar
      ├─ Alterar permissões
      ├─ Desativar/Ativar
      └─ Resetar senha

→ Modal "Novo Usuário":
  ├─ Nome
  ├─ Email
  ├─ Órgão
  ├─ Perfil (admin, analista, visualizador)
  ├─ Senha temporária
  └─ Botões: Salvar | Cancelar
```

### **Página: admin-relatorios.php**

```
→ Tipos de relatórios:
  ├─ Pedidos por período
  ├─ Pedidos por órgão
  ├─ Pedidos por status
  ├─ Tempo médio de resposta
  ├─ Taxa de cumprimento de prazo
  └─ Cidadãos mais ativos

→ Filtros:
  ├─ Data início/fim
  ├─ Órgão
  └─ Status

→ Ações:
  ├─ "Gerar Relatório" → Visualização
  ├─ "Exportar PDF"
  ├─ "Exportar Excel"
  └─ "Exportar CSV"

→ Gráficos interativos:
  ├─ Linha (evolução temporal)
  ├─ Pizza (distribuição)
  ├─ Barras (comparação)
  └─ Tabelas (dados detalhados)
```

### **Página: admin-configuracoes.php**

```
→ Seções:
  ├─ Configurações Gerais
  │   ├─ Nome do sistema
  │   ├─ Logo
  │   ├─ Email do sistema
  │   └─ Telefone de contato
  │
  ├─ Configurações de Pedidos
  │   ├─ Prazo padrão (dias)
  │   ├─ Prazo máximo de prorrogação
  │   ├─ Tamanho máximo de anexo
  │   └─ Tipos de arquivo permitidos
  │
  ├─ Órgãos/Secretarias
  │   ├─ Listar órgãos
  │   ├─ Adicionar órgão
  │   ├─ Editar órgão
  │   └─ Desativar órgão
  │
  ├─ Notificações (Email)
  │   ├─ SMTP host/porta
  │   ├─ SMTP usuário/senha
  │   ├─ Templates de email
  │   └─ Testar envio
  │
  └─ Backup e Manutenção
      ├─ Fazer backup agora
      ├─ Agendar backups
      ├─ Limpar cache
      └─ Logs do sistema
```

---

## 🔐 Controle de Acesso por Página

| Página                  | Acesso Público | Cidadão | Funcionário | Admin  |
| ----------------------- | -------------- | ------- | ----------- | ------ |
| index.php               | ✅             | ✅      | ✅          | ✅     |
| login.php               | ✅             | ✅      | ✅          | ✅     |
| auth/registro.php       | ✅             | ❌      | ❌          | ❌     |
| recuperar-senha.php     | ✅             | ✅      | ✅          | ✅     |
| acompanhar.php          | ✅             | ✅      | ✅          | ✅     |
| dashboard.php           | ❌             | ✅      | ❌          | ❌     |
| novo-pedido.php         | ❌             | ✅      | ❌          | ❌     |
| meus-pedidos.php        | ❌             | ✅      | ❌          | ❌     |
| detalhes-pedido.php     | ❌             | ✅\*    | ✅\*\*      | ✅\*\* |
| admin.php               | ❌             | ❌      | ✅          | ✅     |
| admin-pedidos.php       | ❌             | ❌      | ✅          | ✅     |
| admin-usuarios.php      | ❌             | ❌      | ❌          | ✅     |
| admin-relatorios.php    | ❌             | ❌      | ✅          | ✅     |
| admin-configuracoes.php | ❌             | ❌      | ❌          | ✅     |

**Legenda:**

- ✅ Acesso permitido
- ❌ Acesso negado
- ✅\* Apenas seus próprios pedidos
- ✅\*\* Todos os pedidos

---

## 🎨 Componentes Comuns

### **Header (Todas as páginas)**

```
Logo | Navegação Principal | Perfil do Usuário | Notificações | Sair
```

### **Breadcrumb (Páginas internas)**

```
Início > Seção Atual > Página Atual
```

### **Footer (Todas as páginas)**

```
Copyright | Lei de Acesso à Informação | Contato | Suporte | Versão do Sistema
```

---

## 📱 Responsividade

Todas as páginas são responsivas:

- **Desktop**: Layout completo com sidebar
- **Tablet**: Menu colapsável
- **Mobile**: Menu hamburguer, cards empilhados

---

## 🔄 APIs e Endpoints

### **API para Cidadãos**

```
/api/login.php               # POST - Autenticação
/api/registro.php            # POST - Cadastro de cidadão
/api/pedidos.php             # GET/POST - Listar/Criar pedidos
/api/pedido-detalhes.php     # GET - Detalhes de um pedido
/api/acompanhar-pedido.php   # GET - Acompanhar por protocolo
/api/recuperar-senha.php     # POST - Solicitar recuperação
/api/redefinir-senha.php     # POST - Redefinir senha
```

### **API Administrativa**

```
/api/admin-login.php         # POST - Login administrativo
/api/pedidos-admin.php       # GET - Todos os pedidos
/api/pedidos-filtro.php      # POST - Filtrar pedidos
/api/atribuir-pedido.php     # POST - Atribuir a órgão
/api/responder-pedido.php    # POST - Responder pedido
/api/usuarios.php            # GET/POST/PUT/DELETE - CRUD usuários
/api/relatorios.php          # GET - Gerar relatórios
/api/estatisticas.php        # GET - Dados estatísticos
/api/configuracoes.php       # GET/PUT - Configurações
```

---

## 🎯 Fluxo de Dados

```
Cidadão → Formulário → Validação JS → API → Validação PHP → Banco de Dados
                                                              ↓
Cidadão ← Email ← Notificações ← Triggers ← Alterações de Status
```

---

## 📧 Notificações por Email

### **Para Cidadãos:**

1. Confirmação de cadastro
2. Confirmação de login
3. Pedido registrado (com protocolo)
4. Pedido atribuído a órgão
5. Resposta disponível
6. Pedido prorrogado
7. Recuperação de senha

### **Para Funcionários:**

1. Novo pedido atribuído ao seu órgão
2. Pedido próximo do vencimento
3. Pedido vencido
4. Login de recuperação de senha

---

## 🔍 Busca e Filtros

### **Busca de Pedidos (Admin)**

```
Por:
- Protocolo (ESC-YYYY-NNN)
- CPF/CNPJ do cidadão
- Nome do cidadão
- Palavras-chave no título/descrição
- Órgão
- Status
- Período de data
- Prazo (vencidos, próximos do vencimento, no prazo)
```

### **Busca de Usuários (Admin)**

```
Por:
- Nome
- CPF/CNPJ
- Email
- Órgão (funcionários)
- Status (ativo/inativo)
```

---

## 📊 Dashboards

### **Dashboard Cidadão**

```
┌─────────────────────────────────────────────────┐
│  Bem-vindo, [Nome do Cidadão]                   │
├─────────────────────────────────────────────────┤
│  [Card] Total     [Card] Pendentes              │
│  [Card] Respondidos  [Card] Novo Pedido         │
├─────────────────────────────────────────────────┤
│  Últimos Pedidos:                               │
│  - Protocolo | Título | Status | Data           │
│  - [...]                                         │
└─────────────────────────────────────────────────┘
```

### **Dashboard Administrativo**

```
┌─────────────────────────────────────────────────┐
│  Dashboard Administrativo                       │
├─────────────────────────────────────────────────┤
│  [Card] Total    [Card] Pendentes               │
│  [Card] Vencidos [Card] Média Resposta          │
├─────────────────────────────────────────────────┤
│  [Gráfico Pizza]  [Gráfico Barras]              │
│  Pedidos/Status   Pedidos/Mês                   │
├─────────────────────────────────────────────────┤
│  Pedidos Recentes:                              │
│  - Protocolo | Cidadão | Órgão | Status         │
└─────────────────────────────────────────────────┘
```

---

## ✅ Estados de um Pedido

```
novo → pendente → em_analise → respondido → finalizado
                            ↓
                        prorrogado → em_analise
                            ↓
                        negado → finalizado
```

**Descrição dos Status:**

- **novo**: Pedido criado pelo cidadão
- **pendente**: Aguardando atribuição a órgão
- **em_analise**: Órgão está analisando
- **prorrogado**: Prazo foi prorrogado
- **respondido**: Órgão enviou resposta
- **negado**: Acesso negado (com justificativa)
- **finalizado**: Processo concluído

---

## 🚀 Próximos Passos

Para implementar novas funcionalidades:

1. **Chat/Mensagens**: Comunicação direta entre cidadão e órgão
2. **Recursos**: Cidadão pode recorrer de respostas negadas
3. **Avaliação**: Cidadão avalia qualidade da resposta
4. **FAQ Dinâmico**: Perguntas frequentes com respostas automáticas
5. **Ouvidoria**: Integração com sistema de ouvidoria
6. **API Pública**: Dados abertos sobre solicitações (anonimizados)

---

**Versão:** 1.0
**Última atualização:** Novembro 18, 2025
**Autor:** Sistema E-SIC - Prefeitura Municipal de Rio Claro
