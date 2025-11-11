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
    <title>Política de Privacidade - E-SIC Rio Claro</title>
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
                            <i class="bi bi-shield-lock me-2"></i>Política de Privacidade
                        </h1>

                        <p class="text-muted mb-4">
                            <strong>Última atualização:</strong> 11 de novembro de 2025
                        </p>

                        <div class="accordion" id="accordionPrivacidade">
                            <!-- Item 1 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePrivUm">
                                        1. Introdução
                                    </button>
                                </h2>
                                <div id="collapsePrivUm" class="accordion-collapse collapse show" data-bs-parent="#accordionPrivacidade">
                                    <div class="accordion-body">
                                        <p>A Prefeitura Municipal de Rio Claro está comprometida em proteger sua privacidade. Esta Política de Privacidade explica como coletamos, utilizamos, compartilhamos e protegemos suas informações pessoais através do E-SIC (Sistema Eletrônico de Informações ao Cidadão).</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 2 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePrivDois">
                                        2. Informações que Coletamos
                                    </button>
                                </h2>
                                <div id="collapsePrivDois" class="accordion-collapse collapse" data-bs-parent="#accordionPrivacidade">
                                    <div class="accordion-body">
                                        <p>Coletamos as seguintes informações:</p>
                                        <ul>
                                            <li><strong>Informações de Identificação:</strong> Nome, CPF, CNPJ, email, telefone e endereço</li>
                                            <li><strong>Informações de Conta:</strong> Credenciais de acesso, preferências e histórico de solicitações</li>
                                            <li><strong>Conteúdo da Solicitação:</strong> Descrição, documentos anexados e correspondência relacionada</li>
                                            <li><strong>Dados de Acesso:</strong> Endereço IP, navegador utilizado, data/hora de acesso e atividades no sistema</li>
                                            <li><strong>Informações Técnicas:</strong> Tipo de dispositivo, sistema operacional e informações de conexão</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 3 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePrivTres">
                                        3. Como Utilizamos Suas Informações
                                    </button>
                                </h2>
                                <div id="collapsePrivTres" class="accordion-collapse collapse" data-bs-parent="#accordionPrivacidade">
                                    <div class="accordion-body">
                                        <p>Utilizamos suas informações para:</p>
                                        <ul>
                                            <li>Processar e responder suas solicitações de informação</li>
                                            <li>Criar e gerenciar sua conta de usuário</li>
                                            <li>Enviar notificações sobre o status de suas solicitações</li>
                                            <li>Realizar análises e melhorar o sistema</li>
                                            <li>Cumprir obrigações legais e regulatórias</li>
                                            <li>Prevenir fraudes e abusos</li>
                                            <li>Gerar estatísticas e relatórios anônimos</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 4 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePrivQuatro">
                                        4. Compartilhamento de Informações
                                    </button>
                                </h2>
                                <div id="collapsePrivQuatro" class="accordion-collapse collapse" data-bs-parent="#accordionPrivacidade">
                                    <div class="accordion-body">
                                        <p>Suas informações podem ser compartilhadas com:</p>
                                        <ul>
                                            <li><strong>Órgãos Públicos:</strong> Órgãos responsáveis pelo processamento de suas solicitações, conforme a Lei de Acesso à Informação</li>
                                            <li><strong>Equipe Interna:</strong> Funcionários da Prefeitura que precisam acessar suas informações para processar sua solicitação</li>
                                            <li><strong>Obrigações Legais:</strong> Quando exigido por lei, ordem judicial ou autoridade competente</li>
                                        </ul>
                                        <p><strong>Não vendemos</strong> suas informações pessoais para terceiros.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 5 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePrivcinco">
                                        5. Segurança das Informações
                                    </button>
                                </h2>
                                <div id="collapsePrivcinco" class="accordion-collapse collapse" data-bs-parent="#accordionPrivacidade">
                                    <div class="accordion-body">
                                        <p>Implementamos medidas de segurança técnicas, administrativas e físicas para proteger suas informações:</p>
                                        <ul>
                                            <li>Criptografia SSL/TLS para transmissão de dados</li>
                                            <li>Autenticação de dois fatores (quando disponível)</li>
                                            <li>Controle de acesso baseado em funções</li>
                                            <li>Logs de auditoria de atividades</li>
                                            <li>Backups regulares dos dados</li>
                                            <li>Monitoramento contínuo do sistema</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 6 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePrivseis">
                                        6. Retenção de Dados
                                    </button>
                                </h2>
                                <div id="collapsePrivseis" class="accordion-collapse collapse" data-bs-parent="#accordionPrivacidade">
                                    <div class="accordion-body">
                                        <p>Retemos suas informações pelo tempo necessário para:</p>
                                        <ul>
                                            <li>Processar e responder suas solicitações</li>
                                            <li>Cumprir obrigações legais</li>
                                            <li>Resolver litígios ou investigações</li>
                                            <li>Manter arquivos históricos conforme a Lei de Acesso à Informação</li>
                                        </ul>
                                        <p>Após esses períodos, as informações são seguramente descartadas ou anonimizadas.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 7 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePrivsete">
                                        7. Seus Direitos
                                    </button>
                                </h2>
                                <div id="collapsePrivsete" class="accordion-collapse collapse" data-bs-parent="#accordionPrivacidade">
                                    <div class="accordion-body">
                                        <p>Você tem o direito de:</p>
                                        <ul>
                                            <li>Acessar suas informações pessoais armazenadas</li>
                                            <li>Solicitar correção de informações imprecisas</li>
                                            <li>Solicitar exclusão de dados (quando permitido por lei)</li>
                                            <li>Objetar ao processamento de dados</li>
                                            <li>Solicitar portabilidade dos dados</li>
                                            <li>Revogar consentimento previamente fornecido</li>
                                        </ul>
                                        <p>Para exercer esses direitos, entre em contato através do email fornecido no final desta política.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 8 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePrivoito">
                                        8. Cookies e Tecnologias de Rastreamento
                                    </button>
                                </h2>
                                <div id="collapsePrivoito" class="accordion-collapse collapse" data-bs-parent="#acordionPrivacidade">
                                    <div class="accordion-body">
                                        <p>O E-SIC utiliza cookies e tecnologias similares para:</p>
                                        <ul>
                                            <li>Manter você autenticado na sessão</li>
                                            <li>Lembrar preferências</li>
                                            <li>Analisar uso do sistema</li>
                                            <li>Melhorar a experiência do usuário</li>
                                        </ul>
                                        <p>Você pode controlar cookies através das configurações do seu navegador.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 9 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePrivnove">
                                        9. Alterações Nesta Política
                                    </button>
                                </h2>
                                <div id="collapsePrivnove" class="accordion-collapse collapse" data-bs-parent="#accordionPrivacidade">
                                    <div class="accordion-body">
                                        <p>Podemos atualizar esta Política de Privacidade periodicamente. Mudanças significativas serão notificadas através do sistema ou por email. O uso contínuo do E-SIC após as alterações indica sua aceitação da nova política.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 10 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePrivdez">
                                        10. Contato
                                    </button>
                                </h2>
                                <div id="collapsePrivdez" class="accordion-collapse collapse" data-bs-parent="#accordionPrivacidade">
                                    <div class="accordion-body">
                                        <p>Para questões sobre privacidade e proteção de dados, entre em contato:</p>
                                        <p>
                                            <strong>Prefeitura Municipal de Rio Claro</strong><br>
                                            <strong>Encarregado de Proteção de Dados</strong><br>
                                            Email: <a href="mailto:dpo@rioclaro.rj.gov.br">dpo@rioclaro.rj.gov.br</a><br>
                                            Email (E-SIC): <a href="mailto:esic@rioclaro.rj.gov.br">esic@rioclaro.rj.gov.br</a><br>
                                            Telefone: (22) 0000-0000
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning mt-4">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Importante:</strong> Esta política está em conformidade com a Lei nº 12.527/2011 (Lei de Acesso à Informação) e a Lei Geral de Proteção de Dados (LGPD).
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
