<?php
session_start();

// Incluir dependências
require_once '../app/config/Database.php';
require_once '../app/middleware/AuthMiddleware.php';

// Verificar autenticação
AuthMiddleware::requireAuth();

header('Content-Type: application/json');

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    // Pegar os filtros
    $protocolo = $_POST['protocolo'] ?? '';
    $status = $_POST['status'] ?? '';
    $prazo = $_POST['prazo'] ?? '';

    // Construir query base
    $query = "
        SELECT
            p.*,
            o.nome as orgao_nome,
            o.sigla as orgao_sigla,
            CASE
                WHEN p.prazo_atendimento IS NOT NULL THEN DATEDIFF(p.prazo_atendimento, CURDATE())
                ELSE NULL
            END as dias_restantes
        FROM pedidos p
        LEFT JOIN orgaos o ON p.orgao_id = o.id
        WHERE 1=1
    ";

    $params = [];

    // Filtro de protocolo
    if (!empty($protocolo)) {
        $query .= " AND p.protocolo LIKE ?";
        $params[] = '%' . $protocolo . '%';
    }

    // Filtro de status
    if (!empty($status)) {
        // Se status for 'respondido', inclui também 'atendido' e 'negado'
        if ($status === 'respondido') {
            $query .= " AND p.status IN (?, ?, ?)";
            $params[] = 'respondido';
            $params[] = 'atendido';
            $params[] = 'negado';
        } else {
            $query .= " AND p.status = ?";
            $params[] = $status;
        }
    }

    // Filtro de prazo
    if (!empty($prazo)) {
        if ($prazo === 'vencido') {
            $query .= " AND p.prazo_atendimento IS NOT NULL AND DATE(p.prazo_atendimento) < CURDATE()";
        } elseif ($prazo === 'proximo') {
            $query .= " AND p.prazo_atendimento IS NOT NULL AND DATEDIFF(p.prazo_atendimento, CURDATE()) BETWEEN 0 AND 5";
        } elseif ($prazo === 'normal') {
            $query .= " AND (p.prazo_atendimento IS NULL OR DATEDIFF(p.prazo_atendimento, CURDATE()) > 5)";
        }
    }

    $query .= " ORDER BY p.created_at DESC LIMIT 50";

    // Executar query
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Retornar JSON com os pedidos
    echo json_encode([
        'success' => true,
        'pedidos' => $pedidos,
        'total' => count($pedidos)
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao filtrar pedidos: ' . $e->getMessage()
    ]);
}
