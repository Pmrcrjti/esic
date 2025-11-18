# Guia de Segurança - Sistema E-SIC

## 🔒 Práticas de Segurança Implementadas

### 1. Gerenciamento de Senhas

#### ✅ Armazenamento Seguro
- **NUNCA** armazenar senhas em texto plano
- Usar `password_hash()` com `PASSWORD_DEFAULT` (bcrypt)
- As senhas são criptografadas antes de serem salvas no banco

```php
// ✅ CORRETO
$senha_hash = password_hash($_POST['senha'], PASSWORD_DEFAULT);
$stmt->execute([$nome, $email, $senha_hash]);

// ❌ INCORRETO - NUNCA FAÇA ISSO
$stmt->execute([$nome, $email, $_POST['senha']]);
```

#### ✅ Verificação de Senha
- Usar `password_verify()` para comparar senhas
- Nunca comparar senhas diretamente

```php
// ✅ CORRETO
if (password_verify($senha_digitada, $senha_hash_banco)) {
    // Login bem-sucedido
}

// ❌ INCORRETO
if ($senha_digitada === $senha_banco) {
    // NÃO FAZER ISSO
}
```

#### ✅ Logs Seguros
- **NUNCA** registrar senhas em logs
- **NUNCA** usar `var_dump()`, `print_r()`, `echo` com senhas
- Apenas registrar erros genéricos

```php
// ✅ CORRETO
catch (Exception $e) {
    error_log("Erro ao criar usuário: " . $e->getMessage());
}

// ❌ INCORRETO - NUNCA FAÇA ISSO
error_log("Senha digitada: " . $_POST['senha']);
var_dump($_POST); // Pode expor a senha
```

### 2. Proteção contra SQL Injection

#### ✅ Prepared Statements
- Sempre usar prepared statements com PDO
- Nunca concatenar variáveis diretamente na query

```php
// ✅ CORRETO
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
$stmt->execute([$email]);

// ❌ INCORRETO
$stmt = $pdo->query("SELECT * FROM usuarios WHERE email = '$email'");
```

### 3. Proteção contra XSS (Cross-Site Scripting)

#### ✅ Escape de Output
- Usar `htmlspecialchars()` em todas as saídas HTML
- Especificar `ENT_QUOTES` e charset

```php
// ✅ CORRETO
echo htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8');

// ❌ INCORRETO
echo $usuario['nome'];
```

### 4. Gerenciamento de Sessão

#### ✅ Configurações Seguras
- Usar `session_regenerate_id()` após login
- Definir timeout de sessão
- Validar tipo de usuário em cada requisição

```php
// ✅ CORRETO
session_start([
    'cookie_httponly' => true,
    'cookie_secure' => true, // Apenas HTTPS em produção
    'cookie_samesite' => 'Strict'
]);
$_SESSION['expires_at'] = time() + (8 * 60 * 60); // 8 horas
```

### 5. Validação de Entrada

#### ✅ Validar Todos os Inputs
- Validar formato de e-mail
- Validar comprimento de CPF/CNPJ
- Sanitizar entradas

```php
// ✅ CORRETO
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error_message = "E-mail inválido.";
}
$documento = preg_replace('/[^0-9]/', '', $_POST['documento']);
```

### 6. Controle de Acesso

#### ✅ Middleware de Autenticação
- Verificar autenticação em páginas protegidas
- Separar níveis de acesso (admin, operador, consulta)
- Verificar tipo de usuário (interno, cidadão, anônimo)

```php
// ✅ CORRETO
AuthMiddleware::requireAdmin(); // Apenas administradores
AuthMiddleware::requireAuth();  // Usuários internos
AuthMiddleware::checkAnyAuth(); // Qualquer autenticado
```

### 7. Proteção de E-mail

#### ✅ Envio Seguro
- Não incluir senha nos e-mails
- Usar tokens para recuperação de senha
- Validar destinatários

```php
// ✅ CORRETO - E-mail de confirmação SEM senha
$emailSender->sendLoginConfirmationInternal($email, $nome, $perfil, $orgao, $ip);

// ❌ INCORRETO - NUNCA enviar senha por e-mail
$emailSender->send($email, "Sua senha: " . $senha);
```

### 8. Proteção de Arquivos Sensíveis

#### ✅ Configuração
- `.env` não deve estar no controle de versão
- Usar `.gitignore` para arquivos sensíveis
- Permissões adequadas em arquivos de configuração

```bash
# .gitignore
.env
config/database.php
logs/*.log
uploads/*
!uploads/.gitkeep
```

## 🚨 Checklist de Segurança

### Antes de Deploy em Produção

- [ ] Alterar senha padrão do administrador
- [ ] Configurar `APP_ENV=production` no `.env`
- [ ] Desativar `APP_DEBUG=false`
- [ ] Usar HTTPS (SSL/TLS)
- [ ] Configurar `cookie_secure=true` nas sessões
- [ ] Atualizar todas as dependências
- [ ] Fazer backup do banco de dados
- [ ] Configurar logs em arquivo separado
- [ ] Definir permissões corretas nos arquivos (644/755)
- [ ] Remover páginas de teste (`test-email.php`, etc)
- [ ] Configurar firewall (permitir apenas portas 80/443)
- [ ] Implementar rate limiting para login
- [ ] Configurar CSP (Content Security Policy)
- [ ] Habilitar cabeçalhos de segurança

### Manutenção Contínua

- [ ] Revisar logs regularmente
- [ ] Atualizar senha do banco periodicamente
- [ ] Monitorar tentativas de login falhadas
- [ ] Fazer backup regular
- [ ] Atualizar PHP e dependências
- [ ] Auditar código regularmente
- [ ] Testar recuperação de desastres
- [ ] Revisar permissões de usuários

## 🔐 Configurações de Segurança do PHP

### php.ini (Produção)

```ini
; Desabilitar exibição de erros
display_errors = Off
display_startup_errors = Off
log_errors = On
error_log = /var/log/php_errors.log

; Limitar exposure de informações
expose_php = Off

; Configurações de sessão
session.cookie_httponly = 1
session.cookie_secure = 1
session.cookie_samesite = Strict
session.use_strict_mode = 1

; Upload de arquivos
upload_max_filesize = 10M
post_max_size = 10M
file_uploads = On

; Outras configurações
allow_url_fopen = Off
allow_url_include = Off
```

### .htaccess (Apache)

```apache
# Proteger arquivos sensíveis
<FilesMatch "^\.env$">
    Require all denied
</FilesMatch>

# Headers de segurança
Header set X-Content-Type-Options "nosniff"
Header set X-Frame-Options "SAMEORIGIN"
Header set X-XSS-Protection "1; mode=block"
Header set Referrer-Policy "strict-origin-when-cross-origin"

# Forçar HTTPS
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

## 📊 Monitoramento de Segurança

### Logs a Monitorar

1. **Tentativas de Login Falhadas**
   - Múltiplas tentativas do mesmo IP
   - Tentativas com usuários inexistentes

2. **Acessos Suspeitos**
   - Acesso a páginas admin sem permissão
   - Múltiplos acessos em curto período

3. **Erros de Aplicação**
   - Erros de SQL (possível injection)
   - Erros de autenticação

### Ferramentas Recomendadas

- **fail2ban**: Bloquear IPs com tentativas suspeitas
- **ModSecurity**: WAF (Web Application Firewall)
- **OSSEC**: Sistema de detecção de intrusão
- **Lynis**: Auditoria de segurança

## 🆘 Resposta a Incidentes

### Se Suspeitar de Violação

1. **Ação Imediata**
   - Desativar contas comprometidas
   - Alterar todas as senhas de administrador
   - Revisar logs de acesso

2. **Investigação**
   - Identificar ponto de entrada
   - Verificar alterações não autorizadas
   - Documentar tudo

3. **Recuperação**
   - Restaurar de backup conhecido
   - Corrigir vulnerabilidade
   - Atualizar políticas de segurança

4. **Pós-Incidente**
   - Notificar usuários afetados
   - Melhorar monitoramento
   - Treinar equipe

## 📚 Recursos Adicionais

- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [PHP Security Guide](https://www.php.net/manual/en/security.php)
- [CWE Top 25](https://cwe.mitre.org/top25/)
- [NIST Cybersecurity Framework](https://www.nist.gov/cyberframework)

## ✅ Conformidade LGPD

### Proteção de Dados Pessoais

- Criptografar dados sensíveis
- Minimizar coleta de dados
- Implementar direito ao esquecimento
- Registrar consentimento do usuário
- Notificar violações de dados
- Designar DPO (Data Protection Officer)

---

**Última Atualização:** Outubro 2025
**Responsável:** Equipe de Desenvolvimento E-SIC
