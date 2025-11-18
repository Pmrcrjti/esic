<?php
require_once 'app/config/Database.php';

$db = Database::getInstance();
$pdo = $db->getConnection();

echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>SHOW CREATE TABLE</title>";
echo "<style>body{font-family:monospace;padding:20px;background:#f5f5f5;}pre{background:#333;color:#0f0;padding:20px;overflow-x:auto;border:2px solid #0f0;}</style></head><body>";

echo "<h1>CREATE TABLE pedidos</h1>";

$stmt = $pdo->query("SHOW CREATE TABLE pedidos");
$result = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<pre>";
echo htmlspecialchars($result['Create Table']);
echo "</pre>";

echo "</body></html>";
