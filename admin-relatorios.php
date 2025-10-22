<?php
session_start();

// Verificar se é administrador
$tipo_usuario = isset($_GET['tipo']) ? $_GET['tipo'] : '';
if ($tipo_usuario !== 'administrador' && $tipo_usuario !== 'funcionario') {
    header('Location: login.php');
    exit;
}

// Incluir dependências
require_once 'app/config/Database.php';

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    // Buscar estatísticas gerais
    $stmt = $pdo->query("
        SELECT
            COUNT(*) as total_pedidos,
            SUM(CASE WHEN status = 'atendido' THEN 1 ELSE 0 END) as respondidos,
            SUM(CASE WHEN status = 'pendente' THEN 1 ELSE 0 END) as aguardando,
            SUM(CASE WHEN status = 'em_andamento' THEN 1 ELSE 0 END) as em_analise,
            AVG(DATEDIFF(data_resposta, created_at)) as tempo_medio_resposta
        FROM pedidos
        WHERE YEAR(created_at) = YEAR(CURDATE())
    ");
    $stats = $stmt->fetch();

    // Pedidos por mês
    $stmt = $pdo->query("
        SELECT
            DATE_FORMAT(created_at, '%Y-%m') as mes,
            COUNT(*) as total
        FROM pedidos
        WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
        GROUP BY DATE_FORMAT(created_at, '%Y-%m')
        ORDER BY mes
    ");
    $pedidos_mes = $stmt->fetchAll();

    // Pedidos por órgão
    $stmt = $pdo->query("
        SELECT
            o.nome as orgao,
            o.sigla,
            COUNT(p.id) as total
        FROM orgaos o
        LEFT JOIN pedidos p ON o.id = p.orgao_id
        GROUP BY o.id, o.nome, o.sigla
        ORDER BY total DESC
        LIMIT 10
    ");
    $pedidos_orgao = $stmt->fetchAll();
} catch (Exception $e) {
    $error_message = "Erro ao carregar dados: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios - E-SIC Rio Claro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>

<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark hero-gradient">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php?tipo=<?= $tipo_usuario ?>">
                <img src="assets/images/logo-rioclaro.svg" alt="Logo Rio Claro" height="32" class="me-2" onerror="this.style.display='none'">
                E-SIC Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php?tipo=<?= $tipo_usuario ?>">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin-pedidos.php?tipo=<?= $tipo_usuario ?>">
                            <i class="bi bi-file-earmark-text"></i> Pedidos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin-usuarios.php?tipo=<?= $tipo_usuario ?>">
                            <i class="bi bi-people"></i> Usuários
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="admin-relatorios.php?tipo=<?= $tipo_usuario ?>">
                            <i class="bi bi-graph-up"></i> Relatórios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin-configuracoes.php?tipo=<?= $tipo_usuario ?>">
                            <i class="bi bi-gear"></i> Configurações
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-box-arrow-right"></i> Sair
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i><?= $error_message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Header -->
        <div class="mb-4">
            <h2 class="mb-1"><i class="bi bi-graph-up me-2"></i>Relatórios e Estatísticas</h2>
            <p class="text-muted mb-0">Análise de desempenho do sistema E-SIC</p>
        </div>

        <!-- Estatísticas Gerais -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Total de Pedidos</h6>
                                <h3 class="mb-0"><?= $stats['total_pedidos'] ?? 0 ?></h3>
                            </div>
                            <div class="text-primary fs-1">
                                <i class="bi bi-file-earmark-text-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Respondidos</h6>
                                <h3 class="mb-0 text-success"><?= $stats['respondidos'] ?? 0 ?></h3>
                            </div>
                            <div class="text-success fs-1">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Aguardando</h6>
                                <h3 class="mb-0 text-warning"><?= $stats['aguardando'] ?? 0 ?></h3>
                            </div>
                            <div class="text-warning fs-1">
                                <i class="bi bi-clock-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Tempo Médio</h6>
                                <h3 class="mb-0 text-info"><?= round($stats['tempo_medio_resposta'] ?? 0) ?> dias</h3>
                            </div>
                            <div class="text-info fs-1">
                                <i class="bi bi-speedometer2"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <!-- Gráfico de Pedidos por Mês -->
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Pedidos por Mês (Últimos 12 meses)</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="chartPedidosMes" height="100"></canvas>
                    </div>
                </div>
            </div>

            <!-- Pedidos por Órgão -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0"><i class="bi bi-building me-2"></i>Top 10 Órgãos</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <?php foreach ($pedidos_orgao as $index => $orgao): ?>
                                <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= $index + 1 ?>.</strong>
                                        <?= htmlspecialchars($orgao['sigla']) ?>
                                    </div>
                                    <span class="badge bg-primary rounded-pill"><?= $orgao['total'] ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botões de Exportação -->
        <div class="mt-4 text-center">
            <button class="btn btn-success me-2" onclick="alert('Função de exportação em desenvolvimento')">
                <i class="bi bi-file-earmark-excel"></i> Exportar Excel
            </button>
            <button class="btn btn-danger" onclick="window.print()">
                <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Gráfico de Pedidos por Mês
        const ctx = document.getElementById('chartPedidosMes');
        const meses = <?= json_encode(array_column($pedidos_mes, 'mes')) ?>;
        const totais = <?= json_encode(array_column($pedidos_mes, 'total')) ?>;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: meses.map(m => {
                    const [ano, mes] = m.split('-');
                    const mesesNomes = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
                    return mesesNomes[parseInt(mes) - 1] + '/' + ano;
                }),
                datasets: [{
                    label: 'Pedidos',
                    data: totais,
                    backgroundColor: 'rgba(13, 110, 253, 0.8)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>
