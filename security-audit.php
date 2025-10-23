<?php
/**
 * Script de Auditoria de Segurança
 * 
 * Execute este arquivo para verificar possíveis problemas de segurança no código.
 * 
 * IMPORTANTE: Remova este arquivo em produção!
 */

// Lista de arquivos sensíveis que não devem estar no controle de versão
$arquivos_sensiveis = [
    '.env',
    'config/database.php',
    'backups/',
    'logs/'
];

// Padrões perigosos que não devem existir no código
$padroes_perigosos = [
    'echo.*\$_POST' => 'Possível XSS - usar htmlspecialchars()',
    'echo.*\$_GET' => 'Possível XSS - usar htmlspecialchars()',
    '\$_POST\[.*\].*\..*sql' => 'Possível SQL concatenado - usar prepared statements',
    'mysql_query' => 'Função mysql_* depreciada - usar PDO',
    'eval\(' => 'Uso de eval() - PERIGO!',
    'error_log.*senha' => 'Senha em log - NUNCA fazer isso!',
    'var_dump.*senha' => 'Senha em var_dump - NUNCA fazer isso!',
    'print_r.*senha' => 'Senha em print_r - NUNCA fazer isso!',
    'echo.*senha.*=' => 'Senha em echo - NUNCA fazer isso!',
];

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auditoria de Segurança - E-SIC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 0;
        }
        .audit-card {
            max-width: 1200px;
            margin: 0 auto;
        }
        .issue {
            padding: 10px;
            margin: 5px 0;
            border-left: 4px solid;
        }
        .issue.critical {
            background-color: #f8d7da;
            border-color: #dc3545;
        }
        .issue.warning {
            background-color: #fff3cd;
            border-color: #ffc107;
        }
        .issue.info {
            background-color: #cfe2ff;
            border-color: #0d6efd;
        }
        .issue.success {
            background-color: #d1e7dd;
            border-color: #198754;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="audit-card">
            <div class="card shadow-lg">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0"><i class="bi bi-shield-exclamation"></i> Auditoria de Segurança</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-danger">
                        <strong><i class="bi bi-exclamation-triangle"></i> ATENÇÃO:</strong>
                        Este arquivo é apenas para desenvolvimento. <strong>REMOVA-O EM PRODUÇÃO!</strong>
                    </div>

                    <h5 class="mt-4"><i class="bi bi-file-earmark-lock"></i> Verificação de Arquivos Sensíveis</h5>
                    <?php
                    $encontrados = 0;
                    foreach ($arquivos_sensiveis as $arquivo) {
                        $caminho = __DIR__ . '/' . $arquivo;
                        if (file_exists($caminho) || is_dir($caminho)) {
                            echo '<div class="issue warning">';
                            echo '<i class="bi bi-exclamation-triangle"></i> ';
                            echo '<strong>' . htmlspecialchars($arquivo) . '</strong> existe ';
                            if (is_dir($caminho)) {
                                echo '(diretório) - Verifique se está no .gitignore';
                            } else {
                                echo '(arquivo) - Verifique se está no .gitignore';
                            }
                            echo '</div>';
                            $encontrados++;
                        }
                    }
                    if ($encontrados === 0) {
                        echo '<div class="issue success">';
                        echo '<i class="bi bi-check-circle"></i> Nenhum arquivo sensível encontrado no diretório raiz';
                        echo '</div>';
                    }
                    ?>

                    <h5 class="mt-4"><i class="bi bi-code-slash"></i> Verificação de Código</h5>
                    <?php
                    $diretorios_verificar = ['*.php', 'app/**/*.php', 'api/**/*.php'];
                    $problemas_encontrados = 0;
                    
                    function buscar_arquivos_php($dir, $base_dir = null) {
                        if ($base_dir === null) {
                            $base_dir = $dir;
                        }
                        $arquivos = [];
                        if (is_dir($dir)) {
                            $items = scandir($dir);
                            foreach ($items as $item) {
                                if ($item === '.' || $item === '..') continue;
                                $caminho = $dir . '/' . $item;
                                if (is_dir($caminho)) {
                                    $arquivos = array_merge($arquivos, buscar_arquivos_php($caminho, $base_dir));
                                } elseif (pathinfo($item, PATHINFO_EXTENSION) === 'php') {
                                    $arquivos[] = $caminho;
                                }
                            }
                        }
                        return $arquivos;
                    }
                    
                    $todos_arquivos = buscar_arquivos_php(__DIR__);
                    
                    // Excluir este próprio arquivo e outros de auditoria
                    $todos_arquivos = array_filter($todos_arquivos, function($arquivo) {
                        return !preg_match('/security-audit\.php|test-|install\.php/', basename($arquivo));
                    });
                    
                    foreach ($todos_arquivos as $arquivo) {
                        $conteudo = file_get_contents($arquivo);
                        $arquivo_relativo = str_replace(__DIR__ . '/', '', $arquivo);
                        
                        foreach ($padroes_perigosos as $padrao => $descricao) {
                            if (preg_match('/' . $padrao . '/i', $conteudo, $matches)) {
                                echo '<div class="issue critical">';
                                echo '<i class="bi bi-x-circle"></i> ';
                                echo '<strong>' . htmlspecialchars($arquivo_relativo) . '</strong><br>';
                                echo '<small>' . htmlspecialchars($descricao) . '</small>';
                                if (!empty($matches[0])) {
                                    echo '<br><code>' . htmlspecialchars(substr($matches[0], 0, 100)) . '...</code>';
                                }
                                echo '</div>';
                                $problemas_encontrados++;
                            }
                        }
                    }
                    
                    if ($problemas_encontrados === 0) {
                        echo '<div class="issue success">';
                        echo '<i class="bi bi-check-circle"></i> Nenhum padrão perigoso encontrado no código!';
                        echo '</div>';
                    } else {
                        echo '<div class="alert alert-danger mt-3">';
                        echo '<strong>Foram encontrados ' . $problemas_encontrados . ' possíveis problemas de segurança!</strong>';
                        echo '</div>';
                    }
                    ?>

                    <h5 class="mt-4"><i class="bi bi-gear"></i> Configurações do PHP</h5>
                    <?php
                    $configuracoes = [
                        'display_errors' => ['valor_seguro' => '0', 'tipo' => 'critical'],
                        'expose_php' => ['valor_seguro' => '0', 'tipo' => 'warning'],
                        'session.cookie_httponly' => ['valor_seguro' => '1', 'tipo' => 'critical'],
                        'session.cookie_secure' => ['valor_seguro' => '1', 'tipo' => 'warning'],
                        'allow_url_fopen' => ['valor_seguro' => '0', 'tipo' => 'warning'],
                        'allow_url_include' => ['valor_seguro' => '0', 'tipo' => 'critical'],
                    ];
                    
                    foreach ($configuracoes as $config => $info) {
                        $valor_atual = ini_get($config);
                        $seguro = ($valor_atual == $info['valor_seguro']);
                        
                        echo '<div class="issue ' . ($seguro ? 'success' : $info['tipo']) . '">';
                        echo $seguro ? '<i class="bi bi-check-circle"></i>' : '<i class="bi bi-x-circle"></i>';
                        echo ' <strong>' . htmlspecialchars($config) . '</strong>: ';
                        echo htmlspecialchars($valor_atual ?: '(não definido)');
                        if (!$seguro) {
                            echo ' → Recomendado: ' . htmlspecialchars($info['valor_seguro']);
                        }
                        echo '</div>';
                    }
                    ?>

                    <h5 class="mt-4"><i class="bi bi-database"></i> Verificação de Senhas no Banco</h5>
                    <?php
                    try {
                        require_once 'app/config/Database.php';
                        $db = Database::getInstance();
                        $pdo = $db->getConnection();
                        
                        $stmt = $pdo->query("SELECT id, email, senha, LENGTH(senha) as tamanho_hash FROM usuarios LIMIT 5");
                        $usuarios = $stmt->fetchAll();
                        
                        $todas_criptografadas = true;
                        foreach ($usuarios as $user) {
                            // Hash bcrypt tem 60 caracteres
                            if ($user['tamanho_hash'] < 50) {
                                $todas_criptografadas = false;
                                echo '<div class="issue critical">';
                                echo '<i class="bi bi-x-circle"></i> ';
                                echo 'Usuário <strong>' . htmlspecialchars($user['email']) . '</strong> ';
                                echo 'pode ter senha em texto plano (tamanho: ' . $user['tamanho_hash'] . ')';
                                echo '</div>';
                            }
                        }
                        
                        if ($todas_criptografadas && count($usuarios) > 0) {
                            echo '<div class="issue success">';
                            echo '<i class="bi bi-check-circle"></i> ';
                            echo 'Todas as senhas verificadas estão criptografadas corretamente (bcrypt)';
                            echo '</div>';
                        } elseif (count($usuarios) === 0) {
                            echo '<div class="issue info">';
                            echo '<i class="bi bi-info-circle"></i> Nenhum usuário encontrado no banco';
                            echo '</div>';
                        }
                    } catch (Exception $e) {
                        echo '<div class="issue warning">';
                        echo '<i class="bi bi-exclamation-triangle"></i> ';
                        echo 'Não foi possível conectar ao banco: ' . htmlspecialchars($e->getMessage());
                        echo '</div>';
                    }
                    ?>

                    <h5 class="mt-4"><i class="bi bi-shield-check"></i> Checklist de Segurança</h5>
                    <div class="list-group">
                        <div class="list-group-item">
                            <input type="checkbox" id="check1"> 
                            <label for="check1">Senhas são criptografadas com <code>password_hash()</code></label>
                        </div>
                        <div class="list-group-item">
                            <input type="checkbox" id="check2"> 
                            <label for="check2">Prepared statements usados em todas as queries SQL</label>
                        </div>
                        <div class="list-group-item">
                            <input type="checkbox" id="check3"> 
                            <label for="check3"><code>htmlspecialchars()</code> usado em todas as saídas HTML</label>
                        </div>
                        <div class="list-group-item">
                            <input type="checkbox" id="check4"> 
                            <label for="check4">Validação de entrada implementada</label>
                        </div>
                        <div class="list-group-item">
                            <input type="checkbox" id="check5"> 
                            <label for="check5">Sessões configuradas com HTTPOnly e Secure</label>
                        </div>
                        <div class="list-group-item">
                            <input type="checkbox" id="check6"> 
                            <label for="check6">Arquivos sensíveis no <code>.gitignore</code></label>
                        </div>
                        <div class="list-group-item">
                            <input type="checkbox" id="check7"> 
                            <label for="check7">HTTPS habilitado em produção</label>
                        </div>
                        <div class="list-group-item">
                            <input type="checkbox" id="check8"> 
                            <label for="check8">Logs não contêm informações sensíveis</label>
                        </div>
                        <div class="list-group-item">
                            <input type="checkbox" id="check9"> 
                            <label for="check9">Rate limiting implementado para login</label>
                        </div>
                        <div class="list-group-item">
                            <input type="checkbox" id="check10"> 
                            <label for="check10">Backup regular do banco de dados</label>
                        </div>
                    </div>

                    <div class="alert alert-info mt-4">
                        <i class="bi bi-info-circle"></i>
                        <strong>Documentação:</strong> Consulte <code>docs/SECURITY.md</code> para mais informações sobre segurança.
                    </div>
                </div>
                <div class="card-footer text-muted">
                    <a href="login.php" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Voltar para Login
                    </a>
                    <a href="docs/SECURITY.md" class="btn btn-sm btn-outline-info" target="_blank">
                        <i class="bi bi-book"></i> Guia de Segurança
                    </a>
                    <span class="float-end text-danger">
                        <i class="bi bi-exclamation-triangle"></i> <strong>REMOVER EM PRODUÇÃO</strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
