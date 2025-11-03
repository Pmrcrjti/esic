<?php
session_start();

// Se não está autenticado, redirecionar para login
if (!isset($_SESSION['user_authenticated']) || $_SESSION['user_authenticated'] !== true) {
    header("Location: login.php");
    exit;
}

// Verificar se não é acesso anônimo (identificação obrigatória)
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'anonimo') {
    $_SESSION['error_message'] = "Acesso anônimo não é permitido. Faça login como cidadão ou acesse o sistema interno.";
    header("Location: login.php");
    exit;
}

// Se é usuário interno, redirecionar para dashboard
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'interno') {
    header("Location: dashboard.php");
    exit;
}

// Verificar expiração da sessão
if (isset($_SESSION['expires_at']) && $_SESSION['expires_at'] < time()) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-SIC Rio Claro - Portal do Cidadão</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark hero-gradient">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <img src="assets/images/logo-rioclaro.svg" alt="Logo Rio Claro" height="32" class="me-2" onerror="this.style.display='none'">
                E-SIC Rio Claro
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="bi bi-house"></i> Início
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#modalNovoPedido">
                            <i class="bi bi-file-earmark-plus"></i> Novo Pedido
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="meus-pedidos.php">
                            <i class="bi bi-list-check"></i> Meus Pedidos
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['user_name'] ?? 'Usuário') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text small text-muted">
                                    <?php if (isset($_SESSION['user_type'])): ?>
                                        <?php if ($_SESSION['user_type'] === 'cidadao'): ?>
                                            <i class="bi bi-person"></i> Cidadão
                                        <?php elseif ($_SESSION['user_type'] === 'anonimo'): ?>
                                            <i class="bi bi-incognito"></i> Anônimo
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </span></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="display-4 fw-bold mb-4">Bem-vindo ao E-SIC</h1>
                    <p class="lead mb-4">Sistema Eletrônico de Informações ao Cidadão da Prefeitura Municipal de Rio Claro - RJ</p>
                    <p class="mb-4">Conforme a Lei nº 12.527/2011 (Lei de Acesso à Informação), você pode solicitar informações públicas de forma rápida, segura e transparente.</p>
                    <button class="btn btn-light btn-lg" data-bs-toggle="modal" data-bs-target="#modalNovoPedido">
                        <i class="bi bi-file-earmark-plus me-2"></i> Fazer um Pedido
                    </button>
                </div>
                <div class="col-lg-5 text-center">
                    <i class="bi bi-shield-check" style="font-size: 10rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Informações -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-clock-history text-primary" style="font-size: 3rem;"></i>
                            <h5 class="card-title mt-3">Prazo de Resposta</h5>
                            <p class="card-text text-muted">Até 20 dias, prorrogáveis por mais 10 dias mediante justificativa</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-lock text-success" style="font-size: 3rem;"></i>
                            <h5 class="card-title mt-3">Dados Protegidos</h5>
                            <p class="card-text text-muted">Suas informações pessoais são protegidas pela LGPD</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-award text-warning" style="font-size: 3rem;"></i>
                            <h5 class="card-title mt-3">Gratuito</h5>
                            <p class="card-text text-muted">O acesso à informação pública é gratuito</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Meus Pedidos -->
    <section class="py-5" id="meus-pedidos">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="mb-4"><i class="bi bi-list-check me-2"></i>Acompanhe Seus Pedidos</h2>
                    <p class="text-muted">Acesse a área de pedidos para visualizar o status e detalhes de todas as suas solicitações de informação.</p>
                    <a href="meus-pedidos.php" class="btn btn-primary">
                        <i class="bi bi-list-check"></i> Ver Meus Pedidos
                    </a>
                </div>
                <div class="col-md-4 text-center">
                    <i class="bi bi-clipboard-check" style="font-size: 8rem; color: #667eea; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Novo Pedido -->
    <div class="modal fade" id="modalNovoPedido" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-file-earmark-plus me-2"></i>Novo Pedido de Informação</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="enviar-pedido.php">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Título do Pedido <span class="text-danger">*</span></label>
                            <input type="text" name="titulo" class="form-control" required placeholder="Ex: Informações sobre licitação 2024/001">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descrição Detalhada <span class="text-danger">*</span></label>
                            <textarea name="descricao" class="form-control" rows="5" required placeholder="Descreva detalhadamente a informação que você busca..."></textarea>
                            <small class="text-muted">Seja o mais específico possível para facilitar o atendimento.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Órgão/Setor</label>
                            <select name="orgao_id" class="form-select">
                                <option value="">Não sei informar</option>
                                <?php
                                try {
                                    require_once 'app/config/Database.php';
                                    $db = Database::getInstance();
                                    $pdo = $db->getConnection();
                                    $stmt = $pdo->query("SELECT id, nome, sigla FROM orgaos WHERE ativo = 1 ORDER BY nome");
                                    $orgaos = $stmt->fetchAll();
                                    foreach ($orgaos as $orgao) {
                                        echo '<option value="' . $orgao['id'] . '">';
                                        echo htmlspecialchars($orgao['sigla'] ? $orgao['sigla'] . ' - ' . $orgao['nome'] : $orgao['nome']);
                                        echo '</option>';
                                    }
                                } catch (Exception $e) {
                                    // Ignorar erro silenciosamente
                                }
                                ?>
                            </select>
                            <small class="text-muted">Se não souber, deixe em branco que encaminharemos para o setor responsável.</small>
                        </div>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Importante:</strong> Não utilize o E-SIC para denúncias, reclamações ou sugestões. Para isso, utilize a Ouvidoria.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Enviar Pedido
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
