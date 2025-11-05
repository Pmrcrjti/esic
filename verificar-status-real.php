<?php
require_once 'app/config/Database.php';

header('Content-Type: application/json');

$db = Database::getInstance();
$pdo = $db->getConnection();

// Pegar status real do banco
$stmt = $pdo->query("
    SELECT
        id,
        protocolo,
        status,
        CHAR_LENGTH(status) as tamanho_status,
        HEX(status) as hex_status,
        status IS NULL as is_null,
        status = '' as is_empty,
        status = 'respondido' as is_respondido
    FROM pedidos
    ORDER BY id DESC
    LIMIT 1
");

$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($pedido, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
