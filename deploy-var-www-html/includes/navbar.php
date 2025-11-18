<?php
// File: c:\xampp\htdocs\esic\includes\navbar.php

// Lógica para determinar o tipo de usuário (pode já estar na sessão)
$tipo_usuario = $_SESSION['user_role'] ?? 'anonimo';
$nome_usuario = $_SESSION['user_nome'] ?? 'Visitante'; // Assumindo que o nome do usuário está na sessão

// Mapeamento de papéis para nomes de exibição
$role_display_names = [
    'cidadao' => $nome_usuario, // Usa o nome real se for cidadão
    'funcionario' => 'Funcionário',
    'administrador' => 'Administrador',
    'anonimo' => 'Visitante'
];
$display_name = $role_display_names[$tipo_usuario] ?? 'Usuário';

?>
<nav class="navbar navbar-expand-lg navbar-dark hero-gradient">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            <img src="assets/images/logo-pmrcrj.png" alt="Logo Prefeitura Municipal de Rio Claro" height="32" class="me-2" onerror="this.style.display='none'">
            E-SIC Rio Claro
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : '' ?>" href="dashboard.php">
                        <i class="bi bi-house"></i> Dashboard
                    </a>
                </li>
                <?php if ($tipo_usuario !== 'anonimo'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'novo-pedido-v2.php') ? 'active' : '' ?>" href="novo-pedido-v2.php">
                            <i class="bi bi-plus-circle"></i> Novo Pedido
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'acompanhar-v2.php') ? 'active' : '' ?>" href="acompanhar-v2.php">
                            <i class="bi bi-search"></i> Acompanhar
                        </a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'transparencia.php') ? 'active' : '' ?>" href="transparencia.php">
                        <i class="bi bi-eye"></i> Transparência
                    </a>
                </li>
                <?php if ($tipo_usuario === 'administrador' || $tipo_usuario === 'funcionario'): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-gear"></i> Gerenciar
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="admin-pedidos.php"><i class="bi bi-file-text"></i> Pedidos</a></li>
                            <?php if ($tipo_usuario === 'administrador'): ?>
                                <li><a class="dropdown-item" href="admin-usuarios.php"><i class="bi bi-people"></i> Usuários</a></li>
                                <li><a class="dropdown-item" href="admin-relatorios.php"><i class="bi bi-bar-chart"></i> Relatórios</a></li>
                            <?php endif; ?>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i>
                        <span id="nomeUsuario"><?= htmlspecialchars($display_name) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <?php if ($tipo_usuario !== 'anonimo'): ?>
                            <li><a class="dropdown-item <?= (basename($_SERVER['PHP_SELF']) == 'perfil.php') ? 'active' : '' ?>" href="perfil.php"><i class="bi bi-person"></i> Perfil</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                        <?php endif; ?>
                        <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
