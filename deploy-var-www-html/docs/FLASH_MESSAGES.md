# Sistema de Flash Messages (Mensagens via POST/SESSION)

## O que é?

Sistema para enviar mensagens de feedback (sucesso, erro, aviso, info) via POST/SESSION em vez de GET (query parameters na URL).

**Vantagens:**
- ✅ URLs limpas (sem `?success=1&msg=...`)
- ✅ Mais seguro (não expõe dados na URL)
- ✅ Compatível com POST (padrão REST)
- ✅ Mensagens persistem após redirect
- ✅ Exibidas automaticamente via toast

## Como Usar

### 1. No PHP (Servidor)

```php
<?php
// Incluir classe
require_once 'app/helpers/FlashMessage.php';

// Definir mensagem de sucesso
FlashMessage::success("Pedido criado com sucesso!");

// Definir mensagem de erro
FlashMessage::error("CPF inválido!");

// Definir mensagem de aviso
FlashMessage::warning("Prazo está próximo do vencimento");

// Definir mensagem informativa
FlashMessage::info("Sistema será atualizado às 22h");

// Redirecionar (mensagem será exibida na próxima página)
header('Location: dashboard.php');
exit;
```

### 2. Na Página de Destino (onde a mensagem será exibida)

**Antes de fechar `</body>`, adicione:**

```php
<?php
// Renderizar mensagens flash
require_once 'app/helpers/render-flash-messages.php';
?>

<script src="assets/js/flash-messages.js"></script>
```

**Exemplo completo:**

```php
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <h1>Dashboard</h1>

    <!-- Seu conteúdo -->

    <?php require_once 'app/helpers/render-flash-messages.php'; ?>

    <script src="bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/flash-messages.js"></script>
</body>
</html>
```

### 3. Métodos Disponíveis

```php
// Definir mensagens
FlashMessage::success($message);  // Mensagem de sucesso (verde)
FlashMessage::error($message);    // Mensagem de erro (vermelho)
FlashMessage::warning($message);  // Mensagem de aviso (amarelo)
FlashMessage::info($message);     // Mensagem informativa (azul)

// Definir mensagem customizada
FlashMessage::set('custom_key', $message);

// Obter mensagem (remove da sessão)
$message = FlashMessage::get('success');

// Obter todas as mensagens
$all = FlashMessage::getAll();

// Verificar se existe mensagem
if (FlashMessage::has('error')) {
    // ...
}

// Limpar todas as mensagens
FlashMessage::clear();
```

## Exemplos de Uso

### Exemplo 1: Criar Pedido

```php
<?php
// criar-pedido.php
require_once 'app/helpers/FlashMessage.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Processar pedido...
        $protocolo = salvarPedido($_POST);

        // Mensagem de sucesso
        FlashMessage::success("Pedido criado! Protocolo: {$protocolo}");

        // Redirecionar
        header('Location: dashboard.php');
        exit;

    } catch (Exception $e) {
        // Mensagem de erro
        FlashMessage::error("Erro ao criar pedido: " . $e->getMessage());

        // Redirecionar de volta
        header('Location: novo-pedido.php');
        exit;
    }
}
```

### Exemplo 2: Alterar Status

```php
<?php
// admin-pedidos.php
require_once 'app/helpers/FlashMessage.php';

if ($_POST['action'] === 'alterar_status') {
    $success = alterarStatus($_POST['pedido_id'], $_POST['status']);

    if ($success) {
        FlashMessage::success("Status alterado para: {$_POST['status']}");
    } else {
        FlashMessage::error("Não foi possível alterar o status");
    }

    header('Location: admin-pedidos.php');
    exit;
}
```

### Exemplo 3: Login

```php
<?php
// login.php
require_once 'app/helpers/FlashMessage.php';

if ($_POST['action'] === 'login') {
    if (autenticar($_POST['email'], $_POST['senha'])) {
        FlashMessage::success("Bem-vindo, {$_SESSION['user_name']}!");
        header('Location: dashboard.php');
    } else {
        FlashMessage::error("Email ou senha incorretos");
        header('Location: login.php');
    }
    exit;
}
```

## Migração de GET para POST

### Antes (GET - Inseguro):

```php
// Inseguro - mensagem na URL
header('Location: dashboard.php?success=1&msg=Pedido+criado');
```

```javascript
// Ler mensagem da URL
const urlParams = new URLSearchParams(window.location.search);
const msg = urlParams.get('msg');
if (msg) {
    ESICApp.showToast(msg, 'success');
}
```

### Depois (POST/SESSION - Seguro):

```php
// Seguro - mensagem na SESSION
FlashMessage::success("Pedido criado com sucesso!");
header('Location: dashboard.php');
```

```php
<!-- Renderiza automaticamente -->
<?php require_once 'app/helpers/render-flash-messages.php'; ?>
<script src="assets/js/flash-messages.js"></script>
```

## Arquivos do Sistema

```
app/
├── helpers/
│   ├── FlashMessage.php           # Classe principal
│   └── render-flash-messages.php  # Helper para renderizar
└── assets/
    └── js/
        └── flash-messages.js       # Cliente JavaScript
```

## Benefícios de Segurança

1. **URLs Limpas**: Sem dados sensíveis na URL
2. **Não Rastreável**: Mensagens não aparecem em logs de servidor
3. **Não Compartilhável**: URLs não contêm informações
4. **Compatível com POST**: Segue padrão REST
5. **Uma Vez Só**: Mensagens são exibidas apenas uma vez

## Compatibilidade

- ✅ PHP 7.0+
- ✅ Todos navegadores modernos
- ✅ Bootstrap 5
- ✅ Funciona com ou sem JavaScript
