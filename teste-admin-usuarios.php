<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Teste de Carregamento - admin-usuarios.php</h2>";
echo "<hr>";

try {
    echo "1. Iniciando session...<br>";
    session_start();

    echo "2. Definindo tipo_usuario...<br>";
    $_GET['tipo'] = 'administrador';

    echo "3. Incluindo Database.php...<br>";
    require_once 'app/config/Database.php';

    echo "4. Obtendo instância do Database...<br>";
    $db = Database::getInstance();

    echo "5. Obtendo conexão PDO...<br>";
    $pdo = $db->getConnection();

    echo "6. Verificando banco conectado...<br>";
    $banco = $pdo->query("SELECT DATABASE()")->fetchColumn();
    echo "   <strong>Banco conectado: $banco</strong><br>";

    echo "7. Executando query de estatísticas...<br>";
    $stmt = $pdo->query("
        SELECT
            COUNT(*) as total,
            SUM(CASE WHEN ativo = 1 THEN 1 ELSE 0 END) as ativos,
            SUM(CASE WHEN ativo = 0 THEN 1 ELSE 0 END) as inativos,
            SUM(CASE WHEN perfil = 'administrador' THEN 1 ELSE 0 END) as administradores,
            SUM(CASE WHEN perfil = 'operador' THEN 1 ELSE 0 END) as funcionarios
        FROM usuarios
    ");
    $stats = $stmt->fetch();
    echo "   <strong>Estatísticas OK:</strong> Total = {$stats['total']}<br>";

    echo "8. Executando query de usuários...<br>";
    $stmt = $pdo->query("
        SELECT
            u.*,
            o.nome as orgao_nome,
            o.sigla as orgao_sigla
        FROM usuarios u
        LEFT JOIN orgaos o ON u.orgao_id = o.id
        ORDER BY u.created_at DESC
    ");
    $usuarios = $stmt->fetchAll();
    echo "   <strong>Usuários OK:</strong> " . count($usuarios) . " encontrados<br>";

    echo "9. Executando query de órgãos...<br>";
    $stmt_orgaos = $pdo->query("SELECT * FROM orgaos WHERE ativo = 1 ORDER BY nome");
    $orgaos = $stmt_orgaos->fetchAll();
    echo "   <strong>Órgãos OK:</strong> " . count($orgaos) . " encontrados<br>";

    echo "<hr>";
    echo "<h3 style='color: green;'>✓ TODOS OS TESTES PASSARAM!</h3>";
    echo "<a href='admin-usuarios.php?tipo=administrador'>Ir para admin-usuarios.php</a>";
} catch (Exception $e) {
    echo "<hr>";
    echo "<h3 style='color: red;'>✗ ERRO ENCONTRADO:</h3>";
    echo "<pre style='background: #fee; padding: 15px; border: 1px solid #c33;'>";
    echo "<strong>Mensagem:</strong> " . $e->getMessage() . "\n\n";
    echo "<strong>Arquivo:</strong> " . $e->getFile() . "\n";
    echo "<strong>Linha:</strong> " . $e->getLine() . "\n\n";
    echo "<strong>Stack Trace:</strong>\n" . $e->getTraceAsString();
    echo "</pre>";
}
