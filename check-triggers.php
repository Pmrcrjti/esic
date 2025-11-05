<?php
require_once 'app/config/Database.php';

$db = Database::getInstance();
$pdo = $db->getConnection();

echo "<h1>Verificar TRIGGERS e EVENTS</h1>";
echo "<style>body { font-family: monospace; } pre { background: #f5f5f5; padding: 10px; }</style>";

echo "<h2>1. TRIGGERS na tabela pedidos:</h2>";
$stmt = $pdo->query("SHOW TRIGGERS WHERE `Table` = 'pedidos'");
$triggers = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (empty($triggers)) {
    echo "<p>Nenhum trigger encontrado</p>";
} else {
    echo "<pre>";
    print_r($triggers);
    echo "</pre>";
}

echo "<h2>2. EVENTS ativos:</h2>";
try {
    $stmt = $pdo->query("SHOW EVENTS");
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (empty($events)) {
        echo "<p>Nenhum event encontrado</p>";
    } else {
        echo "<pre>";
        print_r($events);
        echo "</pre>";
    }
} catch (Exception $e) {
    echo "<p>Erro ao buscar events: " . $e->getMessage() . "</p>";
}

echo "<h2>3. Estrutura completa da coluna status:</h2>";
$stmt = $pdo->query("SHOW FULL COLUMNS FROM pedidos WHERE Field = 'status'");
$coluna = $stmt->fetch(PDO::FETCH_ASSOC);
echo "<pre>";
print_r($coluna);
echo "</pre>";

echo "<h2>4. Teste DIRETO sem transação:</h2>";
if (!isset($_GET['testar'])) {
    echo "<p><a href='?testar=1'>Fazer teste direto (sem transaction)</a></p>";
} else {
    $stmt = $pdo->query("SELECT id FROM pedidos LIMIT 1");
    $pedido = $stmt->fetch();
    $id = $pedido['id'];

    echo "<p>Testando UPDATE direto no pedido ID: {$id}</p>";

    // UPDATE direto SEM transaction
    $stmt = $pdo->prepare("UPDATE pedidos SET status = 'respondido' WHERE id = ?");
    $stmt->execute([$id]);

    echo "<p>Linhas afetadas: " . $stmt->rowCount() . "</p>";

    // Verificar imediatamente
    $stmt = $pdo->prepare("SELECT status FROM pedidos WHERE id = ?");
    $stmt->execute([$id]);
    $result = $stmt->fetch();

    echo "<p>Status logo após UPDATE: <strong>" . ($result['status'] ?? 'NULL/VAZIO') . "</strong></p>";

    // Esperar 1 segundo e verificar de novo
    sleep(1);
    $stmt = $pdo->prepare("SELECT status FROM pedidos WHERE id = ?");
    $stmt->execute([$id]);
    $result2 = $stmt->fetch();

    echo "<p>Status 1 segundo depois: <strong>" . ($result2['status'] ?? 'NULL/VAZIO') . "</strong></p>";
}

echo "<hr><p><a href='admin-pedidos.php'>Voltar</a></p>";
