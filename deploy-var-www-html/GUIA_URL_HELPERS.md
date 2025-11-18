# Guia de Uso - Funções Helper para URLs

## 📚 Como Usar as Funções Helper

A partir de agora, todas as páginas do E-SIC devem usar as funções helper para gerar URLs. Isso garante que o sistema funcione tanto em **desenvolvimento** (localhost) quanto em **produção** (rioclaro.rj.gov.br/esic).

## 🔧 Configuração

As funções helper já estão carregadas automaticamente via `bootstrap.php`. Certifique-se de incluir o bootstrap no início de cada arquivo PHP:

```php
<?php
require_once 'bootstrap.php';
// ou
require_once __DIR__ . '/bootstrap.php';
?>
```

## 📖 Funções Disponíveis

### 1. `url($path)` - Gera URL para páginas

**Uso:**

```php
// Em vez de:
<a href="login.php">Login</a>
<a href="/esic/login.php">Login</a>

// Use:
<a href="<?= url('login.php') ?>">Login</a>
```

**Exemplos:**

```php
url('login.php')                  // http://localhost/esic/login.php (dev)
                                  // https://rioclaro.rj.gov.br/esic/login.php (prod)

url('admin-pedidos.php')          // Gera URL correta para admin
url('meus-pedidos.php')           // Gera URL correta para área do cidadão
url('')                           // URL da página inicial
```

### 2. `asset($path)` - Gera URL para assets (CSS, JS, imagens)

**Uso:**

```php
// Em vez de:
<link rel="stylesheet" href="/assets/css/style.css">
<img src="/assets/images/logo.png">

// Use:
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
<img src="<?= asset('images/logo.png') ?>">
```

**Exemplos:**

```php
asset('css/style.css')            // http://localhost/esic/assets/css/style.css
asset('js/main.js')               // http://localhost/esic/assets/js/main.js
asset('images/logo.png')          // http://localhost/esic/assets/images/logo.png
```

### 3. `redirect($path)` - Redireciona para outra página

**Uso:**

```php
// Em vez de:
header('Location: login.php');

// Use:
redirect('login.php');
```

**Exemplos:**

```php
redirect('dashboard.php');        // Redireciona para dashboard
redirect('login.php');            // Redireciona para login
redirect('admin-pedidos.php');    // Redireciona para admin
```

### 4. `api_url($endpoint)` - Gera URL para endpoints da API

**Uso:**

```php
// Em JavaScript/AJAX
fetch('<?= api_url('pedidos-admin.php') ?>')
fetch('<?= api_url('pedidos-filtro.php') ?>')
```

**Exemplos:**

```php
api_url('pedidos-admin.php')      // http://localhost/esic/api/pedidos-admin.php
api_url('login.php')              // http://localhost/esic/api/login.php
```

### 5. `base_url()` e `base_path()` - Obtém base do sistema

**Uso:**

```php
echo base_url();    // http://localhost/esic (dev)
                    // https://rioclaro.rj.gov.br/esic (prod)

echo base_path();   // /esic (ambos os ambientes)
```

### 6. `url_with_query($path, $params)` - URL com query string

**Uso:**

```php
url_with_query('detalhes-pedido.php', ['id' => 123])
// Resultado: http://localhost/esic/detalhes-pedido.php?id=123

url_with_query('acompanhar.php', ['protocolo' => 'ESC-2025-001'])
// Resultado: http://localhost/esic/acompanhar.php?protocolo=ESC-2025-001
```

### 7. `active_class($page)` - Adiciona classe 'active' na navegação

**Uso:**

```php
<li class="nav-item">
    <a class="nav-link <?= active_class('index.php') ?>" href="<?= url('index.php') ?>">
        Início
    </a>
</li>
```

### 8. Funções auxiliares

```php
e($string)                        // Escapa HTML (htmlspecialchars)
format_date($date, $format)       // Formata data
format_file_size($bytes)          // Formata tamanho de arquivo
is_production()                   // Verifica se está em produção
is_development()                  // Verifica se está em desenvolvimento
```

## 📝 Exemplos Práticos

### Exemplo 1: Navegação no Header

```php
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="<?= url('index.php') ?>">
            <img src="<?= asset('images/logo.png') ?>" alt="Logo">
            E-SIC Rio Claro
        </a>
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link <?= active_class('index.php') ?>"
                   href="<?= url('index.php') ?>">
                    Início
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= active_class('novo-pedido.php') ?>"
                   href="<?= url('novo-pedido.php') ?>">
                    Novo Pedido
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= active_class('acompanhar.php') ?>"
                   href="<?= url('acompanhar.php') ?>">
                    Acompanhar
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= url('login.php') ?>">
                    Login
                </a>
            </li>
        </ul>
    </div>
</nav>
```

### Exemplo 2: Links e Assets no HEAD

```php
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-SIC Rio Claro</title>

    <!-- CSS -->
    <link rel="stylesheet" href="<?= asset('css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">

    <!-- Favicon -->
    <link rel="icon" href="<?= asset('images/favicon.ico') ?>">
</head>
```

### Exemplo 3: JavaScript/AJAX

```php
<script>
// Definir URLs base para JavaScript
const BASE_URL = '<?= base_url() ?>';
const API_URL = '<?= base_url() ?>/api';

// Fazer requisição para API
fetch('<?= api_url('pedidos-admin.php') ?>', {
    method: 'GET',
    headers: {
        'Content-Type': 'application/json'
    }
})
.then(response => response.json())
.then(data => console.log(data));

// Redirecionar via JavaScript
function irParaDashboard() {
    window.location.href = '<?= url('dashboard.php') ?>';
}
</script>
```

### Exemplo 4: Formulário com Action

```php
<form method="POST" action="<?= url('api/processar-pedido.php') ?>">
    <input type="text" name="titulo">
    <button type="submit">Enviar</button>
</form>
```

### Exemplo 5: Redirecionamento em PHP

```php
<?php
// Verificar autenticação
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

// Após salvar dados
if ($sucesso) {
    redirect('meus-pedidos.php');
} else {
    redirect('erro.php');
}
?>
```

## 🚀 Migração de Código Existente

### Antes:

```php
<a href="login.php">Login</a>
<a href="/esic/login.php">Login</a>
<link rel="stylesheet" href="/assets/css/style.css">
<img src="/assets/images/logo.png">
header('Location: dashboard.php');
```

### Depois:

```php
<a href="<?= url('login.php') ?>">Login</a>
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
<img src="<?= asset('images/logo.png') ?>">
redirect('dashboard.php');
```

## ✅ Benefícios

1. **Portabilidade**: Funciona em qualquer ambiente (localhost, subdiretório, domínio raiz)
2. **Manutenção**: Mudar estrutura de URLs em um único lugar
3. **Consistência**: Todas as páginas usam o mesmo padrão
4. **Segurança**: Funções como `e()` para escapar HTML
5. **Produtividade**: Menos código repetitivo

## 🔍 Detecção Automática

O sistema detecta automaticamente:

- **Protocolo**: HTTP ou HTTPS
- **Host**: localhost, rioclaro.rj.gov.br, etc.
- **Path**: /esic, raiz, etc.

Não é necessário configurar nada manualmente!

## 📌 Constantes Disponíveis

```php
BASE_URL      // URL completa base (http://localhost/esic)
BASE_PATH     // Path base (/esic)
APP_ENV       // Ambiente (development/production)
APP_DEBUG     // Se está em modo debug
```

## 🔄 Include Helper para Navegação

Para facilitar ainda mais, você pode usar o include com links pré-definidos:

```php
<?php require_once 'includes/nav-links.php'; ?>

<a href="<?= $navLinks['inicio'] ?>">Início</a>
<a href="<?= $navLinks['novo_pedido'] ?>">Novo Pedido</a>
<a href="<?= $navLinks['login'] ?>">Login</a>
<img src="<?= $assets['logo'] ?>">
```

## 📚 Referência Completa

Todas as funções estão documentadas em: `config/helpers.php`

Para dúvidas ou sugestões, consulte a documentação ou entre em contato com a equipe de desenvolvimento.
