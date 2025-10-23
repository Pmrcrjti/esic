<?php
require_once 'app/config/Database.php';

$db = Database::getInstance();
$pdo = $db->getConnection();

echo "<h2>Pedidos no banco:</h2>";
$stmt = $pdo->query("SELECT id, protocolo, status, prazo_atendimento, created_at FROM pedidos");
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Protocolo</th><th>Status</th><th>Status (raw)</th><th>Prazo</th><th>Criado em</th></tr>";
foreach ($pedidos as $p) {
    $statusDisplay = $p['status'] === null ? 'NULL' : ($p['status'] === '' ? 'EMPTY STRING' : htmlspecialchars($p['status']));
    $statusRaw = var_export($p['status'], true);
    echo "<tr>";
    echo "<td>{$p['id']}</td>";
    echo "<td>{$p['protocolo']}</td>";
    echo "<td style='background: yellow'>{$statusDisplay}</td>";
    echo "<td><code>{$statusRaw}</code></td>";
    echo "<td>{$p['prazo_atendimento']}</td>";
    echo "<td>{$p['created_at']}</td>";
    echo "</tr>";
}
echo "</table>";

echo "<h2>Estatísticas calculadas:</h2>";
$stmt = $pdo->query("
    SELECT
        COUNT(*) as total,
        SUM(CASE WHEN status IS NULL OR status = '' OR status = 'aguardando' OR status = 'pendente' THEN 1 ELSE 0 END) as aguardando,
        SUM(CASE WHEN status = 'em_analise' OR status = 'em_andamento' THEN 1 ELSE 0 END) as em_analise,
        SUM(CASE WHEN status = 'respondido' OR status = 'atendido' THEN 1 ELSE 0 END) as respondido,
        SUM(CASE WHEN status = 'negado' THEN 1 ELSE 0 END) as negado
    FROM pedidos
");
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Métrica</th><th>Valor</th></tr>";
foreach ($stats as $key => $value) {
    echo "<tr><td><strong>{$key}</strong></td><td style='font-size: 20px; text-align: center'>{$value}</td></tr>";
}
echo "</table>";

echo "<h2>Status distintos no banco:</h2>";
$stmt = $pdo->query("SELECT DISTINCT status FROM pedidos");
$status_list = $stmt->fetchAll(PDO::FETCH_COLUMN);
echo "<ul>";
foreach ($status_list as $s) {
    $display = $s === null ? '<b>NULL</b>' : ($s === '' ? '<b>EMPTY STRING</b>' : htmlspecialchars($s));
    echo "<li>Status: {$display} (raw: " . var_export($s, true) . ")</li>";
}
echo "</ul>";

echo "<hr><h2>Teste de alteração de status:</h2>";
echo "<form method='POST'>";
echo "<input type='hidden' name='test_action' value='update_status'>";
echo "<label>ID do Pedido: <input type='number' name='pedido_id' value='1' required></label><br>";
echo "<label>Novo Status: <select name='novo_status'>";
echo "<option value='aguardando'>aguardando</option>";
echo "<option value='em_analise'>em_analise</option>";
echo "<option value='respondido'>respondido</option>";
echo "<option value='negado'>negado</option>";
echo "</select></label><br>";
echo "<button type='submit'>Alterar Status</button>";
echo "</form>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_action'])) {
    $pedido_id = $_POST['pedido_id'];
    $novo_status = $_POST['novo_status'];
    
    $stmt = $pdo->prepare("UPDATE pedidos SET status = ? WHERE id = ?");
    $result = $stmt->execute([$novo_status, $pedido_id]);
    
    echo "<div style='background: lightgreen; padding: 10px; margin: 10px 0;'>";
    echo "Status atualizado! Resultado: " . ($result ? 'SUCESSO' : 'FALHA');
    echo "<br>Linhas afetadas: " . $stmt->rowCount();
    echo "</div>";
    
    // Verificar o que foi salvo
    $stmt = $pdo->prepare("SELECT status FROM pedidos WHERE id = ?");
    $stmt->execute([$pedido_id]);
    $verificacao = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<div style='background: lightblue; padding: 10px;'>";
    echo "Status atual no banco: " . var_export($verificacao['status'], true);
    echo "</div>";
}
