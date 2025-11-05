<?php
require_once 'app/config/Database.php';

$db = Database::getInstance();
$pdo = $db->getConnection();

echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>Diagnóstico Tabela Pedidos</title>";
echo "<style>
    body { font-family: Arial; padding: 20px; }
    h2 { background: #2c3e50; color: white; padding: 10px; }
    .box { background: #ecf0f1; padding: 15px; margin: 10px 0; border-left: 4px solid #3498db; }
    .error { border-left-color: #e74c3c; background: #fadbd8; }
    .success { border-left-color: #27ae60; background: #d5f4e6; }
    pre { background: white; padding: 10px; overflow: auto; }
    table { border-collapse: collapse; width: 100%; margin: 10px 0; }
    th, td { border: 1px solid #bdc3c7; padding: 8px; text-align: left; }
    th { background: #34495e; color: white; }
</style></head><body>";

echo "<h1>🔍 Diagnóstico Completo - Tabela Pedidos</h1>";

// 1. SHOW CREATE TABLE
echo "<h2>1. Estrutura Completa da Tabela (CREATE TABLE)</h2>";
try {
    $stmt = $pdo->query("SHOW CREATE TABLE pedidos");
    $create = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<pre>" . htmlspecialchars($create['Create Table']) . "</pre>";
} catch (Exception $e) {
    echo "<div class='box error'>Erro: " . $e->getMessage() . "</div>";
}

// 2. DESCRIBE detalhado
echo "<h2>2. Descrição Detalhada das Colunas</h2>";
try {
    $stmt = $pdo->query("DESCRIBE pedidos");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    foreach ($columns as $col) {
        $highlight = $col['Field'] === 'status' ? ' style="background: yellow; font-weight: bold;"' : '';
        echo "<tr{$highlight}>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>" . ($col['Default'] ?? 'NULL') . "</td>";
        echo "<td>{$col['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (Exception $e) {
    echo "<div class='box error'>Erro: " . $e->getMessage() . "</div>";
}

// 3. Valor atual do status
echo "<h2>3. Valores Atuais da Coluna Status</h2>";
try {
    $stmt = $pdo->query("SELECT id, protocolo, status, CHAR_LENGTH(status) as len, HEX(status) as hex FROM pedidos");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table>";
    echo "<tr><th>ID</th><th>Protocolo</th><th>Status (Display)</th><th>Length</th><th>HEX</th></tr>";
    foreach ($rows as $row) {
        $statusDisplay = $row['status'] === null ? '<em>NULL</em>' : ($row['status'] === '' ? '<em>VAZIO</em>' : htmlspecialchars($row['status']));
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['protocolo']}</td>";
        echo "<td style='background: yellow;'>{$statusDisplay}</td>";
        echo "<td>{$row['len']}</td>";
        echo "<td>{$row['hex']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (Exception $e) {
    echo "<div class='box error'>Erro: " . $e->getMessage() . "</div>";
}

// 4. Teste de UPDATE direto
echo "<h2>4. Teste de UPDATE Direto</h2>";
if (!isset($_POST['testar'])) {
    echo '<form method="POST">';
    echo '<input type="hidden" name="testar" value="1">';
    echo '<button type="submit" style="padding: 10px 20px; background: #27ae60; color: white; border: none; cursor: pointer; font-size: 16px;">Executar Teste de UPDATE</button>';
    echo '</form>';
} else {
    try {
        // Pegar primeiro pedido
        $stmt = $pdo->query("SELECT id, protocolo, status FROM pedidos LIMIT 1");
        $pedido = $stmt->fetch(PDO::FETCH_ASSOC);
        $id = $pedido['id'];

        echo "<div class='box'>Testando no pedido ID: {$id} | Protocolo: {$pedido['protocolo']}</div>";
        echo "<div class='box'>Status ANTES: " . ($pedido['status'] ?: '<em>vazio</em>') . "</div>";

        // UPDATE direto (SEM transaction, SEM prepared statement)
        $sql = "UPDATE pedidos SET status = 'respondido' WHERE id = {$id}";
        echo "<div class='box'>Query: <code>{$sql}</code></div>";

        $affectedRows = $pdo->exec($sql);
        echo "<div class='box success'>✓ Linhas afetadas: {$affectedRows}</div>";

        // Verificar IMEDIATAMENTE
        $stmt = $pdo->query("SELECT status, CHAR_LENGTH(status) as len, HEX(status) as hex FROM pedidos WHERE id = {$id}");
        $check = $stmt->fetch(PDO::FETCH_ASSOC);

        echo "<div class='box " . ($check['status'] === 'respondido' ? 'success' : 'error') . "'>";
        echo "Status DEPOIS: " . ($check['status'] ?: '<em>vazio</em>') . "<br>";
        echo "Length: {$check['len']}<br>";
        echo "HEX: {$check['hex']}";
        echo "</div>";

        // Verificar se tem algum DEFAULT ou trigger resetando
        if ($check['status'] !== 'respondido') {
            echo "<div class='box error'><strong>❌ PROBLEMA CONFIRMADO!</strong><br>";
            echo "O UPDATE foi executado mas o valor NÃO foi salvo corretamente.<br>";
            echo "Isso indica que há algo resetando o valor (TRIGGER, DEFAULT, ou CONSTRAINT).</div>";
        } else {
            echo "<div class='box success'><strong>✓ UPDATE FUNCIONOU!</strong><br>";
            echo "O status foi salvo corretamente. O problema pode estar no PHP.</div>";
        }
    } catch (Exception $e) {
        echo "<div class='box error'>ERRO: " . $e->getMessage() . "</div>";
    }
}

echo "<hr>";
echo "<p><a href='admin-pedidos.php' style='padding: 10px; background: #3498db; color: white; text-decoration: none;'>← Voltar para Admin</a></p>";
echo "</body></html>";
