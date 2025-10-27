# 📧 CONFIGURAÇÃO DE EMAIL - PHPMAILER vs MAIL NATIVO

## 🎯 Problema Detectado

O arquivo `EmailNotificacao.php` está tentando usar **PHPMailer** mas a biblioteca não está instalada.

**Erro:** `Undefined type 'PHPMailer\PHPMailer\PHPMailer'`

---

## ✅ SOLUÇÃO 1: USAR MAIL NATIVO (RECOMENDADO PARA COMEÇAR)

### Vantagens:
- ✅ Não precisa de instalação
- ✅ Funciona em qualquer servidor
- ✅ Mais simples e rápido
- ✅ Suporta autenticação básica

### Desvantagens:
- ❌ Menos recursos (sem SMTP robusto)
- ❌ Menos confiável que PHPMailer

### Implementação:

O código atual já possui fallback para `mail()` nativo. Apenas remova a dependência de PHPMailer:

**Editar:** `app/classes/EmailNotificacao.php`

```php
<?php

/**
 * E-SIC - Sistema de Notificações por Email
 * Gerencia envio de emails para mudanças de status, prazos e respostas
 */

class EmailNotificacao
{
    // ... resto do código igual ...

    /**
     * Enviar email usando mail() nativo do PHP
     */
    private function enviarEmail($to, $subject, $body, $isHtml = true)
    {
        // Sempre usar mail() nativo (sem PHPMailer)
        return $this->enviarComMailNativo($to, $subject, $body, $isHtml);
    }

    // Remover método enviarComPHPMailer() inteiro

    /**
     * Enviar email com função mail() nativa do PHP
     */
    private function enviarComMailNativo($to, $subject, $body, $isHtml)
    {
        $headers = "From: {$this->from_name} <{$this->from_email}>\r\n";
        $headers .= "Reply-To: {$this->from_email}\r\n";
        $headers .= "MIME-Version: 1.0\r\n";

        if ($isHtml) {
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        } else {
            $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        }

        return mail($to, $subject, $body, $headers);
    }

    // ... resto dos métodos igual ...
}
```

---

## ✅ SOLUÇÃO 2: INSTALAR PHPMAILER (RECOMENDADO PARA PRODUÇÃO)

### Vantagens:
- ✅ Autenticação SMTP robusta
- ✅ Criptografia TLS/SSL
- ✅ Melhor rastreamento de erros
- ✅ Mais confiável em produção
- ✅ Suporte a múltiplos destinatários

### Desvantagens:
- ❌ Requer Composer
- ❌ Mais dependências

### Instalação Local (seu computador):

```bash
# De seu computador, no diretório do projeto
cd c:\xampp\htdocs\esic

# Instalar via Composer
composer require phpmailer/phpmailer

# Isso criará:
# vendor/
# composer.json
# composer.lock
```

### No Servidor AlmaLinux:

```bash
# Conectar ao servidor
ssh -i ~/keys/servidor.pem root@seu-ip

# Ir para o diretório do projeto
cd /var/www/esic

# Instalar Composer (se não tiver)
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer

# Instalar dependências
composer install --no-dev

# Verificar instalação
ls -la vendor/phpmailer/
```

---

## 🔧 CORRIGIR CÓDIGO PARA USAR PHPMAILER

Se você instalou PHPMailer, o código já está quase pronto. Apenas adicione:

```php
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EmailNotificacao
{
    // ... resto do código ...
}
```

---

## 🚀 RECOMENDAÇÃO FINAL

### Para Desenvolvimento (seu computador):
**Use mail() nativo** - mais simples

### Para Produção (servidor):
**Instale PHPMailer** via Composer

---

## 📋 PRÓXIMAS ETAPAS

### Se usar MAIL NATIVO:
1. Remova o método `enviarComPHPMailer()`
2. Modifique `enviarEmail()` para chamar direto `enviarComMailNativo()`
3. Remova os imports `use PHPMailer`

### Se usar PHPMAILER:
1. Execute `composer install` no servidor
2. Mantenha o código atual
3. Configure SMTP no banco de dados

---

## 🔗 REFERÊNCIAS

- **PHPMailer:** https://github.com/PHPMailer/PHPMailer
- **Composer:** https://getcomposer.org/
- **PHP mail():** https://www.php.net/manual/en/function.mail.php
