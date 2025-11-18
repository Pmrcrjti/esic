<?php
session_start();

// Verificar autenticação
if (!isset($_SESSION['user_authenticated']) || $_SESSION['user_authenticated'] !== true) {
    $_SESSION['error_message'] = "Você deve estar autenticado para enviar uma solicitação.";
    header("Location: login.php");
    exit;
}

// Verificar se não é acesso anônimo (identificação obrigatória)
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'anonimo') {
    $_SESSION['error_message'] = "Acesso anônimo não é permitido. Faça login como cidadão ou acesse o sistema interno.";
    header("Location: login.php");
    exit;
}

// Verificar se tem identificação obrigatória (nome e email)
if (empty($_SESSION['user_name']) || empty($_SESSION['user_email'])) {
    $_SESSION['error_message'] = "Dados de identificação incompletos. Por favor, faça login novamente.";
    header("Location: login.php");
    exit;
}

// Verificar se é POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

require_once 'app/config/Database.php';

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    // Coletar dados do formulário
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $orgao_id = !empty($_POST['orgao_id']) ? (int)$_POST['orgao_id'] : null;

    // Validações básicas
    if (empty($titulo) || empty($descricao)) {
        $_SESSION['error_message'] = "Por favor, preencha todos os campos obrigatórios.";
        header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
        exit;
    }

    // Gerar protocolo único (formato: P + ANO (4 dígitos) + SEQUENCIAL (6 dígitos) = P2025000001)
    $ano = date('Y');
    $stmt = $pdo->query("SELECT COUNT(*) FROM pedidos WHERE YEAR(created_at) = $ano");
    $contador = $stmt->fetchColumn() + 1;
    $protocolo = sprintf('P%s%06d', $ano, $contador);

    // Preparar dados do usuário
    $nome = $_SESSION['user_name'] ?? 'Anônimo';
    $email = $_SESSION['user_email'] ?? null;
    $documento = $_SESSION['user_documento'] ?? null;
    $tipo_pessoa = $_SESSION['user_tipo_pessoa'] ?? 'fisica'; // cpf ou cnpj
    $tipo_usuario = $_SESSION['user_type'] ?? 'anonimo';

    // Determinar se é CPF ou CNPJ
    $cpf = null;
    $cnpj = null;
    if ($documento) {
        if ($tipo_pessoa === 'cnpj' || strlen(preg_replace('/\D/', '', $documento)) === 14) {
            $cnpj = $documento;
        } else {
            $cpf = $documento;
        }
    }

    // Inserir pedido no banco usando as colunas corretas da tabela LAI
    $stmt = $pdo->prepare("
        INSERT INTO pedidos (
            protocolo,
            assunto,
            descricao_pedido,
            nome_solicitante,
            email_solicitante,
            cpf_solicitante,
            cnpj_solicitante,
            tipo_pessoa,
            orgao_id,
            status,
            prazo_atendimento,
            created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'aguardando', DATE_ADD(NOW(), INTERVAL 20 DAY), NOW())
    ");

    $stmt->execute([
        $protocolo,
        $titulo,
        $descricao,
        $nome,
        $email,
        $cpf,
        $cnpj,
        $tipo_pessoa,
        $orgao_id
    ]);

    $pedido_id = $pdo->lastInsertId();

    // Enviar e-mail de confirmação (se tiver e-mail)
    if (!empty($email)) {
        try {
            require_once 'app/classes/Email.php';
            $emailSender = new Email();

            $orgao_nome = 'Não especificado';
            if ($orgao_id) {
                $stmt = $pdo->prepare("SELECT nome FROM orgaos WHERE id = ?");
                $stmt->execute([$orgao_id]);
                $orgao_result = $stmt->fetch();
                if ($orgao_result) {
                    $orgao_nome = $orgao_result['nome'];
                }
            }

            $prazo = date('d/m/Y', strtotime('+20 days'));
            $emailSender->sendPedidoConfirmation(
                $email,
                $nome,
                $protocolo,
                $titulo,
                $orgao_nome,
                $prazo
            );
        } catch (Exception $e) {
            // Log do erro, mas não interrompe o processo
            error_log("Erro ao enviar e-mail de confirmação do pedido: " . $e->getMessage());
        }
    }

    // Mensagem de sucesso
    $_SESSION['success_message'] = "Pedido enviado com sucesso! Protocolo: <strong>$protocolo</strong>";
    $_SESSION['protocolo_recente'] = $protocolo;

    // Redirecionar para a página de pedidos
    header("Location: meus-pedidos.php");
    exit;
} catch (Exception $e) {
    $_SESSION['error_message'] = "Erro ao enviar pedido: " . $e->getMessage();
    header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
    exit;
}
