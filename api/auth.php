<?php

/**
 * API de Autenticação com JWT
 * Endpoint: /api/auth.php
 */

// Carregar bootstrap para configuração e variáveis de ambiente
require_once __DIR__ . '/../bootstrap.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Responder OPTIONS para CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../app/config/Database.php';
require_once '../app/classes/JWT.php';

// JWT agora lê a chave secreta automaticamente do .env via $_ENV['JWT_SECRET']

try {
    $action = $_REQUEST['action'] ?? '';

    switch ($action) {
        case 'login':
            login();
            break;

        case 'verify':
            verifyToken();
            break;

        case 'refresh':
            refreshToken();
            break;

        case 'logout':
            logout();
            break;

        default:
            throw new Exception('Ação não especificada');
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

/**
 * Login - Autentica usuário e retorna JWT
 */
function login()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método não permitido');
    }

    $data = json_decode(file_get_contents('php://input'), true);
    $email = $data['email'] ?? '';
    $senha = $data['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        throw new Exception('E-mail e senha são obrigatórios');
    }

    $db = Database::getInstance();
    $pdo = $db->getConnection();

    // Buscar usuário
    $stmt = $pdo->prepare("
        SELECT
            u.id,
            u.nome,
            u.email,
            u.senha,
            u.perfil,
            u.orgao_id,
            u.ativo,
            o.nome as orgao_nome,
            o.sigla as orgao_sigla
        FROM usuarios u
        LEFT JOIN orgaos o ON u.orgao_id = o.id
        WHERE u.email = ?
    ");

    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if (!$usuario) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Credenciais inválidas'
        ]);
        exit;
    }

    // Verificar senha
    if (!password_verify($senha, $usuario['senha'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Credenciais inválidas'
        ]);
        exit;
    }

    // Verificar se usuário está ativo
    if (!$usuario['ativo']) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Usuário inativo. Entre em contato com o administrador.'
        ]);
        exit;
    }

    // Atualizar último login
    $stmt = $pdo->prepare("UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?");
    $stmt->execute([$usuario['id']]);

    // Criar payload do JWT
    $payload = [
        'user_id' => $usuario['id'],
        'nome' => $usuario['nome'],
        'email' => $usuario['email'],
        'perfil' => $usuario['perfil'],
        'orgao_id' => $usuario['orgao_id'],
        'orgao_nome' => $usuario['orgao_nome'],
        'orgao_sigla' => $usuario['orgao_sigla']
    ];

    // Gerar tokens
    $accessToken = JWT::encode($payload, 3600); // 1 hora
    $refreshToken = JWT::encode(['user_id' => $usuario['id']], 604800); // 7 dias

    // Retornar resposta
    echo json_encode([
        'success' => true,
        'message' => 'Login realizado com sucesso',
        'data' => [
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
            'token_type' => 'Bearer',
            'expires_in' => 3600,
            'user' => [
                'id' => $usuario['id'],
                'nome' => $usuario['nome'],
                'email' => $usuario['email'],
                'perfil' => $usuario['perfil'],
                'orgao' => [
                    'id' => $usuario['orgao_id'],
                    'nome' => $usuario['orgao_nome'],
                    'sigla' => $usuario['orgao_sigla']
                ]
            ]
        ]
    ]);
}

/**
 * Verifica se o token é válido
 */
function verifyToken()
{
    $token = JWT::getBearerToken();

    if (!$token) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Token não fornecido'
        ]);
        exit;
    }

    $payload = JWT::decode($token);

    if (!$payload) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Token inválido ou expirado'
        ]);
        exit;
    }

    echo json_encode([
        'success' => true,
        'message' => 'Token válido',
        'data' => $payload
    ]);
}

/**
 * Renova o access token usando refresh token
 */
function refreshToken()
{
    $data = json_decode(file_get_contents('php://input'), true);
    $refreshToken = $data['refresh_token'] ?? '';

    if (empty($refreshToken)) {
        throw new Exception('Refresh token não fornecido');
    }

    $payload = JWT::decode($refreshToken);

    if (!$payload || !isset($payload['user_id'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Refresh token inválido'
        ]);
        exit;
    }

    // Buscar usuário atualizado
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    $stmt = $pdo->prepare("
        SELECT
            u.id,
            u.nome,
            u.email,
            u.perfil,
            u.orgao_id,
            u.ativo,
            o.nome as orgao_nome,
            o.sigla as orgao_sigla
        FROM usuarios u
        LEFT JOIN orgaos o ON u.orgao_id = o.id
        WHERE u.id = ? AND u.ativo = 1
    ");

    $stmt->execute([$payload['user_id']]);
    $usuario = $stmt->fetch();

    if (!$usuario) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Usuário não encontrado ou inativo'
        ]);
        exit;
    }

    // Criar novo payload
    $newPayload = [
        'user_id' => $usuario['id'],
        'nome' => $usuario['nome'],
        'email' => $usuario['email'],
        'perfil' => $usuario['perfil'],
        'orgao_id' => $usuario['orgao_id'],
        'orgao_nome' => $usuario['orgao_nome'],
        'orgao_sigla' => $usuario['orgao_sigla']
    ];

    // Gerar novo access token
    $newAccessToken = JWT::encode($newPayload, 3600);

    echo json_encode([
        'success' => true,
        'message' => 'Token renovado com sucesso',
        'data' => [
            'access_token' => $newAccessToken,
            'token_type' => 'Bearer',
            'expires_in' => 3600
        ]
    ]);
}

/**
 * Logout (invalidação de token seria feita em blacklist - não implementado)
 */
function logout()
{
    // Em produção, adicionar token em blacklist (Redis, banco, etc)
    echo json_encode([
        'success' => true,
        'message' => 'Logout realizado com sucesso'
    ]);
}
