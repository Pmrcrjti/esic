# 🔴 ERRO EmailService.php - Linha 34, Coluna 29

## Problema Detectado

**Arquivo:** `app/utils/EmailService.php`
**Linha:** 34, Coluna 29
**Código:** `$this->mailer = new PHPMailer(true);`

**Erro:**
```
Undefined type 'PHPMailer\PHPMailer\PHPMailer'
```

---

## 🎯 Causa Raiz

O arquivo está tentando usar a biblioteca **PHPMailer** que não está instalada no projeto.

**Opções de solução:**

### ✅ OPÇÃO 1: INSTALAR PHPMAILER (RECOMENDADO)

**Vantagens:**
- ✅ Melhor suporte a SMTP
- ✅ Autenticação robusta
- ✅ Mais confiável em produção
- ✅ Suporte a múltiplos destinatários

**Instalação:**

```bash
# Em seu computador
cd c:\xampp\htdocs\esic

# Instalar com Composer
composer require phpmailer/phpmailer

# Arquivo gerado
composer.json
composer.lock
vendor/phpmailer/
```

**No Servidor:**

```bash
# Conectar via SSH
ssh -i ~/keys/servidor.pem root@seu-ip

# Ir para projeto
cd /var/www/esic

# Instalar Composer (se não tiver)
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer

# Instalar dependências
composer install --no-dev

# Verificar
ls -la vendor/phpmailer/
```

---

### ✅ OPÇÃO 2: USAR MAIL NATIVO (RÁPIDO)

**Vantagens:**
- ✅ Funciona agora
- ✅ Sem instalação
- ✅ Simples

**Desvantagens:**
- ❌ Menos recursos
- ❌ Menor confiabilidade

**Implementação:**

Converter `EmailService.php` para usar `mail()` nativo:

```php
<?php

namespace App\Utils;

class EmailService
{
    private $config;

    public function __construct($config = [])
    {
        $this->config = array_merge([
            'host' => MAIL_HOST ?? 'localhost',
            'from_address' => MAIL_FROM_ADDRESS ?? 'noreply@esic.local',
            'from_name' => MAIL_FROM_NAME ?? 'E-SIC'
        ], $config);
    }

    /**
     * Send email using native mail()
     */
    public function send($to, $subject, $body, $options = [])
    {
        try {
            // Prepare headers
            $headers = $this->prepareHeaders($options);

            // Send email
            $result = mail($to, $subject, $body, $headers);

            // Log
            $this->logEmail($to, $subject, $result ? 'sent' : 'failed');

            return $result;

        } catch (\Exception $e) {
            $this->logEmail($to, $subject, 'failed', $e->getMessage());
            throw new \Exception('Falha ao enviar email: ' . $e->getMessage());
        }
    }

    /**
     * Prepare email headers
     */
    private function prepareHeaders($options)
    {
        $headers = [];
        $headers[] = "From: {$this->config['from_name']} <{$this->config['from_address']}>";
        $headers[] = "Reply-To: {$this->config['from_address']}";
        $headers[] = "MIME-Version: 1.0";
        $headers[] = "Content-Type: text/html; charset=UTF-8";

        // CC
        if (!empty($options['cc'])) {
            $cc = is_array($options['cc']) ? implode(', ', $options['cc']) : $options['cc'];
            $headers[] = "CC: {$cc}";
        }

        // BCC
        if (!empty($options['bcc'])) {
            $bcc = is_array($options['bcc']) ? implode(', ', $options['bcc']) : $options['bcc'];
            $headers[] = "BCC: {$bcc}";
        }

        return implode("\r\n", $headers);
    }

    /**
     * Send template email
     */
    public function sendTemplate($template, $to, $subject, $variables = [], $options = [])
    {
        $body = $this->renderTemplate($template, $variables);
        return $this->send($to, $subject, $body, $options);
    }

    /**
     * Render email template
     */
    public function renderTemplate($template, $variables = [])
    {
        $templatePath = dirname(__DIR__) . '/views/emails/' . $template . '.php';

        if (!file_exists($templatePath)) {
            throw new \Exception("Template não encontrado: {$template}");
        }

        extract($variables);
        ob_start();
        include $templatePath;

        return ob_get_clean();
    }

    /**
     * Log email activity
     */
    private function logEmail($to, $subject, $status, $error = null)
    {
        $log = [
            'to' => is_array($to) ? implode(', ', $to) : $to,
            'subject' => $subject,
            'status' => $status,
            'error' => $error,
            'timestamp' => date('Y-m-d H:i:s')
        ];

        error_log(json_encode($log));
    }

    /**
     * Validate email
     */
    public function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}
```

---

## 📋 RECOMENDAÇÃO FINAL

### Para Desenvolvimento:
**Use OPÇÃO 2** (Mail Nativo) - simples e funciona agora

### Para Produção:
**Use OPÇÃO 1** (PHPMailer com Composer) - mais profissional

---

## 🚀 AÇÕES

### Escolher Opção 1 (PHPMailer)?
```bash
# Executar em seu computador
composer require phpmailer/phpmailer
git add composer.json composer.lock
git commit -m "feat: Adicionar PHPMailer como dependência"
git push origin main
```

### Escolher Opção 2 (Mail Nativo)?
- Reescrever `app/utils/EmailService.php` com a implementação acima
- Remover imports de PHPMailer
- Testar com `mail()` nativo

---

**Status:** 2 soluções disponíveis
**Próximo:** Escolher qual implementar
