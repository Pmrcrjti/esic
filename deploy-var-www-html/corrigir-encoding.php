<?php
// Script para corrigir encoding UTF-8 dos dados no banco

require_once 'app/config/Database.php';

$db = Database::getInstance();
$pdo = $db->getConnection();

try {
    // Pedidos
    $pedidos = $pdo->query("SELECT id, assunto, descricao_pedido, nome_solicitante, resposta, observacoes_internas FROM pedidos")->fetchAll();

    foreach ($pedidos as $pedido) {
        $updates = [];
        $params = [];

        if (!empty($pedido['assunto']) && strpos($pedido['assunto'], '????') !== false) {
            // Corrigir: UTF-8 interpretado como latin1
            $corrected = mb_convert_encoding($pedido['assunto'], 'UTF-8', 'ISO-8859-1');
            $updates[] = "assunto = ?";
            $params[] = $corrected;
        }

        if (!empty($pedido['descricao_pedido']) && strpos($pedido['descricao_pedido'], '????') !== false) {
            $corrected = mb_convert_encoding($pedido['descricao_pedido'], 'UTF-8', 'ISO-8859-1');
            $updates[] = "descricao_pedido = ?";
            $params[] = $corrected;
        }

        if (!empty($pedido['nome_solicitante']) && strpos($pedido['nome_solicitante'], '????') !== false) {
            $corrected = mb_convert_encoding($pedido['nome_solicitante'], 'UTF-8', 'ISO-8859-1');
            $updates[] = "nome_solicitante = ?";
            $params[] = $corrected;
        }

        if (!empty($pedido['resposta']) && strpos($pedido['resposta'], '????') !== false) {
            $corrected = mb_convert_encoding($pedido['resposta'], 'UTF-8', 'ISO-8859-1');
            $updates[] = "resposta = ?";
            $params[] = $corrected;
        }

        if (!empty($pedido['observacoes_internas']) && strpos($pedido['observacoes_internas'], '????') !== false) {
            $corrected = mb_convert_encoding($pedido['observacoes_internas'], 'UTF-8', 'ISO-8859-1');
            $updates[] = "observacoes_internas = ?";
            $params[] = $corrected;
        }

        if (!empty($updates)) {
            $params[] = $pedido['id'];
            $sql = "UPDATE pedidos SET " . implode(", ", $updates) . " WHERE id = ?";
            $pdo->prepare($sql)->execute($params);
            echo "Corrigido pedido ID: {$pedido['id']}<br>";
        }
    }

    echo "<p style='color: green; font-weight: bold;'>Correção de encoding concluída!</p>";
} catch (Exception $e) {
    echo "<p style='color: red; font-weight: bold;'>Erro: " . $e->getMessage() . "</p>";
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Corrigir Encoding</title>
    <style>
        body {
            font-family: Arial;
            margin: 20px;
        }

        p {
            margin: 10px 0;
        }
    </style>
</head>

<body>
    <h1>Correção de Encoding UTF-8</h1>
    <p>Script para corrigir caracteres acentuados que aparecem como ????</p>
</body>

</html>
