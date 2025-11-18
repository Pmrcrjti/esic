<?php
header('Content-Type: application/json');
require_once 'app/config/Database.php';

$db = Database::getInstance();
$pdo = $db->getConnection();

$stmt = $pdo->query("SELECT id, protocolo, status FROM pedidos LIMIT 1");
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($pedido);
