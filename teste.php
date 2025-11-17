<?php

/**
 * Teste de Configuração E-SIC
 *
 * Este arquivo testa:
 * - Conexão com banco de dados
 * - Coloque em: /var/www/html/esic/teste.php
 * Acesse: https://rioclaro.rj.gov.br/esic/teste.php
 */

// Habilitar exibição de erros
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "<h1>Teste de Diagnóstico E-SIC</h1>";
echo "<hr>";

// 1. Versão PHP
echo "<h2>1. PHP</h2>";
echo "Versão: " . phpversion() . "<br>";
echo "SAPI: " . php_sapi_name() . "<br>";
echo "<span style='color: green;'>✓ PHP está funcionando</span><br>";
echo "<hr>";

// 2. Caminho atual
echo "<h2>2. Caminhos</h2>";
echo "Diretório atual: " . __DIR__ . "<br>";
echo "Arquivo atual: " . __FILE__ . "<br>";
echo "<hr>";

// 3. Verificar arquivos importantes
echo "<h2>3. Arquivos</h2>";
$files = [
    'index.php',
    'login.php',
    'bootstrap.php',
    '.env',
    '.htaccess',
    'app/config/Database.php'
];

foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        echo "<span style='color: green;'>✓</span> $file existe<br>";
    } else {
        echo "<span style='color: red;'>✗</span> $file NÃO existe<br>";
    }
}
echo "<hr>";

// 4. Verificar .env
echo "<h2>4. Arquivo .env</h2>";
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    echo "<span style='color: green;'>✓</span> .env existe<br>";

    // Ler primeiras linhas (sem mostrar senhas)
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    echo "Primeiras configurações (sem valores sensíveis):<br>";
    echo "<pre>";
    foreach (array_slice($lines, 0, 5) as $line) {
        if (strpos($line, '#') !== 0 && strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            echo htmlspecialchars($key) . " = [configurado]<br>";
        }
    }
    echo "</pre>";
} else {
    echo "<span style='color: red;'>✗</span> .env NÃO existe<br>";
    echo "<strong>PROBLEMA:</strong> Arquivo .env não encontrado!<br>";
}
echo "<hr>";

// 5. Extensões PHP
echo "<h2>5. Extensões PHP</h2>";
$required = ['mysqli', 'pdo', 'pdo_mysql', 'mbstring', 'json', 'openssl'];
foreach ($required as $ext) {
    if (extension_loaded($ext)) {
        echo "<span style='color: green;'>✓</span> $ext<br>";
    } else {
        echo "<span style='color: red;'>✗</span> $ext (FALTANDO)<br>";
    }
}
echo "<hr>";

// 6. Testar conexão com banco (se .env existir)
echo "<h2>6. Banco de Dados</h2>";
if (file_exists($envFile)) {
    // Tentar carregar configurações do .env
    $env = parse_ini_file($envFile);

    if ($env) {
        echo "Configurações do .env carregadas<br>";

        $db_host = $env['DB_HOST'] ?? 'localhost';
        $db_name = $env['DB_NAME'] ?? '';
        $db_user = $env['DB_USER'] ?? '';
        $db_pass = $env['DB_PASS'] ?? '';

        echo "Host: $db_host<br>";
        echo "Database: $db_name<br>";
        echo "User: $db_user<br>";
        echo "Password: " . (empty($db_pass) ? '[VAZIO]' : '[CONFIGURADO]') . "<br>";

        // Tentar conectar
        try {
            $dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
            $pdo = new PDO($dsn, $db_user, $db_pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
            echo "<span style='color: green;'>✓ Conexão com banco OK!</span><br>";

            // Testar se tabelas existem
            $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
            echo "Tabelas encontradas: " . count($tables) . "<br>";
            if (count($tables) > 0) {
                echo "<pre>" . implode(", ", $tables) . "</pre>";
            } else {
                echo "<span style='color: orange;'>⚠ Banco vazio - precisa importar estrutura</span><br>";
            }
        } catch (PDOException $e) {
            echo "<span style='color: red;'>✗ ERRO ao conectar no banco:</span><br>";
            echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
        }
    } else {
        echo "<span style='color: red;'>✗ Erro ao ler .env</span><br>";
    }
} else {
    echo "<span style='color: red;'>✗ .env não existe</span><br>";
}
echo "<hr>";

// 7. Permissões de escrita
echo "<h2>7. Permissões</h2>";
$writableDirs = ['uploads', 'logs', 'cache'];
foreach ($writableDirs as $dir) {
    $path = __DIR__ . '/' . $dir;
    if (is_dir($path)) {
        if (is_writable($path)) {
            echo "<span style='color: green;'>✓</span> $dir/ (gravável)<br>";
        } else {
            echo "<span style='color: red;'>✗</span> $dir/ (sem permissão de escrita)<br>";
        }
    } else {
        echo "<span style='color: orange;'>⚠</span> $dir/ (não existe)<br>";
    }
}
echo "<hr>";

// 8. Teste de include
echo "<h2>8. Teste de Bootstrap</h2>";
if (file_exists(__DIR__ . '/bootstrap.php')) {
    echo "Tentando incluir bootstrap.php...<br>";
    try {
        ob_start();
        require_once __DIR__ . '/bootstrap.php';
        $output = ob_get_clean();
        echo "<span style='color: green;'>✓ Bootstrap incluído com sucesso</span><br>";
        if (!empty($output)) {
            echo "Output do bootstrap:<br><pre>" . htmlspecialchars($output) . "</pre>";
        }
    } catch (Exception $e) {
        echo "<span style='color: red;'>✗ ERRO ao incluir bootstrap:</span><br>";
        echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
        echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    } catch (Error $e) {
        echo "<span style='color: red;'>✗ ERRO FATAL ao incluir bootstrap:</span><br>";
        echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
        echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    }
} else {
    echo "<span style='color: red;'>✗ bootstrap.php não existe</span><br>";
}
echo "<hr>";

// 9. Resumo
echo "<h2>9. RESUMO</h2>";
echo "<strong>Se você vê esta página, o PHP está funcionando!</strong><br><br>";

$problems = [];
if (!file_exists(__DIR__ . '/.env')) {
    $problems[] = "Arquivo .env não existe - CRÍTICO";
}
if (!file_exists(__DIR__ . '/bootstrap.php')) {
    $problems[] = "Arquivo bootstrap.php não existe";
}
if (!extension_loaded('pdo_mysql')) {
    $problems[] = "Extensão pdo_mysql não instalada";
}

if (empty($problems)) {
    echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px;'>";
    echo "<strong style='color: green;'>✓ Nenhum problema crítico detectado!</strong><br>";
    echo "Se ainda assim a página login.php está em branco, verifique os logs de erro.";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px;'>";
    echo "<strong style='color: red;'>Problemas encontrados:</strong><br>";
    foreach ($problems as $problem) {
        echo "• $problem<br>";
    }
    echo "</div>";
}

echo "<hr>";
echo "<h2>10. Próximos Passos</h2>";
echo "<ol>";
echo "<li>Verifique se o arquivo Database.php existe e está legível</li>";
echo "<li>Verifique os logs de erro: <code>tail -f /var/www/html/esic/logs/error.log</code></li>";
echo "<li>Verifique logs do OpenLiteSpeed: <code>tail -f /usr/local/lsws/logs/error.log</code></li>";
echo "<li>Se .env não existe, copie de .env.example: <code>cp .env.example .env</code></li>";
echo "<li>Configure as credenciais do banco no .env</li>";
echo "<li>Importe a estrutura do banco de dados</li>";
echo "</ol>";

echo "<hr>";
echo "<p><small>Teste executado em: " . date('Y-m-d H:i:s') . "</small></p>";
