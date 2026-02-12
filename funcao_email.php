<?php
// Arquivo: funcoes_email.php

// Inclui o autoload do PHPMailer, necessário para usar as classes
// Certifique-se de que o caminho 'vendor/autoload.php' está correto.
require_once 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/**
 * Envia um e-mail usando o protocolo SMTP.
 *
 * @param string $destinatarioEmail Email do destinatário.
 * @param string $destinatarioNome Nome do destinatário.
 * @param string $assunto Assunto do e-mail.
 * @param string $corpoHTML Conteúdo do e-mail em formato HTML.
 * @param string $corpoAlternativo Conteúdo alternativo em texto puro.
 * @return bool Retorna true em caso de sucesso, false em caso de falha.
 */
function enviarEmailSMTP($destinatarioEmail, $destinatarioNome, $assunto, $corpoHTML, $corpoAlternativo = '') {
    $mail = new PHPMailer(true);

    // --- CONFIGURAÇÕES DE SMTP (MUITO IMPORTANTE!) ---
    // Você DEVE preencher estas informações com as credenciais do seu provedor de e-mail.
    // Exemplo para o Gmail (requer senha de aplicativo):
    // $host   = 'smtp.gmail.com';
    // $username = 'seu.email@gmail.com';
    // $password = 'SUA_SENHA_DE_APP_AQUI'; // Use senha de aplicativo para Gmail!
    // $port   = 587; // Ou 465 com SMTPSecure = PHPMailer::ENCRYPTION_SMTPS

    $host     = 'SEU_HOST_SMTP_AQUI'; // Ex: smtp.exemplo.com
    $username = 'SEU_EMAIL_DE_ENVIO_AQUI'; // Ex: noreply@ecoconecta.com
    $password = 'SUA_SENHA_DO_EMAIL_AQUI'; 
    $port     = 587; // Porta padrão para TLS (ou 465 para SSL/SMTPS)

    try {
        // Configurações do Servidor
        $mail->isSMTP(); // Usar SMTP
        $mail->Host       = $host; 
        $mail->SMTPAuth   = true; // Habilitar autenticação SMTP
        $mail->Username   = $username;
        $mail->Password   = $password;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Habilitar TLS
        $mail->Port       = $port;
        $mail->CharSet    = 'UTF-8';
        $mail->setLanguage('pt', __DIR__ . '/vendor/phpmailer/phpmailer/language/'); // Define a linguagem para erros

        // Remetente (De)
        $mail->setFrom($username, 'EcoConecta - Não Responda');

        // Destinatário
        $mail->addAddress($destinatarioEmail, $destinatarioNome);

        // Conteúdo
        $mail->isHTML(true); // Definir formato do e-mail como HTML
        $mail->Subject = $assunto;
        $mail->Body    = $corpoHTML;
        $mail->AltBody = $corpoAlternativo; // Corpo em texto puro para clientes que não suportam HTML

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Em um ambiente de produção, logue o erro em vez de exibi-lo
        error_log("Erro ao enviar e-mail: {$mail->ErrorInfo}");
        return false;
    }
}
?>
