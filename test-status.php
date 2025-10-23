<?php
require_once 'app/config/Database.php';

$db = Database::getInstance();
$pdo = $db->getConnection();

echo "<h1>Teste de Alteração de Status</h1>";

// Verificar status atual
echo "<h2>1. Status Atual:</h2>";
$stmt = $pdo->query("SELECT id, protocolo, status FROM pedidos");
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "<pre>";
print_r($pedidos);
echo "</pre>";

// Simular alteração para "respondido"
if (isset($_GET['testar']) && $_GET['testar'] == '1') {
    $pedido_id = $pedidos[0]['id'];

    echo "<h2>2. Tentando alterar para 'respondido':</h2>";

    $pdo->beginTransaction();

    $stmt = $pdo->prepare("UPDATE pedidos SET status = :status WHERE id = :id");
    $resultado = $stmt->execute([':status' => 'respondido', ':id' => $pedido_id]);

    echo "Resultado do execute: " . ($resultado ? 'TRUE' : 'FALSE') . "<br>";
    echo "Linhas afetadas: " . $stmt->rowCount() . "<br>";

    // Verificar se salvou
    $stmt = $pdo->prepare("SELECT status FROM pedidos WHERE id = :id");
    $stmt->execute([':id' => $pedido_id]);
    $verificacao = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "Status após UPDATE (dentro da transação): <strong>" . ($verificacao['status'] ?? 'NULL') . "</strong><br>";

    $pdo->commit();

    // Verificar novamente após commit
    $stmt = $pdo->prepare("SELECT status FROM pedidos WHERE id = :id");
    $stmt->execute([':id' => $pedido_id]);
    $verificacao2 = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "Status após COMMIT: <strong>" . ($verificacao2['status'] ?? 'NULL') . "</strong><br>";

    echo "<h2>3. Verificar estrutura da coluna status:</h2>";
    $stmt = $pdo->query("SHOW COLUMNS FROM pedidos LIKE 'status'");
    $coluna = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($coluna);
    echo "</pre>";

    echo "<h2>4. Todos os pedidos após alteração:</h2>";
    $stmt = $pdo->query("SELECT id, protocolo, status FROM pedidos");
    $pedidos_depois = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($pedidos_depois);
    echo "</pre>";
}

if (!isset($_GET['testar'])) {
    echo "<p><a href='?testar=1' style='padding: 10px 20px; background: blue; color: white; text-decoration: none; display: inline-block;'>Testar Alteração de Status</a></p>";
}

echo "<hr>";
echo "<p><a href='admin-pedidos.php'>Voltar para Admin Pedidos</a></p>";
