<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php'; // Certifique-se de que o caminho está correto
include("conexao.php");
session_start();

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cpf = trim($_POST["cpf"]);
    $email = trim($_POST["email"]);

    // Verifica se o CPF e e-mail existem no banco
    $sql = "SELECT id, nome_usuario FROM usuarios WHERE cpf = ? AND email = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ss", $cpf, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id_usuario, $nome_usuario);
        $stmt->fetch();

        // Gera um código de redefinição aleatório (6 dígitos)
        $codigo_reset = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $expira = date("Y-m-d H:i:s", strtotime("+10 minutes"));

        // Atualiza o banco com o código e a expiração
        $sql_update = "UPDATE usuarios SET 2fa_code = ?, 2fa_expiry = ? WHERE id = ?";
        $stmt_update = $conexao->prepare($sql_update);
        $stmt_update->bind_param("ssi", $codigo_reset, $expira, $id_usuario);
        $stmt_update->execute();

        // --- ENVIO DO E-MAIL ---
        $mail = new PHPMailer(true);

        try {
            // Configurações SMTP (usando Gmail)
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username = 'ecoconecta09@gmail.com';
            $mail->Password = 'wrby jtbg njay wuxe';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Remetente e destinatário
            $mail->setFrom('ecoconecta09@gmail.com', 'EcoConecta');
            $mail->addAddress($email, $nome_usuario);

            // Conteúdo do e-mail
            $mail->isHTML(true);
            $mail->Subject = 'Redefinição de Senha - EcoConecta';
            $mail->Subject = '🔐 Seu Codigo de Verificacao - EcoConecta';

$mail->Body = "
    <div style='
        width: 100%;
        background: #f2f7f3;
        padding: 35px 0;
        font-family: Arial, sans-serif;
    '>
        <div style='
            max-width: 480px;
            margin: auto;
            background: #ffffff;
            padding: 25px 35px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.12);
            text-align: center;
        '>

            <img src='https://cdn-icons-png.flaticon.com/512/728/728093.png' 
                 width='60' 
                 style='margin-bottom: 10px; opacity: 0.9;'>

            <h2 style='color:#1d976c; margin-bottom: 5px;'>
                Verificação de Segurança
            </h2>

            <p style='color:#555; font-size:15px; margin-top:0;'>
                Use o código abaixo para acessar sua conta EcoConecta:
            </p>

            <div style='
                font-size: 42px;
                font-weight: bold;
                letter-spacing: 4px;
                margin: 25px 0;
                padding: 12px 0;
                border-radius: 10px;
                background: #e8f5e9;
                border: 2px solid #1d976c;
                color: #145a32;
            '>
                $codigo
            </div>

            <p style='font-size:14px; color:#444; margin-bottom: 22px;'>
                Esse código é válido por <strong>10 minutos</strong>.<br>
                Não compartilhe com ninguém.
            </p>

            <p style='color:#aaa; font-size:13px; margin-top:25px;'>
                © ".date('Y')." EcoConecta — Sustentando o Futuro 🌱
            </p>

        </div>
    </div>
";

            $mail->AltBody = "Seu código para redefinir a senha é: $codigo_reset (válido por 10 minutos).";

            $mail->send();

            $mensagem = "✅ Código de redefinição enviado para seu e-mail!";
            $_SESSION["reset_email"] = $email;

            header("refresh:2;url=verificar_codigo.php");
            exit();

        } catch (Exception $e) {
            // Caso o e-mail falhe, ainda exibe o código no modo local
            $mensagem = "⚠️ Erro ao enviar e-mail. Código: $codigo_reset (modo teste local)";
        }
    } else {
        $mensagem = "❌ CPF ou e-mail não encontrados.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redefinir Senha - EcoConecta</title>
    <link rel="stylesheet" href="css/style-reset_senha.css">
    <link rel="icon" href="img/logoecto(semcorte).jpg">
</head>
<body>
    <header>
        <h1>EcoConecta</h1>
    </header>

    <main>
        <div class="form-container">
            <h2>Redefinir Senha</h2>

            <?php if (!empty($mensagem)): ?>
                <p class="<?= (strpos($mensagem, '✅') !== false) ? 'mensagem-sucesso' : 'mensagem-erro'; ?>">
                    <?= htmlspecialchars($mensagem); ?>
                </p>
            <?php endif; ?>

            <form method="POST">
                <label for="cpf">CPF</label>
                <input type="text" id="cpf" name="cpf" placeholder="Digite seu CPF" required>

                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>

                <input type="submit" value="Gerar código de redefinição">
            </form>

            <a href="login.php">Voltar ao login</a>
        </div>
    </main>
</body>
</html>
