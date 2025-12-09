<?php
session_start();

// Suprimir warnings de email em ambiente de desenvolvimento
error_reporting(E_ALL & ~E_WARNING);

// Se já autenticado, redirecionar
if (isset($_SESSION['user_authenticated']) && $_SESSION['user_authenticated'] === true) {
    header('Location: index.php');
    exit;
}

require_once 'app/config/Database.php';
require_once 'app/classes/Email.php';

$success_message = '';
$error_message = '';
$step = 'email'; // email ou codigo

// Verificar se token foi enviado para redefinir senha
$reset_token = $_GET['token'] ?? '';
if (!empty($reset_token)) {
    $step = 'reset';
}

// Passo 1: Solicitar e-mail
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'solicitar') {
    try {
        $email = trim($_POST['email'] ?? '');

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = "Por favor, informe um e-mail válido.";
        } else {
            $db = Database::getInstance();
            $pdo = $db->getConnection();

            // Verificar se usuário existe e é cidadão (tipo)
            $stmt = $pdo->prepare("SELECT id, nome FROM usuarios WHERE email = ? AND tipo = 'cidadao'");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user) {
                // Gerar token de recuperação (válido por 1 hora)
                $token = bin2hex(random_bytes(32));
                $expires_at = date('Y-m-d H:i:s', time() + 3600);

                // Salvar token no banco
                $stmt = $pdo->prepare("
                    UPDATE usuarios
                    SET reset_token = ?, reset_expires = ?
                    WHERE id = ?
                ");
                $stmt->execute([$token, $expires_at, $user['id']]);

                // Enviar e-mail com link de recuperação
                try {
                    $emailSender = new Email();
                    $reset_link = "https://" . $_SERVER['HTTP_HOST'] . "/esic/recuperar-senha.php?token=" . $token;

                    $emailSender->sendPasswordReset(
                        $email,
                        $user['nome'],
                        $reset_link,
                        $expires_at
                    );

                    $success_message = "E-mail de recuperação enviado! Verifique sua caixa de entrada e spam.";
                } catch (Exception $e) {
                    error_log("Erro ao enviar e-mail: " . $e->getMessage());
                    $error_message = "Erro ao enviar e-mail. Tente novamente mais tarde.";
                }
            } else {
                // Mensagem genérica por segurança (não confirmar se e-mail existe)
                $success_message = "Se esse e-mail está registrado, você receberá um link de recuperação.";
            }
        }
    } catch (Exception $e) {
        $error_message = "Erro: " . $e->getMessage();
    }
}

// Passo 2: Redefinir senha com token
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'redefinir') {
    try {
        $token = trim($_POST['token'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $confirmar_senha = $_POST['confirmar_senha'] ?? '';

        if (empty($token) || empty($senha) || empty($confirmar_senha)) {
            $error_message = "Por favor, preencha todos os campos.";
        } elseif ($senha !== $confirmar_senha) {
            $error_message = "As senhas não coincidem.";
        } elseif (strlen($senha) < 8) {
            $error_message = "A senha deve ter pelo menos 8 caracteres.";
        } else {
            $db = Database::getInstance();
            $pdo = $db->getConnection();

            // Verificar token válido
            $stmt = $pdo->prepare("
                SELECT id, nome, email FROM usuarios
                WHERE reset_token = ? AND reset_expires > NOW()
            ");
            $stmt->execute([$token]);
            $user = $stmt->fetch();

            if ($user) {
                // Atualizar senha
                $hash = password_hash($senha, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("
                    UPDATE usuarios
                    SET senha = ?, reset_token = NULL, reset_expires = NULL
                    WHERE id = ?
                ");
                $stmt->execute([$hash, $user['id']]);

                // Enviar e-mail de confirmação
                try {
                    $emailSender = new Email();
                    $emailSender->sendPasswordResetConfirmation(
                        $user['email'],
                        $user['nome']
                    );
                } catch (Exception $e) {
                    error_log("Erro ao enviar e-mail de confirmação: " . $e->getMessage());
                }

                $success_message = "Senha redefinida com sucesso! Você já pode fazer login.";
                $step = 'email'; // Voltar para solicitação
            } else {
                $error_message = "Link inválido ou expirado. Por favor, solicite uma nova recuperação.";
                $step = 'email';
            }
        }
    } catch (Exception $e) {
        $error_message = "Erro: " . $e->getMessage();
    }
}

// Se token foi enviado via GET, validar
if (!empty($reset_token) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    try {
        $db = Database::getInstance();
        $pdo = $db->getConnection();

        $stmt = $pdo->prepare("
            SELECT id FROM usuarios
            WHERE reset_token = ? AND reset_expires > NOW()
        ");
        $stmt->execute([$reset_token]);

        if (!$stmt->fetch()) {
            $error_message = "Link inválido ou expirado. Por favor, solicite uma nova recuperação.";
            $reset_token = '';
            $step = 'email';
        }
    } catch (Exception $e) {
        $error_message = "Erro: " . $e->getMessage();
        $step = 'email';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Senha - E-SIC Rio Claro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body.hero-gradient {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            overflow-x: hidden;
        }

        .login-content {
            margin-top: 2rem;
            margin-bottom: 2rem;
            min-height: calc(100vh - 140px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .recovery-card {
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: none;
            width: 100%;
            max-width: 500px;
        }

        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
        }

        .step {
            flex: 1;
            text-align: center;
            padding: 0.5rem;
        }

        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9ecef;
            color: #6c757d;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            font-weight: bold;
        }

        .step.active .step-number {
            background: var(--primary-color);
            color: white;
        }

        .step-line {
            position: absolute;
            top: 20px;
            left: 25%;
            right: 25%;
            height: 2px;
            background: #e9ecef;
            z-index: -1;
        }
    </style>
</head>

<body class="hero-gradient">
    <!-- Header -->
    <div style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255, 255, 255, 0.2);">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-dark">
                <span class="navbar-brand fw-bold">
                    <img src="assets/images/logo-rioclaro.svg" alt="Logo Rio Claro" height="32" class="me-2" onerror="this.style.display='none'">
                    E-SIC Rio Claro
                </span>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarRecuperacao">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarRecuperacao">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white" href="#" id="helpDropdownRecuperacao" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-question-circle"></i> Ajuda
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="helpDropdownRecuperacao">
                                <li><a class="dropdown-item" href="guia-acesso.html" target="_blank">
                                        <i class="bi bi-book"></i> Cidadão (Guia de Uso)
                                    </a></li>
                                <li><a class="dropdown-item" href="sobre.php">
                                        <i class="bi bi-info-circle"></i> Sobre
                                    </a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container login-content">
        <div class="recovery-card card">
            <div class="card-body p-5">
                <!-- Cabeçalho -->
                <div class="text-center mb-4">
                    <div class="mb-3">
                        <i class="bi bi-key text-primary" style="font-size: 2.5rem;"></i>
                    </div>
                    <h3 class="text-primary mb-2">Recuperar Senha</h3>
                    <p class="text-muted">Redefinir sua senha de acesso</p>
                </div>

                <!-- Mensagens -->
                <?php if ($error_message): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?= htmlspecialchars($error_message) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($success_message): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <?= htmlspecialchars($success_message) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Passo 1: Solicitar E-mail -->
                <?php if ($step === 'email'): ?>
                    <form method="POST" action="recuperar-senha.php" class="needs-validation" novalidate>
                        <input type="hidden" name="action" value="solicitar">

                        <div class="mb-4">
                            <label for="emailRecuperar" class="form-label">
                                <i class="bi bi-envelope"></i> E-mail Cadastrado
                            </label>
                            <input type="email" class="form-control" id="emailRecuperar" name="email" placeholder="seu@email.com" required>
                            <div class="invalid-feedback">Por favor, informe um e-mail válido.</div>
                            <small class="text-muted d-block mt-2">
                                <i class="bi bi-info-circle"></i> Enviaremos um link de recuperação para este e-mail
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            <i class="bi bi-envelope-check"></i> Enviar Link de Recuperação
                        </button>

                        <div class="text-center">
                            <a href="login.php" class="text-muted text-decoration-none">
                                <small><i class="bi bi-arrow-left"></i> Voltar para Login</small>
                            </a>
                        </div>
                    </form>

                    <!-- Passo 2: Redefinir Senha -->
                <?php elseif ($step === 'reset'): ?>
                    <form method="POST" action="recuperar-senha.php" class="needs-validation" novalidate>
                        <input type="hidden" name="action" value="redefinir">
                        <input type="hidden" name="token" value="<?= htmlspecialchars($reset_token) ?>">

                        <div class="mb-3">
                            <label for="novaSenha" class="form-label">
                                <i class="bi bi-key"></i> Nova Senha
                            </label>
                            <input type="password" class="form-control" id="novaSenha" name="senha" minlength="8" placeholder="Mínimo 8 caracteres" required>
                            <div class="invalid-feedback">A senha deve ter pelo menos 8 caracteres.</div>
                        </div>

                        <div class="mb-4">
                            <label for="confirmarSenha" class="form-label">
                                <i class="bi bi-key"></i> Confirmar Nova Senha
                            </label>
                            <input type="password" class="form-control" id="confirmarSenha" name="confirmar_senha" minlength="8" placeholder="Confirme a senha" required>
                            <div class="invalid-feedback">As senhas devem coincidir.</div>
                        </div>

                        <!-- Password Strength Indicator -->
                        <div class="mb-3">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar" id="password-strength" style="width: 0%"></div>
                            </div>
                            <small class="text-muted" id="password-help">Mínimo 8 caracteres</small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            <i class="bi bi-check-circle"></i> Redefinir Senha
                        </button>

                        <div class="text-center">
                            <a href="login.php" class="text-muted text-decoration-none">
                                <small><i class="bi bi-arrow-left"></i> Voltar para Login</small>
                            </a>
                        </div>
                    </form>
                <?php endif; ?>

                <!-- Dicas de Segurança -->
                <div class="alert alert-info mt-4" role="alert">
                    <small>
                        <i class="bi bi-shield-check"></i> <strong>Dicas de Segurança:</strong>
                        <ul class="mb-0 mt-2 ps-3">
                            <li>Nunca compartilhe seu link de recuperação</li>
                            <li>Escolha uma senha forte e única</li>
                            <li>Use caracteres especiais, números e letras</li>
                            <li>O link expira em 1 hora por segurança</li>
                        </ul>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password strength indicator
        document.getElementById('novaSenha')?.addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('password-strength');
            const helpText = document.getElementById('password-help');

            let strength = 0;
            let feedback = '';

            if (password.length >= 8) strength += 25;
            else feedback = 'Mínimo 8 caracteres';

            if (/[A-Z]/.test(password)) strength += 25;
            if (/[a-z]/.test(password)) strength += 25;
            if (/[\d\W]/.test(password)) strength += 25;

            strengthBar.style.width = strength + '%';
            strengthBar.className = 'progress-bar';

            if (strength < 50) {
                strengthBar.classList.add('bg-danger');
                if (!feedback) feedback = 'Senha fraca';
            } else if (strength < 75) {
                strengthBar.classList.add('bg-warning');
                if (!feedback) feedback = 'Senha razoável';
            } else if (strength < 100) {
                strengthBar.classList.add('bg-info');
                if (!feedback) feedback = 'Senha boa';
            } else {
                strengthBar.classList.add('bg-success');
                if (!feedback) feedback = 'Senha forte';
            }

            helpText.textContent = feedback;
        });

        // Validação Bootstrap
        (function() {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();

        // Validar confirmação de senha
        document.getElementById('confirmarSenha')?.addEventListener('input', function() {
            const senha = document.getElementById('novaSenha').value;
            if (this.value && this.value === senha) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else if (this.value) {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            }
        });
    </script>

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
</body>

</html>
