<?php
session_start();

// Verificar se está autenticado
$isAuthenticated = isset($_SESSION['user_authenticated']) && $_SESSION['user_authenticated'] === true;

// Obter dados do usuário (se autenticado)
$userName = $_SESSION['user_name'] ?? 'Visitante';
$userType = $_SESSION['user_type'] ?? 'visitante';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre - E-SIC Rio Claro</title>
    <meta name="description" content="Sobre o sistema E-SIC Rio Claro">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .sobre-container {
            min-height: calc(100vh - 200px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sobre-card {
            max-width: 600px;
            margin: 0 auto;
        }

        .brasao-container {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brasao-container img {
            max-width: 200px;
            height: auto;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="<?= $isAuthenticated ? 'index.php' : 'login.php' ?>">
                <i class="bi bi-building"></i>
                <strong>E-SIC Rio Claro</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php if ($isAuthenticated): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">
                                <i class="bi bi-house"></i> Início
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="meus-pedidos.php">
                                <i class="bi bi-list-check"></i> Meus Pedidos
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" id="helpDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-question-circle"></i> Ajuda
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="helpDropdown">
                            <li><a class="dropdown-item" href="guia-acesso.html" target="_blank">
                                    <i class="bi bi-book"></i> Cidadão (Guia de Uso)
                                </a></li>
                            <li><a class="dropdown-item active" href="sobre.php">
                                    <i class="bi bi-info-circle"></i> Sobre
                                </a></li>
                        </ul>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <?php if ($isAuthenticated): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle"></i> <?= htmlspecialchars($userName) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><span class="dropdown-item-text small text-muted">
                                        <?php if ($userType === 'cidadao'): ?>
                                            <i class="bi bi-person"></i> Cidadão
                                        <?php elseif ($userType === 'interno'): ?>
                                            <i class="bi bi-shield-check"></i> Servidor
                                        <?php endif; ?>
                                    </span></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-danger" href="login.php">
                                        <i class="bi bi-box-arrow-right"></i> Sair
                                    </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">
                                <i class="bi bi-box-arrow-in-right"></i> Entrar
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <i class="bi bi-box-arrow-right"></i> Sair
    </a></li>
    </ul>
    </li>
    </ul>
    </div>
    </div>
    </nav>

    <div class="sobre-container">
        <div class="container">
            <div class="sobre-card">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <!-- Brasão da Prefeitura -->
                        <div class="brasao-container">
                            <img src="assets/img/brasao.png" alt="Brasão da Prefeitura Municipal de Rio Claro" class="img-fluid" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22200%22%3E%3Crect width=%22200%22 height=%22200%22 fill=%22%230d6efd%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 font-family=%22Arial%22 font-size=%2216%22 fill=%22white%22%3EBrasão%3C/text%3E%3C/svg%3E'">
                        </div>

                        <!-- Título -->
                        <h2 class="text-center text-primary mb-4">
                            <i class="bi bi-info-circle"></i> Sobre o Sistema
                        </h2>

                        <!-- Informações -->
                        <div class="text-center mb-4">
                            <h5 class="mb-3">Sistema e-SIC</h5>
                            <p class="text-muted">
                                Sistema Eletrônico do Serviço de Informação ao Cidadão
                            </p>
                            <p class="text-muted">
                                Prefeitura Municipal de Rio Claro - RJ
                            </p>
                        </div>

                        <hr class="my-4">

                        <!-- Desenvolvimento -->
                        <div class="text-center">
                            <h6 class="text-primary mb-3">
                                <i class="bi bi-code-square"></i> Desenvolvimento
                            </h6>
                            <p class="mb-2">
                                <strong>Subsecretaria de Tecnologia da Informação</strong>
                            </p>
                            <p class="text-muted mb-0">
                                <i class="bi bi-envelope"></i>
                                <a href="mailto:cpdinfo@rioclaro.rj.gov.br" class="text-decoration-none">
                                    cpdinfo@rioclaro.rj.gov.br
                                </a>
                            </p>
                        </div>

                        <hr class="my-4">

                        <!-- Versão e Lei -->
                        <div class="text-center">
                            <p class="small text-muted mb-2">
                                <i class="bi bi-shield-check"></i>
                                Sistema desenvolvido em conformidade com a Lei Federal nº 12.527/2011 (Lei de Acesso à Informação)
                            </p>
                            <p class="small text-muted mb-0">
                                Versão 1.0 - <?= date('Y') ?>
                            </p>
                        </div>

                        <!-- Botão Voltar -->
                        <div class="text-center mt-4">
                            <a href="<?= $isAuthenticated ? 'index.php' : 'login.php' ?>" class="btn btn-primary">
                                <i class="bi bi-arrow-left"></i> <?= $isAuthenticated ? 'Voltar ao Início' : 'Voltar ao Login' ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rodapé -->
    <footer class="bg-dark text-white mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="mb-2">
                        &copy; <?= date('Y') ?> Prefeitura Municipal de Rio Claro - RJ. Todos os direitos reservados.
                    </p>
                    <p class="mb-0 text-muted">
                        <small>Desenvolvido por Subsecretaria de Tecnologia da Informação</small>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
