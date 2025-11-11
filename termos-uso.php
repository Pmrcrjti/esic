<?php
session_start();

// Definir charset para UTF-8
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Termos de Uso - E-SIC Rio Claro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark hero-gradient">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <img src="assets/images/logo-rioclaro.svg" alt="Logo Rio Claro" height="32" class="me-2" onerror="this.style.display='none'">
                E-SIC Rio Claro
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Início</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= isset($_SESSION['user_authenticated']) ? 'meus-pedidos.php' : 'login.php' ?>">
                            <i class="bi bi-box-arrow-in-right"></i> <?= isset($_SESSION['user_authenticated']) ? 'Meus Pedidos' : 'Entrar' ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-5">
                        <h1 class="mb-4">
                            <i class="bi bi-file-text me-2"></i>Termos de Uso
                        </h1>

                        <p class="text-muted mb-4">
                            <strong>Última atualização:</strong> 11 de novembro de 2025
                        </p>

                        <div class="accordion" id="accordionTermos">
                            <!-- Item 1 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUm">
                                        1. Aceitação dos Termos
                                    </button>
                                </h2>
                                <div id="collapseUm" class="accordion-collapse collapse show" data-bs-parent="#accordionTermos">
                                    <div class="accordion-body">
                                        <p>Ao acessar e utilizar o E-SIC (Sistema Eletrônico de Informações ao Cidadão) da Prefeitura Municipal de Rio Claro, você concorda em cumprir estes Termos de Uso. Se você não concordar com qualquer parte destes termos, não utilize o sistema.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 2 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colapseDois">
                                        2. Descrição do Serviço
                                    </button>
                                </h2>
                                <div id="colapseDois" class="accordion-collapse collapse" data-bs-parent="#accordionTermos">
                                    <div class="accordion-body">
                                        <p>O E-SIC é uma plataforma eletrônica que permite aos cidadãos solicitar informações públicas da administração municipal de Rio Claro, em conformidade com a Lei nº 12.527/2011 (Lei de Acesso à Informação).</p>
                                        <p>O sistema é fornecido "como está", sem garantias de qualquer tipo, expressas ou implícitas.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 3 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colapseT">
                                        3. Registro de Usuário
                                    </button>
                                </h2>
                                <div id="colapseT" class="accordion-collapse collapse" data-bs-parent="#accordionTermos">
                                    <div class="accordion-body">
                                        <p>Para utilizar determinadas funcionalidades do E-SIC, você pode precisar criar uma conta. Quando se registrar, você concorda em:</p>
                                        <ul>
                                            <li>Fornecer informações precisas, atuais e completas</li>
                                            <li>Manter a confidencialidade de suas credenciais de acesso</li>
                                            <li>Ser responsável por todas as atividades que ocorrem em sua conta</li>
                                            <li>Notificar imediatamente sobre qualquer uso não autorizado</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 4 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colapseQuatro">
                                        4. Uso Aceitável
                                    </button>
                                </h2>
                                <div id="colapseQuatro" class="accordion-collapse collapse" data-bs-parent="#accordionTermos">
                                    <div class="accordion-body">
                                        <p>Você concorda em não utilizar o E-SIC para:</p>
                                        <ul>
                                            <li>Violar qualquer lei ou regulamento aplicável</li>
                                            <li>Interferir com o funcionamento normal do sistema</li>
                                            <li>Transmitir vírus, malware ou código prejudicial</li>
                                            <li>Obter acesso não autorizado a qualquer parte do sistema</li>
                                            <li>Enviar solicitações repetidas ou abusivas</li>
                                            <li>Utilizar a plataforma para fins comerciais não autorizados</li>
                                            <li>Publicar ou transmitir conteúdo obsceno, ofensivo ou ilegal</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 5 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colapsecinco">
                                        5. Informações e Solicitações
                                    </button>
                                </h2>
                                <div id="colapsecinco" class="accordion-collapse collapse" data-bs-parent="#accordionTermos">
                                    <div class="accordion-body">
                                        <p>As informações fornecidas através do E-SIC estão sujeitas à Lei de Acesso à Informação. A Prefeitura Municipal se reserva o direito de:</p>
                                        <ul>
                                            <li>Negar solicitações que violem a lei</li>
                                            <li>Estender prazos conforme permitido por lei</li>
                                            <li>Classificar informações como sigilosas quando justificado</li>
                                            <li>Requerer informações do solicitante para processamento</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 6 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colapseseis">
                                        6. Limitação de Responsabilidade
                                    </button>
                                </h2>
                                <div id="colapseseis" class="accordion-collapse collapse" data-bs-parent="#accordionTermos">
                                    <div class="accordion-body">
                                        <p>Em nenhuma circunstância a Prefeitura Municipal de Rio Claro será responsável por:</p>
                                        <ul>
                                            <li>Danos diretos, indiretos, incidentais ou consequentes</li>
                                            <li>Perda de dados ou lucros cessantes</li>
                                            <li>Indisponibilidade do sistema</li>
                                            <li>Erros ou omissões nas informações fornecidas</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 7 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colapasete">
                                        7. Modificações dos Termos
                                    </button>
                                </h2>
                                <div id="colapasete" class="accordion-collapse collapse" data-bs-parent="#accordionTermos">
                                    <div class="accordion-body">
                                        <p>A Prefeitura Municipal se reserva o direito de modificar estes Termos de Uso a qualquer momento. As alterações entram em vigor imediatamente após sua publicação. O uso contínuo do E-SIC após as alterações constitui aceitação dos novos termos.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 8 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colaseoito">
                                        8. Contato
                                    </button>
                                </h2>
                                <div id="colaseoito" class="accordion-collapse collapse" data-bs-parent="#accordionTermos">
                                    <div class="accordion-body">
                                        <p>Para dúvidas sobre estes Termos de Uso, entre em contato com:</p>
                                        <p>
                                            <strong>Prefeitura Municipal de Rio Claro</strong><br>
                                            Email: <a href="mailto:esic@rioclaro.rj.gov.br">esic@rioclaro.rj.gov.br</a><br>
                                            Telefone: (22) 0000-0000
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info mt-4">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Observação:</strong> Estes termos estão em conformidade com a Lei nº 12.527/2011 (Lei de Acesso à Informação) e as legislações aplicáveis.
                        </div>

                        <div class="mt-4">
                            <a href="javascript:history.back()" class="btn btn-outline-primary">
                                <i class="bi bi-arrow-left me-2"></i>Voltar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0"><strong>E-SIC Rio Claro</strong></p>
                    <p class="text-muted small">Sistema Eletrônico de Informações ao Cidadão</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-1">
                        <a href="termos-uso.php" class="text-white-50 text-decoration-none">Termos de Uso</a> |
                        <a href="privacidade.php" class="text-white-50 text-decoration-none">Privacidade</a>
                    </p>
                    <p class="text-muted small">© 2025 Prefeitura Municipal de Rio Claro</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
