<?php
require_once 'app/config/Database.php';

$db = Database::getInstance();
$pdo = $db->getConnection();

echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>Corrigir ENUM Status</title>";
echo "<style>body{font-family:Arial;padding:20px;}h2{background:#333;color:white;padding:10px;}pre{background:#f5f5f5;padding:10px;border-left:4px solid #4CAF50;}</style></head><body>";

echo "<h1>Correção do ENUM da coluna status</h1>";

echo "<h2>Status ATUAL do ENUM:</h2>";
$stmt = $pdo->query("SHOW COLUMNS FROM pedidos WHERE Field = 'status'");
$column = $stmt->fetch(PDO::FETCH_ASSOC);
echo "<pre>";
print_r($column);
echo "</pre>";

if (!isset($_GET['executar'])) {
    echo "<div style='background:#fff3cd;padding:15px;border:2px solid #ffc107;margin:20px 0;'>";
    echo "<h3>⚠️ ATENÇÃO!</h3>";
    echo "<p>Isso vai <strong>ALTERAR a estrutura da tabela pedidos</strong>.</p>";
    echo "<p>O ENUM atual é: <code>" . htmlspecialchars($column['Type']) . "</code></p>";
    echo "<p>Será adicionado o valor <strong>'respondido'</strong> à lista.</p>";
    echo "</div>";
    echo "<p><a href='?executar=1' style='padding:15px 30px;background:#4CAF50;color:white;text-decoration:none;font-size:18px;border-radius:5px;display:inline-block;'>✓ EXECUTAR CORREÇÃO</a></p>";
} else {
    echo "<h2>Executando ALTER TABLE...</h2>";

    try {
        // ALTER TABLE para adicionar 'respondido' ao ENUM
        $sql = "ALTER TABLE pedidos
                MODIFY COLUMN status
                ENUM('pendente','em_andamento','atendido','negado','recurso','respondido')
                DEFAULT 'pendente'";

        echo "<p>SQL: <code>" . htmlspecialchars($sql) . "</code></p>";

        $pdo->exec($sql);

        echo "<div style='background:#d4edda;padding:15px;border:2px solid #28a745;margin:20px 0;'>";
        echo "<h3>✓ SUCESSO!</h3>";
        echo "<p>ENUM alterado com sucesso!</p>";
        echo "</div>";

        // Verificar nova estrutura
        $stmt = $pdo->query("SHOW COLUMNS FROM pedidos WHERE Field = 'status'");
        $newColumn = $stmt->fetch(PDO::FETCH_ASSOC);

        echo "<h2>ENUM ATUALIZADO:</h2>";
        echo "<pre>";
        print_r($newColumn);
        echo "</pre>";

        // Testar UPDATE
        echo "<h2>Teste de UPDATE:</h2>";
        $stmt = $pdo->query("SELECT id FROM pedidos LIMIT 1");
        $pedido = $stmt->fetch();
        $id = $pedido['id'];

        $pdo->exec("UPDATE pedidos SET status = 'respondido' WHERE id = {$id}");

        $stmt = $pdo->query("SELECT status FROM pedidos WHERE id = {$id}");
        $check = $stmt->fetch();

        echo "<p>Status após UPDATE: <strong style='font-size:20px;color:" .
            ($check['status'] === 'respondido' ? 'green' : 'red') . "'>" .
            $check['status'] . "</strong></p>";

        if ($check['status'] === 'respondido') {
            echo "<div style='background:#d4edda;padding:15px;border:2px solid #28a745;'>";
            echo "<h3>🎉 PROBLEMA RESOLVIDO!</h3>";
            echo "<p>Agora o status 'respondido' funciona corretamente!</p>";
            echo "</div>";
        }
    } catch (PDOException $e) {
        echo "<div style='background:#f8d7da;padding:15px;border:2px solid #dc3545;'>";
        echo "<h3>❌ ERRO!</h3>";
        echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
        echo "</div>";
    }
}

echo "</body></html>";
