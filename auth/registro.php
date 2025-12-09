<?php
session_start();
require_once __DIR__ . '/../app/config/Database.php';
require_once __DIR__ . '/../app/helpers/CpfCnpjValidator.php';
$success_message = '';
$error_message = '';
// Gera um token CSRF simples se não existir
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
$old_data = [];
if (!function_exists('url')) {
    function url($path)
    {
        // Mapeamento de rotas para arquivos reais
        $routes = [
            '/auth/login' => '/esic/login.php',
            '/auth/registro' => '/esic/auth/registro.php',
            '/termos' => '#',
            '/privacidade' => '#',
        ];

        if (isset($routes[$path])) {
            return $routes[$path];
        }

        $path = ltrim($path, '/');
        return '/' . $path;
    }
}

// Processa cadastro se POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_data = $_POST;
    // Validação básica
    $nome = trim($_POST['nome'] ?? '');
    $cpf = preg_replace('/\D/', '', $_POST['cpf'] ?? '');
    $tipo_pessoa = $_POST['tipo_pessoa'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';
    $aceito_termos = isset($_POST['aceito_termos']);

    if (!$nome || !$cpf || !$tipo_pessoa || !$email || !$senha || !$confirmar_senha || !$aceito_termos) {
        $error_message = 'Preencha todos os campos obrigatórios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'E-mail inválido.';
    } elseif ($senha !== $confirmar_senha) {
        $error_message = 'As senhas não coincidem.';
    } elseif (strlen($senha) < 8) {
        $error_message = 'A senha deve ter pelo menos 8 caracteres.';
    } else {
        // Valida CPF/CNPJ com validador robusto
        $validacao = CpfCnpjValidator::validar($cpf);
        if (!$validacao['valido']) {
            $error_message = $validacao['mensagem'] . '. Por favor, informe um documento válido.';
        } else {
            // Conectar ao banco
            $db = Database::getInstance();
            $pdo = $db->getConnection();
            // Verifica se já existe
            $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ? OR cpf = ?');
            $stmt->execute([$email, $cpf]);
            if ($stmt->fetch()) {
                $error_message = 'Já existe um usuário com este e-mail ou CPF.';
            } else {
                $hash = password_hash($senha, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('INSERT INTO usuarios (nome, cpf, email, senha, tipo, ativo) VALUES (?, ?, ?, ?, ?, 1)');
                $tipo = $tipo_pessoa === 'fisica' ? 'cidadao' : 'empresa';
                if ($stmt->execute([$nome, $cpf, $email, $hash, $tipo])) {
                    $success_message = 'Cadastro realizado com sucesso! Você já pode fazer login.';
                    $old_data = [];
                } else {
                    $error_message = 'Erro ao cadastrar. Tente novamente.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta - E-SIC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>
    <header class="py-3 bg-primary text-white mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <span class="fw-bold fs-4">E-SIC Rio Claro</span>
            <a href="../esic/login.php" class="btn btn-outline-light btn-sm">Voltar para Login</a>
        </div>
    </header>
    <main>
        <?php
        // Corrige links dos botões Google e Gov.br e do login na view
        ob_start();
        require __DIR__ . '/../app/views/auth/registro.php';
        $conteudo = ob_get_clean();
        // Remove botões Google e Gov.br
        $conteudo = preg_replace('/<div class="row g-2 mb-4">.*?<\/div>\s*/s', '', $conteudo);
        // Corrige link "Faça login" - procura pelo padrão real após renderização
        $conteudo = str_replace('href="/esic/login"', 'href="../esic/login.php"', $conteudo);
        // Torna CPF/CNPJ obrigatório e valida
        $conteudo = preg_replace('/<input type="text" class="form-control" id="cpf" name="cpf"/', '<input type="text" class="form-control" id="cpf" name="cpf" required', $conteudo);
        $conteudo = preg_replace('/<input type="text" class="form-control" id="cnpj" name="cnpj"/', '<input type="text" class="form-control" id="cnpj" name="cnpj" required', $conteudo);
        // Corrige action do formulário para POST local
        $conteudo = preg_replace('/<form([^>]*)action=\"[^\"]*\"/', '<form$1action="/esic/auth/registro.php"', $conteudo);
        echo $conteudo;
        ?>
    </main>
    <footer class="py-4 bg-light text-center text-muted mt-5">
        <small>&copy; <?= date('Y') ?> Prefeitura Municipal de Rio Claro - E-SIC</small>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
<script>
    // Máscara dinâmica para CPF/CNPJ
    document.addEventListener('DOMContentLoaded', function() {
        const tipoPessoa = document.getElementById('tipo_pessoa');
        const cpfInput = document.getElementById('cpf');
        if (!tipoPessoa || !cpfInput) return;

        function maskCpfCnpj(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (tipoPessoa.value === 'juridica') {
                // CNPJ: 00.000.000/0000-00
                value = value.replace(/(\d{2})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d)/, '$1/$2');
                value = value.replace(/(\d{4})(\d{1,2})$/, '$1-$2');
            } else {
                // CPF: 000.000.000-00
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
            }
            e.target.value = value;
        }

        tipoPessoa.addEventListener('change', function() {
            cpfInput.value = '';
            cpfInput.placeholder = tipoPessoa.value === 'juridica' ? '00.000.000/0000-00' : '000.000.000-00';
            cpfInput.maxLength = tipoPessoa.value === 'juridica' ? 18 : 14;
        });
        cpfInput.addEventListener('input', maskCpfCnpj);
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
