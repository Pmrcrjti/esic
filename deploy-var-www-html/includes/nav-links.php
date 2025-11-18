<?php

/**
 * Include comum para navegação
 * Use: require_once 'includes/nav-links.php';
 */

// Define os links de navegação usando as funções helper
$navLinks = [
    'inicio' => url('index.php'),
    'novo_pedido' => url('novo-pedido.php'),
    'acompanhar' => url('acompanhar.php'),
    'transparencia' => url('transparencia.php'),
    'sobre' => url('sobre.php'),
    'privacidade' => url('privacidade.php'),
    'termos' => url('termos-uso.php'),
    'login' => url('login.php'),
    'logout' => url('logout.php'),
    'dashboard' => url('dashboard.php'),
    'admin' => url('admin.php'),
    'admin_pedidos' => url('admin-pedidos.php'),
    'admin_relatorios' => url('admin-relatorios.php'),
    'admin_usuarios' => url('admin-usuarios.php'),
    'admin_configuracoes' => url('admin-configuracoes.php'),
    'meus_pedidos' => url('meus-pedidos.php'),
    'perfil' => url('perfil.php'),
    'recuperar_senha' => url('recuperar-senha.php'),
];

// Links de assets
$assets = [
    'css' => asset('css/style.css'),
    'js' => asset('js/main.js'),
    'logo' => asset('images/logo.png'),
    'favicon' => asset('images/favicon.ico'),
];
