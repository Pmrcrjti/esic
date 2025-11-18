<?php

/**
 * Helper Functions for E-SIC
 * Funções auxiliares para geração de URLs e paths
 */

/**
 * Gera URL completa para um caminho
 * Funciona tanto em dev (localhost) quanto em produção (rioclaro.rj.gov.br/esic)
 *
 * @param string $path Caminho relativo (ex: 'login.php', 'admin-pedidos.php')
 * @return string URL completa
 */
function url($path = '')
{
    $path = ltrim($path, '/');
    return BASE_URL . ($path ? '/' . $path : '');
}

/**
 * Gera caminho de asset (CSS, JS, imagens)
 *
 * @param string $path Caminho do asset (ex: 'css/style.css', 'js/script.js')
 * @return string URL completa do asset
 */
function asset($path)
{
    $path = ltrim($path, '/');
    return BASE_URL . '/assets/' . $path;
}

/**
 * Redireciona para uma URL
 *
 * @param string $path Caminho para redirecionar
 * @param int $code Código HTTP (padrão: 302)
 */
function redirect($path, $code = 302)
{
    header('Location: ' . url($path), true, $code);
    exit;
}

/**
 * Verifica se está na página atual
 *
 * @param string $page Nome da página (ex: 'login.php')
 * @return bool
 */
function is_current_page($page)
{
    $currentScript = basename($_SERVER['SCRIPT_NAME']);
    return $currentScript === $page;
}

/**
 * Adiciona classe 'active' se estiver na página atual
 *
 * @param string $page Nome da página
 * @return string 'active' ou ''
 */
function active_class($page)
{
    return is_current_page($page) ? 'active' : '';
}

/**
 * Gera URL com query string
 *
 * @param string $path Caminho base
 * @param array $params Parâmetros de query
 * @return string URL com query string
 */
function url_with_query($path, array $params = [])
{
    $url = url($path);
    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }
    return $url;
}

/**
 * Obtém o caminho base atual
 *
 * @return string Base path
 */
function base_path()
{
    return BASE_PATH;
}

/**
 * Obtém a URL base atual
 *
 * @return string Base URL
 */
function base_url()
{
    return BASE_URL;
}

/**
 * Gera URL absoluta (com protocolo e domínio)
 *
 * @param string $path Caminho relativo
 * @return string URL absoluta
 */
function absolute_url($path = '')
{
    return url($path);
}

/**
 * Gera caminho para API
 *
 * @param string $endpoint Endpoint da API (ex: 'pedidos-admin.php')
 * @return string URL da API
 */
function api_url($endpoint)
{
    $endpoint = ltrim($endpoint, '/');
    return BASE_URL . '/api/' . $endpoint;
}

/**
 * Verifica se está em ambiente de produção
 *
 * @return bool
 */
function is_production()
{
    return APP_ENV === 'production';
}

/**
 * Verifica se está em ambiente de desenvolvimento
 *
 * @return bool
 */
function is_development()
{
    return APP_ENV === 'development';
}

/**
 * Escapa string para HTML
 *
 * @param string $string String para escapar
 * @return string String escapada
 */
function e($string)
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Debug helper - mostra variável formatada
 * Só funciona em modo debug
 *
 * @param mixed $data Dados para exibir
 * @param bool $die Parar execução após exibir
 */
function dd($data, $die = true)
{
    if (APP_DEBUG) {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
        if ($die) {
            die();
        }
    }
}

/**
 * Formata data para exibição
 *
 * @param string $date Data no formato SQL
 * @param string $format Formato de saída (padrão: d/m/Y H:i)
 * @return string Data formatada
 */
function format_date($date, $format = 'd/m/Y H:i')
{
    if (!$date) return '';
    try {
        $dt = new DateTime($date);
        return $dt->format($format);
    } catch (Exception $e) {
        return $date;
    }
}

/**
 * Formata tamanho de arquivo
 *
 * @param int $bytes Tamanho em bytes
 * @return string Tamanho formatado (ex: 1.5 MB)
 */
function format_file_size($bytes)
{
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= (1 << (10 * $pow));
    return round($bytes, 2) . ' ' . $units[$pow];
}
