<?php
session_start();

// Se já autenticado, redirecionar
if (isset($_SESSION['user_authenticated']) && $_SESSION['user_authenticated'] === true) {
    if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'interno') {
        header('Location: dashboard.php');
    } else {
        header('Location: index.php');
    }
    exit;
}

require_once 'app/config/Database.php';
require_once 'app/classes/Email.php';
require_once 'app/helpers/FlashMessage.php';

$error_message = '';
$success_message = '';

// Login Interno (Funcionários)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login_interno') {
    try {
        $usuario = trim($_POST['usuario'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if (empty($usuario) || empty($senha)) {
            $error_message = "Por favor, preencha todos os campos.";
        } else {
            $db = Database::getInstance();
            $pdo = $db->getConnection();

            // SEGURANÇA: Usar prepared statements para prevenir SQL Injection
            $stmt = $pdo->prepare("SELECT u.*, o.nome as orgao_nome FROM usuarios u LEFT JOIN orgaos o ON u.orgao_id = o.id WHERE u.email = ? AND u.ativo = 1");
            $stmt->execute([$usuario]);
            $user = $stmt->fetch();

            // SEGURANÇA: Usar password_verify() para comparar senha de forma segura
            // NUNCA comparar senhas diretamente ou registrar senhas em logs
            if ($user && password_verify($senha, $user['senha'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['nome'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['perfil'];
                $_SESSION['user_orgao'] = $user['orgao_nome'];
                $_SESSION['user_type'] = 'interno';
                $_SESSION['user_authenticated'] = true;
                $_SESSION['expires_at'] = time() + (8 * 60 * 60);

                $stmt = $pdo->prepare("UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?");
                $stmt->execute([$user['id']]);

                // Enviar e-mail de confirmação de login
                try {
                    $emailSender = new Email();
                    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Desconhecido';
                    $emailSender->sendLoginConfirmationInternal(
                        $user['email'],
                        $user['nome'],
                        $user['perfil'],
                        $user['orgao_nome'] ?? 'N/A',
                        $ip
                    );
                } catch (Exception $e) {
                    error_log("Erro ao enviar e-mail de confirmação: " . $e->getMessage());
                }

                // Definir mensagem de sucesso via flash message (POST/SESSION)
                FlashMessage::success("Bem-vindo, {$user['nome']}! Login realizado com sucesso.");

                header('Location: dashboard.php');
                exit;
            } else {
                $error_message = "Usuário ou senha inválidos.";
            }
        }
    } catch (Exception $e) {
        $error_message = "Erro: " . $e->getMessage();
    }
}

// Login Cidadão
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login_cidadao') {
    try {
        $tipo_pessoa = $_POST['tipo_pessoa'] ?? '';
        $documento = preg_replace('/[^0-9]/', '', $_POST['documento'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if (empty($tipo_pessoa) || empty($documento) || empty($senha)) {
            $error_message = "Por favor, preencha todos os campos.";
        } else {
            // Validar CPF/CNPJ
            if ($tipo_pessoa === 'cpf' && strlen($documento) !== 11) {
                $error_message = "CPF inválido.";
            } elseif ($tipo_pessoa === 'cnpj' && strlen($documento) !== 14) {
                $error_message = "CNPJ inválido.";
            } else {
                // Buscar usuário no banco de dados
                $db = Database::getInstance();
                $pdo = $db->getConnection();

                $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE cpf = ? AND tipo IN ('cidadao', 'empresa') AND ativo = 1");
                $stmt->execute([$documento]);
                $user = $stmt->fetch();

                // Verificar se usuário existe e senha está correta
                if ($user && password_verify($senha, $user['senha'])) {
                    // Criar sessão de cidadão
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_documento'] = $documento;
                    $_SESSION['user_tipo_pessoa'] = $tipo_pessoa;
                    $_SESSION['user_name'] = $user['nome'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_type'] = 'cidadao';
                    $_SESSION['user_authenticated'] = true;
                    $_SESSION['expires_at'] = time() + (8 * 60 * 60);

                    // Atualizar último login
                    $stmt = $pdo->prepare("UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?");
                    $stmt->execute([$user['id']]);

                    // Enviar e-mail de confirmação de login
                    try {
                        $emailSender = new Email();
                        $ip = $_SERVER['REMOTE_ADDR'] ?? 'Desconhecido';
                        $emailSender->sendLoginConfirmationCitizen(
                            $user['email'],
                            $user['nome'],
                            $documento,
                            $tipo_pessoa,
                            $ip
                        );
                    } catch (Exception $e) {
                        error_log("Erro ao enviar e-mail de confirmação: " . $e->getMessage());
                    }

                    header('Location: index.php');
                    exit;
                } else {
                    $error_message = "CPF/CNPJ ou senha inválidos.";
                }
            }
        }
    } catch (Exception $e) {
        $error_message = "Erro: " . $e->getMessage();
    }
}

// Acesso Anônimo - DESABILITADO (identificação obrigatória)
if (isset($_GET['anonimo']) && $_GET['anonimo'] === '1') {
    $_SESSION['error_message'] = "Acesso anônimo não é permitido. Por favor, faça login como cidadão ou acesse o sistema interno.";
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-SIC Rio Claro</title>
    <meta name="description" content="Sistema de Login - E-SIC Prefeitura Municipal de Rio Claro - RJ">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body.hero-gradient {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            overflow-x: hidden;
        }

        .container-fluid.login-content {
            padding-left: 15px;
            padding-right: 15px;
        }

        .login-header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .login-content {
            margin-top: 2rem;
            margin-bottom: 2rem;
            min-height: calc(100vh - 140px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: none;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }

        @media (max-width: 768px) {
            .login-content {
                margin-top: 1rem;
                margin-bottom: 1rem;
                min-height: calc(100vh - 100px);
                padding-left: 10px;
                padding-right: 10px;
            }

            .col-lg-6 {
                padding: 2rem !important;
            }
        }
    </style>
</head>

<body class="hero-gradient">
    <!-- Header -->
    <div class="login-header">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-dark">
                <span class="navbar-brand fw-bold">
                    <img src="assets/images/logo-pmrcrj.png" alt="Logo Rio Claro" height="32" class="me-2" onerror="this.style.display='none'">
                    E-SIC Rio Claro
                </span>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarLogin">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarLogin">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white" href="#" id="helpDropdownLogin" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-question-circle"></i> Ajuda
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="helpDropdownLogin">
                                <li><a class="dropdown-item" href="guia-acesso.html" target="_blank">
                                        <i class="bi bi-book"></i> Cidadão (Guia de Uso)
                                    </a></li>
                                <li><a class="dropdown-item" href="sobre.php">
                                        <i class="bi bi-info-circle"></i> Sobre
                                    </a></li>
                            </ul>
                        </li>
                    </ul>
                    <div class="d-flex align-items-center text-white ms-3">
                        <small>
                            <i class="bi bi-telephone"></i> (24) 99828-1427 •
                            <i class="bi bi-envelope"></i> pmrc@rioclaro.rj.gov.br
                        </small>
                    </div>
                </div>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container-fluid login-content">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-11 col-md-12">
                <div class="row bg-white rounded-4 login-card overflow-hidden mx-auto">
                    <!-- Lado Esquerdo - Informações -->
                    <div class="col-lg-6 bg-light p-5 d-flex flex-column justify-content-center">
                        <div class="text-center mb-4">
                            <img src="assets/images/logo-pmrcrj.png" alt="Logo Prefeitura" class="mb-3" style="max-height: 100px;" onerror="this.style.display='none'">
                            <h2 class="text-primary mb-2">E-SIC Rio Claro</h2>
                            <p class="text-muted lead">Sistema Eletrônico de Informações ao Cidadão</p>
                            <p class="text-muted">Prefeitura Municipal de Rio Claro - RJ</p>
                        </div>

                        <div class="alert alert-info border-primary">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-info-circle text-primary me-2"></i>
                                <strong>Lei de Acesso à Informação</strong>
                            </div>
                            <p class="mb-2">Garantindo transparência e acesso às informações públicas conforme Lei nº 12.527/2011.</p>

                            <div class="row text-center mt-3">
                                <div class="col-4">
                                    <i class="bi bi-shield-check text-success fs-3"></i>
                                    <small class="d-block text-muted">Seguro</small>
                                </div>
                                <div class="col-4">
                                    <i class="bi bi-clock text-info fs-3"></i>
                                    <small class="d-block text-muted">24h</small>
                                </div>
                                <div class="col-4">
                                    <i class="bi bi-people text-warning fs-3"></i>
                                    <small class="d-block text-muted">Cidadão</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lado Direito - Login -->
                    <div class="col-lg-6 p-5 d-flex flex-column justify-content-center">
                        <div class="text-center mb-4">
                            <h3 class="text-primary mb-2">Acesso ao Sistema</h3>
                            <p class="text-muted">Escolha seu tipo de acesso</p>
                        </div>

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

                        <!-- Abas de Login -->
                        <ul class="nav nav-pills nav-justified mb-4" id="loginTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="cidadao-tab" data-bs-toggle="pill" data-bs-target="#cidadao" type="button" role="tab">
                                    <i class="bi bi-person"></i> Cidadão
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="interno-tab" data-bs-toggle="pill" data-bs-target="#interno" type="button" role="tab">
                                    <i class="bi bi-building"></i> Interno
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="loginTabsContent">
                            <!-- Login Cidadão -->
                            <div class="tab-pane fade show active" id="cidadao" role="tabpanel">
                                <form id="formCidadao" method="POST" action="login.php" class="needs-validation" novalidate>
                                    <input type="hidden" name="action" value="login_cidadao">
                                    <div class="mb-3">
                                        <label for="tipoPessoa" class="form-label">
                                            <i class="bi bi-person-badge"></i> Tipo de Pessoa
                                        </label>
                                        <select class="form-select" id="tipoPessoa" name="tipo_pessoa" required>
                                            <option value="">Selecione...</option>
                                            <option value="cpf">Pessoa Física (CPF)</option>
                                            <option value="cnpj">Pessoa Jurídica (CNPJ)</option>
                                        </select>
                                        <div class="invalid-feedback">Por favor, selecione o tipo de pessoa.</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="documentoCidadao" class="form-label">
                                            <i class="bi bi-person-vcard"></i> <span id="labelDocumento">CPF/CNPJ</span>
                                        </label>
                                        <input type="text" class="form-control" id="documentoCidadao" name="documento" placeholder="000.000.000-00" required maxlength="18">
                                        <div class="invalid-feedback">Por favor, informe um documento válido.</div>
                                    </div>
                                    <div class="mb-4">
                                        <label for="senhaCidadao" class="form-label">
                                            <i class="bi bi-lock"></i> Senha
                                        </label>
                                        <input type="password" class="form-control" id="senhaCidadao" name="senha" placeholder="Sua senha" required>
                                        <div class="invalid-feedback">Por favor, informe sua senha.</div>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100 mb-3">
                                        <i class="bi bi-box-arrow-in-right"></i> Acessar como Cidadão
                                    </button>
                                    <div class="d-grid mb-2">
                                        <a href="auth/registro.php" class="btn btn-outline-success">
                                            <i class="bi bi-person-plus me-1"></i> Cadastrar Cidadão
                                        </a>
                                        </a>
                                    </div>
                                    <div class="text-center mb-3">
                                        <a href="recuperar-senha.php" class="text-muted text-decoration-none">
                                            <small><i class="bi bi-key-fill"></i> Esqueci minha senha</small>
                                        </a>
                                    </div>
                                    <div class="text-center">
                                        <small class="text-muted">
                                            <i class="bi bi-lock"></i> É necessário fazer login para acessar o sistema
                                        </small>
                                    </div>
                                </form>
                            </div>

                            <!-- Login Interno -->
                            <div class="tab-pane fade" id="interno" role="tabpanel">
                                <form id="formInterno" method="POST" action="login.php" class="needs-validation" novalidate>
                                    <input type="hidden" name="action" value="login_interno">
                                    <div class="mb-3">
                                        <label for="usuarioInterno" class="form-label">
                                            <i class="bi bi-person-badge"></i> Usuário (E-mail)
                                        </label>
                                        <input type="email" class="form-control" id="usuarioInterno" name="usuario" placeholder="seu.email@exemplo.com" required>
                                        <div class="invalid-feedback">Por favor, informe seu e-mail.</div>
                                    </div>
                                    <div class="mb-4">
                                        <label for="senhaInterno" class="form-label">
                                            <i class="bi bi-key"></i> Senha
                                        </label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="senhaInterno" name="senha" placeholder="Sua senha" required>
                                            <button class="btn btn-outline-secondary" type="button" id="toggleSenha">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                        <div class="invalid-feedback">Por favor, informe sua senha.</div>
                                    </div>
                                    <button type="submit" class="btn btn-success w-100 mb-3">
                                        <i class="bi bi-shield-lock"></i> Acessar Sistema Interno
                                    </button>
                                    <div class="text-center">
                                        <a href="recuperar-senha.php" class="text-muted text-decoration-none">
                                            <small><i class="bi bi-question-circle"></i> Esqueci minha senha</small>
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle senha
        document.getElementById('toggleSenha')?.addEventListener('click', function() {
            const senha = document.getElementById('senhaInterno');
            const icon = this.querySelector('i');
            if (senha.type === 'password') {
                senha.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                senha.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });

        // Máscara CPF/CNPJ
        const tipoPessoa = document.getElementById('tipoPessoa');
        const documento = document.getElementById('documentoCidadao');
        const labelDocumento = document.getElementById('labelDocumento');

        tipoPessoa?.addEventListener('change', function() {
            documento.value = '';
            if (this.value === 'cpf') {
                labelDocumento.textContent = 'CPF';
                documento.placeholder = '000.000.000-00';
                documento.maxLength = 14;
            } else if (this.value === 'cnpj') {
                labelDocumento.textContent = 'CNPJ';
                documento.placeholder = '00.000.000/0000-00';
                documento.maxLength = 18;
            }
        });

        documento?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            const tipo = tipoPessoa.value;

            if (tipo === 'cpf' && value.length <= 11) {
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
            } else if (tipo === 'cnpj' && value.length <= 14) {
                value = value.replace(/^(\d{2})(\d)/, '$1.$2');
                value = value.replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3');
                value = value.replace(/\.(\d{3})(\d)/, '.$1/$2');
                value = value.replace(/(\d{4})(\d)/, '$1-$2');
            }

            e.target.value = value;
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
