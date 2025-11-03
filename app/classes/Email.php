<?php

/**
 * Classe para envio de e-mails
 *
 * Gerencia o envio de e-mails utilizando PHPMailer ou mail() nativo
 */
class Email
{
    private $from_email;
    private $from_name;
    private $smtp_enabled;
    private $smtp_host;
    private $smtp_port;
    private $smtp_username;
    private $smtp_password;
    private $smtp_secure;

    public function __construct()
    {
        // Configurações do .env ou valores padrão
        $this->from_email = getenv('MAIL_FROM_ADDRESS') ?: 'noreply@rioclaro.rj.gov.br';
        $this->from_name = getenv('MAIL_FROM_NAME') ?: 'E-SIC Rio Claro';
        $this->smtp_enabled = getenv('MAIL_SMTP_ENABLED') === 'true';
        $this->smtp_host = getenv('MAIL_HOST') ?: 'localhost';
        $this->smtp_port = getenv('MAIL_PORT') ?: 587;
        $this->smtp_username = getenv('MAIL_USERNAME') ?: '';
        $this->smtp_password = getenv('MAIL_PASSWORD') ?: '';
        $this->smtp_secure = getenv('MAIL_ENCRYPTION') ?: 'tls';
    }

    /**
     * Envia e-mail de confirmação de login para cidadão
     */
    public function sendLoginConfirmationCitizen($email, $nome, $documento, $tipo_pessoa, $ip)
    {
        $subject = 'Confirmação de Acesso - E-SIC Rio Claro';

        $documento_formatado = $this->formatDocument($documento, $tipo_pessoa);
        $data_hora = date('d/m/Y H:i:s');

        $message = $this->getEmailTemplate([
            'titulo' => 'Acesso Confirmado',
            'saudacao' => "Olá, {$nome}",
            'mensagem' => "Detectamos um novo acesso ao sistema E-SIC com seus dados:",
            'detalhes' => [
                'Tipo de Acesso' => 'Cidadão',
                'Documento' => $documento_formatado,
                'Data e Hora' => $data_hora,
                'IP' => $ip
            ],
            'observacao' => 'Se você não reconhece este acesso, recomendamos que entre em contato conosco imediatamente.',
            'rodape' => 'Este é um e-mail automático de confirmação de segurança.'
        ]);

        return $this->send($email, $subject, $message);
    }

    /**
     * Envia e-mail de confirmação de login para funcionário interno
     */
    public function sendLoginConfirmationInternal($email, $nome, $perfil, $orgao, $ip)
    {
        $subject = 'Confirmação de Acesso ao Sistema - E-SIC Rio Claro';

        $data_hora = date('d/m/Y H:i:s');

        $message = $this->getEmailTemplate([
            'titulo' => 'Acesso ao Sistema Confirmado',
            'saudacao' => "Olá, {$nome}",
            'mensagem' => "Detectamos um novo acesso ao sistema administrativo E-SIC:",
            'detalhes' => [
                'Tipo de Acesso' => 'Interno (Funcionário)',
                'Perfil' => ucfirst($perfil),
                'Órgão/Setor' => $orgao,
                'Data e Hora' => $data_hora,
                'IP' => $ip
            ],
            'observacao' => 'Se você não reconhece este acesso, altere sua senha imediatamente e entre em contato com o administrador do sistema.',
            'rodape' => 'Este é um e-mail automático de segurança.'
        ]);

        return $this->send($email, $subject, $message);
    }

    /**
     * Envia e-mail de confirmação de pedido registrado
     */
    public function sendPedidoConfirmation($email, $nome, $protocolo, $titulo, $orgao, $prazo)
    {
        $subject = "Pedido Registrado - Protocolo: {$protocolo}";

        $data_registro = date('d/m/Y H:i:s');

        $message = $this->getEmailTemplate([
            'titulo' => 'Pedido Registrado com Sucesso',
            'saudacao' => "Olá, {$nome}",
            'mensagem' => "Seu pedido de informação foi registrado com sucesso no sistema E-SIC da Prefeitura Municipal de Rio Claro - RJ.",
            'detalhes' => [
                'Protocolo' => $protocolo,
                'Título' => $titulo,
                'Órgão/Setor' => $orgao,
                'Data de Registro' => $data_registro,
                'Prazo de Resposta' => $prazo
            ],
            'observacao' => 'Guarde este número de protocolo para acompanhar seu pedido. O prazo máximo para resposta é de 20 dias úteis, podendo ser prorrogado por mais 10 dias mediante justificativa expressa.',
            'rodape' => 'Você pode acompanhar o status do seu pedido acessando o portal E-SIC com suas credenciais.'
        ]);

        return $this->send($email, $subject, $message);
    }

    /**
     * Envia e-mail genérico
     */
    public function send($to, $subject, $message, $html = true)
    {
        try {
            if ($this->smtp_enabled) {
                return $this->sendViaSMTP($to, $subject, $message, $html);
            } else {
                return $this->sendViaMail($to, $subject, $message, $html);
            }
        } catch (Exception $e) {
            error_log("Erro ao enviar e-mail: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Envia e-mail usando função mail() nativa do PHP
     */
    private function sendViaMail($to, $subject, $message, $html = true)
    {
        $headers = [];
        $headers[] = "From: {$this->from_name} <{$this->from_email}>";
        $headers[] = "Reply-To: {$this->from_email}";
        $headers[] = "X-Mailer: PHP/" . phpversion();
        $headers[] = "MIME-Version: 1.0";

        if ($html) {
            $headers[] = "Content-Type: text/html; charset=UTF-8";
        } else {
            $headers[] = "Content-Type: text/plain; charset=UTF-8";
        }

        $result = mail($to, $subject, $message, implode("\r\n", $headers));

        if ($result) {
            error_log("E-mail enviado com sucesso para: {$to}");
        } else {
            error_log("Falha ao enviar e-mail para: {$to}");
        }

        return $result;
    }

    /**
     * Envia e-mail via SMTP (implementação futura com PHPMailer)
     */
    private function sendViaSMTP($to, $subject, $message, $html = true)
    {
        // Por enquanto, usar mail() como fallback
        // Em produção, implementar PHPMailer aqui
        error_log("SMTP não implementado, usando mail() como fallback");
        return $this->sendViaMail($to, $subject, $message, $html);
    }

    /**
     * Template HTML para e-mails (método público para uso externo)
     */
    public function getEmailTemplate($data)
    {
        $detalhes_html = '';
        if (!empty($data['detalhes']) && is_array($data['detalhes'])) {
            $detalhes_html = '<table width="100%" style="margin: 20px 0; border-collapse: collapse;">';
            foreach ($data['detalhes'] as $chave => $value) {
                $detalhes_html .= '<tr>';
                $detalhes_html .= '<td style="padding: 10px; font-weight: bold; border-bottom: 1px solid #e0e0e0; width: 30%;">' . htmlspecialchars($chave) . ':</td>';
                $detalhes_html .= '<td style="padding: 10px; border-bottom: 1px solid #e0e0e0;">' . htmlspecialchars($value) . '</td>';
                $detalhes_html .= '</tr>';
            }
            $detalhes_html .= '</table>';
        }

        $botao_html = '';
        if (!empty($data['botao']) && is_array($data['botao'])) {
            $botao_html = '
                            <div style="text-align: center; margin: 30px 0;">
                                <a href="' . htmlspecialchars($data['botao']['url']) . '" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #ffffff; padding: 12px 40px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 16px;">
                                    ' . htmlspecialchars($data['botao']['texto']) . '
                                </a>
                            </div>';
        }

        return '
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . htmlspecialchars($data['titulo']) . '</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4;">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 24px;">' . htmlspecialchars($data['titulo']) . '</h1>
                            <p style="margin: 10px 0 0 0; color: #ffffff; font-size: 14px;">E-SIC Rio Claro</p>
                        </td>
                    </tr>
                    <!-- Body -->
                    <tr>
                        <td style="padding: 30px;">
                            <p style="margin: 0 0 20px 0; font-size: 16px; color: #333;">
                                ' . htmlspecialchars($data['saudacao']) . ',
                            </p>
                            <p style="margin: 0 0 20px 0; font-size: 14px; color: #666; line-height: 1.6;">
                                ' . htmlspecialchars($data['mensagem']) . '
                            </p>
                            ' . $detalhes_html . '
                            ' . $botao_html . '
                            <div style="background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0;">
                                <p style="margin: 0; font-size: 14px; color: #856404;">
                                    <strong>⚠️ Atenção:</strong> ' . htmlspecialchars($data['observacao']) . '
                                </p>
                            </div>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8f9fa; padding: 20px; text-align: center; border-top: 1px solid #e0e0e0;">
                            <p style="margin: 0; font-size: 12px; color: #999;">
                                ' . htmlspecialchars($data['rodape']) . '
                            </p>
                            <p style="margin: 10px 0 0 0; font-size: 12px; color: #999;">
                                Prefeitura Municipal de Rio Claro - RJ<br>
                                E-SIC - Sistema Eletrônico de Informações ao Cidadão
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
        return '
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . htmlspecialchars($data['titulo']) . '</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4;">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 24px;">' . htmlspecialchars($data['titulo']) . '</h1>
                            <p style="margin: 10px 0 0 0; color: #ffffff; font-size: 14px;">E-SIC Rio Claro</p>
                        </td>
                    </tr>
                    <!-- Body -->
                    <tr>
                        <td style="padding: 30px;">
                            <p style="margin: 0 0 20px 0; font-size: 16px; color: #333;">
                                ' . htmlspecialchars($data['saudacao']) . ',
                            </p>
                            <p style="margin: 0 0 20px 0; font-size: 14px; color: #666; line-height: 1.6;">
                                ' . htmlspecialchars($data['mensagem']) . '
                            </p>
                            ' . $detalhes_html . '
                            <div style="background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0;">
                                <p style="margin: 0; font-size: 14px; color: #856404;">
                                    <strong>⚠️ Atenção:</strong> ' . htmlspecialchars($data['observacao']) . '
                                </p>
                            </div>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8f9fa; padding: 20px; text-align: center; border-top: 1px solid #e0e0e0;">
                            <p style="margin: 0; font-size: 12px; color: #999;">
                                ' . htmlspecialchars($data['rodape']) . '
                            </p>
                            <p style="margin: 10px 0 0 0; font-size: 12px; color: #999;">
                                Prefeitura Municipal de Rio Claro - RJ<br>
                                E-SIC - Sistema Eletrônico de Informações ao Cidadão
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
    }

    /**
     * Envia e-mail com link de recuperação de senha
     */
    public function sendPasswordReset($email, $nome, $reset_link, $expires_at)
    {
        $subject = 'Recuperação de Senha - E-SIC Rio Claro';
        $expires_formatted = date('d/m/Y H:i:s', strtotime($expires_at));

        $message = $this->getEmailTemplate([
            'titulo' => 'Recuperar Senha',
            'saudacao' => "Olá, {$nome}",
            'mensagem' => "Você solicitou a recuperação de senha do seu acesso ao E-SIC Rio Claro. Clique no botão abaixo para redefinir sua senha:",
            'detalhes' => [
                'Link Válido até' => $expires_formatted,
                'Tipo de Acesso' => 'Cidadão'
            ],
            'botao' => [
                'texto' => 'Redefinir Senha',
                'url' => $reset_link
            ],
            'observacao' => 'Este link é válido por apenas 1 hora. Se não solicitou esta recuperação, ignore este e-mail. Se receber múltiplos e-mails, entre em contato conosco.',
            'rodape' => 'Este é um e-mail automático de recuperação de segurança.'
        ]);

        return $this->send($email, $subject, $message);
    }

    /**
     * Envia e-mail de confirmação de senha redefinida
     */
    public function sendPasswordResetConfirmation($email, $nome)
    {
        $subject = 'Senha Redefinida com Sucesso - E-SIC Rio Claro';
        $data_hora = date('d/m/Y H:i:s');

        $message = $this->getEmailTemplate([
            'titulo' => 'Senha Redefinida',
            'saudacao' => "Olá, {$nome}",
            'mensagem' => "Sua senha foi redefinida com sucesso! Você já pode acessar o sistema com sua nova senha.",
            'detalhes' => [
                'Data/Hora' => $data_hora,
                'Ação' => 'Senha alterada com sucesso'
            ],
            'observacao' => 'Se você não realizou esta alteração ou suspeita de uso não autorizado da sua conta, altere sua senha imediatamente e entre em contato conosco.',
            'rodape' => 'Este é um e-mail automático de confirmação de segurança.'
        ]);

        return $this->send($email, $subject, $message);
    }

    /**
     * Formata documento (CPF/CNPJ)
     */
    private function formatDocument($documento, $tipo)
    {
        if ($tipo === 'cpf') {
            return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $documento);
        } elseif ($tipo === 'cnpj') {
            return preg_replace('/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/', '$1.$2.$3/$4-$5', $documento);
        }
        return $documento;
    }
}
