# 🔧 CORREÇÃO DE ERROS - AdminController.php

## 🔴 Problemas Detectados (Linha 51, Coluna 32)

### Erro Principal: Namespace Mismatch

**Arquivo:** `app/controllers/AdminController.php`
**Linha:** 51, Coluna 32
**Código:** `$pedidoModel = new Pedido();`

**Problema:**
- A classe `Pedido` está definida com `namespace App\Models;`
- Mas o controller tenta usar `new Pedido()` sem namespace
- Resultado: Classe não encontrada em runtime

**Solução:** Adicionar statements `use` no topo do arquivo ✅ (JÁ FEITO)

---

## 🟡 Problemas Secundários: Métodos Indefinidos

Os modelos herdam de `BaseModel` que possui esses métodos:

| Método em BaseModel | Método usado no Controller | Status |
|-------------------|---------------------------|--------|
| `find($id)` | `findById($id)` | ❌ Renomear |
| `all()` | `findAll()` | ❌ Renomear |
| Não existe | `findAllWithPagination()` | ❌ Criar |
| Não existe | `count()` | ❌ Criar |
| Não existe | `getRecent()` | ❌ Criar |
| Não existe | `getPedidosPrazoVencendo()` | ❌ Criar |

---

## ✅ SOLUÇÃO COMPLETA

### Opção 1: Corrigir os nomes de método no BaseModel

**Arquivo:** `app/models/BaseModel.php`

Adicionar aliases:

```php
// Adicionar estes métodos ao BaseModel:

public function findById($id)
{
    return $this->find($id);
}

public function findAll($filters = [], $orderBy = null, $limit = null)
{
    $sql = "SELECT * FROM {$this->table}";

    if (!empty($filters)) {
        $conditions = [];
        $params = [];

        foreach ($filters as $column => $value) {
            $conditions[] = "$column = ?";
            $params[] = $value;
        }

        $sql .= " WHERE " . implode(" AND ", $conditions);
    } else {
        $params = [];
    }

    if ($orderBy) {
        $sql .= " ORDER BY $orderBy";
    }

    if ($limit) {
        $sql .= " LIMIT $limit";
    }

    return $this->db->fetchAll($sql, $params);
}

public function count($filters = [])
{
    $sql = "SELECT COUNT(*) as total FROM {$this->table}";
    $params = [];

    if (!empty($filters)) {
        $conditions = [];

        foreach ($filters as $column => $value) {
            if (is_array($value)) {
                // Para múltiplos valores (IN clause)
                $placeholders = implode(',', array_fill(0, count($value), '?'));
                $conditions[] = "$column IN ($placeholders)";
                $params = array_merge($params, $value);
            } else {
                $conditions[] = "$column = ?";
                $params[] = $value;
            }
        }

        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $result = $this->db->fetch($sql, $params);
    return $result['total'] ?? 0;
}

public function findAllWithPagination($filters = [], $page = 1, $limit = 25)
{
    $offset = ($page - 1) * $limit;

    $sql = "SELECT * FROM {$this->table}";
    $params = [];

    if (!empty($filters)) {
        $conditions = [];

        foreach ($filters as $column => $value) {
            if (is_array($value)) {
                $placeholders = implode(',', array_fill(0, count($value), '?'));
                $conditions[] = "$column IN ($placeholders)";
                $params = array_merge($params, $value);
            } else {
                $conditions[] = "$column = ?";
                $params[] = $value;
            }
        }

        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $sql .= " LIMIT $limit OFFSET $offset";

    return $this->db->fetchAll($sql, $params);
}
```

### Opção 2: Adicionar métodos específicos no modelo Pedido

**Arquivo:** `app/models/Pedido.php`

```php
public function getRecent($limit = 10)
{
    $sql = "SELECT * FROM {$this->table}
            ORDER BY created_at DESC
            LIMIT ?";
    return $this->db->fetchAll($sql, [$limit]);
}

public function getPedidosPrazoVencendo($dias = 3)
{
    $sql = "SELECT * FROM {$this->table}
            WHERE status IN ('aguardando', 'em_analise')
            AND DATE_ADD(created_at, INTERVAL CAST(SUBSTRING_INDEX(prazo_atendimento, ' ', 1) AS UNSIGNED) DAY)
                <= DATE_ADD(NOW(), INTERVAL ? DAY)
            AND DATE_ADD(created_at, INTERVAL CAST(SUBSTRING_INDEX(prazo_atendimento, ' ', 1) AS UNSIGNED) DAY)
                > NOW()
            ORDER BY prazo_atendimento ASC";
    return $this->db->fetchAll($sql, [$dias]);
}
```

---

## 📋 AÇÕES RECOMENDADAS

### ✅ Ação 1: Verificar uso no Controller

Todos os métodos usados em `AdminController.php`:

- `Pedido::findById()` → Usar `Pedido::find()`
- `Pedido::findAll()` → Implementar em BaseModel ou Pedido
- `Pedido::findAllWithPagination()` → Implementar em BaseModel
- `Pedido::count()` → Implementar em BaseModel
- `Pedido::getRecent()` → Implementar em Pedido
- `Pedido::getPedidosPrazoVencendo()` → Implementar em Pedido
- `Recurso::findAll()` → Implementar em BaseModel
- `Recurso::findAllWithPagination()` → Implementar em BaseModel
- `Recurso::findById()` → Usar `Recurso::find()`
- `Usuario::findByEmail()` → Implementar em Usuario
- `Usuario::findAll()` → Implementar em BaseModel
- `Usuario::findById()` → Usar `Usuario::find()`

### ✅ Ação 2: Usar Database diretamente

Alternativa: Usar `Database` diretamente em alguns métodos:

```php
private function getPedidoTimeline($pedidoId)
{
    $db = Database::getInstance();
    $sql = "SELECT
                h.acao,
                h.observacoes,
                h.created_at,
                u.nome as usuario_nome
            FROM pedido_historico h
            LEFT JOIN usuarios u ON h.usuario_id = u.id
            WHERE h.pedido_id = ?
            ORDER BY h.created_at DESC";

    return $db->fetchAll($sql, [$pedidoId]);
}
```

---

## 🚀 PRÓXIMAS ETAPAS

1. **Expandir BaseModel** com métodos genéricos
2. **Adicionar métodos específicos** em cada modelo
3. **Testar AdminController** completamente
4. **Verificar outros controllers** para o mesmo padrão

---

## 📚 REFERÊNCIA RÁPIDA

```php
// ANTES (Errado)
$pedido = $pedidoModel->findById($id);
$usuarios = $usuarioModel->findAll();

// DEPOIS (Correto com BaseModel)
$pedido = $pedidoModel->find($id);
$usuarios = $usuarioModel->all();

// OU COM NOVOS ALIASES
$pedido = $pedidoModel->findById($id);  // Chama find()
$usuarios = $usuarioModel->findAll();    // Com filtros
```

---

**Status:** Análise Completa ✅
**Próximo:** Implementar solução
