<?php
require_once 'app/config/Database.php';

header('Content-Type: text/html; charset=utf-8');

$db = Database::getInstance();
$pdo = $db->getConnection();

echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>Debug Direto</title>";
echo "<style>body{font-family:monospace;padding:20px;line-height:1.6;} .box{background:#f5f5f5;padding:15px;margin:10px 0;border-left:4px solid #007bff;} .success{border-left-color:#28a745;background:#d4edda;} .error{border-left-color:#dc3545;background:#f8d7da;} code{background:#333;color:#0f0;padding:2px 5px;}</style>";
echo "</head><body>";

echo "<h1>🔍 Debug Direto - Passo a Passo</h1>";

// Pegar primeiro pedido
$stmt = $pdo->query("SELECT id, protocolo, status FROM pedidos LIMIT 1");
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    echo "<div class='box error'>Nenhum pedido encontrado!</div>";
    exit;
}

echo "<div class='box'>";
echo "<h2>Pedido Selecionado:</h2>";
echo "ID: <strong>{$pedido['id']}</strong><br>";
echo "Protocolo: <strong>{$pedido['protocolo']}</strong><br>";
echo "Status INICIAL: <code>" . ($pedido['status'] ?: 'VAZIO') . "</code>";
echo "</div>";

// PASSO 1: UPDATE direto sem transação
echo "<h2>PASSO 1: UPDATE Simples (sem transação)</h2>";
$sql = "UPDATE pedidos SET status = 'respondido', updated_at = NOW() WHERE id = {$pedido['id']}";
echo "<div class='box'>";
echo "SQL: <code>{$sql}</code><br>";
$affected = $pdo->exec($sql);
echo "Linhas afetadas: <strong>{$affected}</strong>";
echo "</div>";

// Verificar imediatamente
$stmt = $pdo->query("SELECT status FROM pedidos WHERE id = {$pedido['id']}");
$check1 = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<div class='box " . ($check1['status'] === 'respondido' ? 'success' : 'error') . "'>";
echo "Status após UPDATE: <code style='font-size:20px;font-weight:bold;'>" . ($check1['status'] ?: 'VAZIO!!!') . "</code>";
echo "</div>";

if ($check1['status'] === 'respondido') {
    echo "<div class='box success'><strong>✓ FUNCIONOU!</strong> O problema NÃO é o UPDATE em si.</div>";
} else {
    echo "<div class='box error'><strong>❌ FALHOU!</strong> O UPDATE não está funcionando nem sem transação!</div>";

    // Investigar mais
    echo "<h2>Investigação Adicional:</h2>";

    // Verificar ENUM
    $stmt = $pdo->query("SHOW COLUMNS FROM pedidos WHERE Field = 'status'");
    $col = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<div class='box'>";
    echo "<strong>Tipo da coluna:</strong><br>";
    echo "<code>{$col['Type']}</code>";
    echo "</div>";

    // Verificar triggers
    $stmt = $pdo->query("SHOW TRIGGERS WHERE `Table` = 'pedidos'");
    $triggers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<div class='box'>";
    echo "<strong>Triggers encontrados:</strong> " . count($triggers) . "<br>";
    if (count($triggers) > 0) {
        foreach ($triggers as $t) {
            echo "- {$t['Trigger']} ({$t['Timing']} {$t['Event']})<br>";
        }
    }
    echo "</div>";

    // Tentar com valor diferente
    echo "<h3>Teste com 'em_analise':</h3>";
    $pdo->exec("UPDATE pedidos SET status = 'em_analise' WHERE id = {$pedido['id']}");
    $stmt = $pdo->query("SELECT status FROM pedidos WHERE id = {$pedido['id']}");
    $check2 = $stmt->fetch();
    echo "<div class='box'>";
    echo "Status após UPDATE para 'em_analise': <code>" . ($check2['status'] ?: 'VAZIO') . "</code>";
    echo "</div>";

    // Tentar com 'aguardando'
    echo "<h3>Teste com 'aguardando':</h3>";
    $pdo->exec("UPDATE pedidos SET status = 'aguardando' WHERE id = {$pedido['id']}");
    $stmt = $pdo->query("SELECT status FROM pedidos WHERE id = {$pedido['id']}");
    $check3 = $stmt->fetch();
    echo "<div class='box'>";
    echo "Status após UPDATE para 'aguardando': <code>" . ($check3['status'] ?: 'VAZIO') . "</code>";
    echo "</div>";
}

// PASSO 2: Testar com transação (como o código real)
echo "<h2>PASSO 2: UPDATE com Transação</h2>";
$pdo->beginTransaction();
echo "<div class='box'>Transação iniciada...</div>";

$stmt = $pdo->prepare("UPDATE pedidos SET status = :status, updated_at = NOW() WHERE id = :id");
$result = $stmt->execute([':status' => 'respondido', ':id' => $pedido['id']]);
$affected = $stmt->rowCount();

echo "<div class='box'>";
echo "Execute result: <code>" . ($result ? 'true' : 'false') . "</code><br>";
echo "Linhas afetadas: <strong>{$affected}</strong>";
echo "</div>";

// Verificar ANTES do commit
$stmt = $pdo->query("SELECT status FROM pedidos WHERE id = {$pedido['id']}");
$checkBeforeCommit = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<div class='box " . ($checkBeforeCommit['status'] === 'respondido' ? 'success' : 'error') . "'>";
echo "Status ANTES do commit: <code>" . ($checkBeforeCommit['status'] ?: 'VAZIO!!!') . "</code>";
echo "</div>";

$pdo->commit();
echo "<div class='box'>Transação commitada...</div>";

// Verificar DEPOIS do commit
$stmt = $pdo->query("SELECT status FROM pedidos WHERE id = {$pedido['id']}");
$checkAfterCommit = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<div class='box " . ($checkAfterCommit['status'] === 'respondido' ? 'success' : 'error') . "'>";
echo "Status DEPOIS do commit: <code>" . ($checkAfterCommit['status'] ?: 'VAZIO!!!') . "</code>";
echo "</div>";

// RESUMO
echo "<h2>📊 RESUMO:</h2>";
echo "<div class='box'>";
echo "UPDATE simples: " . ($check1['status'] === 'respondido' ? '✓ OK' : '❌ FALHOU') . "<br>";
echo "UPDATE com transação (antes commit): " . ($checkBeforeCommit['status'] === 'respondido' ? '✓ OK' : '❌ FALHOU') . "<br>";
echo "UPDATE com transação (depois commit): " . ($checkAfterCommit['status'] === 'respondido' ? '✓ OK' : '❌ FALHOU') . "<br>";
echo "</div>";

echo "</body></html>";
