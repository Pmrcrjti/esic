# Implementação JWT - Sistema E-SIC

## 📋 Visão Geral

Sistema de autenticação JWT (JSON Web Tokens) implementado para o E-SIC, permitindo autenticação stateless e segura para APIs.

## 🔧 Arquivos Criados/Modificados

### Novos Arquivos
1. **app/classes/JWT.php** - Classe JWT com algoritmo HS256
2. **api/auth.php** - API RESTful de autenticação
3. **testar-jwt-api.bat** - Script de teste da API

### Arquivos Modificados
1. **app/config/Auth.php** - Integrado com classe JWT
2. **app/middleware/AuthMiddleware.php** - Método requireJWT() já existente
3. **.env** - Variáveis JWT_SECRET e JWT_EXPIRATION

## 🔐 Configuração

### Variáveis de Ambiente (.env)

```bash
# Chave secreta para JWT (ALTERE EM PRODUÇÃO!)
JWT_SECRET=sistema-esic-desenvolvimento-chave-secreta-256-bits

# Tempo de expiração do access token (segundos)
JWT_EXPIRATION=3600

# Tempo de expiração do refresh token (segundos)
JWT_REFRESH_EXPIRATION=604800
```

**⚠️ IMPORTANTE:** Gere uma chave forte para produção:
```bash
openssl rand -base64 32
```

## 📡 API Endpoints

### Base URL
```
http://localhost/esic/api/auth.php
```

### 1. Login (Obter Tokens)

**Endpoint:** `POST /api/auth.php?action=login`

**Request Body:**
```json
{
  "email": "admin@esic.local",
  "senha": "admin123"
}
```

**Response (Sucesso - 200):**
```json
{
  "success": true,
  "message": "Login realizado com sucesso",
  "data": {
    "user": {
      "id": 1,
      "nome": "Administrador",
      "email": "admin@esic.local",
      "nivel_acesso": "admin"
    },
    "access_token": "eyJhbGciOiJIUzI1Ni...",
    "refresh_token": "eyJhbGciOiJIUzI1Ni...",
    "expires_in": 3600
  }
}
```

**Response (Erro - 401):**
```json
{
  "success": false,
  "message": "Credenciais inválidas"
}
```

---

### 2. Verificar Token

**Endpoint:** `POST /api/auth.php?action=verify`

**Headers:**
```
Authorization: Bearer eyJhbGciOiJIUzI1Ni...
```

**Response (Sucesso - 200):**
```json
{
  "success": true,
  "message": "Token válido",
  "data": {
    "user_id": 1,
    "email": "admin@esic.local",
    "nivel": "admin",
    "iat": 1704067200,
    "exp": 1704070800
  }
}
```

**Response (Erro - 401):**
```json
{
  "success": false,
  "message": "Token inválido ou expirado"
}
```

---

### 3. Refresh Token (Renovar Access Token)

**Endpoint:** `POST /api/auth.php?action=refresh`

**Request Body:**
```json
{
  "refresh_token": "eyJhbGciOiJIUzI1Ni..."
}
```

**Response (Sucesso - 200):**
```json
{
  "success": true,
  "message": "Token renovado com sucesso",
  "data": {
    "access_token": "eyJhbGciOiJIUzI1Ni...",
    "expires_in": 3600
  }
}
```

---

### 4. Logout

**Endpoint:** `POST /api/auth.php?action=logout`

**Headers:**
```
Authorization: Bearer eyJhbGciOiJIUzI1Ni...
```

**Response (Sucesso - 200):**
```json
{
  "success": true,
  "message": "Logout realizado com sucesso"
}
```

**Nota:** Implementação atual é placeholder. Para produção, implemente blacklist de tokens (Redis ou banco).

---

## 💻 Uso no Frontend

### JavaScript/Fetch API

```javascript
// 1. Login
async function login(email, senha) {
  const response = await fetch('http://localhost/esic/api/auth.php?action=login', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email, senha })
  });

  const data = await response.json();

  if (data.success) {
    // Salvar tokens no localStorage
    localStorage.setItem('access_token', data.data.access_token);
    localStorage.setItem('refresh_token', data.data.refresh_token);

    return data.data.user;
  }

  throw new Error(data.message);
}

// 2. Fazer requisições autenticadas
async function fetchProtectedData(url) {
  const token = localStorage.getItem('access_token');

  const response = await fetch(url, {
    method: 'GET',
    headers: {
      'Authorization': `Bearer ${token}`,
      'Content-Type': 'application/json'
    }
  });

  // Se token expirou (401), tentar refresh
  if (response.status === 401) {
    await refreshAccessToken();
    // Tentar novamente
    return fetchProtectedData(url);
  }

  return response.json();
}

// 3. Renovar access token
async function refreshAccessToken() {
  const refreshToken = localStorage.getItem('refresh_token');

  const response = await fetch('http://localhost/esic/api/auth.php?action=refresh', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ refresh_token: refreshToken })
  });

  const data = await response.json();

  if (data.success) {
    localStorage.setItem('access_token', data.data.access_token);
  } else {
    // Refresh token inválido, fazer logout
    logout();
  }
}

// 4. Logout
async function logout() {
  const token = localStorage.getItem('access_token');

  await fetch('http://localhost/esic/api/auth.php?action=logout', {
    method: 'POST',
    headers: { 'Authorization': `Bearer ${token}` }
  });

  localStorage.removeItem('access_token');
  localStorage.removeItem('refresh_token');

  window.location.href = '/auth/login';
}
```

---

## 🛡️ Uso no Backend PHP

### Proteger Rotas com Middleware

```php
<?php
require_once '../bootstrap.php';
require_once '../app/middleware/AuthMiddleware.php';

// Proteger rota com JWT
AuthMiddleware::requireJWT();

// Usuário autenticado - prosseguir
$userId = $_SESSION['api_user_id'];
$userRole = $_SESSION['api_user_role'];

// Seu código aqui
```

### Verificar Token Manualmente

```php
<?php
require_once '../app/classes/JWT.php';

$authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
    $token = $matches[1];

    $payload = JWT::decode($token);

    if ($payload) {
        $userId = $payload['user_id'];
        $userEmail = $payload['email'];
        // Token válido
    } else {
        // Token inválido
        http_response_code(401);
        echo json_encode(['error' => 'Token inválido']);
        exit;
    }
}
```

### Gerar Token Manualmente

```php
<?php
require_once '../app/classes/JWT.php';

$payload = [
    'user_id' => 1,
    'email' => 'user@example.com',
    'nivel' => 'admin'
];

// Token expira em 1 hora (3600 segundos)
$token = JWT::encode($payload, 3600);

echo $token;
```

---

## 🧪 Testes

### Testar com cURL (PowerShell)

```powershell
# 1. Login
$body = @{
    email = "admin@esic.local"
    senha = "admin123"
} | ConvertTo-Json

$response = Invoke-RestMethod -Uri "http://localhost/esic/api/auth.php?action=login" `
    -Method POST `
    -ContentType "application/json" `
    -Body $body

$accessToken = $response.data.access_token
$refreshToken = $response.data.refresh_token

# 2. Verificar Token
Invoke-RestMethod -Uri "http://localhost/esic/api/auth.php?action=verify" `
    -Method POST `
    -Headers @{ Authorization = "Bearer $accessToken" }

# 3. Refresh Token
$body = @{ refresh_token = $refreshToken } | ConvertTo-Json

Invoke-RestMethod -Uri "http://localhost/esic/api/auth.php?action=refresh" `
    -Method POST `
    -ContentType "application/json" `
    -Body $body

# 4. Logout
Invoke-RestMethod -Uri "http://localhost/esic/api/auth.php?action=logout" `
    -Method POST `
    -Headers @{ Authorization = "Bearer $accessToken" }
```

### Script de Teste Batch

Execute `testar-jwt-api.bat` para teste rápido do endpoint de login.

---

## 🔒 Segurança

### Implementado ✅

- ✅ Algoritmo HS256 (HMAC SHA-256)
- ✅ Base64 URL-safe encoding
- ✅ Verificação de assinatura com `hash_equals()` (timing-attack safe)
- ✅ Validação de expiração de tokens
- ✅ Access tokens curtos (1 hora)
- ✅ Refresh tokens longos (7 dias)
- ✅ CORS configurado
- ✅ Headers Authorization Bearer
- ✅ Senhas com `password_verify()`
- ✅ Atualização de `ultimo_login`

### Recomendações para Produção ⚠️

1. **Chave Secreta Forte**
   ```bash
   openssl rand -base64 32
   ```
   Adicione ao .env e **NÃO** commite no Git.

2. **HTTPS Obrigatório**
   - Configure SSL/TLS
   - Force HTTPS no .htaccess

3. **Token Blacklist**
   Implemente blacklist para logout real:
   - Redis (recomendado)
   - Tabela MySQL `token_blacklist`
   - Arquivo cache (não recomendado)

4. **Rate Limiting**
   ```php
   // Limite: 5 tentativas de login por IP a cada 15 minutos
   AuthMiddleware::rateLimit(5, 15);
   ```

5. **Logs de Segurança**
   A tabela `auth_logs` já registra:
   - Tentativas de login (sucesso/falha)
   - IP e User-Agent
   - Bloqueios por excesso de tentativas

6. **Cookie HttpOnly para Refresh Token** (opcional)
   Mais seguro que localStorage para SPAs:
   ```php
   setcookie('refresh_token', $refreshToken, [
       'expires' => time() + 604800,
       'path' => '/',
       'secure' => true,
       'httponly' => true,
       'samesite' => 'Strict'
   ]);
   ```

---

## 🚀 Próximos Passos

1. ✅ **JWT Core** - Implementado
2. ✅ **Auth API** - Implementado
3. ⏳ **Integrar em páginas admin** - Pendente
4. ⏳ **Frontend com tokens** - Pendente
5. ⏳ **Token blacklist** - Pendente
6. ⏳ **Testes automatizados** - Pendente

---

## 📚 Referências

- [RFC 7519 - JSON Web Token (JWT)](https://tools.ietf.org/html/rfc7519)
- [JWT.io - Debugger](https://jwt.io/)
- [OWASP - JWT Security](https://cheatsheetseries.owasp.org/cheatsheets/JSON_Web_Token_for_Java_Cheat_Sheet.html)

---

## 📝 Estrutura do Token JWT

```
eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9    ← Header (Base64)
.
eyJ1c2VyX2lkIjoxLCJlbWFpbCI6ImFkbWluQGV    ← Payload (Base64)
zaw5sLmxvY2FsIiwibml2ZWwiOiJhZG1pbiIs
ImlhdCI6MTcwNDA2NzIwMCwiZXhwIjoxNzA0
MDcwODAwfQ
.
SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_a    ← Signature (HMAC-SHA256)
dQssw5c
```

**Header:**
```json
{
  "typ": "JWT",
  "alg": "HS256"
}
```

**Payload:**
```json
{
  "user_id": 1,
  "email": "admin@esic.local",
  "nivel": "admin",
  "iat": 1704067200,
  "exp": 1704070800
}
```

---

**Autor:** Sistema E-SIC
**Data:** 2025
**Versão:** 1.0
