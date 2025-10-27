# 📋 TABELAS DO BANCO DE DADOS - E-SIC RIO CLARO

## 🗄️ Nome do Banco
- **Desenvolvimento:** `esic`
- **Produção:** `esic_rio_claro`

**Charset:** UTF-8 MB4 (suporta emojis e caracteres especiais)
**Engine:** InnoDB (transações, relacionamentos)

---

## 📊 LISTA DE TODAS AS TABELAS

### 1️⃣ **CONFIGURACOES** (configurações do sistema)

**Descrição:** Armazena configurações gerais do sistema, como nome, email, limites de upload, etc.

| Campo | Tipo | Descrição |
|-------|------|-----------|
| `id` | int(11) | Identificador único (PK) |
| `chave` | varchar(100) | Identificador único da configuração |
| `valor` | text | Valor da configuração |
| `descricao` | text | Descrição legível |
| `tipo` | enum | Tipo: text, textarea, number, boolean, select |
| `opcoes` | text | Opções se for select |
| `categoria` | varchar(50) | Grupo: geral, uploads, email, sistema |
| `created_at` | timestamp | Data de criação |
| `updated_at` | timestamp | Data de atualização |

**Exemplos de dados:**
```sql
INSERT INTO configuracoes (chave, valor, descricao) VALUES
('sistema_nome', 'E-SIC - Sistema Eletrônico de Informações ao Cidadão', 'Nome do sistema'),
('prazo_padrao_dias', '20', 'Prazo padrão para resposta em dias'),
('tamanho_max_arquivo', '10485760', 'Tamanho máximo de arquivo em bytes (10MB)'),
('smtp_host', 'localhost', 'Servidor SMTP para email');
```

---

### 2️⃣ **CATEGORIAS** (categorias de pedidos)

**Descrição:** Categorias para classificar os pedidos de informação (saúde, educação, etc.)

| Campo | Tipo | Descrição |
|-------|------|-----------|
| `id` | int(11) | Identificador único (PK) |
| `nome` | varchar(100) | Nome da categoria |
| `descricao` | text | Descrição detalhada |
| `icone` | varchar(50) | Ícone FontAwesome (ex: fas fa-heart) |
| `cor` | varchar(7) | Cor em hex (ex: #007bff) |
| `prazo_dias` | int(11) | Prazo de resposta em dias |
| `ativo` | tinyint(1) | 1=ativo, 0=inativo |
| `ordem` | int(11) | Ordem de exibição |
| `created_at` | timestamp | Data de criação |
| `updated_at` | timestamp | Data de atualização |

**Categorias padrão:**
- Informações Gerais
- Contratos e Licitações
- Recursos Humanos
- Orçamento e Finanças
- Obras e Serviços
- Saúde
- Educação
- Meio Ambiente
- Segurança Pública
- Outras

---

### 3️⃣ **ORGAOS** (órgãos/unidades do governo)

**Descrição:** Órgãos ou secretarias responsáveis pelo atendimento dos pedidos

| Campo | Tipo | Descrição |
|-------|------|-----------|
| `id` | int(11) | Identificador único (PK) |
| `nome` | varchar(150) | Nome completo do órgão |
| `sigla` | varchar(10) | Sigla (ex: SMS, SME) |
| `descricao` | text | Descrição do órgão |
| `email` | varchar(100) | Email de contato |
| `telefone` | varchar(20) | Telefone de contato |
| `endereco` | text | Endereço completo |
| `responsavel` | varchar(100) | Nome do responsável |
| `ativo` | tinyint(1) | 1=ativo, 0=inativo |
| `created_at` | timestamp | Data de criação |
| `updated_at` | timestamp | Data de atualização |

**Órgãos padrão:**
```
- Secretaria Municipal de Administração (SMA)
- Secretaria Municipal de Finanças (SMF)
- Secretaria Municipal de Saúde (SMS)
- Secretaria Municipal de Educação (SME)
- Secretaria Municipal de Obras (SMO)
- Gabinete do Prefeito (GAB)
```

---

### 4️⃣ **USUARIOS** (usuários do sistema)

**Descrição:** Usuários que acessam o sistema (administradores, operadores, cidadãos)

| Campo | Tipo | Descrição |
|-------|------|-----------|
| `id` | int(11) | Identificador único (PK) |
| `nome` | varchar(100) | Nome completo |
| `email` | varchar(100) | Email (único) |
| `senha` | varchar(255) | Senha criptografada com bcrypt |
| `cpf` | varchar(11) | CPF do usuário |
| `telefone` | varchar(20) | Telefone de contato |
| `cargo` | varchar(100) | Cargo/função do usuário |
| `orgao_id` | int(11) | FK - Órgão onde trabalha |
| `perfil` | enum | Tipo: administrador, operador, consulta |
| `ativo` | tinyint(1) | 1=ativo, 0=inativo |
| `ultimo_login` | timestamp | Data do último login |
| `created_at` | timestamp | Data de criação |
| `updated_at` | timestamp | Data de atualização |

**Perfis disponíveis:**
- `administrador` - Acesso total ao sistema
- `operador` - Pode criar e editar pedidos
- `consulta` - Apenas visualiza informações

**FK:** `orgao_id` → `orgaos.id`

---

### 5️⃣ **PEDIDOS** (pedidos de informação - Lei de Acesso à Informação)

**Descrição:** Tabela principal com os pedidos de informação dos cidadãos

| Campo | Tipo | Descrição |
|-------|------|-----------|
| `id` | int(11) | Identificador único (PK) |
| `protocolo` | varchar(20) | Número único do protocolo (ex: 2025001) |
| `nome_solicitante` | varchar(100) | Nome de quem fez o pedido |
| `email_solicitante` | varchar(100) | Email do solicitante |
| `cpf_solicitante` | varchar(11) | CPF se for pessoa física |
| `cnpj_solicitante` | varchar(14) | CNPJ se for empresa |
| `telefone_solicitante` | varchar(20) | Telefone de contato |
| `endereco_solicitante` | text | Endereço completo |
| `cep_solicitante` | varchar(8) | CEP (sem hífen) |
| `cidade_solicitante` | varchar(100) | Cidade |
| `estado_solicitante` | varchar(2) | Estado (UF) |
| `categoria_id` | int(11) | FK - Categoria do pedido |
| `orgao_id` | int(11) | FK - Órgão responsável |
| `assunto` | varchar(200) | Assunto/título do pedido |
| `descricao_pedido` | text | Descrição detalhada |
| `justificativa` | text | Justificativa (se necessário) |
| `forma_recebimento` | enum | email, postal, presencial |
| `endereco_postal` | text | Endereço para resposta postal |
| `tipo_pessoa` | enum | fisica ou juridica |
| `anexos` | json | Lista de arquivos anexados |
| `ip_solicitante` | varchar(45) | IP de quem fez o pedido |
| `user_agent` | text | Navegador usado |
| `status` | enum | pendente, em_andamento, atendido, negado, recurso |
| `prazo_atendimento` | date | Data limite para resposta |
| `data_resposta` | timestamp | Data da resposta |
| `resposta` | text | Conteúdo da resposta |
| `anexos_resposta` | json | Arquivos da resposta |
| `usuario_responsavel_id` | int(11) | FK - Servidor que atendeu |
| `observacoes_internas` | text | Notas internas do órgão |
| `prioridade` | enum | baixa, normal, alta, urgente |
| `created_at` | timestamp | Data de criação do pedido |
| `updated_at` | timestamp | Data da última atualização |

**Status disponíveis:**
- `pendente` - Recém chegado, sem análise
- `em_andamento` - Sendo processado
- `atendido` - Com resposta fornecida
- `negado` - Pedido recusado
- `recurso` - Em processo de recurso

**FKs:**
- `categoria_id` → `categorias.id`
- `orgao_id` → `orgaos.id`
- `usuario_responsavel_id` → `usuarios.id`

---

### 6️⃣ **RECURSOS** (recursos administrativos contra decisões)

**Descrição:** Recursos solicitados contra decisões negativas ou insatisfação com as respostas

| Campo | Tipo | Descrição |
|-------|------|-----------|
| `id` | int(11) | Identificador único (PK) |
| `protocolo` | varchar(20) | Número único do recurso |
| `pedido_id` | int(11) | FK - Pedido original |
| `tipo` | enum | primeira_instancia, segunda_instancia, terceira_instancia |
| `motivo` | text | Motivo do recurso |
| `justificativa` | text | Argumentação detalhada |
| `anexos` | json | Documentos anexados |
| `status` | enum | pendente, em_andamento, deferido, indeferido |
| `prazo_resposta` | date | Data limite para resposta |
| `data_resposta` | timestamp | Data da resposta |
| `resposta` | text | Conteúdo da resposta ao recurso |
| `anexos_resposta` | json | Documentos da resposta |
| `usuario_responsavel_id` | int(11) | FK - Servidor que analisou |
| `observacoes_internas` | text | Notas internas |
| `created_at` | timestamp | Data de criação |
| `updated_at` | timestamp | Data de atualização |

**Níveis de recurso:**
1. Primeira Instância - Contra negativa inicial
2. Segunda Instância - Contra decisão da primeira
3. Terceira Instância - Recurso contra segunda

**FKs:**
- `pedido_id` → `pedidos.id` (ON DELETE CASCADE)
- `usuario_responsavel_id` → `usuarios.id`

---

### 7️⃣ **PEDIDO_HISTORICO** (auditoria/histórico de mudanças)

**Descrição:** Mantém registro de todas as alterações feitas nos pedidos para auditoria

| Campo | Tipo | Descrição |
|-------|------|-----------|
| `id` | int(11) | Identificador único (PK) |
| `pedido_id` | int(11) | FK - Pedido que foi alterado |
| `usuario_id` | int(11) | FK - Usuário que fez a alteração |
| `acao` | varchar(50) | Tipo: criacao, alteracao, resposta, recurso |
| `descricao` | text | Descrição em português da ação |
| `dados_anteriores` | json | Estado anterior (JSON) |
| `dados_novos` | json | Estado novo (JSON) |
| `ip` | varchar(45) | IP de quem fez a ação |
| `user_agent` | text | Navegador/cliente |
| `data_acao` | timestamp | Data/hora da ação |

**Exemplo de uso:**
```json
// dados_anteriores
{"status": "pendente", "prioridade": "normal"}

// dados_novos
{"status": "em_andamento", "prioridade": "alta"}
```

**FKs:**
- `pedido_id` → `pedidos.id` (ON DELETE CASCADE)
- `usuario_id` → `usuarios.id`

---

## 🔗 RELACIONAMENTOS

```
┌─────────────┐
│  USUARIOS   │
└─────────────┘
      │
      │ (orgao_id FK)
      ↓
┌─────────────┐
│   ORGAOS    │
└─────────────┘
      │
      │ (orgao_id FK)
      ↓
┌─────────────┐      ┌─────────────┐
│   PEDIDOS   │◄─────│ CATEGORIAS  │
└─────────────┘      └─────────────┘
      │
      │ (usuario_responsavel_id FK)
      ↓
┌─────────────┐
│   USUARIOS  │
└─────────────┘

┌─────────────┐
│   PEDIDOS   │
└─────────────┘
      │
      │ (pedido_id FK)
      ↓
┌─────────────┐
│  RECURSOS   │
└─────────────┘

┌─────────────┐
│   PEDIDOS   │
└─────────────┘
      │
      │ (pedido_id FK)
      ↓
┌─────────────────┐
│ PEDIDO_HISTORICO│
└─────────────────┘
```

---

## 📊 ÍNDICES

Para otimizar buscas, existem índices em:

```sql
-- Índice em chave única
KEY `chave` (`chave`)                    -- configuracoes
KEY `email` (`email`)                    -- usuarios
KEY `protocolo` (`protocolo`)            -- pedidos, recursos

-- Índices para relacionamentos
KEY `orgao_id` (`orgao_id`)              -- usuarios, pedidos
KEY `usuario_responsavel_id` (...)       -- pedidos, recursos

-- Índices para filtros frequentes
KEY `status` (`status`)                  -- pedidos, recursos
KEY `prazo_atendimento` (...)            -- pedidos
KEY `data_acao` (`data_acao`)            -- pedido_historico
```

---

## 💾 TOTAL DE REGISTROS ESPERADOS

| Tabela | Tipo | Registros Típicos |
|--------|------|-------------------|
| CONFIGURACOES | Sistema | 14 |
| CATEGORIAS | Metadados | 10 |
| ORGAOS | Metadados | 6 |
| USUARIOS | Crescimento | 10 - 1.000+ |
| PEDIDOS | Produção | 100 - 100.000+ |
| RECURSOS | Exceção | 5% dos pedidos |
| PEDIDO_HISTORICO | Log | 3-5 por pedido |

---

## 📥 COMO CRIAR O BANCO

### Opção 1: Usar arquivo SQL fornecido

```bash
# Windows (XAMPP)
mysql -u root < database/esic_schema.sql

# Mac/Linux
mysql -u root esic_rio_claro < app/config/database.sql
```

### Opção 2: Criar manualmente

```bash
# Conectar ao MySQL
mysql -u root -p

# Criar banco
CREATE DATABASE esic CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Usar banco
USE esic;

# Criar tabelas (ver arquivo esic_schema.sql)
```

---

## 🔐 DADOS INICIAIS

Após criar o banco, você terá:

```
✅ Configurações (14 padrões)
✅ Categorias (10 padrões)
✅ Órgãos (6 padrões)
✅ 1 Usuário Admin
   └─ Email: admin@exemplo.gov.br
   └─ Senha: admin123 (hash bcrypt)
   └─ Perfil: administrador
```

---

## 🎯 RESUMO VISUAL

```
┌────────────────────────────────────────────────────────────┐
│                    BANCO E-SIC                             │
├────────────────────────────────────────────────────────────┤
│ 7 Tabelas Principais                                       │
│ 20+ Campos por tabela média                                │
│ Relacionamentos com Foreign Keys (FK)                      │
│ Auditoria com histórico completo                          │
│ Suporta 100.000+ pedidos                                   │
│ Transactions com InnoDB                                    │
│ UTF-8 MB4 para caracteres especiais                        │
│ Backup automático possível                                 │
└────────────────────────────────────────────────────────────┘
```

---

## 📞 PRÓXIMAS ETAPAS

1. **Criar banco:** Copie `esic_schema.sql` e execute
2. **Verificar:** `SHOW TABLES;` deve listar 7 tabelas
3. **Inserir dados:** Usuários, órgãos, categorias iniciais
4. **Conectar:** Configure `.env` com credenciais
5. **Testar:** Execute `php test-db.php`

---

**Última atualização: 27 de Outubro de 2025**
**Banco de Dados: Documentado** ✅
