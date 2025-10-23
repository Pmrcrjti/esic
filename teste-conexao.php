<?php
require_once 'app/config/Database.php';

$db = Database::getInstance();
$pdo = $db->getConnection();

echo "Banco conectado: ";
$result = $pdo->query('SELECT DATABASE()')->fetch();
echo $result[0] . "\n";

echo "Colunas da tabela usuarios:\n";
$cols = $pdo->query('SHOW COLUMNS FROM usuarios')->fetchAll(PDO::FETCH_ASSOC);
foreach ($cols as $col) {
    echo "- " . $col['Field'] . " (" . $col['Type'] . ")\n";
}
