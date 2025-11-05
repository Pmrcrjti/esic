<?php
require_once 'app/config/Database.php';

$db = Database::getInstance();
$pdo = $db->getConnection();

header('Content-Type: application/json; charset=utf-8');

// Verificar se o registro existe
$stmt = $pdo->query("SELECT COUNT(*) as total FROM pedidos WHERE id = 1");
$count = $stmt->fetch(PDO::FETCH_ASSOC);

// Pegar dados completos
$stmt = $pdo->query("SELECT * FROM pedidos WHERE id = 1");
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

// Testar UPDATE simples
$before = $pdo->query("SELECT status FROM pedidos WHERE id = 1")->fetch();

$sql = "UPDATE pedidos SET status = 'respondido' WHERE id = 1";
$affected = $pdo->exec($sql);

$after = $pdo->query("SELECT status FROM pedidos WHERE id = 1")->fetch();

echo json_encode([
    'existe' => $count['total'] > 0,
    'total_registros' => $count['total'],
    'pedido_completo' => $pedido,
    'teste_update' => [
        'sql' => $sql,
        'linhas_afetadas' => $affected,
        'status_antes' => $before['status'],
        'status_depois' => $after['status']
    ],
    'sucesso' => ($after['status'] === 'respondido')
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
