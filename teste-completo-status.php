<?php
require_once 'app/config/Database.php';

$db = Database::getInstance();
$pdo = $db->getConnection();

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Teste Completo de Status</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f5f5f5;
        }

        h2 {
            background: #333;
            color: white;
            padding: 10px;
            margin-top: 30px;
        }

        .box {
            background: white;
            padding: 15px;
            margin: 10px 0;
            border-left: 4px solid #007bff;
        }

        .error {
            border-left-color: #dc3545;
            background: #f8d7da;
        }

        .success {
            border-left-color: #28a745;
            background: #d4edda;
        }

        .warning {
            border-left-color: #ffc107;
            background: #fff3cd;
        }

        pre {
            background: #333;
            color: #0f0;
            padding: 10px;
            overflow-x: auto;
        }

        code {
            background: #333;
            color: #0f0;
            padding: 2px 5px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
            margin: 10px 0;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #333;
            color: white;
        }
    </style>
</head>

<body>
    <h1>🔍 Teste Completo de UPDATE de Status</h1>

    <?php
    // Pegar primeiro pedido
    $stmt = $pdo->query("SELECT id, protocolo, status FROM pedidos LIMIT 1");
    $pedido = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "<div class='box'>";
    echo "<h3>Pedido de Teste:</h3>";
    echo "ID: <strong>{$pedido['id']}</strong><br>";
    echo "Protocolo: <strong>{$pedido['protocolo']}</strong><br>";
    echo "Status INICIAL: <code>" . ($pedido['status'] ?: 'VAZIO') . "</code>";
    echo "</div>";

    // Testar cada status
    $statusParaTestar = [
        'aguardando',
        'em_analise',
        'respondido',
        'negado',
        'prorrogado'
    ];

    echo "<h2>Testes de UPDATE</h2>";

    foreach ($statusParaTestar as $statusTeste) {
        echo "<div class='box'>";
        echo "<h3>Testando: <code>{$statusTeste}</code></h3>";

        // UPDATE
        $sql = "UPDATE pedidos SET status = '{$statusTeste}' WHERE id = {$pedido['id']}";
        echo "SQL: <code>{$sql}</code><br>";

        $affected = $pdo->exec($sql);
        echo "Linhas afetadas: <strong>{$affected}</strong><br>";

        // Verificar
        $stmt = $pdo->query("SELECT status, HEX(status) as hex, CHAR_LENGTH(status) as len FROM pedidos WHERE id = {$pedido['id']}");
        $check = $stmt->fetch(PDO::FETCH_ASSOC);

        $passou = ($check['status'] === $statusTeste);

        echo "<br><strong>Resultado:</strong> ";
        if ($passou) {
            echo "<span style='color:green;font-size:18px;'>✓ PASSOU</span><br>";
            echo "Status no banco: <code style='background:#d4edda;padding:5px;'>{$check['status']}</code>";
        } else {
            echo "<span style='color:red;font-size:18px;'>❌ FALHOU</span><br>";
            echo "Esperado: <code>{$statusTeste}</code><br>";
            echo "Obtido: <code style='background:#f8d7da;padding:5px;'>" . ($check['status'] ?: 'VAZIO') . "</code><br>";
            echo "HEX: {$check['hex']}<br>";
            echo "Tamanho: {$check['len']} bytes";
        }

        echo "</div>";

        // Pequeno delay para não sobrecarregar
        usleep(100000); // 0.1 segundo
    }

    // VERIFICAR ESTRUTURA
    echo "<h2>Estrutura da Coluna 'status'</h2>";
    $stmt = $pdo->query("SHOW FULL COLUMNS FROM pedidos WHERE Field = 'status'");
    $coluna = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "<div class='box'>";
    echo "<table>";
    foreach ($coluna as $key => $value) {
        echo "<tr><th style='width:200px;'>{$key}</th><td>" . htmlspecialchars($value) . "</td></tr>";
    }
    echo "</table>";
    echo "</div>";

    // VERIFICAR TRIGGERS
    echo "<h2>Triggers na Tabela 'pedidos'</h2>";
    $stmt = $pdo->query("SHOW TRIGGERS WHERE `Table` = 'pedidos'");
    $triggers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($triggers)) {
        echo "<div class='box success'><strong>✓ Nenhum trigger encontrado</strong></div>";
    } else {
        echo "<div class='box error'>";
        echo "<strong>❌ TRIGGERS ENCONTRADOS:</strong><br><br>";
        foreach ($triggers as $t) {
            echo "<strong>Nome:</strong> {$t['Trigger']}<br>";
            echo "<strong>Evento:</strong> {$t['Event']} {$t['Timing']}<br>";
            echo "<strong>Statement:</strong><pre>" . htmlspecialchars($t['Statement']) . "</pre>";
            echo "<hr>";
        }
        echo "</div>";
    }

    // TESTE COM PREPARED STATEMENT (como o código real usa)
    echo "<h2>Teste com Prepared Statement (código real)</h2>";

    $statusTeste = 'respondido';
    echo "<div class='box'>";
    echo "<h3>UPDATE usando Prepared Statement para '<code>{$statusTeste}</code>'</h3>";

    try {
        $pdo->beginTransaction();
        echo "✓ Transação iniciada<br>";

        $stmt = $pdo->prepare("UPDATE pedidos SET status = :status WHERE id = :id");
        $resultado = $stmt->execute([
            ':status' => $statusTeste,
            ':id' => $pedido['id']
        ]);

        echo "Execute result: <code>" . ($resultado ? 'true' : 'false') . "</code><br>";
        echo "Linhas afetadas: <strong>{$stmt->rowCount()}</strong><br>";

        // Verificar ANTES do commit
        $stmt = $pdo->query("SELECT status FROM pedidos WHERE id = {$pedido['id']}");
        $checkAntes = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "Status ANTES do commit: <code>" . ($checkAntes['status'] ?: 'VAZIO') . "</code><br>";

        $pdo->commit();
        echo "✓ Transação commitada<br>";

        // Verificar DEPOIS do commit
        $stmt = $pdo->query("SELECT status FROM pedidos WHERE id = {$pedido['id']}");
        $checkDepois = $stmt->fetch(PDO::FETCH_ASSOC);

        $passou = ($checkDepois['status'] === $statusTeste);

        echo "<br><strong>Status DEPOIS do commit:</strong> ";
        if ($passou) {
            echo "<code style='background:#d4edda;padding:5px;font-size:18px;color:green;'>{$checkDepois['status']}</code>";
            echo "<br><br><strong style='color:green;'>✓ PREPARED STATEMENT FUNCIONOU!</strong>";
        } else {
            echo "<code style='background:#f8d7da;padding:5px;font-size:18px;color:red;'>" . ($checkDepois['status'] ?: 'VAZIO') . "</code>";
            echo "<br><br><strong style='color:red;'>❌ PREPARED STATEMENT FALHOU!</strong>";
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "<div class='error'>ERRO: " . $e->getMessage() . "</div>";
    }

    echo "</div>";

    // RESUMO FINAL
    echo "<h2>📊 Resumo e Diagnóstico</h2>";
    echo "<div class='box warning'>";
    echo "<ol>";
    echo "<li>Se TODOS os testes falharam → Problema no ENUM ou TRIGGER</li>";
    echo "<li>Se APENAS 'respondido' falhou → Problema específico com esse valor</li>";
    echo "<li>Se prepared statement falhou mas UPDATE direto passou → Problema no binding</li>";
    echo "<li>Se falhou antes do commit → Problema na transação</li>";
    echo "</ol>";
    echo "</div>";
    ?>
</body>

</html>
