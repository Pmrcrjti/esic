<?php
session_start();
require_once 'app/config/Database.php';
require_once 'app/middleware/AuthMiddleware.php';

// Verificar autenticação e se é administrador
AuthMiddleware::requireAdmin();

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    // Processar criação de novo órgão
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'criar_orgao') {
        try {
            $nome = trim($_POST['nome']);
            $sigla = trim($_POST['sigla'] ?? '');
            $descricao = trim($_POST['descricao'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telefone = trim($_POST['telefone'] ?? '');
            $endereco = trim($_POST['endereco'] ?? '');
            $responsavel = trim($_POST['responsavel'] ?? '');
            $prazo_resposta = (int)($_POST['prazo_resposta'] ?? 20);
            $ordem_exibicao = (int)($_POST['ordem_exibicao'] ?? 0);

            // Verificar se nome já existe
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM orgaos WHERE nome = ?");
            $stmt->execute([$nome]);
            if ($stmt->fetchColumn() > 0) {
                $_SESSION['error_message'] = "Já existe um órgão com este nome.";
            } else {
                // Inserir órgão
                $stmt = $pdo->prepare("
                    INSERT INTO orgaos (nome, sigla, descricao, email, telefone, endereco, responsavel,
                                      prazo_resposta, ordem_exibicao, ativo, created_at, updated_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, NOW(), NOW())
                ");

                if ($stmt->execute([
                    $nome,
                    $sigla,
                    $descricao,
                    $email,
                    $telefone,
                    $endereco,
                    $responsavel,
                    $prazo_resposta,
                    $ordem_exibicao
                ])) {
                    $_SESSION['success_message'] = "Órgão criado com sucesso!";
                }
            }
            header('Location: admin-configuracoes.php#orgaos');
            exit;
        } catch (Exception $e) {
            $_SESSION['error_message'] = "Erro ao criar órgão: " . $e->getMessage();
        }
    }

    // Buscar configurações
    $stmt = $pdo->query("SELECT * FROM configuracoes WHERE categoria IN ('email', 'geral') ORDER BY categoria, chave");
    $configuracoes = $stmt->fetchAll();

    // Buscar órgãos
    $stmt_orgaos = $pdo->query("SELECT * FROM orgaos ORDER BY ordem_exibicao, nome");
    $orgaos = $stmt_orgaos->fetchAll();
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações de Email - E-SIC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark hero-gradient">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php?tipo=administrador">
                <img src="assets/images/logo-rioclaro.svg" alt="Logo Rio Claro" height="32" class="me-2" onerror="this.style.display='none'">
                E-SIC Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php?tipo=administrador">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin-pedidos.php?tipo=administrador">
                            <i class="bi bi-file-earmark-text"></i> Pedidos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin-usuarios.php?tipo=administrador">
                            <i class="bi bi-people"></i> Usuários
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin-relatorios.php?tipo=administrador">
                            <i class="bi bi-graph-up"></i> Relatórios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="admin-configuracoes.php?tipo=administrador">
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

    <div class="container mt-4">
        <!-- Mensagens -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i><?= $_SESSION['success_message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i><?= $_SESSION['error_message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <div class="row">
            <div class="col-12">
                <h2 class="text-primary fw-bold mb-4">
                    <i class="bi bi-gear"></i> Configurações do Sistema
                </h2>
            </div>
        </div>

        <!-- Mensagens -->
        <div id="alertContainer"></div>

        <!-- Tabs -->
        <ul class="nav nav-tabs mb-4" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#orgaos" type="button">
                    <i class="bi bi-building"></i> Órgãos
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#smtp" type="button">
                    <i class="bi bi-server"></i> Servidor SMTP
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#notificacoes" type="button">
                    <i class="bi bi-bell"></i> Notificações
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#teste" type="button">
                    <i class="bi bi-send-check"></i> Testar Email
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- Órgãos -->
            <div class="tab-pane fade show active" id="orgaos">
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Gerenciar Órgãos e Secretarias</h5>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalNovoOrgao">
                            <i class="bi bi-plus-lg"></i> Novo Órgão
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Ordem</th>
                                        <th>Nome</th>
                                        <th>Sigla</th>
                                        <th>E-mail</th>
                                        <th>Telefone</th>
                                        <th>Prazo (dias)</th>
                                        <th>Status</th>
                                        <th class="text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($orgaos)): ?>
                                        <tr>
                                            <td colspan="8" class="text-center py-4 text-muted">
                                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                                Nenhum órgão cadastrado
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($orgaos as $orgao): ?>
                                            <tr>
                                                <td><?= $orgao['ordem_exibicao'] ?? 0 ?></td>
                                                <td>
                                                    <strong><?= htmlspecialchars($orgao['nome']) ?></strong>
                                                    <?php if ($orgao['responsavel']): ?>
                                                        <br><small class="text-muted">
                                                            <i class="bi bi-person"></i> <?= htmlspecialchars($orgao['responsavel']) ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($orgao['sigla']): ?>
                                                        <span class="badge bg-secondary"><?= htmlspecialchars($orgao['sigla']) ?></span>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= htmlspecialchars($orgao['email'] ?? '-') ?></td>
                                                <td><?= htmlspecialchars($orgao['telefone'] ?? '-') ?></td>
                                                <td><?= $orgao['prazo_resposta'] ?? 20 ?></td>
                                                <td>
                                                    <?php if ($orgao['ativo']): ?>
                                                        <span class="badge bg-success">Ativo</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Inativo</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <a href="admin-editar-orgao.php?id=<?= $orgao['id'] ?>"
                                                        class="btn btn-sm btn-info" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info mt-3">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Importante:</strong> Os órgãos inativos não aparecerão como opção ao criar novos pedidos.
                    A ordem de exibição define a sequência em que aparecem nos formulários.
                </div>
            </div>

            <!-- SMTP -->
            <div class="tab-pane fade" id="smtp">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Configurações do Servidor SMTP</h5>
                    </div>
                    <div class="card-body">
                        <form id="formSMTP">
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label for="smtp_host" class="form-label">Servidor SMTP</label>
                                    <input type="text" class="form-control" id="smtp_host" name="smtp_host"
                                        placeholder="smtp.gmail.com" required>
                                    <div class="form-text">Ex: smtp.gmail.com, smtp.office365.com, localhost</div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="smtp_port" class="form-label">Porta</label>
                                    <input type="number" class="form-control" id="smtp_port" name="smtp_port"
                                        placeholder="587" required>
                                    <div class="form-text">587 (TLS) ou 465 (SSL)</div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="smtp_user" class="form-label">Usuário SMTP</label>
                                    <input type="text" class="form-control" id="smtp_user" name="smtp_user"
                                        placeholder="email@dominio.com">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="smtp_pass" class="form-label">Senha SMTP</label>
                                    <input type="password" class="form-control" id="smtp_pass" name="smtp_pass"
                                        placeholder="••••••••">
                                    <div class="form-text">
                                        <i class="bi bi-info-circle"></i> Deixe em branco para manter a senha atual
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <h6 class="mb-3">Informações do Remetente</h6>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="from_email" class="form-label">Email Remetente</label>
                                    <input type="email" class="form-control" id="from_email" name="from_email"
                                        placeholder="noreply@rioclaro.sp.gov.br" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="from_name" class="form-label">Nome do Remetente</label>
                                    <input type="text" class="form-control" id="from_name" name="from_name"
                                        placeholder="E-SIC Rio Claro" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="base_url" class="form-label">URL Base do Sistema</label>
                                <input type="url" class="form-control" id="base_url" name="base_url"
                                    placeholder="https://esic.rioclaro.sp.gov.br" required>
                                <div class="form-text">URL completa para links nos emails</div>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Salvar Configurações
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Notificações -->
            <div class="tab-pane fade" id="notificacoes">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Gerenciar Notificações Automáticas</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i>
                            Configure quais notificações serão enviadas automaticamente aos cidadãos.
                        </div>

                        <form id="formNotificacoes">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="notificacoes_ativas" checked>
                                <label class="form-check-label" for="notificacoes_ativas">
                                    <strong>Ativar sistema de notificações por email</strong>
                                </label>
                            </div>

                            <hr>

                            <h6>Tipos de Notificações:</h6>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="notif_novo_pedido" checked>
                                <label class="form-check-label" for="notif_novo_pedido">
                                    Novo pedido criado (confirmação)
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="notif_mudanca_status" checked>
                                <label class="form-check-label" for="notif_mudanca_status">
                                    Mudança de status
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="notif_resposta" checked>
                                <label class="form-check-label" for="notif_resposta">
                                    Pedido respondido
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="notif_prazo_proximo" checked>
                                <label class="form-check-label" for="notif_prazo_proximo">
                                    Prazo próximo do vencimento (5 dias)
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="notif_prazo_vencido" checked>
                                <label class="form-check-label" for="notif_prazo_vencido">
                                    Prazo vencido
                                </label>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="notif_novo_recurso" checked>
                                <label class="form-check-label" for="notif_novo_recurso">
                                    Novo recurso criado
                                </label>
                            </div>

                            <hr>

                            <h6>Configurações de Cron:</h6>
                            <p class="text-muted">
                                Para envio automático de notificações, configure o cron para executar:
                            </p>
                            <div class="bg-dark text-light p-3 rounded mb-3">
                                <code>0 8 * * * php /caminho/para/esic/cron/notificacoes.php</code>
                            </div>
                            <small class="text-muted">
                                Esse comando executará o script diariamente às 8h da manhã.
                            </small>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Salvar Preferências
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Teste -->
            <div class="tab-pane fade" id="teste">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Testar Envio de Email</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i>
                            Antes de testar, certifique-se de salvar as configurações SMTP.
                        </div>

                        <form id="formTeste">
                            <div class="mb-3">
                                <label for="email_teste" class="form-label">Email de Destino</label>
                                <input type="email" class="form-control" id="email_teste" name="email_teste"
                                    placeholder="seu@email.com" required>
                            </div>

                            <div class="mb-3">
                                <label for="tipo_email" class="form-label">Tipo de Email</label>
                                <select class="form-select" id="tipo_email" name="tipo_email" required>
                                    <option value="">Selecione...</option>
                                    <option value="teste">Email de Teste Simples</option>
                                    <option value="novo_pedido">Confirmação de Novo Pedido</option>
                                    <option value="resposta">Notificação de Resposta</option>
                                    <option value="prazo_proximo">Alerta de Prazo Próximo</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-send"></i> Enviar Email de Teste
                            </button>
                        </form>

                        <div id="resultadoTeste" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Novo Órgão -->
    <div class="modal fade" id="modalNovoOrgao" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-building me-2"></i>Novo Órgão</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <input type="hidden" name="action" value="criar_orgao">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="nome" class="form-label">Nome do Órgão <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nome" name="nome" required>
                                <small class="text-muted">Ex: Secretaria Municipal de Saúde</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="sigla" class="form-label">Sigla</label>
                                <input type="text" class="form-control" id="sigla" name="sigla" maxlength="10">
                                <small class="text-muted">Ex: SMS</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="descricao" class="form-label">Descrição</label>
                            <textarea class="form-control" id="descricao" name="descricao" rows="2"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" class="form-control" id="email" name="email">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="telefone" class="form-label">Telefone</label>
                                <input type="tel" class="form-control" id="telefone" name="telefone" placeholder="(00) 0000-0000">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="endereco" class="form-label">Endereço</label>
                            <textarea class="form-control" id="endereco" name="endereco" rows="2"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="responsavel" class="form-label">Responsável</label>
                            <input type="text" class="form-control" id="responsavel" name="responsavel">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="prazo_resposta" class="form-label">Prazo de Resposta (dias)</label>
                                <input type="number" class="form-control" id="prazo_resposta" name="prazo_resposta"
                                    value="20" min="1" max="60">
                                <small class="text-muted">Padrão: 20 dias</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="ordem_exibicao" class="form-label">Ordem de Exibição</label>
                                <input type="number" class="form-control" id="ordem_exibicao" name="ordem_exibicao"
                                    value="0" min="0">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Criar Órgão
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        // Máscara de Telefone para o modal
        document.getElementById('telefone')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                if (value.length <= 10) {
                    value = value.replace(/(\d{2})(\d)/, '($1) $2');
                    value = value.replace(/(\d{4})(\d)/, '$1-$2');
                } else {
                    value = value.replace(/(\d{2})(\d)/, '($1) $2');
                    value = value.replace(/(\d{5})(\d)/, '$1-$2');
                }
                e.target.value = value;
            }
        });

        // Se houver hash na URL, ativar a aba correspondente
        window.addEventListener('DOMContentLoaded', function() {
            const hash = window.location.hash;
            if (hash) {
                const tab = document.querySelector(`button[data-bs-target="${hash}"]`);
                if (tab) {
                    const bsTab = new bootstrap.Tab(tab);
                    bsTab.show();
                }
            }
            carregarConfiguracoes();
        });

        // Carregar configurações ao inicializar
        window.addEventListener('DOMContentLoaded', carregarConfiguracoes);

        async function carregarConfiguracoes() {
            try {
                const response = await fetch('api/configuracoes.php?action=listar&categoria=email');
                const data = await response.json();

                if (data.success) {
                    Object.entries(data.data).forEach(([chave, valor]) => {
                        const input = document.getElementById(chave);
                        if (input) {
                            if (input.type === 'checkbox') {
                                input.checked = valor === 'true' || valor === '1';
                            } else {
                                input.value = valor;
                            }
                        }
                    });
                }
            } catch (error) {
                console.error('Erro ao carregar configurações:', error);
            }
        }

        // Salvar configurações SMTP
        document.getElementById('formSMTP')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            formData.append('action', 'salvar_smtp');

            try {
                const response = await fetch('api/configuracoes.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.success) {
                    ESICApp.showToast('Configurações salvas com sucesso!', 'success');
                } else {
                    ESICApp.showToast(data.message, 'danger');
                }
            } catch (error) {
                ESICApp.showToast('Erro ao salvar: ' + error.message, 'danger');
            }
        });

        // Testar email
        document.getElementById('formTeste')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            formData.append('action', 'testar_email');

            const btn = e.target.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Enviando...';

            try {
                const response = await fetch('api/configuracoes.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                const resultado = document.getElementById('resultadoTeste');
                if (data.success) {
                    resultado.innerHTML = `
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i>
                            Email enviado com sucesso! Verifique sua caixa de entrada.
                        </div>
                    `;
                } else {
                    resultado.innerHTML = `
                        <div class="alert alert-danger">
                            <i class="bi bi-x-circle"></i>
                            Erro ao enviar: ${data.message}
                        </div>
                    `;
                }
            } catch (error) {
                document.getElementById('resultadoTeste').innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-x-circle"></i>
                        Erro: ${error.message}
                    </div>
                `;
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-send"></i> Enviar Email de Teste';
            }
        });
    </script>
</body>

</html>
