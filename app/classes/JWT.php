<?php

/**
 * Classe JWT (JSON Web Token)
 * Implementação simples e segura de JWT sem dependências externas
 */
class JWT
{
    // Chave secreta para assinar tokens (carregada do .env ou fallback)
    private static $secret_key = null;

    // Algoritmo de criptografia
    private static $algorithm = 'HS256';

    // Tempo de expiração padrão (1 hora)
    private static $expiration_time = 3600;

    /**
     * Inicializa a chave secreta do .env
     */
    private static function initSecretKey()
    {
        if (self::$secret_key === null) {
            self::$secret_key = $_ENV['JWT_SECRET'] ?? $_ENV['JWT_SECRET_KEY'] ?? 'e-sic-rioclaro-2025-jwt-secret-key-change-in-production';
        }
    }

    /**
     * Codifica string em Base64 URL-safe
     */
    private static function base64UrlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Decodifica string Base64 URL-safe
     */
    private static function base64UrlDecode($data)
    {
        return base64_decode(strtr($data, '-_', '+/'));
    }

    /**
     * Gera assinatura HMAC SHA256
     */
    private static function sign($data)
    {
        self::initSecretKey();
        return hash_hmac('sha256', $data, self::$secret_key, true);
    }

    /**
     * Cria um novo JWT
     *
     * @param array $payload Dados do usuário
     * @param int $exp_time Tempo de expiração em segundos (opcional)
     * @return string Token JWT
     */
    public static function encode($payload, $exp_time = null)
    {
        // Usar expiração do .env se não especificado
        if ($exp_time === null) {
            $exp_time = intval($_ENV['JWT_EXPIRATION'] ?? self::$expiration_time);
        }

        // Header padrão JWT
        $header = [
            'typ' => 'JWT',
            'alg' => self::$algorithm
        ];

        // Adicionar timestamps
        $now = time();
        $payload['iat'] = $now; // Issued At
        $payload['exp'] = $now + $exp_time; // Expiration

        // Codificar header e payload
        $headerEncoded = self::base64UrlEncode(json_encode($header));
        $payloadEncoded = self::base64UrlEncode(json_encode($payload));

        // Criar assinatura
        $signature = self::base64UrlEncode(
            self::sign($headerEncoded . '.' . $payloadEncoded)
        );

        // Retornar token completo
        return $headerEncoded . '.' . $payloadEncoded . '.' . $signature;
    }

    /**
     * Decodifica e valida um JWT
     *
     * @param string $token Token JWT
     * @return array|false Payload do token ou false se inválido
     */
    public static function decode($token)
    {
        try {
            // Separar partes do token
            $parts = explode('.', $token);
            if (count($parts) !== 3) {
                return false;
            }

            list($headerEncoded, $payloadEncoded, $signatureEncoded) = $parts;

            // Verificar assinatura
            $signature = self::base64UrlDecode($signatureEncoded);
            $expectedSignature = self::sign($headerEncoded . '.' . $payloadEncoded);

            if (!hash_equals($signature, $expectedSignature)) {
                return false; // Assinatura inválida
            }

            // Decodificar payload
            $payload = json_decode(self::base64UrlDecode($payloadEncoded), true);

            // Verificar expiração
            if (isset($payload['exp']) && $payload['exp'] < time()) {
                return false; // Token expirado
            }

            return $payload;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Verifica se o token é válido
     *
     * @param string $token Token JWT
     * @return bool True se válido, false caso contrário
     */
    public static function verify($token)
    {
        return self::decode($token) !== false;
    }

    /**
     * Extrai o token do header Authorization
     *
     * @return string|null Token ou null se não encontrado
     */
    public static function getBearerToken()
    {
        $headers = self::getAuthorizationHeader();

        if (!empty($headers)) {
            if (preg_match('/Bearer\s(\S+)/', $headers, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }

    /**
     * Obtém o header Authorization
     *
     * @return string|null
     */
    private static function getAuthorizationHeader()
    {
        if (isset($_SERVER['Authorization'])) {
            return trim($_SERVER['Authorization']);
        } elseif (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            return trim($_SERVER['HTTP_AUTHORIZATION']);
        } elseif (function_exists('apache_request_headers')) {
            $requestHeaders = apache_request_headers();
            $requestHeaders = array_combine(
                array_map('ucwords', array_keys($requestHeaders)),
                array_values($requestHeaders)
            );
            if (isset($requestHeaders['Authorization'])) {
                return trim($requestHeaders['Authorization']);
            }
        }

        return null;
    }

    /**
     * Configura chave secreta customizada
     *
     * @param string $key Nova chave secreta
     */
    public static function setSecretKey($key)
    {
        self::$secret_key = $key;
    }

    /**
     * Configura tempo de expiração padrão
     *
     * @param int $seconds Segundos até expiração
     */
    public static function setExpirationTime($seconds)
    {
        self::$expiration_time = $seconds;
    }
}
