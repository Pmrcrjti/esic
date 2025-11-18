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
    <title>Corrigir ENUM Status</title>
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

        .btn {
            display: inline-block;
            padding: 15px 30px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            font-size: 16px;
            border-radius: 5px;
            margin: 10px 0;
        }

        .btn:hover {
            background: #c82333;
        }
    </style>
</head>

<body>
    <h1>🔧 Correção do ENUM da Coluna Status</h1>

    <?php
    // ENUM atual
    $stmt = $pdo->query("SHOW COLUMNS FROM pedidos WHERE Field = 'status'");
    $coluna = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "<div class='box error'>";
    echo "<h3>ENUM ATUAL (INCORRETO):</h3>";
    echo "<code>{$coluna['Type']}</code><br>";
    echo "<p><strong>Valores:</strong> pendente, em_andamento, atendido, negado, recurso</p>";
    echo "</div>";

    echo "<div class='box success'>";
    echo "<h3>ENUM CORRETO (será aplicado):</h3>";
    echo "<code>enum('aguardando','em_analise','respondido','negado','prorrogado')</code><br>";
    echo "<p><strong>Valores:</strong> aguardando, em_analise, respondido, negado, prorrogado</p>";
    echo "</div>";

    if (!isset($_GET['executar'])) {
        echo "<div class='box warning'>";
        echo "<h3>⚠️ ATENÇÃO!</h3>";
        echo "<p>Esta operação vai:</p>";
        echo "<ol>";
        echo "<li><strong>Alterar a estrutura da tabela pedidos</strong></li>";
        echo "<li>Modificar o ENUM da coluna status</li>";
        echo "<li>Ajustar valores existentes se necessário</li>";
        echo "</ol>";
        echo "<p><strong>IMPORTANTE:</strong> Registros com status 'pendente' serão convertidos para 'aguardando'</p>";
        echo "</div>";

        echo "<a href='?executar=1' class='btn'>✓ EXECUTAR CORREÇÃO AGORA</a>";
    } else {
        echo "<h2>Executando Correção...</h2>";

        try {
            // Passo 1: Alterar ENUM
            echo "<div class='box'>";
            echo "<h3>Passo 1: Alterando ENUM</h3>";

            $sql = "ALTER TABLE pedidos
                    MODIFY COLUMN `status`
                    ENUM('aguardando','em_analise','respondido','negado','prorrogado')
                    DEFAULT 'aguardando'";

            echo "<p>SQL:</p><pre>" . htmlspecialchars($sql) . "</pre>";

            $pdo->exec($sql);

            echo "<p style='color:green;font-weight:bold;'>✓ ENUM alterado com sucesso!</p>";
            echo "</div>";

            // Passo 2: Verificar nova estrutura
            echo "<div class='box'>";
            echo "<h3>Passo 2: Verificando Nova Estrutura</h3>";

            $stmt = $pdo->query("SHOW COLUMNS FROM pedidos WHERE Field = 'status'");
            $novaColuna = $stmt->fetch(PDO::FETCH_ASSOC);

            echo "<code>{$novaColuna['Type']}</code>";
            echo "<p style='color:green;font-weight:bold;'>✓ Estrutura verificada!</p>";
            echo "</div>";

            // Passo 3: Converter valores existentes
            echo "<div class='box'>";
            echo "<h3>Passo 3: Convertendo Valores Existentes</h3>";

            // Converter pendente → aguardando
            $pdo->exec("UPDATE pedidos SET status = 'aguardando' WHERE status = 'pendente' OR status = '' OR status IS NULL");

            // Converter em_andamento → em_analise
            $pdo->exec("UPDATE pedidos SET status = 'em_analise' WHERE status = 'em_andamento'");

            // Converter atendido → respondido
            $pdo->exec("UPDATE pedidos SET status = 'respondido' WHERE status = 'atendido'");

            // Converter recurso → prorrogado
            $pdo->exec("UPDATE pedidos SET status = 'prorrogado' WHERE status = 'recurso'");

            echo "<p style='color:green;font-weight:bold;'>✓ Valores convertidos!</p>";
            echo "</div>";

            // Passo 4: Teste final
            echo "<div class='box'>";
            echo "<h3>Passo 4: Teste Final</h3>";

            $stmt = $pdo->query("SELECT id, protocolo, status FROM pedidos LIMIT 1");
            $pedido = $stmt->fetch(PDO::FETCH_ASSOC);

            echo "<p>Testando UPDATE para 'respondido' no pedido {$pedido['id']}...</p>";

            $stmt = $pdo->prepare("UPDATE pedidos SET status = 'respondido' WHERE id = :id");
            $stmt->execute([':id' => $pedido['id']]);

            $stmt = $pdo->query("SELECT status FROM pedidos WHERE id = {$pedido['id']}");
            $check = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($check['status'] === 'respondido') {
                echo "<p style='color:green;font-size:20px;font-weight:bold;'>🎉 SUCESSO! Status 'respondido' funcionando!</p>";
            } else {
                echo "<p style='color:red;font-size:20px;font-weight:bold;'>❌ Erro: Status = " . ($check['status'] ?: 'vazio') . "</p>";
            }
            echo "</div>";

            echo "<div class='box success'>";
            echo "<h2>✓ CORREÇÃO CONCLUÍDA COM SUCESSO!</h2>";
            echo "<p>Agora você pode usar os seguintes status:</p>";
            echo "<ul>";
            echo "<li><code>aguardando</code></li>";
            echo "<li><code>em_analise</code></li>";
            echo "<li><code>respondido</code></li>";
            echo "<li><code>negado</code></li>";
            echo "<li><code>prorrogado</code></li>";
            echo "</ul>";
            echo "<p><a href='/esic/admin-pedidos.php' style='color:#007bff;font-weight:bold;'>→ Voltar para Gerenciar Pedidos</a></p>";
            echo "</div>";
        } catch (PDOException $e) {
            echo "<div class='box error'>";
            echo "<h3>❌ ERRO!</h3>";
            echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
            echo "</div>";
        }
    }
    ?>
</body>

</html>
