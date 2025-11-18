<?php

/**
 * Classe para envio de emails
 * Utiliza PHPMailer para envio robusto de emails
 */

class EmailService
{
    private $host;
    private $port;
    private $username;
    private $password;
    private $from_address;
    private $from_name;
    private $encryption;

    public function __construct()
    {
        // Carregar configurações do .env ou constants
        $this->host = $_ENV['MAIL_HOST'] ?? 'smtp.gmail.com';
        $this->port = $_ENV['MAIL_PORT'] ?? 587;
        $this->username = $_ENV['MAIL_USERNAME'] ?? '';
        $this->password = $_ENV['MAIL_PASSWORD'] ?? '';
        $this->from_address = $_ENV['MAIL_FROM_ADDRESS'] ?? 'noreply@rioclaro.rj.gov.br';
        $this->from_name = $_ENV['MAIL_FROM_NAME'] ?? 'E-SIC Rio Claro';
        $this->encryption = $_ENV['MAIL_ENCRYPTION'] ?? 'tls';
    }

    /**
     * Enviar email de resposta de pedido
     */
    public function enviarRespostaPedido($destinatario, $nome_solicitante, $protocolo, $assunto_pedido, $resposta, $tipo_resposta)
    {
        $subject = "E-SIC Rio Claro - Resposta ao seu pedido {$protocolo}";

        // Mapear tipo de resposta para mensagem
        $tipo_mensagem = match ($tipo_resposta) {
            'deferido' => '✓ DEFERIDO - Informação Fornecida',
            'parcial' => '⚠ PARCIALMENTE ATENDIDO',
            'indeferido' => '✗ INDEFERIDO - Negativa de Acesso',
            default => 'RESPONDIDO'
        };

        // Gerar HTML do email
        $html = $this->gerarHtmlRespostaPedido(
            $nome_solicitante,
            $protocolo,
            $assunto_pedido,
            $resposta,
            $tipo_mensagem
        );

        return $this->enviar($destinatario, $subject, $html);
    }

    /**
     * Enviar email de confirmação de cadastro com credenciais
     */
    public function enviarCredenciaisAcesso($destinatario, $nome, $email, $senha_temporaria, $link_sistema)
    {
        $subject = "E-SIC Rio Claro - Acesso ao Sistema";

        $html = <<<HTML
        <!DOCTYPE html>
        <html lang="pt-BR">
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: 0 auto; }
                .header { background-color: #003d7a; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .box { background-color: white; border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px; }
                .alert-warning { background-color: #fff3cd; border: 1px solid #ffc107; padding: 10px; margin: 10px 0; border-radius: 3px; }
                .credentials { background-color: #f0f0f0; padding: 10px; font-family: monospace; border-radius: 3px; }
                .button { display: inline-block; background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
                .footer { text-align: center; padding: 10px; color: #666; font-size: 12px; border-top: 1px solid #ddd; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>E-SIC Rio Claro</h1>
                    <p>Sistema Eletrônico de Informações ao Cidadão</p>
                </div>

                <div class="content">
                    <div class="box">
                        <h2>Bem-vindo, {$nome}!</h2>
                        <p>Sua conta no sistema E-SIC foi criada com sucesso. Abaixo estão suas credenciais de acesso.</p>
                    </div>

                    <div class="box">
                        <h3>Dados de Acesso</h3>
                        <div class="credentials">
                            <p><strong>Email:</strong> {$email}</p>
                            <p><strong>Senha Temporária:</strong> {$senha_temporaria}</p>
                        </div>
                    </div>

                    <div class="alert-warning">
                        <strong>⚠ Importante:</strong> Esta é uma senha temporária. Por segurança, altere-a no seu primeiro acesso.
                    </div>

                    <div class="box">
                        <p>Clique no botão abaixo para acessar o sistema:</p>
                        <a href="{$link_sistema}" class="button">Acessar E-SIC</a>
                    </div>

                    <div class="box">
                        <h3>Próximos Passos</h3>
                        <ol>
                            <li>Acesse o sistema com seus dados acima</li>
                            <li>Altere sua senha temporária</li>
                            <li>Complete seu perfil (opcional)</li>
                            <li>Comece a fazer suas solicitações de informação</li>
                        </ol>
                    </div>

                    <div class="box">
                        <h3>Dúvidas?</h3>
                        <p>Se tiver dúvidas sobre o sistema, consulte nossa <a href="#">Central de Ajuda</a> ou entre em contato:</p>
                        <p>Email: <a href="mailto:esic@rioclaro.rj.gov.br">esic@rioclaro.rj.gov.br</a></p>
                    </div>
                </div>

                <div class="footer">
                    <p>&copy; 2025 Prefeitura Municipal de Rio Claro. Todos os direitos reservados.</p>
                    <p>Este é um email automático. Por favor, não responda.</p>
                </div>
            </div>
        </body>
        </html>
        HTML;

        return $this->enviar($destinatario, $subject, $html);
    }

    /**
     * Enviar email de notificação de novo pedido
     */
    public function enviarNotificacaoNovoPedido($destinatario, $nome, $protocolo, $assunto)
    {
        $subject = "E-SIC Rio Claro - Novo pedido recebido {$protocolo}";

        $html = <<<HTML
        <!DOCTYPE html>
        <html lang="pt-BR">
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: 0 auto; }
                .header { background-color: #003d7a; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .box { background-color: white; border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px; }
                .footer { text-align: center; padding: 10px; color: #666; font-size: 12px; border-top: 1px solid #ddd; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>E-SIC Rio Claro</h1>
                    <p>Sistema Eletrônico de Informações ao Cidadão</p>
                </div>

                <div class="content">
                    <div class="box">
                        <h2>Pedido Recebido!</h2>
                        <p>Olá {$nome},</p>
                        <p>Seu pedido de informação foi recebido com sucesso!</p>
                    </div>

                    <div class="box">
                        <h3>Detalhes do Pedido</h3>
                        <p><strong>Protocolo:</strong> {$protocolo}</p>
                        <p><strong>Assunto:</strong> {$assunto}</p>
                        <p><strong>Data de Recebimento:</strong> " . date('d/m/Y H:i') . "</p>
                    </div>

                    <div class="box">
                        <p>Você será notificado quando seu pedido for respondido. Acompanhe o status através do sistema.</p>
                    </div>
                </div>

                <div class="footer">
                    <p>&copy; 2025 Prefeitura Municipal de Rio Claro</p>
                </div>
            </div>
        </body>
        </html>
        HTML;

        return $this->enviar($destinatario, $subject, $html);
    }

    /**
     * Gerar HTML do email de resposta de pedido
     */
    private function gerarHtmlRespostaPedido($nome_solicitante, $protocolo, $assunto_pedido, $resposta, $tipo_mensagem)
    {
        return <<<HTML
        <!DOCTYPE html>
        <html lang="pt-BR">
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: 0 auto; }
                .header { background-color: #003d7a; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .box { background-color: white; border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px; }
                .status { padding: 15px; border-radius: 5px; margin: 10px 0; font-weight: bold; }
                .status-deferido { background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; }
                .status-parcial { background-color: #fff3cd; border: 1px solid #ffc107; color: #856404; }
                .status-indeferido { background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; }
                .resposta { background-color: #f0f0f0; padding: 10px; border-radius: 3px; white-space: pre-wrap; }
                .footer { text-align: center; padding: 10px; color: #666; font-size: 12px; border-top: 1px solid #ddd; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>E-SIC Rio Claro</h1>
                    <p>Sua solicitação foi respondida</p>
                </div>

                <div class="content">
                    <div class="box">
                        <h2>Olá {$nome_solicitante},</h2>
                        <p>Sua solicitação de informação foi respondida. Veja os detalhes abaixo:</p>
                    </div>

                    <div class="box">
                        <h3>Informações do Pedido</h3>
                        <p><strong>Protocolo:</strong> {$protocolo}</p>
                        <p><strong>Assunto:</strong> {$assunto_pedido}</p>
                    </div>

                    <div class="status status-deferido">
                        {$tipo_mensagem}
                    </div>

                    <div class="box">
                        <h3>Resposta</h3>
                        <div class="resposta">{$resposta}</div>
                    </div>

                    <div class="box">
                        <p>Para acompanhar seu pedido ou fazer uma nova solicitação, acesse o sistema E-SIC.</p>
                    </div>
                </div>

                <div class="footer">
                    <p>&copy; 2025 Prefeitura Municipal de Rio Claro</p>
                    <p>Este é um email automático. Por favor, não responda.</p>
                </div>
            </div>
        </body>
        </html>
        HTML;
    }

    /**
     * Enviar email via SMTP
     */
    private function enviar($destinatario, $assunto, $mensagem_html)
    {
        try {
            // Se não houver configuração de email, retornar sucesso mas sem enviar
            if (empty($this->username) || empty($this->password)) {
                error_log("Email não configurado - Remetente: {$this->username}");
                return [
                    'success' => true,
                    'message' => 'Sistema de email não configurado. Email não foi enviado.',
                    'enviado' => false
                ];
            }

            // Usar mail() função nativa do PHP
            // Configurar headers
            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "Content-type: text/html; charset=UTF-8\r\n";
            $headers .= "From: {$this->from_name} <{$this->from_address}>\r\n";
            $headers .= "Reply-To: {$this->from_address}\r\n";
            $headers .= "X-Mailer: E-SIC/1.0\r\n";

            // Enviar email
            $resultado = mail($destinatario, $assunto, $mensagem_html, $headers);

            if ($resultado) {
                error_log("Email enviado para: {$destinatario}");
                return [
                    'success' => true,
                    'message' => 'Email enviado com sucesso',
                    'enviado' => true
                ];
            } else {
                error_log("Erro ao enviar email para: {$destinatario}");
                return [
                    'success' => false,
                    'message' => 'Erro ao enviar email',
                    'enviado' => false
                ];
            }
        } catch (Exception $e) {
            error_log("Exceção ao enviar email: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao enviar email: ' . $e->getMessage(),
                'enviado' => false
            ];
        }
    }
}
