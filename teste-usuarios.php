<?php
require_once 'app/config/Database.php';

echo "<h2>Teste de Conexão e Query</h2>";

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();
    echo "✅ Conexão com banco estabelecida<br><br>";

    // Testar query de estatísticas
    echo "<h3>Teste 1: Query de Estatísticas</h3>";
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
    echo "✅ Query executada com sucesso!<br>";
    echo "Total: " . $stats['total'] . "<br>";
    echo "Administradores: " . $stats['administradores'] . "<br>";
    echo "Operadores: " . $stats['funcionarios'] . "<br><br>";

    // Testar query de usuários
    echo "<h3>Teste 2: Query de Usuários</h3>";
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
    echo "✅ Query executada com sucesso!<br>";
    echo "Usuários encontrados: " . count($usuarios) . "<br><br>";

    foreach ($usuarios as $usuario) {
        echo "- " . $usuario['nome'] . " (" . $usuario['email'] . ") - Perfil: " . $usuario['perfil'] . "<br>";
    }

    echo "<br><h3>Teste 3: Query de Órgãos</h3>";
    $stmt_orgaos = $pdo->query("SELECT * FROM orgaos WHERE ativo = 1 ORDER BY nome");
    $orgaos = $stmt_orgaos->fetchAll();
    echo "✅ Query executada com sucesso!<br>";
    echo "Órgãos encontrados: " . count($orgaos) . "<br><br>";

    echo "<hr>";
    echo "<h2>✅ TODOS OS TESTES PASSARAM!</h2>";
    echo "<a href='admin-usuarios.php?tipo=administrador'>Ir para Admin Usuários</a>";
} catch (Exception $e) {
    echo "❌ ERRO: " . $e->getMessage();
    echo "<br><br>";
    echo "Stack trace:<br><pre>" . $e->getTraceAsString() . "</pre>";
}
