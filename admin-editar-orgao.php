<?php
session_start();

// Incluir dependências
require_once 'app/config/Database.php';
require_once 'app/middleware/AuthMiddleware.php';

// Verificar autenticação e se é administrador
AuthMiddleware::requireAdmin();

// Verificar se ID foi fornecido
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    $_SESSION['error_message'] = "ID do órgão não fornecido.";
    header('Location: admin-configuracoes.php');
    exit;
}

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    // Buscar dados do órgão
    $stmt = $pdo->prepare("SELECT * FROM orgaos WHERE id = ?");
    $stmt->execute([$id]);
    $orgao = $stmt->fetch();

    if (!$orgao) {
        $_SESSION['error_message'] = "Órgão não encontrado.";
        header('Location: admin-configuracoes.php');
        exit;
    }
} catch (Exception $e) {
    $_SESSION['error_message'] = "Erro ao carregar dados: " . $e->getMessage();
    header('Location: admin-configuracoes.php');
    exit;
}

// Processar formulário de edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nome = trim($_POST['nome']);
        $sigla = trim($_POST['sigla']);
        $descricao = trim($_POST['descricao'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telefone = trim($_POST['telefone'] ?? '');
        $endereco = trim($_POST['endereco'] ?? '');
        $responsavel = trim($_POST['responsavel'] ?? '');
        $prazo_resposta = (int)($_POST['prazo_resposta'] ?? 20);
        $ordem_exibicao = (int)($_POST['ordem_exibicao'] ?? 0);
        $ativo = isset($_POST['ativo']) ? 1 : 0;

        // Verificar se nome já existe em outro órgão
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM orgaos WHERE nome = ? AND id != ?");
        $stmt->execute([$nome, $id]);
        if ($stmt->fetchColumn() > 0) {
            $error_message = "Já existe outro órgão com este nome.";
        } else {
            // Atualizar órgão
            $stmt = $pdo->prepare("
                UPDATE orgaos
                SET nome = ?,
                    sigla = ?,
                    descricao = ?,
                    email = ?,
                    telefone = ?,
                    endereco = ?,
                    responsavel = ?,
                    prazo_resposta = ?,
                    ordem_exibicao = ?,
                    ativo = ?,
                    updated_at = NOW()
                WHERE id = ?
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
                $ordem_exibicao,
                $ativo,
                $id
            ])) {
                $_SESSION['success_message'] = "Órgão atualizado com sucesso!";
                header('Location: admin-configuracoes.php#orgaos');
                exit;
            } else {
                $error_message = "Erro ao atualizar órgão.";
            }
        }
    } catch (Exception $e) {
        $error_message = "Erro ao processar formulário: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Órgão - E-SIC Rio Claro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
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
                        <a class="nav-link" href="admin-usuarios.php">
                            <i class="bi bi-people"></i> Usuários
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin-relatorios.php">
                            <i class="bi bi-graph-up"></i> Relatórios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="admin-configuracoes.php">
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
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i><?= $error_message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1"><i class="bi bi-building me-2"></i>Editar Órgão</h2>
                <p class="text-muted mb-0">Altere as informações do órgão/secretaria</p>
            </div>
            <a href="admin-configuracoes.php#orgaos" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
        </div>

        <!-- Formulário -->
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Dados do Órgão</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label for="nome" class="form-label">Nome do Órgão <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nome" name="nome"
                                        value="<?= htmlspecialchars($orgao['nome']) ?>" required>
                                    <small class="text-muted">Ex: Secretaria Municipal de Saúde</small>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="sigla" class="form-label">Sigla</label>
                                    <input type="text" class="form-control" id="sigla" name="sigla"
                                        value="<?= htmlspecialchars($orgao['sigla'] ?? '') ?>" maxlength="10">
                                    <small class="text-muted">Ex: SMS</small>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="descricao" class="form-label">Descrição</label>
                                <textarea class="form-control" id="descricao" name="descricao"
                                    rows="3"><?= htmlspecialchars($orgao['descricao'] ?? '') ?></textarea>
                                <small class="text-muted">Breve descrição das atribuições do órgão</small>
                            </div>

                            <hr class="my-4">
                            <h6 class="mb-3">Informações de Contato</h6>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">E-mail</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="<?= htmlspecialchars($orgao['email'] ?? '') ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="telefone" class="form-label">Telefone</label>
                                    <input type="tel" class="form-control" id="telefone" name="telefone"
                                        value="<?= htmlspecialchars($orgao['telefone'] ?? '') ?>"
                                        placeholder="(00) 0000-0000">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="endereco" class="form-label">Endereço</label>
                                <textarea class="form-control" id="endereco" name="endereco"
                                    rows="2"><?= htmlspecialchars($orgao['endereco'] ?? '') ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="responsavel" class="form-label">Responsável</label>
                                <input type="text" class="form-control" id="responsavel" name="responsavel"
                                    value="<?= htmlspecialchars($orgao['responsavel'] ?? '') ?>"
                                    placeholder="Nome do secretário ou responsável">
                            </div>

                            <hr class="my-4">
                            <h6 class="mb-3">Configurações</h6>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="prazo_resposta" class="form-label">Prazo de Resposta (dias)</label>
                                    <input type="number" class="form-control" id="prazo_resposta" name="prazo_resposta"
                                        value="<?= $orgao['prazo_resposta'] ?? 20 ?>" min="1" max="60">
                                    <small class="text-muted">Padrão: 20 dias (conforme Lei 12.527/2011)</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="ordem_exibicao" class="form-label">Ordem de Exibição</label>
                                    <input type="number" class="form-control" id="ordem_exibicao" name="ordem_exibicao"
                                        value="<?= $orgao['ordem_exibicao'] ?? 0 ?>" min="0">
                                    <small class="text-muted">Número menor aparece primeiro na lista</small>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="ativo" name="ativo"
                                        <?= $orgao['ativo'] ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="ativo">
                                        <strong>Órgão Ativo</strong>
                                        <br><small class="text-muted">Quando inativo, não aparece nas opções de novo pedido</small>
                                    </label>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-flex justify-content-between">
                                <a href="admin-configuracoes.php#orgaos" class="btn btn-secondary">
                                    <i class="bi bi-x-lg"></i> Cancelar
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-lg"></i> Salvar Alterações
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Informações adicionais -->
                <div class="card border-0 shadow-sm mt-3">
                    <div class="card-body">
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            <strong>Criado em:</strong> <?= date('d/m/Y H:i', strtotime($orgao['created_at'])) ?>
                            <?php if ($orgao['updated_at']): ?>
                                | <strong>Última atualização:</strong> <?= date('d/m/Y H:i', strtotime($orgao['updated_at'])) ?>
                            <?php endif; ?>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Máscara de Telefone
        document.getElementById('telefone').addEventListener('input', function(e) {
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
    </script>
</body>

</html>
