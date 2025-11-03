<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// filepath: c:\xampp\htdocs\esic\dashboard.php
session_start();
require_once 'app/middleware/AuthMiddleware.php';
require_once 'app/config/Database.php';
require_once 'app/helpers/FlashMessage.php'; // Adicionado para consistência

// Verificar autenticação
AuthMiddleware::requireAuth();

// Verificar se não é acesso anônimo (identificação obrigatória)
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'anonimo') {
    $_SESSION['error_message'] = "Acesso anônimo não é permitido. Faça login como cidadão ou acesse o sistema interno.";
    header("Location: login.php");
    exit;
}

// Obter dados do usuário da sessão
$tipo_usuario = $_SESSION['user_role'] ?? 'operador';

// Buscar estatísticas reais do banco de dados
$db = Database::getInstance();
$pdo = $db->getConnection();

try {
    // Estatísticas gerais
    $stmt = $pdo->query("
        SELECT
            COUNT(*) as total,
            SUM(CASE WHEN status = 'respondido' THEN 1 ELSE 0 END) as respondidos,
            SUM(CASE WHEN status IN ('aguardando', 'em_analise') THEN 1 ELSE 0 END) as em_andamento,
            SUM(CASE WHEN MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE()) THEN 1 ELSE 0 END) as este_mes
        FROM pedidos
    ");
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);

    $total_pedidos = $stats['total'] ?? 0;
    $pedidos_respondidos = $stats['respondidos'] ?? 0;
    $pedidos_em_andamento = $stats['em_andamento'] ?? 0;
    $pedidos_este_mes = $stats['este_mes'] ?? 0;
} catch (PDOException $e) {
    // Em caso de erro, usar valores padrão
    $total_pedidos = 0;
    $pedidos_respondidos = 0;
    $pedidos_em_andamento = 0;
    $pedidos_este_mes = 0;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - E-SIC Rio Claro</title>
    <meta name="description" content="Sistema Eletrônico de Informações ao Cidadão - Prefeitura Municipal de Rio Claro - RJ">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
</head>

<body class="bg-light">
    <!-- Navbar -->
    <?php include_once 'includes/navbar.php'; ?>

    <!-- Main Content -->
    <main class="container my-5">
        <!-- Seção de Boas-vindas -->
        <div class="row mb-4">
            <div class="col-lg-12">
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Bem-vindo ao E-SIC Rio Claro!</strong> Este é o Sistema Eletrônico de Informações ao Cidadão da Prefeitura Municipal de Rio Claro - RJ.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>

        <!-- Cards de Estatísticas -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-file-text text-primary" style="font-size: 2rem;"></i>
                        <h5 class="card-title mt-2">Total de Pedidos</h5>
                        <p class="card-text display-6 text-primary fw-bold"><?= $total_pedidos ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                        <h5 class="card-title mt-2">Respondidos</h5>
                        <p class="card-text display-6 text-success fw-bold"><?= $pedidos_respondidos ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-hourglass-split text-warning" style="font-size: 2rem;"></i>
                        <h5 class="card-title mt-2">Em Andamento</h5>
                        <p class="card-text display-6 text-warning fw-bold"><?= $pedidos_em_andamento ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-calendar-month text-info" style="font-size: 2rem;"></i>
                        <h5 class="card-title mt-2">Este Mês</h5>
                        <p class="card-text display-6 text-info fw-bold"><?= $pedidos_este_mes ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ações Rápidas -->
        <div class="row">
            <div class="col-lg-12">
                <h4 class="mb-3">Ações Rápidas</h4>
            </div>
            <?php if ($tipo_usuario !== 'anonimo'): ?>
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-plus-circle"></i> Novo Pedido</h5>
                            <p class="card-text text-muted">Faça um novo pedido de informação ao governo municipal.</p>
                            <a href="novo-pedido-v2.php" class="btn btn-primary">
                                <i class="bi bi-arrow-right"></i> Fazer Solicitação
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-search"></i> Acompanhar Pedido</h5>
                            <p class="card-text text-muted">Verifique o status de seus pedidos enviados.</p>
                            <a href="acompanhar-v2.php" class="btn btn-primary">
                                <i class="bi bi-arrow-right"></i> Acompanhar
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-eye"></i> Portal de Transparência</h5>
                        <p class="card-text text-muted">Consulte dados e informações públicas do município.</p>
                        <a href="transparencia.php" class="btn btn-primary">
                            <i class="bi bi-arrow-right"></i> Acessar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-primary text-white mt-5">
        <div class="container py-4">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; <?= date('Y') ?> E-SIC - Prefeitura Municipal de Rio Claro - RJ</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-white">Termos de Uso</a>
                    <span class="mx-2">|</span>
                    <a href="#" class="text-white">Política de Privacidade</a>
                </div>
            </div>
        </div>
    </footer>

    <?php
    // Renderizar mensagens flash
    require_once 'app/helpers/render-flash-messages.php';
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js?v=<?= time() ?>"></script>
    <script src="assets/js/flash-messages.js?v=<?= time() ?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Verificar se há dados do usuário no sessionStorage
            const tipoUsuario = sessionStorage.getItem('usuario_tipo');
            const nomeUsuario = sessionStorage.getItem('usuario_nome');

            // Atualizar nome do usuário se disponível
            if (nomeUsuario && tipoUsuario === 'cidadao') {
                const nomeElement = document.getElementById('nomeUsuario');
                if (nomeElement) {
                    nomeElement.textContent = nomeUsuario;
                }
            }
        });
    </script>
</body>

</html>
