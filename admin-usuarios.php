<?php
session_start();

// Incluir dependências
require_once 'app/config/Database.php';
require_once 'app/middleware/AuthMiddleware.php';
require_once 'app/helpers/CpfCnpjValidator.php';

// Verificar autenticação e se é administrador
AuthMiddleware::requireAdmin();

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    // Buscar estatísticas de usuários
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

    // Buscar todos os usuários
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

    // Buscar órgãos para o formulário
    $stmt_orgaos = $pdo->query("SELECT * FROM orgaos WHERE ativo = 1 ORDER BY nome");
    $orgaos = $stmt_orgaos->fetchAll();
} catch (Exception $e) {
    $error_message = "Erro ao carregar dados: " . $e->getMessage();
}

// Processar formulário de novo usuário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'criar_usuario') {
    try {
        $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);
        $cpf = isset($_POST['cpf']) ? preg_replace('/[^0-9]/', '', $_POST['cpf']) : null;

        // SEGURANÇA: A senha é criptografada com password_hash() antes de ser salva no banco
        // NUNCA salvar senhas em texto plano ou registrar em logs
        $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
        $perfil = $_POST['perfil'];
        $orgao_id = $_POST['orgao_id'];
        $telefone = trim($_POST['telefone'] ?? '');

        // Verificar se email já existe
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            $error_message = "Este e-mail já está cadastrado no sistema.";
        }
        // Verificar e validar CPF (se informado)
        elseif ($cpf) {
            $validacao = CpfCnpjValidator::validar($cpf);
            if (!$validacao['valido']) {
                $error_message = $validacao['mensagem'] . '. Por favor, informe um CPF válido.';
            } else {
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE cpf = ?");
                $stmt->execute([$cpf]);
                if ($stmt->fetchColumn() > 0) {
                    $error_message = "Este CPF já está cadastrado no sistema.";
                }
            }
        }

        // Se não houver erros, inserir usuário
        if (!isset($error_message)) {
            $stmt = $pdo->prepare("
                INSERT INTO usuarios (nome, email, cpf, senha, perfil, orgao_id, telefone, ativo, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, 1, NOW())
            ");

            if ($stmt->execute([$nome, $email, $cpf, $senha, $perfil, $orgao_id, $telefone])) {
                $_SESSION['success_message'] = "Usuário criado com sucesso!";
                header('Location: admin-usuarios.php');
                exit;
            }
        }
    } catch (Exception $e) {
        $error_message = "Erro ao criar usuário: " . $e->getMessage();
    }
}

// Processar ações (ativar/desativar/excluir)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    try {
        switch ($_POST['action']) {
            case 'ativar':
                $id = $_POST['id'];
                $stmt = $pdo->prepare("UPDATE usuarios SET ativo = 1 WHERE id = ?");
                $stmt->execute([$id]);
                $_SESSION['success_message'] = "Usuário ativado com sucesso!";
                break;

            case 'desativar':
                $id = $_POST['id'];
                $stmt = $pdo->prepare("UPDATE usuarios SET ativo = 0 WHERE id = ?");
                $stmt->execute([$id]);
                $_SESSION['success_message'] = "Usuário desativado com sucesso!";
                break;

            case 'excluir':
                $id = $_POST['id'];
                $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
                $stmt->execute([$id]);
                $_SESSION['success_message'] = "Usuário excluído com sucesso!";
                break;

            case 'editar':
                $id = $_POST['id'];
                $nome = trim($_POST['nome']);
                $email = trim($_POST['email']);
                $cpf = isset($_POST['cpf']) ? preg_replace('/[^0-9]/', '', $_POST['cpf']) : null;
                $perfil = $_POST['perfil'];
                $orgao_id = $_POST['orgao_id'];
                $telefone = trim($_POST['telefone'] ?? '');

                // Verificar se email já existe em outro usuário
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE email = ? AND id != ?");
                $stmt->execute([$email, $id]);
                if ($stmt->fetchColumn() > 0) {
                    $_SESSION['error_message'] = "Este e-mail já está cadastrado em outro usuário.";
                    header('Location: admin-usuarios.php');
                    exit;
                }

                // Validar CPF se informado
                if ($cpf) {
                    $validacao = CpfCnpjValidator::validar($cpf);
                    if (!$validacao['valido']) {
                        $_SESSION['error_message'] = $validacao['mensagem'] . '. Por favor, informe um CPF válido.';
                        header('Location: admin-usuarios.php');
                        exit;
                    }
                }

                // Atualizar dados
                $sql = "UPDATE usuarios SET nome = ?, email = ?, cpf = ?, perfil = ?, orgao_id = ?, telefone = ?";
                $params = [$nome, $email, $cpf, $perfil, $orgao_id, $telefone];

                // Se senha foi informada, atualizar também
                if (!empty($_POST['senha'])) {
                    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
                    $sql .= ", senha = ?";
                    $params[] = $senha;
                }

                $sql .= " WHERE id = ?";
                $params[] = $id;

                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $_SESSION['success_message'] = "Usuário atualizado com sucesso!";
                break;
        }
        header('Location: admin-usuarios.php');
        exit;
    } catch (Exception $e) {
        $error_message = "Erro ao processar ação: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Usuários - E-SIC Rio Claro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .stats-card {
            transition: transform 0.2s;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
        }
    </style>
</head>

<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark hero-gradient">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <img src="assets/images/logo-rioclaro.svg" alt="Logo Rio Claro" height="32" class="me-2" onerror="this.style.display='none'">
                E-SIC Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin-pedidos.php">
                            <i class="bi bi-file-earmark-text"></i> Pedidos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="admin-usuarios.php">
                            <i class="bi bi-people"></i> Usuários
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin-relatorios.php">
                            <i class="bi bi-graph-up"></i> Relatórios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin-configuracoes.php">
                            <i class="bi bi-gear"></i> Configurações
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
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
                <i class="bi bi-exclamation-triangle me-2"></i><?= $error_message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1"><i class="bi bi-people me-2"></i>Gerenciar Usuários</h2>
                <p class="text-muted mb-0">Cadastre e gerencie usuários do sistema</p>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNovoUsuario">
                <i class="bi bi-person-plus"></i> Novo Usuário
            </button>
        </div>

        <!-- Estatísticas -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card stats-card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Total</h6>
                                <h3 class="mb-0"><?= $stats['total'] ?? 0 ?></h3>
                            </div>
                            <div class="text-primary fs-1">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Ativos</h6>
                                <h3 class="mb-0 text-success"><?= $stats['ativos'] ?? 0 ?></h3>
                            </div>
                            <div class="text-success fs-1">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Administradores</h6>
                                <h3 class="mb-0 text-info"><?= $stats['administradores'] ?? 0 ?></h3>
                            </div>
                            <div class="text-info fs-1">
                                <i class="bi bi-shield-fill-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Funcionários</h6>
                                <h3 class="mb-0 text-warning"><?= $stats['funcionarios'] ?? 0 ?></h3>
                            </div>
                            <div class="text-warning fs-1">
                                <i class="bi bi-person-badge-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabela de Usuários -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Lista de Usuários</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Usuário</th>
                                <th>E-mail</th>
                                <th>Perfil</th>
                                <th>Órgão</th>
                                <th>Status</th>
                                <th>Cadastro</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($usuarios)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Nenhum usuário cadastrado
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($usuarios as $usuario): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="user-avatar me-2" style="background-color: <?= sprintf('#%06X', mt_rand(0, 0xFFFFFF)) ?>;">
                                                    <?= strtoupper(substr($usuario['nome'], 0, 1)) ?>
                                                </div>
                                                <strong><?= htmlspecialchars($usuario['nome']) ?></strong>
                                            </div>
                                        </td>
                                        <td><?= htmlspecialchars($usuario['email']) ?></td>
                                        <td>
                                            <?php if ($usuario['perfil'] === 'administrador'): ?>
                                                <span class="badge bg-primary">
                                                    <i class="bi bi-shield-fill-check"></i> Administrador
                                                </span>
                                            <?php elseif ($usuario['perfil'] === 'operador'): ?>
                                                <span class="badge bg-info">
                                                    <i class="bi bi-person-badge"></i> Operador
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">
                                                    <i class="bi bi-eye"></i> Consulta
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($usuario['orgao_sigla'] ?? 'N/A') ?></td>
                                        <td>
                                            <?php if ($usuario['ativo']): ?>
                                                <span class="badge bg-success">Ativo</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inativo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($usuario['created_at'])) ?></td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <button type="button" class="btn btn-info" title="Editar" data-bs-toggle="modal" data-bs-target="#modalEditarUsuario" onclick="preencherFormularioEdicao(<?= htmlspecialchars(json_encode($usuario)) ?>)">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <?php if ($usuario['ativo']): ?>
                                                    <form method="POST" class="d-inline" onsubmit="return confirm('Desativar este usuário?')">
                                                        <input type="hidden" name="action" value="desativar">
                                                        <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
                                                        <button type="submit" class="btn btn-warning" title="Desativar">
                                                            <i class="bi bi-pause-circle"></i>
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <form method="POST" class="d-inline">
                                                        <input type="hidden" name="action" value="ativar">
                                                        <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
                                                        <button type="submit" class="btn btn-success" title="Ativar">
                                                            <i class="bi bi-play-circle"></i>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este usuário? Esta ação não pode ser desfeita.')">
                                                    <input type="hidden" name="action" value="excluir">
                                                    <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
                                                    <button type="submit" class="btn btn-danger" title="Excluir">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Novo Usuário -->
    <div class="modal fade" id="modalNovoUsuario" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Novo Usuário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <input type="hidden" name="action" value="criar_usuario">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nome" class="form-label">Nome Completo <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nome" name="nome" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">E-mail <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="cpf" class="form-label">CPF</label>
                                <input type="text" class="form-control" id="cpf" name="cpf" maxlength="14" placeholder="000.000.000-00">
                                <small class="text-muted">Opcional</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="telefone" class="form-label">Telefone</label>
                                <input type="tel" class="form-control" id="telefone" name="telefone" placeholder="(00) 00000-0000">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="senha" class="form-label">Senha <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="senha" name="senha" required minlength="6">
                                <small class="text-muted">Mínimo de 6 caracteres</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="orgao_id" class="form-label">Órgão/Setor <span class="text-danger">*</span></label>
                                <select class="form-select" id="orgao_id" name="orgao_id" required>
                                    <option value="">Selecione...</option>
                                    <?php foreach ($orgaos as $orgao): ?>
                                        <option value="<?= $orgao['id'] ?>"><?= htmlspecialchars($orgao['nome']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="perfil" class="form-label">Perfil de Acesso <span class="text-danger">*</span></label>
                                <select class="form-select" id="perfil" name="perfil" required>
                                    <option value="">Selecione...</option>
                                    <option value="administrador">Administrador</option>
                                    <option value="operador">Operador</option>
                                    <option value="consulta">Consulta</option>
                                </select>
                                <small class="text-muted">Administrador: acesso total | Operador: gerenciar pedidos | Consulta: apenas visualizar</small>
                            </div>
                        </div>
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Importante:</strong> O usuário receberá as credenciais de acesso por e-mail.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Criar Usuário
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Editar Usuário -->
    <div class="modal fade" id="modalEditarUsuario" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Editar Usuário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <input type="hidden" name="action" value="editar">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_nome" class="form-label">Nome Completo <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_nome" name="nome" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_email" class="form-label">E-mail <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="edit_email" name="email" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_cpf" class="form-label">CPF</label>
                                <input type="text" class="form-control" id="edit_cpf" name="cpf" maxlength="14" placeholder="000.000.000-00">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_telefone" class="form-label">Telefone</label>
                                <input type="tel" class="form-control" id="edit_telefone" name="telefone" placeholder="(00) 00000-0000">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_senha" class="form-label">Nova Senha</label>
                                <input type="password" class="form-control" id="edit_senha" name="senha" minlength="6">
                                <small class="text-muted">Deixe em branco para manter a senha atual</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_orgao_id" class="form-label">Órgão/Setor <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit_orgao_id" name="orgao_id" required>
                                    <option value="">Selecione...</option>
                                    <?php foreach ($orgaos as $orgao): ?>
                                        <option value="<?= $orgao['id'] ?>"><?= htmlspecialchars($orgao['nome']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_perfil" class="form-label">Perfil de Acesso <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit_perfil" name="perfil" required>
                                    <option value="">Selecione...</option>
                                    <option value="administrador">Administrador</option>
                                    <option value="operador">Operador</option>
                                    <option value="consulta">Consulta</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Preencher formulário de edição
        function preencherFormularioEdicao(usuario) {
            document.getElementById('edit_id').value = usuario.id;
            document.getElementById('edit_nome').value = usuario.nome;
            document.getElementById('edit_email').value = usuario.email;
            document.getElementById('edit_cpf').value = usuario.cpf || '';
            document.getElementById('edit_telefone').value = usuario.telefone || '';
            document.getElementById('edit_orgao_id').value = usuario.orgao_id || '';
            document.getElementById('edit_perfil').value = usuario.perfil || '';
            document.getElementById('edit_senha').value = ''; // Limpar campo senha
        }

        // Máscara de CPF
        document.getElementById('cpf').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                e.target.value = value;
            }
        });

        // Máscara de Telefone
        document.getElementById('telefone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                value = value.replace(/(\d{2})(\d)/, '($1) $2');
                value = value.replace(/(\d{5})(\d)/, '$1-$2');
                e.target.value = value;
            }
        });

        // Máscaras para modal de edição
        document.getElementById('edit_cpf').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                e.target.value = value;
            }
        });

        document.getElementById('edit_telefone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                value = value.replace(/(\d{2})(\d)/, '($1) $2');
                value = value.replace(/(\d{5})(\d)/, '$1-$2');
                e.target.value = value;
            }
        });
    </script>
</body>

</html>
