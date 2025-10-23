<?php
session_start();

// Verificar autenticação
if (!isset($_SESSION['user_authenticated']) || $_SESSION['user_authenticated'] !== true) {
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

    // Gerar protocolo único (formato: ESIC-AAAA-NNNNNN)
    $ano = date('Y');
    $stmt = $pdo->query("SELECT COUNT(*) FROM pedidos WHERE YEAR(created_at) = $ano");
    $contador = $stmt->fetchColumn() + 1;
    $protocolo = sprintf('ESIC-%s-%06d', $ano, $contador);

    // Preparar dados do usuário
    $nome = $_SESSION['user_name'] ?? 'Anônimo';
    $email = $_SESSION['user_email'] ?? null;
    $documento = $_SESSION['user_documento'] ?? null;
    $tipo_pessoa = $_SESSION['user_tipo_pessoa'] ?? null;
    $tipo_usuario = $_SESSION['user_type'] ?? 'anonimo';

    // Inserir pedido no banco
    $stmt = $pdo->prepare("
        INSERT INTO pedidos (
            protocolo,
            titulo,
            descricao,
            nome_solicitante,
            email,
            documento,
            tipo_pessoa,
            tipo_usuario,
            orgao_id,
            status,
            created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'aguardando', NOW())
    ");

    $stmt->execute([
        $protocolo,
        $titulo,
        $descricao,
        $nome,
        $email,
        $documento,
        $tipo_pessoa,
        $tipo_usuario,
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
