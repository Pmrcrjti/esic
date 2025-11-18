<?php

/**
 * Sistema de Flash Messages
 * Armazena mensagens temporárias na sessão para exibir após redirect
 */

class FlashMessage
{

    /**
     * Define uma mensagem flash
     * @param string $key Chave da mensagem (success, error, warning, info)
     * @param string $message Texto da mensagem
     */
    public static function set($key, $message)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['flash_messages'][$key] = $message;
    }

    /**
     * Define uma mensagem de sucesso
     * @param string $message Texto da mensagem
     */
    public static function success($message)
    {
        self::set('success', $message);
    }

    /**
     * Define uma mensagem de erro
     * @param string $message Texto da mensagem
     */
    public static function error($message)
    {
        self::set('error', $message);
    }

    /**
     * Define uma mensagem de aviso
     * @param string $message Texto da mensagem
     */
    public static function warning($message)
    {
        self::set('warning', $message);
    }

    /**
     * Define uma mensagem informativa
     * @param string $message Texto da mensagem
     */
    public static function info($message)
    {
        self::set('info', $message);
    }

    /**
     * Obtém uma mensagem flash (e a remove da sessão)
     * @param string $key Chave da mensagem
     * @return string|null A mensagem ou null se não existir
     */
    public static function get($key)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['flash_messages'][$key])) {
            $message = $_SESSION['flash_messages'][$key];
            unset($_SESSION['flash_messages'][$key]);
            return $message;
        }

        return null;
    }

    /**
     * Obtém todas as mensagens flash (e as remove da sessão)
     * @return array Array associativo com todas as mensagens
     */
    public static function getAll()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $messages = $_SESSION['flash_messages'] ?? [];
        unset($_SESSION['flash_messages']);

        return $messages;
    }

    /**
     * Verifica se existe uma mensagem flash
     * @param string $key Chave da mensagem
     * @return bool True se existe, false caso contrário
     */
    public static function has($key)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return isset($_SESSION['flash_messages'][$key]);
    }

    /**
     * Remove todas as mensagens flash
     */
    public static function clear()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        unset($_SESSION['flash_messages']);
    }

    /**
     * Retorna JavaScript para exibir as mensagens flash via toast
     * @return string Código JavaScript
     */
    public static function renderToasts()
    {
        $messages = self::getAll();

        if (empty($messages)) {
            return '';
        }

        $js = "<script>\n";
        $js .= "document.addEventListener('DOMContentLoaded', function() {\n";

        foreach ($messages as $type => $message) {
            // Mapear tipos para os tipos do bootstrap
            $bootstrapType = $type;
            if ($type === 'error') {
                $bootstrapType = 'danger';
            }

            $messageEscaped = addslashes($message);
            $js .= "    ESICApp.showToast('{$messageEscaped}', '{$bootstrapType}');\n";
        }

        $js .= "});\n";
        $js .= "</script>";

        return $js;
    }
}
