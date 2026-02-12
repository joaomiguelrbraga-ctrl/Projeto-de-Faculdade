<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

session_start();

// Usa as variáveis corretas da sessão criadas no login
$email = $_SESSION['2fa_email'] ?? 'SEUEMAIL@teste.com';
$codigo = $_SESSION['codigo_2fa'] ?? '123456'; // Só pra teste local

$mail = new PHPMailer(true);

try {
    // Configurações do servidor SMTP
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'joaomiguelrbraga@gmail.com'; // Seu Gmail
    $mail->Password   = 'mnou plci ypwv ofts';         // Senha de app do Gmail
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Remetente e destinatário
    $mail->setFrom('joaomiguelrbraga@gmail.com', 'EcoConecta');
    $mail->addAddress($email);

    // Conteúdo do e-mail
    $mail->isHTML(true);
    $mail->Subject = 'Código de Verificação - EcoConecta';
    $mail->Body    = "<p>Olá,</p><p>Seu código de verificação é: <b>$codigo</b></p><p>Válido por 10 minutos.</p>";
    $mail->AltBody = "Seu código de verificação é: $codigo (válido por 10 minutos)";

    $mail->send();
    echo "✅ E-mail enviado com sucesso para $email!";
} catch (Exception $e) {
    echo "❌ Erro ao enviar e-mail: {$mail->ErrorInfo}";
}
?>
