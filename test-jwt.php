<?php

/**
 * Script de teste para verificar JWT
 */

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/app/classes/JWT.php';

echo "=== Teste de JWT ===\n\n";

// 1. Verificar carregamento do .env
echo "1. Verificando variáveis de ambiente:\n";
echo "   JWT_SECRET: " . ($_ENV['JWT_SECRET'] ?? 'NÃO ENCONTRADO') . "\n";
echo "   JWT_EXPIRATION: " . ($_ENV['JWT_EXPIRATION'] ?? 'NÃO ENCONTRADO') . "\n\n";

// 2. Testar geração de token
echo "2. Gerando token JWT de teste:\n";
$payload = [
    'user_id' => 1,
    'email' => 'teste@esic.local',
    'nivel' => 'admin'
];

$token = JWT::encode($payload, 300); // 5 minutos
echo "   Token gerado: " . substr($token, 0, 50) . "...\n\n";

// 3. Testar decodificação
echo "3. Decodificando token:\n";
$decoded = JWT::decode($token);

if ($decoded) {
    echo "   ✓ Token válido!\n";
    echo "   User ID: " . $decoded['user_id'] . "\n";
    echo "   Email: " . $decoded['email'] . "\n";
    echo "   Nível: " . $decoded['nivel'] . "\n";
    echo "   Expira em: " . date('Y-m-d H:i:s', $decoded['exp']) . "\n\n";
} else {
    echo "   ✗ Erro ao decodificar token\n\n";
}

// 4. Testar token inválido
echo "4. Testando token inválido:\n";
$invalidToken = $token . "x"; // Modificar token
$invalidDecoded = JWT::decode($invalidToken);

if ($invalidDecoded === false) {
    echo "   ✓ Token inválido corretamente rejeitado\n\n";
} else {
    echo "   ✗ ERRO: Token inválido foi aceito!\n\n";
}

echo "=== Teste concluído ===\n";
