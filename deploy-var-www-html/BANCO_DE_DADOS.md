# 🗄️ BANCO DE DADOS - E-SIC RIO CLARO

## 📊 Configuração Atual

### Ambiente de Desenvolvimento (Windows/Mac)

```env
DB_HOST=localhost      # Host MySQL/MariaDB
DB_NAME=esic           # Nome do banco
DB_USER=root           # Usuário (geralmente root em dev)
DB_PASS=               # Senha (vazia em dev)
DB_PORT=3306           # Porta padrão MySQL
DB_CHARSET=utf8mb4     # Codificação de caracteres
```

### Ambiente de Produção (AlmaLinux 9)

```env
DB_HOST=localhost
DB_NAME=esic_rio_claro    # Nome oficial para produção
DB_USER=esic_user         # Usuário específico (não root!)
DB_PASS=senha_forte_aqui  # Senha criptografada
DB_PORT=3306
DB_CHARSET=utf8mb4
```

---

## 🔌 Como o Sistema Acessa o Banco

### 1. Classe de Conexão

**Arquivo:** `app/config/Database.php`

```php
// Singleton Pattern
$db = Database::getInstance();
$connection = $db->getConnection();
```

### 2. Variáveis de Ambiente

O sistema lê as variáveis do arquivo `.env`:

```php
private function loadEnvironment() {
    $this->host = $_ENV['DB_HOST'] ?? 'localhost';
    $this->database = $_ENV['DB_NAME'] ?? 'esic_db';
    $this->username = $_ENV['DB_USER'] ?? 'root';
    $this->password = $_ENV['DB_PASS'] ?? '';
    // ...
}
```

### 3. PDO Connection (Seguro)

```php
$dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->database}";

$this->connection = new PDO(
    $dsn,
    $this->username,
    $this->password,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false, // Prepared Statements
    ]
);
```

---

## 📁 Estrutura do Banco

### Tabelas Principais

```sql
-- Tabela de Usuários
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('cidadao', 'funcionario', 'administrador') DEFAULT 'cidadao',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de Pedidos (Lei de Acesso à Informação)
CREATE TABLE pedidos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT,
    status ENUM('enviado', 'aguardando', 'em_analise', 'respondido') DEFAULT 'enviado',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);
```

---

## 🔍 Verificar Conexão

### Via Windows (XAMPP)

```bash
# Abrir MySQL Command Line
# Ou via terminal:
mysql -u root -e "SHOW DATABASES;"

# Conectar ao banco
mysql -u root -e "USE esic; SHOW TABLES;"
```

### Via Terminal

```bash
# Testar conexão
php -r "require 'app/config/Database.php'; $db = Database::getInstance(); echo 'Conectado!'"

# Ou criar arquivo teste
nano test-db.php
```

**Conteúdo de test-db.php:**

```php
<?php
require_once 'app/config/Database.php';

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();

    // Testar query
    $result = $db->selectOne("SELECT DATABASE() as db_name");
    echo "✅ Conectado ao banco: " . $result['db_name'];

} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage();
}
?>
```

Executar:
```bash
php test-db.php
```

---

## 💾 Métodos de Acesso do Sistema

### Query Builder (Recomendado)

```php
// Buscar todos os pedidos
$pedidos = QueryBuilder::table('pedidos')
    ->where('status', 'respondido')
    ->orderBy('created_at', 'DESC')
    ->get();

// Buscar usuário específico
$usuario = QueryBuilder::table('usuarios')
    ->where('email', $_SESSION['user_email'])
    ->first();

// Contar pedidos
$total = QueryBuilder::table('pedidos')
    ->where('status', 'enviado')
    ->count();
```

### Query Direta (Quando necessário)

```php
// Usando prepared statements (seguro)
$stmt = $db->query(
    "SELECT * FROM pedidos WHERE usuario_id = ? AND status = ?",
    [$user_id, 'respondido']
);
$results = $stmt->fetchAll();

// Ou com named parameters
$results = $db->select(
    "SELECT * FROM pedidos WHERE usuario_id = :uid AND status = :status",
    [':uid' => $user_id, ':status' => 'respondido']
);
```

### Métodos Disponíveis

```php
$db = Database::getInstance();

// SELECT - retorna array com todos os resultados
$all = $db->select("SELECT * FROM pedidos");

// SELECT ONE - retorna primeiro resultado
$one = $db->selectOne("SELECT * FROM pedidos WHERE id = ?", [$id]);

// INSERT - retorna ID inserido
$newId = $db->insert(
    "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)",
    [$name, $email, $hashedPassword, 'cidadao']
);

// UPDATE/DELETE - retorna número de linhas afetadas
$affected = $db->execute(
    "UPDATE pedidos SET status = ? WHERE id = ?",
    ['respondido', $id]
);
```

---

## 🔐 Segurança

### ✅ Protegido Contra

- **SQL Injection**: Usa Prepared Statements
- **Senha do root**: Não exposta em arquivos
- **Arquivo .env**: Gitignore protege
- **Erro em produção**: Mensagens genéricas

### ⚠️ Boas Práticas

```php
// ✅ CORRETO - Prepared Statement
$result = $db->select(
    "SELECT * FROM usuarios WHERE email = ?",
    [$email]
);

// ❌ ERRADO - SQL Injection
$result = $db->select(
    "SELECT * FROM usuarios WHERE email = '$email'"
);

// ✅ CORRETO - Usar senhas hash
$senha_hash = password_hash($senha, PASSWORD_BCRYPT);

// ❌ ERRADO - Armazenar senha em texto
$senha_texto = $senha;
```

---

## 📊 Importar/Exportar Banco

### Exportar (Backup)

```bash
# Exportar todo o banco
mysqldump -u root esic > backup-esic.sql

# Exportar com compressão
mysqldump -u root esic | gzip > backup-esic.sql.gz

# Exportar com produção
mysqldump -u esic_user -p esic_rio_claro > backup-prod.sql
```

### Importar

```bash
# Importar banco
mysql -u root -e "CREATE DATABASE esic;"
mysql -u root esic < backup-esic.sql

# Ou em produção
mysql -u esic_user -p esic_rio_claro < backup-prod.sql
```

---

## 🔄 Migração Windows → Mac → Produção

### Passo 1: Exportar do Windows

```bash
# No Windows
mysqldump -u root esic > esic-backup.sql
```

### Passo 2: Transferir Arquivo

```bash
# Copiar para Mac/Produção
scp esic-backup.sql usuario@seu-servidor:/tmp/
```

### Passo 3: Importar no Alvo

```bash
# No Mac/Produção
mysql -u esic_user -p esic_rio_claro < /tmp/esic-backup.sql
```

---

## 🐛 Troubleshooting

### Erro: "Connection Refused"

```bash
# Verificar se MySQL está rodando
systemctl status mariadb   # Linux
brew services list | grep mysql  # Mac
# Ou via XAMPP Control Panel (Windows)

# Iniciar MySQL
systemctl start mariadb    # Linux
mysql.server start         # Mac
```

### Erro: "Access Denied for user 'root'@'localhost'"

```bash
# Verificar credenciais em .env
cat .env | grep DB_

# Testar conexão manual
mysql -u root -p
# (deixe senha vazia ou use a correta)
```

### Erro: "No Such File or Directory: esic"

```bash
# Banco não existe
mysql -u root -e "SHOW DATABASES;"

# Criar banco
mysql -u root -e "CREATE DATABASE esic;"
```

---

## 📈 Performance

### Índices Recomendados

```sql
-- Índice em email (busca rápida)
CREATE INDEX idx_usuarios_email ON usuarios(email);

-- Índice em user_id de pedidos
CREATE INDEX idx_pedidos_usuario ON pedidos(usuario_id);

-- Índice em status
CREATE INDEX idx_pedidos_status ON pedidos(status);
```

### Verificar Índices

```sql
-- Ver índices de uma tabela
SHOW INDEXES FROM usuarios;
SHOW INDEXES FROM pedidos;
```

---

## 🆘 Comandos Úteis

```bash
# Conectar ao banco
mysql -u root -e "USE esic; SELECT COUNT(*) FROM usuarios;"

# Ver usuários criados
mysql -u root -e "SELECT User, Host FROM mysql.user;"

# Ver tamanho do banco
mysql -u root -e "SELECT table_schema, ROUND(SUM(data_length+index_length)/1024/1024,2) FROM information_schema.tables GROUP BY table_schema;"

# Fazer backup automático
mysqldump -u root --all-databases > full-backup.sql

# Restaurar
mysql -u root < full-backup.sql
```

---

## 📋 Resumo

```
┌─────────────────────────────────────────┐
│  BANCO DE DADOS - E-SIC RIO CLARO       │
├─────────────────────────────────────────┤
│ Engine: MySQL/MariaDB                   │
│ Charset: UTF-8 MB4                      │
│ Conexão: PDO (Segura)                   │
│ Prepared Statements: Sim                │
│ Transações: Suportadas                  │
│ Query Builder: Disponível               │
│ Dev: esic (root, sem senha)             │
│ Prod: esic_rio_claro (esic_user)        │
└─────────────────────────────────────────┘
```

---

**Última atualização: 27 de Outubro de 2025**
**Banco de Dados: Pronto** ✅
