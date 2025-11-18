<?php
require_once 'app/config/Database.php';

$db = Database::getInstance();
$pdo = $db->getConnection();

echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>Verificar Triggers</title>";
echo "<style>body{font-family:monospace;padding:20px;}h2{background:#333;color:white;padding:10px;}pre{background:#f5f5f5;padding:10px;}</style></head><body>";

echo "<h1>Verificação de TRIGGERS e CONSTRAINTS</h1>";

// 1. TRIGGERS
echo "<h2>1. TRIGGERS na tabela pedidos:</h2>";
$stmt = $pdo->query("SHOW TRIGGERS WHERE `Table` = 'pedidos'");
$triggers = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (empty($triggers)) {
    echo "<p style='color:green;'>✓ Nenhum trigger encontrado</p>";
} else {
    echo "<p style='color:red;font-weight:bold;'>❌ TRIGGERS ENCONTRADOS:</p>";
    foreach ($triggers as $trigger) {
        echo "<pre>";
        print_r($trigger);
        echo "</pre>";

        // Mostrar definição completa do trigger
        $stmt2 = $pdo->prepare("SHOW CREATE TRIGGER " . $trigger['Trigger']);
        $stmt2->execute();
        $def = $stmt2->fetch(PDO::FETCH_ASSOC);
        echo "<h3>Definição do Trigger '{$trigger['Trigger']}':</h3>";
        echo "<pre>" . htmlspecialchars($def['SQL Original Statement']) . "</pre>";
    }
}

// 2. CHECK CONSTRAINTS (MySQL 8.0+)
echo "<h2>2. CHECK CONSTRAINTS:</h2>";
try {
    $stmt = $pdo->query("
        SELECT * FROM information_schema.CHECK_CONSTRAINTS
        WHERE CONSTRAINT_SCHEMA = DATABASE()
        AND TABLE_NAME = 'pedidos'
    ");
    $constraints = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (empty($constraints)) {
        echo "<p style='color:green;'>✓ Nenhum check constraint encontrado</p>";
    } else {
        echo "<p style='color:red;font-weight:bold;'>❌ CONSTRAINTS ENCONTRADOS:</p>";
        echo "<pre>";
        print_r($constraints);
        echo "</pre>";
    }
} catch (Exception $e) {
    echo "<p>Versão do MySQL pode não suportar CHECK CONSTRAINTS</p>";
}

// 3. SHOW CREATE TABLE completo
echo "<h2>3. CREATE TABLE completo:</h2>";
$stmt = $pdo->query("SHOW CREATE TABLE pedidos");
$create = $stmt->fetch(PDO::FETCH_ASSOC);
echo "<pre>" . htmlspecialchars($create['Create Table']) . "</pre>";

// 4. Teste de UPDATE SIMPLES
echo "<h2>4. Teste UPDATE Simples (fora de transação):</h2>";
if (!isset($_GET['testar'])) {
    echo "<p><a href='?testar=1' style='padding:10px;background:blue;color:white;text-decoration:none;'>Executar Teste</a></p>";
} else {
    $stmt = $pdo->query("SELECT id, status FROM pedidos LIMIT 1");
    $pedido = $stmt->fetch();
    $id = $pedido['id'];

    echo "<p>Pedido ID: {$id}, Status ANTES: <strong>" . ($pedido['status'] ?: 'vazio') . "</strong></p>";

    // UPDATE simples
    $sql = "UPDATE pedidos SET status = 'respondido' WHERE id = {$id}";
    echo "<p>Executando: <code>{$sql}</code></p>";

    $affected = $pdo->exec($sql);
    echo "<p>Linhas afetadas: {$affected}</p>";

    // SELECT imediato
    $stmt = $pdo->query("SELECT status FROM pedidos WHERE id = {$id}");
    $check = $stmt->fetch();

    echo "<p>Status IMEDIATAMENTE APÓS: <strong style='font-size:20px;color:" .
        ($check['status'] === 'respondido' ? 'green' : 'red') . "'>" .
        ($check['status'] ?: 'VAZIO!!!') . "</strong></p>";

    if ($check['status'] !== 'respondido') {
        echo "<div style='background:#ffcccc;padding:15px;border:2px solid red;'>";
        echo "<h3>❌ PROBLEMA CONFIRMADO!</h3>";
        echo "<p>O UPDATE foi executado mas o valor NÃO permaneceu no banco.</p>";
        echo "<p>Isso indica que há um <strong>TRIGGER BEFORE/AFTER UPDATE</strong> resetando o valor!</p>";
        echo "</div>";
    }
}

echo "</body></html>";
