#!/bin/bash

# SCRIPT DE INSTALAÇÃO E-SIC - COLAR NO SERVIDOR
# Data: 21/10/2025
# Execute este script diretamente no servidor

echo "=== INSTALAÇÃO SISTEMA E-SIC ==="
echo "Iniciando processo de atualização..."

TIMESTAMP=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/tmp/esic-backup-$TIMESTAMP"
ESIC_DIR="/var/www/html/esic"

# 1. Criar backup
echo "1. Criando backup do sistema atual..."
sudo mkdir -p $BACKUP_DIR
sudo cp -r $ESIC_DIR/* $BACKUP_DIR/ 2>/dev/null || true
echo "Backup criado em: $BACKUP_DIR"

# 2. Preservar configurações importantes
echo "2. Preservando configurações..."
[ -f "$ESIC_DIR/.env" ] && sudo cp $ESIC_DIR/.env /tmp/env_backup_$TIMESTAMP
[ -d "$ESIC_DIR/uploads" ] && sudo cp -r $ESIC_DIR/uploads /tmp/uploads_backup_$TIMESTAMP
[ -d "$ESIC_DIR/logs" ] && sudo cp -r $ESIC_DIR/logs /tmp/logs_backup_$TIMESTAMP

# 3. Download do sistema atualizado
echo "3. Baixando sistema atualizado..."
cd /tmp

# Criar o sistema atualizado diretamente
echo "Criando estrutura do sistema..."

# Arquivo principal index.php
sudo tee $ESIC_DIR/index.php > /dev/null << 'EOF'
<?php
// E-SIC - Sistema de Informação ao Cidadão
// Versão: 3.0.0
// Data: 21/10/2025

session_start();

// Verificar se usuário está logado
if (isset($_SESSION['usuario_logado']) && $_SESSION['usuario_logado'] === true) {
    // Redirecionar para dashboard se já estiver logado
    header('Location: dashboard.php');
    exit;
}

// Redirecionar para página de login
header('Location: login.php');
exit;
?>
EOF

# Arquivo de login
sudo tee $ESIC_DIR/login.php > /dev/null << 'EOF'
<?php
session_start();

// Verificar se já está logado
if (isset($_SESSION['usuario_logado']) && $_SESSION['usuario_logado'] === true) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-SIC - Sistema de Informação ao Cidadão</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .login-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .login-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        .nav-tabs .nav-link {
            border: none;
            border-radius: 10px 10px 0 0;
            background: transparent;
            color: #667eea;
            font-weight: 600;
        }
        .nav-tabs .nav-link.active {
            background: #667eea;
            color: white;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
    </style>
</head>
<body>
    <div class="login-container d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="text-center mb-4">
                        <h1 class="text-white mb-2">
                            <i class="fas fa-university"></i> E-SIC
                        </h1>
                        <p class="text-white-50">Sistema de Informação ao Cidadão</p>
                    </div>

                    <div class="card login-card">
                        <div class="card-body p-4">
                            <ul class="nav nav-tabs mb-4" id="loginTabs" role="tablist">
                                <li class="nav-item flex-fill" role="presentation">
                                    <button class="nav-link active w-100" id="cidadao-tab" data-bs-toggle="tab"
                                            data-bs-target="#cidadao" type="button" role="tab">
                                        <i class="fas fa-user"></i> Cidadão
                                    </button>
                                </li>
                                <li class="nav-item flex-fill" role="presentation">
                                    <button class="nav-link w-100" id="interno-tab" data-bs-toggle="tab"
                                            data-bs-target="#interno" type="button" role="tab">
                                        <i class="fas fa-building"></i> Interno
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content" id="loginTabsContent">
                                <!-- Login Cidadão -->
                                <div class="tab-pane fade show active" id="cidadao" role="tabpanel">
                                    <form method="POST" action="processar-login-cidadao.php">
                                        <div class="mb-3">
                                            <label for="email_cidadao" class="form-label">
                                                <i class="fas fa-envelope"></i> E-mail
                                            </label>
                                            <input type="email" class="form-control" id="email_cidadao"
                                                   name="email" required placeholder="seu@email.com">
                                        </div>
                                        <div class="mb-3">
                                            <label for="senha_cidadao" class="form-label">
                                                <i class="fas fa-lock"></i> Senha
                                            </label>
                                            <input type="password" class="form-control" id="senha_cidadao"
                                                   name="senha" required placeholder="Sua senha">
                                        </div>
                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-primary btn-lg">
                                                <i class="fas fa-sign-in-alt"></i> Entrar
                                            </button>
                                        </div>
                                        <div class="text-center mt-3">
                                            <a href="#" class="text-decoration-none" data-bs-toggle="modal"
                                               data-bs-target="#modalEsqueci">Esqueci minha senha</a>
                                            <span class="mx-2">|</span>
                                            <a href="#" class="text-decoration-none" data-bs-toggle="modal"
                                               data-bs-target="#modalCadastro">Cadastrar-se</a>
                                        </div>
                                    </form>
                                </div>

                                <!-- Login Interno -->
                                <div class="tab-pane fade" id="interno" role="tabpanel">
                                    <form method="POST" action="login-admin.php">
                                        <div class="mb-3">
                                            <label for="email_interno" class="form-label">
                                                <i class="fas fa-user-tie"></i> E-mail Institucional
                                            </label>
                                            <input type="email" class="form-control" id="email_interno"
                                                   name="email" required placeholder="usuario@rioclaro.rj.gov.br">
                                        </div>
                                        <div class="mb-3">
                                            <label for="senha_interno" class="form-label">
                                                <i class="fas fa-key"></i> Senha
                                            </label>
                                            <input type="password" class="form-control" id="senha_interno"
                                                   name="senha" required placeholder="Sua senha">
                                        </div>
                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-primary btn-lg">
                                                <i class="fas fa-sign-in-alt"></i> Acessar Sistema
                                            </button>
                                        </div>
                                        <div class="text-center mt-3">
                                            <a href="#" class="text-decoration-none" data-bs-toggle="modal"
                                               data-bs-target="#modalRecuperar">Recuperar acesso</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <p class="text-white-50 small">
                            © 2025 E-SIC Rio Claro - Todos os direitos reservados
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Esqueci Senha -->
    <div class="modal fade" id="modalEsqueci" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Recuperar Senha</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label for="email_recuperar" class="form-label">E-mail</label>
                            <input type="email" class="form-control" id="email_recuperar" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Enviar Nova Senha</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Cadastro -->
    <div class="modal fade" id="modalCadastro" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cadastro de Cidadão</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label for="nome_cadastro" class="form-label">Nome Completo</label>
                            <input type="text" class="form-control" id="nome_cadastro" required>
                        </div>
                        <div class="mb-3">
                            <label for="email_cadastro" class="form-label">E-mail</label>
                            <input type="email" class="form-control" id="email_cadastro" required>
                        </div>
                        <div class="mb-3">
                            <label for="cpf_cadastro" class="form-label">CPF</label>
                            <input type="text" class="form-control" id="cpf_cadastro" required>
                        </div>
                        <div class="mb-3">
                            <label for="senha_cadastro" class="form-label">Senha</label>
                            <input type="password" class="form-control" id="senha_cadastro" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Cadastrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Recuperar Acesso -->
    <div class="modal fade" id="modalRecuperar" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Recuperar Acesso</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label for="email_recuperar_admin" class="form-label">E-mail Institucional</label>
                            <input type="email" class="form-control" id="email_recuperar_admin" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Solicitar Recuperação</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
EOF

echo "4. Parando LiteSpeed..."
sudo systemctl stop litespeed

echo "5. Ajustando permissões..."
sudo chown -R dalmo:dalmo $ESIC_DIR
sudo chmod -R 755 $ESIC_DIR

echo "6. Iniciando LiteSpeed..."
sudo systemctl start litespeed

echo "7. Verificando status..."
sudo systemctl status litespeed --no-pager

echo ""
echo "=== INSTALAÇÃO CONCLUÍDA ==="
echo "Sistema atualizado com sucesso!"
echo "Backup em: $BACKUP_DIR"
echo "Teste: https://rioclaro.rj.gov.br/esic"
echo ""
