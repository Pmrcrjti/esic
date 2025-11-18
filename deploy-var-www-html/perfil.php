<?php
session_start();
require_once 'app/middleware/AuthMiddleware.php';
require_once 'app/config/Database.php';
require_once 'app/helpers/FlashMessage.php';

// Requer autenticação para acessar a página
AuthMiddleware::requireAuth();

$user_id = $_SESSION['user_id'] ?? null;
$user = null;

if ($user_id) {
    try {
        $db = Database::getInstance();
        $pdo = $db->getConnection();
        $stmt = $pdo->prepare("SELECT nome, email, tipo FROM usuarios WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        FlashMessage::set('error', 'Erro ao buscar dados do usuário.');
        // Opcional: redirecionar ou apenas mostrar a mensagem na página
    }
}

if (!$user) {
    // Se o usuário não for encontrado no banco de dados por algum motivo
    FlashMessage::set('error', 'Usuário não encontrado. Por favor, faça login novamente.');
    header('Location: logout.php');
    exit;
}

// Lógica para atualizar o perfil (será implementada)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Aqui virá o código para processar o formulário de atualização
    FlashMessage::set('info', 'A funcionalidade de atualização de perfil ainda não foi implementada.');
    header('Location: perfil.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - E-SIC Rio Claro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
</head>

<body class="bg-light">

    <?php include_once 'includes/navbar.php'; ?>

    <main class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header hero-gradient text-white">
                        <h4 class="my-2"><i class="bi bi-person-badge"></i> Meu Perfil</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="perfil.php" method="POST" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome Completo</label>
                                <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($user['nome']) ?>" required>
                                <div class="invalid-feedback">Por favor, informe seu nome.</div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                                <div class="invalid-feedback">Por favor, informe um email válido.</div>
                            </div>

                            <hr class="my-4">

                            <h5 class="mb-3">Alterar Senha</h5>
                            <p class="text-muted small">Deixe os campos abaixo em branco se não desejar alterar sua senha.</p>

                            <div class="mb-3">
                                <label for="senha_atual" class="form-label">Senha Atual</label>
                                <input type="password" class="form-control" id="senha_atual" name="senha_atual">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nova_senha" class="form-label">Nova Senha</label>
                                    <input type="password" class="form-control" id="nova_senha" name="nova_senha">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="confirmar_nova_senha" class="form-label">Confirmar Nova Senha</label>
                                    <input type="password" class="form-control" id="confirmar_nova_senha" name="confirmar_nova_senha">
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <a href="dashboard.php" class="btn btn-secondary me-md-2">Cancelar</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-2"></i>Salvar Alterações
                                </button>
                            </div>
                        </form>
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

    <?php require_once 'app/helpers/render-flash-messages.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js?v=<?= time() ?>"></script>
    <script src="assets/js/flash-messages.js?v=<?= time() ?>"></script>
</body>

</html>
