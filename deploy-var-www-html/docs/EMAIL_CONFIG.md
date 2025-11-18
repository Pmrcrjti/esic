# Configuração de E-mail - Sistema E-SIC

## Visão Geral

O sistema agora envia e-mails de confirmação automáticos quando:
- **Cidadãos** fazem login (acesso público)
- **Funcionários internos** fazem login (acesso administrativo)

## Arquivos Criados/Modificados

### 1. `app/classes/Email.php`
Classe responsável pelo envio de e-mails com suporte a:
- Função `mail()` nativa do PHP (padrão)
- SMTP (configurável via .env)
- Templates HTML responsivos
- Formatação de documentos (CPF/CNPJ)

### 2. `login.php`
Atualizado para enviar e-mails após login bem-sucedido:
- Login de cidadão (linha ~103)
- Login de funcionário interno (linha ~51)

## Configuração

### Opção 1: Usando mail() nativo (Padrão - Recomendado para desenvolvimento)

Não requer configuração adicional. O PHP usará o servidor de e-mail configurado no `php.ini`.

**Para XAMPP no Windows:**
1. Edite `C:\xampp\php\php.ini`
2. Configure:
   ```ini
   [mail function]
   SMTP=localhost
   smtp_port=25
   sendmail_from=noreply@rioclaro.rj.gov.br
   ```
3. Reinicie o Apache

**Para Linux/Mac:**
O PHP geralmente usa o `sendmail` instalado no sistema.

### Opção 2: Usando SMTP (Recomendado para produção)

1. Crie um arquivo `.env` na raiz do projeto (copie de `.env.example`)
2. Configure as variáveis:

```env
# Ativar SMTP
MAIL_SMTP_ENABLED=true

# Configurações do servidor
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=seu-email@gmail.com
MAIL_PASSWORD=sua-senha-de-app
MAIL_ENCRYPTION=tls

# Remetente
MAIL_FROM_ADDRESS=noreply@rioclaro.rj.gov.br
MAIL_FROM_NAME=E-SIC Rio Claro
```

### Configuração para Gmail

Para usar o Gmail como servidor SMTP:

1. Acesse sua conta Google
2. Ative a **Verificação em duas etapas**
3. Gere uma **Senha de app**: https://myaccount.google.com/apppasswords
4. Use a senha de app no campo `MAIL_PASSWORD`

### Configuração para Servidores Locais/Desenvolvimento

**Opção A - MailHog (Recomendado):**
```bash
# Instalar via Docker
docker run -d -p 1025:1025 -p 8025:8025 mailhog/mailhog

# Configurar .env
MAIL_SMTP_ENABLED=true
MAIL_HOST=localhost
MAIL_PORT=1025
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=
```

Acesse http://localhost:8025 para ver os e-mails capturados.

**Opção B - Mailtrap.io:**
```env
MAIL_SMTP_ENABLED=true
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=seu-username-mailtrap
MAIL_PASSWORD=sua-senha-mailtrap
MAIL_ENCRYPTION=tls
```

## Conteúdo dos E-mails

### E-mail para Cidadão
```
Assunto: Confirmação de Acesso - E-SIC Rio Claro

Olá, [Nome],

Detectamos um novo acesso ao sistema E-SIC com seus dados:

- Tipo de Acesso: Cidadão
- Documento: XXX.XXX.XXX-XX
- Data e Hora: DD/MM/AAAA HH:MM:SS
- IP: XXX.XXX.XXX.XXX

⚠️ Atenção: Se você não reconhece este acesso,
recomendamos que entre em contato conosco imediatamente.
```

### E-mail para Funcionário Interno
```
Assunto: Confirmação de Acesso ao Sistema - E-SIC Rio Claro

Olá, [Nome],

Detectamos um novo acesso ao sistema administrativo E-SIC:

- Tipo de Acesso: Interno (Funcionário)
- Perfil: [Administrador/Operador/Consulta]
- Órgão/Setor: [Nome do Órgão]
- Data e Hora: DD/MM/AAAA HH:MM:SS
- IP: XXX.XXX.XXX.XXX

⚠️ Atenção: Se você não reconhece este acesso,
altere sua senha imediatamente e entre em contato
com o administrador do sistema.
```

## Testando o Envio

### Teste Manual
Execute no terminal PHP:
```php
php -r "
require 'app/classes/Email.php';
\$email = new Email();
\$result = \$email->send(
    'seu-email@exemplo.com',
    'Teste E-SIC',
    '<h1>Teste de E-mail</h1><p>Sistema funcionando!</p>'
);
echo \$result ? 'Enviado!' : 'Falha!';
"
```

### Logs
Erros de envio são registrados no `error_log` do PHP:
- Windows XAMPP: `C:\xampp\apache\logs\error.log`
- Linux: `/var/log/apache2/error.log`

## Solução de Problemas

### E-mail não está sendo enviado

1. **Verifique os logs:**
   ```bash
   tail -f C:\xampp\apache\logs\error.log  # Windows
   tail -f /var/log/apache2/error.log      # Linux
   ```

2. **Teste a função mail():**
   ```php
   <?php
   $result = mail('teste@exemplo.com', 'Teste', 'Corpo do email');
   var_dump($result);
   ?>
   ```

3. **Verifique o php.ini:**
   - Windows: `SMTP` e `smtp_port` devem estar configurados
   - Linux: `sendmail_path` deve apontar para sendmail

4. **Firewall/Antivírus:**
   - Certifique-se que a porta 25/587 não está bloqueada

### E-mail cai no spam

1. Configure SPF, DKIM e DMARC no seu domínio
2. Use um servidor SMTP autenticado (Gmail, SendGrid, etc)
3. Evite palavras que acionam filtros de spam
4. Use domínio e IP com boa reputação

### Erro "Could not instantiate mail function"

**Windows:** Instale um servidor SMTP local:
```bash
# Opção 1: MailHog (via Docker)
docker run -d -p 1025:1025 -p 8025:8025 mailhog/mailhog

# Opção 2: hMailServer
# Baixe em: https://www.hmailserver.com/
```

**Linux:** Instale sendmail:
```bash
sudo apt-get install sendmail
sudo service sendmail start
```

## Segurança

### Boas Práticas

1. **Nunca commite credenciais**
   - Adicione `.env` ao `.gitignore`
   - Use variáveis de ambiente em produção

2. **Use senhas de app**
   - Não use sua senha principal do Gmail
   - Gere senhas específicas para aplicações

3. **Limite de envios**
   - Gmail: 500 e-mails/dia (conta gratuita)
   - Para volumes maiores, use serviços dedicados

4. **Rate Limiting**
   - Implemente throttling para evitar abuso
   - Registre tentativas de envio

## Produção

Para ambiente de produção, considere usar serviços especializados:

- **SendGrid** - 100 e-mails/dia grátis
- **Mailgun** - Plano gratuito disponível
- **Amazon SES** - Muito econômico
- **Postmark** - Ótimo para e-mails transacionais
- **SparkPost** - Boa documentação

## Próximos Passos

Para melhorar o sistema:

1. ✅ E-mail de confirmação de login implementado
2. ⏳ Implementar PHPMailer para SMTP robusto
3. ⏳ Fila de e-mails (Redis/RabbitMQ)
4. ⏳ Templates customizáveis no banco
5. ⏳ Rastreamento de abertura/cliques
6. ⏳ Notificações por SMS (Twilio)

## Suporte

Para dúvidas sobre configuração de e-mail:
- Documentação PHP mail(): https://www.php.net/manual/pt_BR/function.mail.php
- MailHog: https://github.com/mailhog/MailHog
- PHPMailer: https://github.com/PHPMailer/PHPMailer
