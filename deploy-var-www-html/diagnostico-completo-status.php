<?php
require_once 'app/config/Database.php';

$db = Database::getInstance();
$pdo = $db->getConnection();

header('Content-Type: text/html; charset=utf-8');

echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>Diagnóstico Completo</title>";
echo "<style>
body{font-family:monospace;padding:20px;background:#f5f5f5;}
h2{background:#333;color:white;padding:10px;margin-top:30px;}
.success{background:#d4edda;padding:15px;border:2px solid #28a745;margin:10px 0;}
.error{background:#f8d7da;padding:15px;border:2px solid #dc3545;margin:10px 0;}
.warning{background:#fff3cd;padding:15px;border:2px solid #ffc107;margin:10px 0;}
pre{background:white;padding:10px;border-left:4px solid #007bff;overflow-x:auto;}
table{border-collapse:collapse;width:100%;background:white;margin:10px 0;}
th,td{border:1px solid #ddd;padding:8px;text-align:left;}
th{background:#333;color:white;}
</style></head><body>";

echo "<h1>🔍 Diagnóstico Completo do Status</h1>";

// 1. Verificar estrutura atual
echo "<h2>1. Estrutura Atual da Coluna Status</h2>";
$stmt = $pdo->query("SHOW COLUMNS FROM pedidos WHERE Field = 'status'");
$column = $stmt->fetch(PDO::FETCH_ASSOC);
echo "<table>";
foreach ($column as $key => $value) {
    echo "<tr><th>" . htmlspecialchars($key) . "</th><td>" . htmlspecialchars($value) . "</td></tr>";
}
echo "</table>";

// Extrair valores do ENUM
preg_match("/^enum\((.+)\)$/", $column['Type'], $matches);
$enumValues = str_getcsv($matches[1], ',', "'");
echo "<div class='warning'>";
echo "<strong>Valores permitidos no ENUM atual:</strong><br>";
echo implode(', ', array_map(function ($v) {
    return "<code>$v</code>";
}, $enumValues));
echo "</div>";

// 2. Verificar valores corretos
$valoresCorretos = ['aguardando', 'em_analise', 'respondido', 'negado', 'prorrogado'];
echo "<div class='success'>";
echo "<strong>Valores corretos (conforme create_pedidos_table.sql):</strong><br>";
echo implode(', ', array_map(function ($v) {
    return "<code>$v</code>";
}, $valoresCorretos));
echo "</div>";

// 3. Comparar
$faltando = array_diff($valoresCorretos, $enumValues);
$sobrou = array_diff($enumValues, $valoresCorretos);

if (!empty($faltando) || !empty($sobrou)) {
    echo "<div class='error'>";
    echo "<strong>❌ ENUM ESTÁ INCORRETO!</strong><br>";
    if (!empty($faltando)) {
        echo "Faltando: " . implode(', ', array_map(function ($v) {
            return "<code>$v</code>";
        }, $faltando)) . "<br>";
    }
    if (!empty($sobrou)) {
        echo "Sobrando: " . implode(', ', array_map(function ($v) {
            return "<code>$v</code>";
        }, $sobrou)) . "<br>";
    }
    echo "</div>";
} else {
    echo "<div class='success'><strong>✓ ENUM está correto!</strong></div>";
}

// 4. Listar status existentes na tabela
echo "<h2>2. Status Atualmente em Uso</h2>";
$stmt = $pdo->query("SELECT status, COUNT(*) as total FROM pedidos GROUP BY status");
$statusEmUso = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "<table><tr><th>Status</th><th>Quantidade</th></tr>";
foreach ($statusEmUso as $row) {
    $statusValue = $row['status'] ?: '<em>vazio/null</em>';
    echo "<tr><td>{$statusValue}</td><td>{$row['total']}</td></tr>";
}
echo "</table>";

// 5. Botão de correção
if (!empty($faltando) || !empty($sobrou)) {
    if (!isset($_GET['corrigir'])) {
        echo "<h2>3. Correção</h2>";
        echo "<div class='warning'>";
        echo "<p>Clique abaixo para corrigir o ENUM da coluna status:</p>";
        echo "<a href='?corrigir=1' style='padding:15px 30px;background:#dc3545;color:white;text-decoration:none;font-size:16px;border-radius:5px;display:inline-block;'>⚠️ CORRIGIR ENUM AGORA</a>";
        echo "</div>";
    } else {
        echo "<h2>3. Executando Correção...</h2>";

        try {
            $sql = "ALTER TABLE pedidos MODIFY COLUMN status ENUM('aguardando','em_analise','respondido','negado','prorrogado') DEFAULT 'aguardando'";
            echo "<p>Executando SQL:</p>";
            echo "<pre>" . htmlspecialchars($sql) . "</pre>";

            $pdo->exec($sql);

            echo "<div class='success'>";
            echo "<h3>✓ ENUM CORRIGIDO COM SUCESSO!</h3>";
            echo "<p><a href='?' style='color:#007bff;'>← Voltar para verificar</a></p>";
            echo "</div>";
        } catch (PDOException $e) {
            echo "<div class='error'>";
            echo "<h3>❌ Erro ao corrigir:</h3>";
            echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
            echo "</div>";
        }
    }
}

// 6. Teste de UPDATE
echo "<h2>4. Teste de UPDATE</h2>";
if (!isset($_GET['testar'])) {
    echo "<p><a href='?testar=1' style='padding:10px 20px;background:#007bff;color:white;text-decoration:none;border-radius:5px;'>🧪 Executar Teste de UPDATE</a></p>";
} else {
    $stmt = $pdo->query("SELECT id, status FROM pedidos LIMIT 1");
    $pedido = $stmt->fetch();

    if ($pedido) {
        $id = $pedido['id'];
        $statusAntes = $pedido['status'] ?: 'vazio';

        echo "<p><strong>Pedido ID:</strong> {$id}</p>";
        echo "<p><strong>Status ANTES:</strong> <code>{$statusAntes}</code></p>";

        // UPDATE para 'respondido'
        $stmt = $pdo->prepare("UPDATE pedidos SET status = 'respondido' WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $affected = $stmt->rowCount();

        echo "<p><strong>Linhas afetadas:</strong> {$affected}</p>";

        // Verificar
        $stmt = $pdo->prepare("SELECT status FROM pedidos WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $check = $stmt->fetch();
        $statusDepois = $check['status'] ?: 'VAZIO!!!';

        if ($statusDepois === 'respondido') {
            echo "<div class='success'>";
            echo "<h3>✓ TESTE PASSOU!</h3>";
            echo "<p><strong>Status DEPOIS:</strong> <code style='font-size:18px;color:green;'>{$statusDepois}</code></p>";
            echo "<p>O UPDATE funcionou corretamente!</p>";
            echo "</div>";
        } else {
            echo "<div class='error'>";
            echo "<h3>❌ TESTE FALHOU!</h3>";
            echo "<p><strong>Status DEPOIS:</strong> <code style='font-size:18px;color:red;'>{$statusDepois}</code></p>";
            echo "<p>O valor não foi salvo corretamente!</p>";
            echo "</div>";
        }
    } else {
        echo "<p>Nenhum pedido encontrado na tabela.</p>";
    }
}

echo "</body></html>";
