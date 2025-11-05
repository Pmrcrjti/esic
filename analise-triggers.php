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
    <title>Análise Triggers e Constraints</title>
    <style>
        body {
            font-family: monospace;
            padding: 20px;
            background: #f5f5f5;
        }

        h2 {
            background: #333;
            color: white;
            padding: 10px;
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

        pre {
            background: #333;
            color: #0f0;
            padding: 10px;
            overflow-x: auto;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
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
    <h1>🔍 Análise Completa de Triggers e Constraints</h1>

    <?php
    // 1. TRIGGERS
    echo "<h2>1. TRIGGERS na tabela 'pedidos'</h2>";
    $stmt = $pdo->query("SHOW TRIGGERS WHERE `Table` = 'pedidos'");
    $triggers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($triggers)) {
        echo "<div class='box success'>✓ Nenhum trigger encontrado</div>";
    } else {
        echo "<div class='box error'>❌ TRIGGERS ENCONTRADOS (" . count($triggers) . "):</div>";
        echo "<table>";
        echo "<tr><th>Nome</th><th>Evento</th><th>Timing</th><th>Statement</th></tr>";
        foreach ($triggers as $t) {
            echo "<tr>";
            echo "<td>{$t['Trigger']}</td>";
            echo "<td>{$t['Event']}</td>";
            echo "<td>{$t['Timing']}</td>";
            echo "<td><pre>" . htmlspecialchars($t['Statement']) . "</pre></td>";
            echo "</tr>";

            // Mostrar CREATE TRIGGER completo
            try {
                $stmt2 = $pdo->query("SHOW CREATE TRIGGER `{$t['Trigger']}`");
                $create = $stmt2->fetch(PDO::FETCH_ASSOC);
                echo "<tr><td colspan='4'><strong>CREATE TRIGGER completo:</strong><pre>";
                echo htmlspecialchars($create['SQL Original Statement']);
                echo "</pre></td></tr>";
            } catch (Exception $e) {
                // ignore
            }
        }
        echo "</table>";
    }

    // 2. ENUM da coluna status
    echo "<h2>2. Estrutura da Coluna 'status'</h2>";
    $stmt = $pdo->query("SHOW COLUMNS FROM pedidos WHERE Field = 'status'");
    $col = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<div class='box'>";
    echo "<table>";
    foreach ($col as $key => $value) {
        echo "<tr><th>{$key}</th><td>" . htmlspecialchars($value) . "</td></tr>";
    }
    echo "</table>";
    echo "</div>";

    // Extrair valores do ENUM
    if (preg_match("/^enum\((.+)\)$/i", $col['Type'], $matches)) {
        $enumValues = str_getcsv($matches[1], ',', "'");
        echo "<div class='box'>";
        echo "<strong>Valores permitidos no ENUM:</strong><br>";
        foreach ($enumValues as $val) {
            $isRespondido = ($val === 'respondido') ? ' ✓' : '';
            echo "<code style='background:#333;color:#0f0;padding:2px 5px;margin:2px;'>{$val}</code>{$isRespondido}<br>";
        }

        if (!in_array('respondido', $enumValues)) {
            echo "<div class='error'><strong>❌ 'respondido' NÃO ESTÁ NO ENUM!</strong></div>";
        } else {
            echo "<div class='success'><strong>✓ 'respondido' está no ENUM</strong></div>";
        }
        echo "</div>";
    }

    // 3. EVENTOS AGENDADOS
    echo "<h2>3. EVENTOS AGENDADOS (Scheduled Events)</h2>";
    try {
        $stmt = $pdo->query("SHOW EVENTS WHERE Db = DATABASE()");
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($events)) {
            echo "<div class='box success'>✓ Nenhum evento agendado</div>";
        } else {
            echo "<div class='box error'>❌ EVENTOS ENCONTRADOS:</div>";
            echo "<pre>";
            print_r($events);
            echo "</pre>";
        }
    } catch (Exception $e) {
        echo "<div class='box'>Eventos não suportados ou desabilitados</div>";
    }

    // 4. TESTE DIRETO NO MYSQL
    echo "<h2>4. Teste UPDATE Direto</h2>";

    // Buscar primeiro pedido
    $stmt = $pdo->query("SELECT id, protocolo, status FROM pedidos LIMIT 1");
    $pedido = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "<div class='box'>";
    echo "<strong>Pedido:</strong> ID={$pedido['id']}, Protocolo={$pedido['protocolo']}<br>";
    echo "<strong>Status ANTES:</strong> <code>" . ($pedido['status'] ?: 'VAZIO') . "</code>";
    echo "</div>";

    // UPDATE direto
    $sql = "UPDATE pedidos SET status = 'respondido' WHERE id = {$pedido['id']}";
    echo "<div class='box'>";
    echo "<strong>SQL:</strong> <code>{$sql}</code><br>";
    $affected = $pdo->exec($sql);
    echo "<strong>Linhas afetadas:</strong> {$affected}";
    echo "</div>";

    // Verificar resultado
    $stmt = $pdo->query("SELECT status, HEX(status) as hex_status, CHAR_LENGTH(status) as len FROM pedidos WHERE id = {$pedido['id']}");
    $check = $stmt->fetch(PDO::FETCH_ASSOC);

    $isSuccess = ($check['status'] === 'respondido');
    echo "<div class='box " . ($isSuccess ? 'success' : 'error') . "'>";
    echo "<strong>Status DEPOIS:</strong> <code style='font-size:20px;font-weight:bold;'>" . ($check['status'] ?: 'VAZIO!!!') . "</code><br>";
    echo "<strong>HEX:</strong> {$check['hex_status']}<br>";
    echo "<strong>Tamanho:</strong> {$check['len']}<br>";

    if (!$isSuccess) {
        echo "<br><strong style='color:red;font-size:18px;'>❌ O UPDATE NÃO FUNCIONOU!</strong><br>";
        echo "Isso indica problema no ENUM ou TRIGGER.";
    } else {
        echo "<br><strong style='color:green;font-size:18px;'>✓ UPDATE FUNCIONOU!</strong>";
    }
    echo "</div>";
    ?>
</body>

</html>
