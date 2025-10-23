<?php

/**
 * Script de Teste de Envio de E-mail
 *
 * Execute este arquivo no navegador para testar a configuração de e-mail:
 * http://localhost/esic/test-email.php
 */

require_once 'app/classes/Email.php';

// Configurações de teste
$teste_email = 'seu-email@example.com'; // ALTERE ESTE E-MAIL
$teste_nome = 'João Silva';
$teste_documento = '12345678900';
$teste_perfil = 'administrador';
$teste_orgao = 'Secretaria de Tecnologia';
$teste_ip = '192.168.1.100';

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste de E-mail - E-SIC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 0;
        }

        .test-card {
            max-width: 800px;
            margin: 0 auto;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="test-card">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-envelope-check"></i> Teste de Envio de E-mail</h4>
                </div>
                <div class="card-body">
                    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                        <?php
                        $tipo_teste = $_POST['tipo_teste'] ?? '';
                        $email_destino = $_POST['email'] ?? '';

                        if (empty($email_destino) || !filter_var($email_destino, FILTER_VALIDATE_EMAIL)) {
                            echo '<div class="alert alert-danger"><i class="bi bi-x-circle"></i> E-mail inválido!</div>';
                        } else {
                            try {
                                $emailSender = new Email();
                                $resultado = false;

                                if ($tipo_teste === 'cidadao') {
                                    $resultado = $emailSender->sendLoginConfirmationCitizen(
                                        $email_destino,
                                        $teste_nome,
                                        $teste_documento,
                                        'cpf',
                                        $teste_ip
                                    );
                                } elseif ($tipo_teste === 'interno') {
                                    $resultado = $emailSender->sendLoginConfirmationInternal(
                                        $email_destino,
                                        $teste_nome,
                                        $teste_perfil,
                                        $teste_orgao,
                                        $teste_ip
                                    );
                                } elseif ($tipo_teste === 'simples') {
                                    $resultado = $emailSender->send(
                                        $email_destino,
                                        'Teste Simples - E-SIC',
                                        '<h1>Teste de E-mail</h1><p>Este é um e-mail de teste do sistema E-SIC.</p><p>Se você recebeu esta mensagem, o envio de e-mails está funcionando corretamente!</p>'
                                    );
                                }

                                if ($resultado) {
                                    echo '<div class="alert alert-success">';
                                    echo '<i class="bi bi-check-circle"></i> <strong>E-mail enviado com sucesso!</strong><br>';
                                    echo 'Verifique a caixa de entrada de: <strong>' . htmlspecialchars($email_destino) . '</strong><br>';
                                    echo '<small class="text-muted">Não esqueça de verificar a pasta de spam/lixo eletrônico</small>';
                                    echo '</div>';
                                } else {
                                    echo '<div class="alert alert-warning">';
                                    echo '<i class="bi bi-exclamation-triangle"></i> <strong>Falha ao enviar e-mail</strong><br>';
                                    echo 'O PHP retornou false. Verifique os logs do Apache para mais detalhes.';
                                    echo '</div>';
                                }
                            } catch (Exception $e) {
                                echo '<div class="alert alert-danger">';
                                echo '<i class="bi bi-x-circle"></i> <strong>Erro ao enviar e-mail:</strong><br>';
                                echo htmlspecialchars($e->getMessage());
                                echo '</div>';
                            }
                        }
                        ?>
                        <hr>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tipo de Teste:</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="tipo_teste" id="teste_simples" value="simples" checked>
                                <label class="form-check-label" for="teste_simples">
                                    <strong>E-mail Simples</strong> - Teste básico de envio
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="tipo_teste" id="teste_cidadao" value="cidadao">
                                <label class="form-check-label" for="teste_cidadao">
                                    <strong>Confirmação de Login (Cidadão)</strong> - Template completo para cidadãos
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="tipo_teste" id="teste_interno" value="interno">
                                <label class="form-check-label" for="teste_interno">
                                    <strong>Confirmação de Login (Interno)</strong> - Template completo para funcionários
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">E-mail de Destino:</label>
                            <input type="email" class="form-control" id="email" name="email"
                                value="<?= htmlspecialchars($teste_email) ?>"
                                placeholder="seu-email@exemplo.com" required>
                            <small class="text-muted">Altere para seu e-mail real</small>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Enviar E-mail de Teste
                        </button>
                    </form>

                    <hr class="my-4">

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-bold"><i class="bi bi-info-circle"></i> Informações do Sistema</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>PHP Version:</strong></td>
                                    <td><?= phpversion() ?></td>
                                </tr>
                                <tr>
                                    <td><strong>mail() disponível:</strong></td>
                                    <td>
                                        <?php if (function_exists('mail')): ?>
                                            <span class="badge bg-success">Sim</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Não</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>SMTP configurado:</strong></td>
                                    <td>
                                        <?php
                                        $smtp_enabled = getenv('MAIL_SMTP_ENABLED') === 'true';
                                        echo $smtp_enabled ? '<span class="badge bg-info">Sim</span>' : '<span class="badge bg-secondary">Não (usando mail())</span>';
                                        ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold"><i class="bi bi-gear"></i> Configuração php.ini</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>SMTP:</strong></td>
                                    <td><code><?= ini_get('SMTP') ?: 'Não configurado' ?></code></td>
                                </tr>
                                <tr>
                                    <td><strong>smtp_port:</strong></td>
                                    <td><code><?= ini_get('smtp_port') ?: 'Não configurado' ?></code></td>
                                </tr>
                                <tr>
                                    <td><strong>sendmail_from:</strong></td>
                                    <td><code><?= ini_get('sendmail_from') ?: 'Não configurado' ?></code></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="alert alert-info mt-3">
                        <i class="bi bi-lightbulb"></i> <strong>Dicas:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Se o envio falhar, verifique o arquivo <code>C:\xampp\apache\logs\error.log</code></li>
                            <li>Configure o <code>php.ini</code> para usar um servidor SMTP local</li>
                            <li>Para desenvolvimento, use MailHog ou Mailtrap.io</li>
                            <li>Consulte <code>docs/EMAIL_CONFIG.md</code> para instruções detalhadas</li>
                        </ul>
                    </div>
                </div>
                <div class="card-footer text-muted">
                    <a href="login.php" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Voltar para Login
                    </a>
                    <a href="docs/EMAIL_CONFIG.md" class="btn btn-sm btn-outline-info" target="_blank">
                        <i class="bi bi-book"></i> Documentação
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
