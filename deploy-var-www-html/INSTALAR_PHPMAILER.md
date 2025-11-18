# 🚀 INSTALAR PHPMAILER - GUIA COMPLETO

## 📍 Objetivo
Instalar PHPMailer via Composer para usar SMTP robusto no servidor AlmaLinux 9.

---

## ✅ PASSO 1: INSTALAR COMPOSER (LOCAL)

### De seu computador:

```bash
# Verificar se tem Composer
composer --version

# Se não tiver, baixar Composer
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer

# Verificar instalação
composer --version
```

---

## ✅ PASSO 2: INSTALAR PHPMAILER (LOCAL)

### De seu computador:

```bash
# Ir para pasta do projeto
cd c:\xampp\htdocs\esic

# Instalar PHPMailer
composer require phpmailer/phpmailer

# Verificar instalação
ls vendor/phpmailer/

# Você deve ver:
# vendor/phpmailer/phpmailer/
```

**Arquivos criados:**
```
composer.json       ← Arquivo de dependências
composer.lock       ← Lock file (não editar)
vendor/             ← Pastas com as bibliotecas
```

---

## ✅ PASSO 3: ATUALIZAR .GITIGNORE

### Editar: `.gitignore`

```bash
# Adicionar estas linhas:
vendor/
composer.lock
.env
```

**Por quê?** Não queremos enviar `vendor/` ao GitHub (é muito grande).

---

## ✅ PASSO 4: FAZER COMMIT LOCAL

```bash
# De seu computador
cd c:\xampp\htdocs\esic

# Adicionar arquivos
git add composer.json .gitignore

# Commit
git commit -m "feat: Adicionar PHPMailer como dependência via Composer"

# Push para GitHub
git push origin main
```

---

## ✅ PASSO 5: INSTALAR NO SERVIDOR

### No servidor AlmaLinux:

```bash
# Conectar via SSH
ssh -i ~/keys/servidor.pem root@seu-ip-do-servidor

# Ir para pasta do projeto
cd /var/www/esic

# Instalar Composer (se não tiver)
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer

# Verificar
composer --version
```

### Instalar dependências:

```bash
# No servidor, dentro de /var/www/esic
composer install --no-dev

# --no-dev = não instala dependências de desenvolvimento
# Mais rápido e menor footprint

# Isso vai:
# 1. Ler composer.json
# 2. Baixar PHPMailer
# 3. Criar vendor/
# 4. Gerar autoload
```

**Tempo esperado:** 2-3 minutos

### Verificar instalação:

```bash
# No servidor
ls -la vendor/phpmailer/

# Você deve ver:
# drwxr-xr-x  phpmailer/

# Verificar autoload
ls -la vendor/autoload.php

# Deve existir o arquivo
```

---

## ✅ PASSO 6: CONFIGURAR PERMISSÕES

```bash
# No servidor
cd /var/www/esic

# Dar permissões ao Apache
chown -R apache:apache vendor/
chmod -R 755 vendor/

# Verificar
ls -la vendor/ | head -3
```

---

## ✅ PASSO 7: TESTAR PHPMAILER

### Criar arquivo de teste:

```bash
# No servidor
nano /var/www/esic/test-phpmailer.php
```

**Copiar este código:**

```php
<?php
require_once '/var/www/esic/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

try {
    $mail = new PHPMailer(true);
    echo "✅ PHPMailer carregado com sucesso!\n";
    echo "Versão: " . (new \ReflectionClass(PHPMailer::class))->getFileName() . "\n";
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage();
}
?>
```

**Executar teste:**

```bash
# No servidor
php /var/www/esic/test-phpmailer.php

# Você deve ver:
# ✅ PHPMailer carregado com sucesso!
# Versão: /var/www/esic/vendor/phpmailer/phpmailer/src/PHPMailer.php
```

---

## ✅ PASSO 8: TESTAR ENVIO DE EMAIL

### Criar arquivo de teste SMTP:

```bash
# No servidor
nano /var/www/esic/test-smtp.php
```

**Copiar este código:**

```php
<?php
require_once '/var/www/esic/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // Configurações SMTP (usar seu servidor de email)
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';           // ou seu servidor
    $mail->SMTPAuth = true;
    $mail->Username = 'seu-email@gmail.com';
    $mail->Password = 'sua-senha-app';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';

    // Remetente
    $mail->setFrom('seu-email@gmail.com', 'E-SIC');

    // Destinatário
    $mail->addAddress('destinatario@exemplo.com', 'Test');

    // Conteúdo
    $mail->isHTML(true);
    $mail->Subject = 'Teste E-SIC';
    $mail->Body = 'Este é um email de teste do E-SIC';

    // Enviar
    $mail->send();
    echo "✅ Email enviado com sucesso!";

} catch (Exception $e) {
    echo "❌ Erro: {$mail->ErrorInfo}";
}
?>
```

**Executar teste:**

```bash
# No servidor
php /var/www/esic/test-smtp.php

# Você deve ver:
# ✅ Email enviado com sucesso!
```

---

## ✅ PASSO 9: LIMPAR ARQUIVOS DE TESTE

```bash
# No servidor
rm /var/www/esic/test-phpmailer.php
rm /var/www/esic/test-smtp.php
```

---

## ✅ PASSO 10: USAR NO CÓDIGO

### Em `app/utils/EmailService.php`:

```php
<?php

namespace App\Utils;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EmailService
{
    private $mailer;
    private $config;

    public function __construct($config = [])
    {
        $this->config = array_merge([
            'host' => $_ENV['MAIL_HOST'] ?? 'smtp.gmail.com',
            'port' => $_ENV['MAIL_PORT'] ?? 587,
            'username' => $_ENV['MAIL_USERNAME'] ?? '',
            'password' => $_ENV['MAIL_PASSWORD'] ?? '',
            'encryption' => $_ENV['MAIL_ENCRYPTION'] ?? 'tls',
            'from_address' => $_ENV['MAIL_FROM_ADDRESS'] ?? 'noreply@esic.local',
            'from_name' => $_ENV['MAIL_FROM_NAME'] ?? 'E-SIC'
        ], $config);

        $this->initializeMailer();
    }

    private function initializeMailer()
    {
        $this->mailer = new PHPMailer(true);

        try {
            $this->mailer->isSMTP();
            $this->mailer->Host = $this->config['host'];
            $this->mailer->SMTPAuth = true;
            $this->mailer->Username = $this->config['username'];
            $this->mailer->Password = $this->config['password'];
            $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mailer->Port = $this->config['port'];
            $this->mailer->CharSet = 'UTF-8';

            $this->mailer->setFrom($this->config['from_address'], $this->config['from_name']);

        } catch (Exception $e) {
            throw new \Exception('Erro na configuração do email: ' . $e->getMessage());
        }
    }

    public function send($to, $subject, $body, $options = [])
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->clearAttachments();

            // Destinatários
            if (is_array($to)) {
                foreach ($to as $email) {
                    $this->mailer->addAddress($email);
                }
            } else {
                $this->mailer->addAddress($to);
            }

            // CC e BCC
            if (!empty($options['cc'])) {
                $cc = is_array($options['cc']) ? $options['cc'] : [$options['cc']];
                foreach ($cc as $email) {
                    $this->mailer->addCC($email);
                }
            }

            if (!empty($options['bcc'])) {
                $bcc = is_array($options['bcc']) ? $options['bcc'] : [$options['bcc']];
                foreach ($bcc as $email) {
                    $this->mailer->addBCC($email);
                }
            }

            // Conteúdo
            $this->mailer->isHTML(true);
            $this->mailer->Subject = $subject;
            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);

            // Enviar
            $this->mailer->send();
            return true;

        } catch (Exception $e) {
            error_log("Email error: " . $e->getMessage());
            throw new \Exception('Falha ao enviar email: ' . $e->getMessage());
        }
    }

    public function sendTemplate($template, $to, $subject, $variables = [], $options = [])
    {
        $body = $this->renderTemplate($template, $variables);
        return $this->send($to, $subject, $body, $options);
    }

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

    public function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}
```

---

## 🔧 CONFIGURAR .ENV

### Editar: `.env`

```env
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=seu-email@gmail.com
MAIL_PASSWORD=sua-senha-app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=seu-email@gmail.com
MAIL_FROM_NAME="E-SIC Rio Claro"
```

**Opções de servidor:**

| Servidor | Host | Port | Encryption |
|----------|------|------|------------|
| Gmail | smtp.gmail.com | 587 | STARTTLS |
| Outlook | smtp-mail.outlook.com | 587 | STARTTLS |
| SendGrid | smtp.sendgrid.net | 587 | STARTTLS |
| Local | localhost | 25 | None |

---

## 🆘 TROUBLESHOOTING

### Erro: "Class not found"

```bash
# No servidor, regenerar autoload
cd /var/www/esic
composer dump-autoload -o

# Reiniciar Apache
systemctl restart httpd
```

### Erro: "SMTP connect() failed"

```bash
# Verificar firewall
firewall-cmd --list-all

# Abrir porta SMTP
firewall-cmd --permanent --add-port=587/tcp
firewall-cmd --reload

# Testar conexão
telnet smtp.gmail.com 587
```

### Erro: "Authentication failed"

```bash
# Verificar credenciais no .env
cat /var/www/esic/.env | grep MAIL_

# Gmail: usar "Senha de app" (não a senha da conta)
# Outlook: usar a senha normal
```

---

## ✅ CHECKLIST

```
✅ Composer instalado
✅ PHPMailer instalado via Composer
✅ vendor/ criado
✅ composer.json no repositório
✅ composer.lock no .gitignore
✅ Permissões de vendor/ ajustadas
✅ .env configurado com SMTP
✅ EmailService.php usando PHPMailer
✅ Teste de conexão passou
✅ Email de teste enviado
```

---

## 📞 PRÓXIMAS ETAPAS

1. ✅ PHPMailer instalado
2. 📧 Configurar notificações por email
3. 📨 Testar envio de emails do sistema
4. 🔔 Configurar alertas de erro

---

**Status:** Guia Completo ✅
**Última atualização:** 27 de Outubro de 2025
**Tempo total:** ~15 minutos
