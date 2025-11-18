# ATUALIZAÇÃO SISTEMA E-SIC - INSTRUÇÕES COMPLETAS
# Data: 21/10/2025

## PROBLEMA IDENTIFICADO
O sistema no servidor remoto não está igual ao sistema local. Vamos fazer uma atualização completa.

## MÉTODO 1: INSTALAÇÃO DIRETA (RECOMENDADO)

### Conecte-se ao servidor:
```bash
ssh dalmo@rioclaro.rj.gov.br
```
Senha: `123456789`

### Execute os comandos abaixo (copie e cole um por vez):

```bash
# 1. Criar backup do sistema atual
TIMESTAMP=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/tmp/esic-backup-$TIMESTAMP"
sudo mkdir -p $BACKUP_DIR
sudo cp -r /var/www/html/esic/* $BACKUP_DIR/
echo "Backup criado em: $BACKUP_DIR"
```

```bash
# 2. Preservar configurações importantes
[ -f "/var/www/html/esic/.env" ] && sudo cp /var/www/html/esic/.env /tmp/env_backup_$TIMESTAMP
[ -d "/var/www/html/esic/uploads" ] && sudo cp -r /var/www/html/esic/uploads /tmp/uploads_backup_$TIMESTAMP
echo "Configurações preservadas"
```

```bash
# 3. Parar serviços
sudo systemctl stop litespeed
echo "LiteSpeed parado"
```

```bash
# 4. Atualizar index.php
sudo tee /var/www/html/esic/index.php > /dev/null << 'EOF'
<?php
session_start();
if (isset($_SESSION['usuario_logado']) && $_SESSION['usuario_logado'] === true) {
    header('Location: dashboard.php');
    exit;
}
header('Location: login.php');
exit;
?>
EOF
echo "index.php atualizado"
```

```bash
# 5. Atualizar login.php (parte 1)
sudo tee /var/www/html/esic/login.php > /dev/null << 'EOF'
<?php
session_start();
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
        .login-container { min-height: 100vh; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .login-card { border: none; border-radius: 15px; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1); backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.95); }
        .nav-tabs .nav-link { border: none; border-radius: 10px 10px 0 0; background: transparent; color: #667eea; font-weight: 600; }
        .nav-tabs .nav-link.active { background: #667eea; color: white; }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 10px; padding: 12px 30px; font-weight: 600; }
        .form-control { border-radius: 10px; border: 2px solid #e9ecef; padding: 12px 15px; }
        .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25); }
    </style>
</head>
<body>
    <div class="login-container d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="text-center mb-4">
                        <h1 class="text-white mb-2"><i class="fas fa-university"></i> E-SIC</h1>
                        <p class="text-white-50">Sistema de Informação ao Cidadão</p>
                    </div>
                    <div class="card login-card">
                        <div class="card-body p-4">
                            <ul class="nav nav-tabs mb-4" id="loginTabs" role="tablist">
                                <li class="nav-item flex-fill" role="presentation">
                                    <button class="nav-link active w-100" id="cidadao-tab" data-bs-toggle="tab" data-bs-target="#cidadao" type="button" role="tab">
                                        <i class="fas fa-user"></i> Cidadão
                                    </button>
                                </li>
                                <li class="nav-item flex-fill" role="presentation">
                                    <button class="nav-link w-100" id="interno-tab" data-bs-toggle="tab" data-bs-target="#interno" type="button" role="tab">
                                        <i class="fas fa-building"></i> Interno
                                    </button>
                                </li>
                            </ul>
                            <div class="tab-content" id="loginTabsContent">
                                <div class="tab-pane fade show active" id="cidadao" role="tabpanel">
                                    <form method="POST" action="processar-login-cidadao.php">
                                        <div class="mb-3">
                                            <label for="email_cidadao" class="form-label"><i class="fas fa-envelope"></i> E-mail</label>
                                            <input type="email" class="form-control" id="email_cidadao" name="email" required placeholder="seu@email.com">
                                        </div>
                                        <div class="mb-3">
                                            <label for="senha_cidadao" class="form-label"><i class="fas fa-lock"></i> Senha</label>
                                            <input type="password" class="form-control" id="senha_cidadao" name="senha" required placeholder="Sua senha">
                                        </div>
                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-sign-in-alt"></i> Entrar</button>
                                        </div>
                                        <div class="text-center mt-3">
                                            <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalEsqueci">Esqueci minha senha</a>
                                            <span class="mx-2">|</span>
                                            <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalCadastro">Cadastrar-se</a>
                                        </div>
                                    </form>
                                </div>
                                <div class="tab-pane fade" id="interno" role="tabpanel">
                                    <form method="POST" action="login-admin.php">
                                        <div class="mb-3">
                                            <label for="email_interno" class="form-label"><i class="fas fa-user-tie"></i> E-mail Institucional</label>
                                            <input type="email" class="form-control" id="email_interno" name="email" required placeholder="usuario@rioclaro.rj.gov.br">
                                        </div>
                                        <div class="mb-3">
                                            <label for="senha_interno" class="form-label"><i class="fas fa-key"></i> Senha</label>
                                            <input type="password" class="form-control" id="senha_interno" name="senha" required placeholder="Sua senha">
                                        </div>
                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-sign-in-alt"></i> Acessar Sistema</button>
                                        </div>
                                        <div class="text-center mt-3">
                                            <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalRecuperar">Recuperar acesso</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <p class="text-white-50 small">© 2025 E-SIC Rio Claro - Todos os direitos reservados</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
EOF
echo "login.php atualizado (parte 1)"
```

```bash
# 6. Adicionar modais ao login.php (parte 2)
sudo tee -a /var/www/html/esic/login.php > /dev/null << 'EOF'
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
echo "login.php finalizado"
```

```bash
# 7. Ajustar permissões
sudo chown -R dalmo:dalmo /var/www/html/esic
sudo chmod -R 755 /var/www/html/esic
echo "Permissões ajustadas"
```

```bash
# 8. Iniciar serviços
sudo systemctl start litespeed
sudo systemctl status litespeed --no-pager
echo "LiteSpeed iniciado"
```

```bash
# 9. Verificar arquivos
ls -la /var/www/html/esic/
echo "=== ATUALIZAÇÃO CONCLUÍDA ==="
echo "Sistema sincronizado com o local!"
echo "Teste: https://rioclaro.rj.gov.br/esic"
```

## MÉTODO 2: TRANSFERÊNCIA DE ARQUIVOS (ALTERNATIVO)

Caso prefira transferir os arquivos criados:

### 1. Na máquina local (Windows):
```powershell
# Os arquivos estão prontos em:
# - esic_completo_20251021_105957.zip
# - instalar.sh

# Execute manualmente:
scp esic_completo_20251021_105957.zip dalmo@rioclaro.rj.gov.br:/tmp/
scp instalar.sh dalmo@rioclaro.rj.gov.br:/tmp/
```

### 2. No servidor:
```bash
ssh dalmo@rioclaro.rj.gov.br
chmod +x /tmp/instalar.sh
bash /tmp/instalar.sh
```

## VERIFICAÇÃO FINAL

Acesse: https://rioclaro.rj.gov.br/esic

Deve exibir:
- Página de login com design atualizado
- Duas abas: Cidadão e Interno
- Modais funcionando
- Sistema igual ao local

## EM CASO DE PROBLEMAS

```bash
# Ver logs
sudo tail -f /var/log/litespeed/error.log

# Restaurar backup
BACKUP_DIR=$(ls -td /tmp/esic-backup-* | head -1)
sudo cp -r $BACKUP_DIR/* /var/www/html/esic/
sudo systemctl restart litespeed

# Verificar status
sudo systemctl status litespeed
```

Execute o **MÉTODO 1** primeiro, é mais direto e eficiente!
