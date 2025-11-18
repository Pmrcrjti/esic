<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnóstico - Cadastro de Usuários</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0"><i class="bi bi-tools me-2"></i>Diagnóstico do Sistema</h3>
            </div>
            <div class="card-body">
                <h4 class="border-bottom pb-2 mb-3">1. Verificação de Arquivos</h4>

                <?php
                $arquivos = [
                    'AdminController' => 'app/controllers/AdminController.php',
                    'View Create' => 'app/views/admin/usuarios/create.php',
                    'View List' => 'app/views/admin/usuarios/list.php',
                    'Bootstrap' => 'bootstrap.php',
                    'Public Index' => 'public/index.php'
                ];

                foreach ($arquivos as $nome => $caminho) {
                    $existe = file_exists($caminho);
                    $cor = $existe ? 'success' : 'danger';
                    $icone = $existe ? 'check-circle-fill' : 'x-circle-fill';
                    echo "<div class='alert alert-{$cor} d-flex align-items-center' role='alert'>";
                    echo "<i class='bi bi-{$icone} me-2'></i>";
                    echo "<strong>{$nome}:</strong> <code class='ms-2'>{$caminho}</code> ";
                    echo $existe ? '(OK)' : '(NÃO ENCONTRADO)';
                    echo "</div>";
                }
                ?>

                <h4 class="border-bottom pb-2 mb-3 mt-4">2. Configuração do Servidor</h4>

                <?php
                $configs = [
                    'PHP Version' => phpversion(),
                    'Document Root' => $_SERVER['DOCUMENT_ROOT'] ?? 'N/A',
                    'Server Name' => $_SERVER['SERVER_NAME'] ?? 'N/A',
                    'Request URI' => $_SERVER['REQUEST_URI'] ?? 'N/A',
                    'Script Filename' => $_SERVER['SCRIPT_FILENAME'] ?? 'N/A'
                ];

                echo "<table class='table table-bordered'>";
                echo "<thead class='table-light'><tr><th>Configuração</th><th>Valor</th></tr></thead>";
                echo "<tbody>";
                foreach ($configs as $key => $value) {
                    echo "<tr><td><strong>{$key}</strong></td><td><code>{$value}</code></td></tr>";
                }
                echo "</tbody></table>";
                ?>

                <h4 class="border-bottom pb-2 mb-3 mt-4">3. Módulos PHP Necessários</h4>

                <?php
                $modulos = ['mysqli', 'pdo', 'pdo_mysql', 'mbstring', 'json', 'session'];

                foreach ($modulos as $modulo) {
                    $carregado = extension_loaded($modulo);
                    $cor = $carregado ? 'success' : 'danger';
                    $icone = $carregado ? 'check-circle-fill' : 'x-circle-fill';
                    echo "<div class='alert alert-{$cor} d-flex align-items-center' role='alert'>";
                    echo "<i class='bi bi-{$icone} me-2'></i>";
                    echo "<strong>{$modulo}</strong> ";
                    echo $carregado ? '(Carregado)' : '(NÃO CARREGADO)';
                    echo "</div>";
                }
                ?>

                <h4 class="border-bottom pb-2 mb-3 mt-4">4. Teste de Rotas</h4>

                <?php
                $rotas = [
                    'Login' => '/login.php',
                    'Dashboard' => '/dashboard.php',
                    'Admin Usuários' => '/admin-usuarios.php',
                    'Admin Pedidos' => '/admin-pedidos.php'
                ];

                echo "<table class='table table-bordered'>";
                echo "<thead class='table-light'><tr><th>Rota</th><th>Arquivo</th><th>Status</th></tr></thead>";
                echo "<tbody>";
                foreach ($rotas as $nome => $caminho) {
                    $arquivo = ltrim($caminho, '/');
                    $existe = file_exists($arquivo);
                    $status = $existe ? '<span class="badge bg-success">OK</span>' : '<span class="badge bg-danger">Não Encontrado</span>';
                    echo "<tr><td><strong>{$nome}</strong></td><td><code>{$arquivo}</code></td><td>{$status}</td></tr>";
                }
                echo "</tbody></table>";
                ?>

                <h4 class="border-bottom pb-2 mb-3 mt-4">5. Links de Acesso Direto</h4>

                <div class="list-group">
                    <a href="login.php" class="list-group-item list-group-item-action" target="_blank">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        <strong>Login</strong> - login.php
                    </a>
                    <a href="dashboard.php" class="list-group-item list-group-item-action" target="_blank">
                        <i class="bi bi-speedometer2 me-2"></i>
                        <strong>Dashboard</strong> - dashboard.php
                    </a>
                    <a href="admin-pedidos.php" class="list-group-item list-group-item-action" target="_blank">
                        <i class="bi bi-folder me-2"></i>
                        <strong>Admin Pedidos</strong> - admin-pedidos.php
                    </a>
                    <a href="admin-configuracoes.php" class="list-group-item list-group-item-action" target="_blank">
                        <i class="bi bi-gear me-2"></i>
                        <strong>Configurações</strong> - admin-configuracoes.php
                    </a>
                </div>

                <h4 class="border-bottom pb-2 mb-3 mt-4">6. Estrutura MVC vs Arquivos Diretos</h4>

                <div class="alert alert-info">
                    <h5><i class="bi bi-info-circle me-2"></i>Análise</h5>
                    <p>O E-SIC parece ter uma estrutura <strong>híbrida</strong>:</p>
                    <ul>
                        <li><strong>MVC:</strong> Rotas em <code>public/index.php</code> → Controllers → Views</li>
                        <li><strong>Direto:</strong> Arquivos PHP na raiz (login.php, dashboard.php, admin-*.php)</li>
                    </ul>
                    <p class="mb-0">Para cadastro de usuários, tente:</p>
                    <ol>
                        <li>Verificar se existe <code>admin-usuarios.php</code> na raiz</li>
                        <li>Ou acessar via rota MVC se o arquivo <code>public/.htaccess</code> estiver configurado</li>
                    </ol>
                </div>

                <h4 class="border-bottom pb-2 mb-3 mt-4">7. Recomendações</h4>

                <?php
                if (file_exists('admin-pedidos.php') && !file_exists('admin-usuarios.php')) {
                    echo '<div class="alert alert-warning">';
                    echo '<h5><i class="bi bi-exclamation-triangle me-2"></i>Arquivo admin-usuarios.php não encontrado!</h5>';
                    echo '<p>O sistema tem <code>admin-pedidos.php</code> mas não tem <code>admin-usuarios.php</code>.</p>';
                    echo '<p class="mb-0"><strong>Solução:</strong> Criar arquivo admin-usuarios.php baseado no admin-pedidos.php</p>';
                    echo '</div>';
                } elseif (file_exists('admin-usuarios.php')) {
                    echo '<div class="alert alert-success">';
                    echo '<h5><i class="bi bi-check-circle me-2"></i>Arquivo admin-usuarios.php encontrado!</h5>';
                    echo '<p class="mb-0"><a href="admin-usuarios.php" class="btn btn-success">Acessar Gestão de Usuários</a></p>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-primary">
                <i class="bi bi-house me-2"></i>Voltar ao Início
            </a>
        </div>
    </div>
</body>

</html>
