<?php
session_start();

// Definir charset para UTF-8
header('Content-Type: text/html; charset=utf-8');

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

// Verificar expiração da sessão
if (isset($_SESSION['expires_at']) && $_SESSION['expires_at'] < time()) {
    session_destroy();
    header("Location: login.php");
    exit;
}

require_once 'app/config/Database.php';

// Buscar protocolo
$protocolo = $_GET['protocolo'] ?? '';

if (empty($protocolo)) {
    $_SESSION['error_message'] = "Protocolo não informado.";
    header("Location: meus-pedidos.php");
    exit;
}

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    // Buscar pedido - verificar permissão do usuário
    $stmt = $pdo->prepare("
        SELECT p.*, o.nome as orgao_nome, o.sigla as orgao_sigla, o.email as orgao_email
        FROM pedidos p
        LEFT JOIN orgaos o ON p.orgao_id = o.id
        WHERE p.protocolo = ?
    ");
    $stmt->execute([$protocolo]);
    $pedido = $stmt->fetch();

    if (!$pedido) {
        $_SESSION['error_message'] = "Pedido não encontrado.";
        header("Location: meus-pedidos.php");
        exit;
    }

    // Verificar se o usuário tem permissão para ver este pedido
    $tem_permissao = false;

    if ($_SESSION['user_type'] === 'interno') {
        $tem_permissao = true; // Usuários internos podem ver todos
    } elseif (isset($_SESSION['user_documento'])) {
        // Verificar CPF ou CNPJ
        $tem_permissao = ($pedido['cpf_solicitante'] === $_SESSION['user_documento'] ||
            $pedido['cnpj_solicitante'] === $_SESSION['user_documento']);
    } elseif (isset($_SESSION['user_email'])) {
        // Verificar email
        $tem_permissao = ($pedido['email_solicitante'] === $_SESSION['user_email']);
    }

    if (!$tem_permissao) {
        $_SESSION['error_message'] = "Você não tem permissão para visualizar este pedido.";
        header("Location: meus-pedidos.php");
        exit;
    }

    // Buscar histórico do pedido (se existir a tabela)
    $historico = [];
    try {
        $stmt = $pdo->prepare("
            SELECT h.*, u.nome as usuario_nome
            FROM pedidos_historico h
            LEFT JOIN usuarios u ON h.usuario_id = u.id
            WHERE h.pedido_id = ?
            ORDER BY h.created_at DESC
        ");
        $stmt->execute([$pedido['id']]);
        $historico = $stmt->fetchAll();
    } catch (Exception $e) {
        // Tabela de histórico pode não existir ainda
    }

    // Buscar anexos (se existir a tabela)
    $anexos = [];
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM pedidos_anexos
            WHERE pedido_id = ?
            ORDER BY created_at DESC
        ");
        $stmt->execute([$pedido['id']]);
        $anexos = $stmt->fetchAll();
    } catch (Exception $e) {
        // Tabela de anexos pode não existir ainda
    }
} catch (Exception $e) {
    $_SESSION['error_message'] = "Erro ao carregar pedido: " . $e->getMessage();
    header("Location: meus-pedidos.php");
    exit;
}

// Calcular dias restantes
$prazo_dias = null;
if (!empty($pedido['prazo_atendimento'])) {
    $prazo = new DateTime($pedido['prazo_atendimento']);
    $hoje = new DateTime();
    $diff = $hoje->diff($prazo);
    $prazo_dias = $diff->invert ? -$diff->days : $diff->days;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Pedido <?= htmlspecialchars($protocolo) ?> - E-SIC Rio Claro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .timeline {
            position: relative;
            padding: 20px 0;
        }

        .timeline-item {
            position: relative;
            padding-left: 40px;
            padding-bottom: 30px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #dee2e6;
        }

        .timeline-item:last-child::before {
            display: none;
        }

        .timeline-icon {
            position: absolute;
            left: 0;
            top: 0;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: white;
        }

        .info-label {
            font-weight: 600;
            color: #6c757d;
            margin-bottom: 0.25rem;
        }

        .info-value {
            color: #212529;
            margin-bottom: 1rem;
        }
    </style>
</head>

<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark hero-gradient">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= $_SESSION['user_type'] === 'interno' ? 'dashboard.php' : 'index.php' ?>">
                <img src="assets/images/logo-rioclaro.svg" alt="Logo Rio Claro" height="32" class="me-2" onerror="this.style.display='none'">
                E-SIC Rio Claro
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $_SESSION['user_type'] === 'interno' ? 'admin-pedidos.php' : 'meus-pedidos.php' ?>">
                            <i class="bi bi-arrow-left"></i> Voltar
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="helpDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-question-circle"></i> Ajuda
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="helpDropdown">
                            <li><a class="dropdown-item" href="guia-acesso.html" target="_blank">
                                    <i class="bi bi-book"></i> Cidadão (Guia de Uso)
                                </a></li>
                            <li><a class="dropdown-item" href="sobre.php">
                                    <i class="bi bi-info-circle"></i> Sobre
                                </a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="bi bi-box-arrow-right"></i> Sair
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <!-- Cabeçalho do Pedido -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-2">
                            <i class="bi bi-file-earmark-text me-2"></i>
                            <?= htmlspecialchars($pedido['assunto'] ?? 'Pedido de Informação') ?>
                        </h2>
                        <p class="text-muted mb-0">
                            <strong>Protocolo:</strong> <?= htmlspecialchars($pedido['protocolo']) ?>
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <?php
                        $status_class = 'secondary';
                        $status_icon = 'circle';
                        $status_texto = $pedido['status'] ?? 'Aguardando';

                        switch (strtolower($pedido['status'] ?? '')) {
                            case 'aguardando':
                                $status_class = 'warning';
                                $status_icon = 'clock';
                                break;
                            case 'em_analise':
                                $status_class = 'info';
                                $status_icon = 'hourglass-split';
                                $status_texto = 'Em Análise';
                                break;
                            case 'respondido':
                                $status_class = 'success';
                                $status_icon = 'check-circle';
                                $status_texto = 'Respondido';
                                break;
                            case 'negado':
                                $status_class = 'danger';
                                $status_icon = 'x-circle';
                                $status_texto = 'Negado';
                                break;
                            case 'prorrogado':
                                $status_class = 'primary';
                                $status_icon = 'calendar-plus';
                                $status_texto = 'Prorrogado';
                                break;
                        }
                        ?>
                        <span class="badge bg-<?= $status_class ?> fs-6 px-3 py-2">
                            <i class="bi bi-<?= $status_icon ?>"></i> <?= $status_texto ?>
                        </span>
                        <?php if ($prazo_dias !== null): ?>
                            <div class="mt-2">
                                <?php if ($prazo_dias > 0): ?>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar-event"></i>
                                        Prazo: <?= $prazo_dias ?> dia<?= $prazo_dias > 1 ? 's' : '' ?> restante<?= $prazo_dias > 1 ? 's' : '' ?>
                                    </small>
                                <?php elseif ($prazo_dias === 0): ?>
                                    <small class="text-warning">
                                        <i class="bi bi-exclamation-triangle"></i>
                                        Prazo vence hoje!
                                    </small>
                                <?php else: ?>
                                    <small class="text-danger">
                                        <i class="bi bi-exclamation-circle"></i>
                                        Prazo vencido há <?= abs($prazo_dias) ?> dia<?= abs($prazo_dias) > 1 ? 's' : '' ?>
                                    </small>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Coluna Principal -->
            <div class="col-lg-8">
                <!-- Descrição do Pedido -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-file-text me-2"></i>Descrição do Pedido</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0" style="white-space: pre-wrap;"><?= htmlspecialchars($pedido['descricao_pedido'] ?? 'Sem descrição') ?></p>
                    </div>
                </div>

                <!-- Resposta (se houver) -->
                <?php if (!empty($pedido['resposta'])): ?>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="bi bi-reply-fill me-2"></i>Resposta do Órgão</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-0" style="white-space: pre-wrap;"><?= htmlspecialchars($pedido['resposta']) ?></p>
                            <?php if (!empty($pedido['data_resposta'])): ?>
                                <hr>
                                <small class="text-muted">
                                    <i class="bi bi-calendar-check"></i>
                                    Respondido em: <?= date('d/m/Y H:i', strtotime($pedido['data_resposta'])) ?>
                                </small>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Anexos -->
                <?php if (!empty($anexos)): ?>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-paperclip me-2"></i>Anexos</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <?php foreach ($anexos as $anexo): ?>
                                    <a href="<?= htmlspecialchars($anexo['caminho_arquivo']) ?>"
                                        class="list-group-item list-group-item-action"
                                        target="_blank">
                                        <i class="bi bi-file-earmark"></i>
                                        <?= htmlspecialchars($anexo['nome_arquivo']) ?>
                                        <small class="text-muted">(<?= number_format($anexo['tamanho'] / 1024, 2) ?> KB)</small>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Coluna Lateral -->
            <div class="col-lg-4">
                <!-- Informações do Solicitante -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-person me-2"></i>Solicitante</h5>
                    </div>
                    <div class="card-body">
                        <div class="info-label">Nome:</div>
                        <div class="info-value"><?= htmlspecialchars($pedido['nome_solicitante'] ?? 'Não informado') ?></div>

                        <?php if (!empty($pedido['email_solicitante'])): ?>
                            <div class="info-label">E-mail:</div>
                            <div class="info-value"><?= htmlspecialchars($pedido['email_solicitante']) ?></div>
                        <?php endif; ?>

                        <?php if (!empty($pedido['cpf_solicitante'])): ?>
                            <div class="info-label">CPF:</div>
                            <div class="info-value"><?= htmlspecialchars($pedido['cpf_solicitante']) ?></div>
                        <?php endif; ?>

                        <?php if (!empty($pedido['cnpj_solicitante'])): ?>
                            <div class="info-label">CNPJ:</div>
                            <div class="info-value"><?= htmlspecialchars($pedido['cnpj_solicitante']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Informações do Pedido -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informações</h5>
                    </div>
                    <div class="card-body">
                        <div class="info-label">Data de Abertura:</div>
                        <div class="info-value">
                            <?= date('d/m/Y H:i', strtotime($pedido['created_at'])) ?>
                        </div>

                        <?php if (!empty($pedido['prazo_atendimento'])): ?>
                            <div class="info-label">Prazo de Atendimento:</div>
                            <div class="info-value">
                                <?= date('d/m/Y', strtotime($pedido['prazo_atendimento'])) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($pedido['orgao_nome'])): ?>
                            <div class="info-label">Órgão Responsável:</div>
                            <div class="info-value">
                                <?= htmlspecialchars($pedido['orgao_nome']) ?>
                                <?php if (!empty($pedido['orgao_sigla'])): ?>
                                    (<?= htmlspecialchars($pedido['orgao_sigla']) ?>)
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Histórico -->
                <?php if (!empty($historico)): ?>
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Histórico</h5>
                        </div>
                        <div class="card-body">
                            <div class="timeline">
                                <?php foreach ($historico as $item): ?>
                                    <div class="timeline-item">
                                        <div class="timeline-icon bg-primary">
                                            <i class="bi bi-circle-fill"></i>
                                        </div>
                                        <div>
                                            <strong><?= htmlspecialchars($item['acao']) ?></strong>
                                            <?php if (!empty($item['descricao'])): ?>
                                                <p class="mb-1 text-muted small"><?= htmlspecialchars($item['descricao']) ?></p>
                                            <?php endif; ?>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar"></i>
                                                <?= date('d/m/Y H:i', strtotime($item['created_at'])) ?>
                                                <?php if (!empty($item['usuario_nome'])): ?>
                                                    <br>
                                                    <i class="bi bi-person"></i>
                                                    <?= htmlspecialchars($item['usuario_nome']) ?>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Ações -->
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body text-center">
                <a href="<?= $_SESSION['user_type'] === 'interno' ? 'admin-pedidos.php' : 'meus-pedidos.php' ?>"
                    class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Voltar para Lista
                </a>

                <?php if ($_SESSION['user_type'] !== 'interno' && strtolower($pedido['status']) === 'respondido'): ?>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalRecurso">
                        <i class="bi bi-reply-all"></i> Interpor Recurso
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modal Recurso -->
    <div class="modal fade" id="modalRecurso" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-reply-all me-2"></i>Interpor Recurso</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Lei de Acesso à Informação (LAI):</strong> Você tem o direito de recorrer caso não esteja satisfeito com a resposta recebida.
                    </div>
                    <form method="POST" action="enviar-recurso.php">
                        <input type="hidden" name="pedido_id" value="<?= $pedido['id'] ?>">
                        <input type="hidden" name="protocolo" value="<?= htmlspecialchars($pedido['protocolo']) ?>">

                        <div class="mb-3">
                            <label class="form-label">Justificativa do Recurso <span class="text-danger">*</span></label>
                            <textarea name="justificativa" class="form-control" rows="6" required
                                placeholder="Explique por que você não está satisfeito com a resposta e o que você espera..."></textarea>
                        </div>

                        <div class="alert alert-warning mb-0">
                            <small>
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                O recurso será analisado por uma autoridade superior. O prazo para resposta é de 10 dias.
                            </small>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Enviar Recurso
                            </button>
                        </div>
                    </form>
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
