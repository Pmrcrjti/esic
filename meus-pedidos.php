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

// Se é usuário interno, redirecionar para dashboard admin
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'interno') {
    header("Location: admin-pedidos.php");
    exit;
}

// Verificar expiração da sessão
if (isset($_SESSION['expires_at']) && $_SESSION['expires_at'] < time()) {
    session_destroy();
    header("Location: login.php");
    exit;
}

require_once 'app/config/Database.php';

// Buscar pedidos do usuário
$pedidos = [];
$tabela_nao_existe = false;

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    // Verificar se a tabela pedidos existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'pedidos'");
    if ($stmt->rowCount() === 0) {
        $tabela_nao_existe = true;
        $error_message = "A tabela de pedidos ainda não foi criada no banco de dados.";
    } else {
        // Buscar por CPF/CNPJ (cidadão) ou email (anônimo)
        if (isset($_SESSION['user_documento'])) {
            $stmt = $pdo->prepare("
                SELECT p.*, o.nome as orgao_nome, o.sigla as orgao_sigla
                FROM pedidos p
                LEFT JOIN orgaos o ON p.orgao_id = o.id
                WHERE p.cpf_solicitante = ? OR p.cnpj_solicitante = ?
                ORDER BY p.created_at DESC
            ");
            $stmt->execute([$_SESSION['user_documento'], $_SESSION['user_documento']]);
            $pedidos = $stmt->fetchAll();
        } elseif (isset($_SESSION['user_email'])) {
            $stmt = $pdo->prepare("
                SELECT p.*, o.nome as orgao_nome, o.sigla as orgao_sigla
                FROM pedidos p
                LEFT JOIN orgaos o ON p.orgao_id = o.id
                WHERE p.email_solicitante = ?
                ORDER BY p.created_at DESC
            ");
            $stmt->execute([$_SESSION['user_email']]);
            $pedidos = $stmt->fetchAll();
        }
    }
} catch (Exception $e) {
    // Detectar erro de coluna/tabela não encontrada
    if (
        strpos($e->getMessage(), 'Column not found') !== false ||
        strpos($e->getMessage(), "doesn't exist") !== false ||
        strpos($e->getMessage(), 'Unknown column') !== false
    ) {
        $tabela_nao_existe = true;
        $error_message = "A tabela de pedidos precisa ser criada ou atualizada no banco de dados.";
    } else {
        $error_message = "Erro ao carregar pedidos: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Pedidos - E-SIC Rio Claro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .pedido-card {
            transition: transform 0.2s;
            cursor: pointer;
        }

        .pedido-card:hover {
            transform: translateY(-5px);
        }

        .status-badge {
            font-size: 0.875rem;
            padding: 0.375rem 0.75rem;
        }
    </style>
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
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-house"></i> Início
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#modalNovoPedido">
                            <i class="bi bi-file-earmark-plus"></i> Novo Pedido
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="meus-pedidos.php">
                            <i class="bi bi-list-check"></i> Meus Pedidos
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

    <div class="container py-5">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1"><i class="bi bi-list-check me-2"></i>Meus Pedidos</h2>
                <p class="text-muted mb-0">Acompanhe o status dos seus pedidos de informação</p>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNovoPedido">
                <i class="bi bi-file-earmark-plus"></i> Novo Pedido
            </button>
        </div>

        <!-- Mensagens -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i><?= $_SESSION['success_message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error_message) ?>
                <?php if ($tabela_nao_existe): ?>
                    <hr>
                    <p class="mb-2"><strong>Solução:</strong></p>
                    <ol class="mb-2">
                        <li>Acesse: <a href="verificar-tabelas.php" class="alert-link" target="_blank">verificar-tabelas.php</a></li>
                        <li>Ou execute o SQL: <code>database/create_pedidos_table.sql</code></li>
                    </ol>
                    <a href="verificar-tabelas.php" class="btn btn-sm btn-danger" target="_blank">
                        <i class="bi bi-tools"></i> Criar Tabelas Automaticamente
                    </a>
                <?php endif; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Lista de Pedidos -->
        <?php if (empty($pedidos)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 5rem; color: #ccc;"></i>
                <h4 class="mt-3 text-muted">Nenhum pedido encontrado</h4>
                <p class="text-muted">Você ainda não fez nenhum pedido de informação.</p>
                <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#modalNovoPedido">
                    <i class="bi bi-file-earmark-plus"></i> Fazer Primeiro Pedido
                </button>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($pedidos as $pedido): ?>
                    <div class="col-md-6">
                        <div class="card pedido-card border-0 shadow-sm h-100" onclick="window.location.href='detalhes-pedido.php?protocolo=<?= urlencode($pedido['protocolo']) ?>'">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h5 class="card-title mb-1"><?= htmlspecialchars($pedido['assunto'] ?? $pedido['titulo'] ?? 'Pedido sem título') ?></h5>
                                        <small class="text-muted">Protocolo: <?= htmlspecialchars($pedido['protocolo']) ?></small>
                                    </div>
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
                                    }
                                    ?>
                                    <span class="badge bg-<?= $status_class ?> status-badge">
                                        <i class="bi bi-<?= $status_icon ?>"></i> <?= $status_texto ?>
                                    </span>
                                </div>

                                <p class="card-text text-muted small mb-3">
                                    <?= htmlspecialchars(substr($pedido['descricao_pedido'] ?? $pedido['descricao'] ?? 'Sem descrição', 0, 150)) ?>
                                    <?= strlen($pedido['descricao_pedido'] ?? $pedido['descricao'] ?? '') > 150 ? '...' : '' ?>
                                </p>

                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="bi bi-calendar"></i>
                                        <?= date('d/m/Y H:i', strtotime($pedido['created_at'])) ?>
                                    </small>
                                    <?php if (!empty($pedido['orgao_sigla'])): ?>
                                        <small class="text-muted">
                                            <i class="bi bi-building"></i> <?= htmlspecialchars($pedido['orgao_sigla']) ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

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
                            <label class="form-label">
                                Título do Pedido <span class="text-danger">*</span>
                                <button type="button" class="btn btn-link btn-sm p-0 ms-2" data-bs-toggle="modal" data-bs-target="#exemplosPedidosModal" title="Ver exemplos de pedidos">
                                    <i class="bi bi-question-circle-fill text-primary"></i>
                                </button>
                            </label>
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

    <!-- Modal de Exemplos de Pedidos -->
    <div class="modal fade" id="exemplosPedidosModal" tabindex="-1" aria-labelledby="exemplosPedidosModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="exemplosPedidosModalLabel">
                        <i class="bi bi-lightbulb-fill me-2"></i>Exemplos de Pedidos e-SIC
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="lead text-muted mb-4">
                        Veja alguns exemplos de pedidos que podem ser feitos através do e-SIC:
                    </p>

                    <div class="accordion" id="accordionExemplos">
                        <!-- Licitações e Contratos -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#exemplo1">
                                    <i class="bi bi-file-earmark-text me-2"></i> Licitações e Contratos
                                </button>
                            </h2>
                            <div id="exemplo1" class="accordion-collapse collapse show" data-bs-parent="#accordionExemplos">
                                <div class="accordion-body">
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Cópia do edital da licitação nº 001/2024</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Informações sobre contrato de prestação de serviços de limpeza</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Lista de empresas vencedoras de licitações em 2024</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Valor total gasto com licitações no último trimestre</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Recursos Humanos -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#exemplo2">
                                    <i class="bi bi-people me-2"></i> Recursos Humanos
                                </button>
                            </h2>
                            <div id="exemplo2" class="accordion-collapse collapse" data-bs-parent="#accordionExemplos">
                                <div class="accordion-body">
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Número total de servidores ativos da prefeitura</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Informações sobre último concurso público realizado</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Lista de cargos comissionados e respectivos salários</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Folha de pagamento do mês atual (dados anonimizados)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Orçamento e Finanças -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#exemplo3">
                                    <i class="bi bi-cash-coin me-2"></i> Orçamento e Finanças
                                </button>
                            </h2>
                            <div id="exemplo3" class="accordion-collapse collapse" data-bs-parent="#accordionExemplos">
                                <div class="accordion-body">
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Orçamento anual aprovado para Secretaria de Educação</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Relatório de despesas com publicidade em 2024</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Receitas arrecadadas com IPTU no último ano</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Transferências federais recebidas em 2024</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Obras e Infraestrutura -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#exemplo4">
                                    <i class="bi bi-building me-2"></i> Obras e Infraestrutura
                                </button>
                            </h2>
                            <div id="exemplo4" class="accordion-collapse collapse" data-bs-parent="#accordionExemplos">
                                <div class="accordion-body">
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Projeto de reforma da Escola Municipal João Silva</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Cronograma de obras de pavimentação no Bairro Centro</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Valores gastos com recapeamento de ruas em 2024</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Lista de obras públicas em andamento</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Educação e Saúde -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#exemplo5">
                                    <i class="bi bi-hospital me-2"></i> Educação e Saúde
                                </button>
                            </h2>
                            <div id="exemplo5" class="accordion-collapse collapse" data-bs-parent="#accordionExemplos">
                                <div class="accordion-body">
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Número de alunos matriculados na rede municipal</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Lista de medicamentos disponíveis na farmácia básica</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Horários de funcionamento das UBS (Unidades Básicas de Saúde)</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Investimentos em merenda escolar no ano corrente</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Meio Ambiente -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#exemplo6">
                                    <i class="bi bi-tree me-2"></i> Meio Ambiente
                                </button>
                            </h2>
                            <div id="exemplo6" class="accordion-collapse collapse" data-bs-parent="#accordionExemplos">
                                <div class="accordion-body">
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Relatório de coleta seletiva do município</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Dados sobre qualidade do ar em Rio Claro</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Licenças ambientais concedidas em 2024</li>
                                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Projetos de reflorestamento em andamento</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info mt-4">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Dica:</strong> Seja específico no seu pedido, indicando datas, locais e detalhes que possam ajudar a identificar a informação desejada.
                    </div>

                    <div class="alert alert-warning mt-3">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Importante:</strong> Não utilize o e-SIC para denúncias, reclamações ou sugestões. Para isso, utilize a Ouvidoria Municipal.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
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
