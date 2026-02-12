<?php
session_start();
include("conexao.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require __DIR__ . '/vendor/autoload.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    // =========================
    // BUSCA USUÁRIO
    // =========================
    $sql = "SELECT id, nome_usuario, email, senha, perfil 
            FROM usuarios 
            WHERE email = ? 
            LIMIT 1";

    $stmt = $conexao->prepare($sql);
    if (!$stmt) {
        die("Erro no SELECT: " . $conexao->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {

        $usuario = $resultado->fetch_assoc();

        // =========================
        // VERIFICA SENHA
        // =========================
        if (password_verify($senha, $usuario['senha'])) {

            // =========================
            // GERA CÓDIGO 2FA
            // =========================
            $codigo = random_int(100000, 999999);
            $expira = date("Y-m-d H:i:s", strtotime("+10 minutes"));

            $update = $conexao->prepare(
                "UPDATE usuarios 
                 SET two_fa_code = ?, two_fa_expiry = ? 
                 WHERE email = ?"
            );

            if (!$update) {
                die("Erro no UPDATE 2FA: " . $conexao->error);
            }

            $update->bind_param("sss", $codigo, $expira, $email);
            $update->execute();

            // =========================
            // SALVA SESSÃO
            // =========================
            $_SESSION['2fa_email'] = $email;
            $_SESSION['perfil'] = $usuario['perfil'];

            // =========================
            // ENVIO DO E-MAIL
            // =========================
            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'ecoconecta09@gmail.com';
                $mail->Password = 'wrby jtbg njay wuxe';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('ecoconecta09@gmail.com', 'EcoConecta');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = '🔐 Seu Código de Verificação - EcoConecta';

                $mail->Body = "
<table width='100%' cellpadding='0' cellspacing='0' style='
    background:#f2f7f3;
    padding:40px 0;
    font-family: Arial, Helvetica, sans-serif;
'>
<tr>
<td align='center'>

    <table width='480' cellpadding='0' cellspacing='0' style='
        background:#ffffff;
        border-radius:16px;
        box-shadow:0 8px 25px rgba(0,0,0,0.12);
        padding:32px 28px;
        text-align:center;
    '>

        <!-- LOGO -->
        <tr>
            <td style='padding-bottom:15px;'>
                <img src='https://cdn-icons-png.flaticon.com/512/728/728093.png'
                     width='64'
                     alt='EcoConecta'
                     style='display:block;margin:auto;opacity:0.9;'>
            </td>
        </tr>

        <!-- TÍTULO -->
        <tr>
            <td>
                <h2 style='
                    color:#1d976c;
                    margin:0;
                    font-size:22px;
                '>
                    Verificação de Segurança
                </h2>
            </td>
        </tr>

        <!-- TEXTO -->
        <tr>
            <td style='padding:12px 0 18px 0;'>
                <p style='
                    color:#555;
                    font-size:15px;
                    line-height:1.6;
                    margin:0;
                '>
                    Use o código abaixo para acessar sua conta
                    <strong>EcoConecta</strong>.
                </p>
            </td>
        </tr>

        <!-- CÓDIGO -->
        <tr>
            <td>
                <div style='
                    font-size:40px;
                    font-weight:700;
                    letter-spacing:6px;
                    margin:20px 0;
                    padding:14px 0;
                    border-radius:12px;
                    background:#e8f5e9;
                    border:2px dashed #1d976c;
                    color:#145a32;
                '>
                    $codigo
                </div>
            </td>
        </tr>

        <!-- AVISO -->
        <tr>
            <td>
                <p style='
                    font-size:14px;
                    color:#444;
                    margin:0 0 18px 0;
                '>
                    ⏱️ Este código é válido por <strong>10 minutos</strong>.<br>
                    Não compartilhe com ninguém.
                </p>
            </td>
        </tr>

        <!-- DIVISOR -->
        <tr>
            <td style='padding:10px 0;'>
                <hr style='border:none;border-top:1px solid #eee;'>
            </td>
        </tr>

        <!-- RODAPÉ -->
        <tr>
            <td>
                <p style='
                    color:#999;
                    font-size:13px;
                    margin:0;
                '>
                    © ".date('Y')." EcoConecta<br>
                    Sustentando o Futuro 🌱
                </p>
            </td>
        </tr>

    </table>

</td>
</tr>
</table>
";


                $mail->send();

                header("Location: verificar_codigo.php");
                exit();

            } catch (Exception $e) {
                // Mesmo se falhar, deixa seguir (pra teste)
                header("Location: verificar_codigo.php");
                exit();
            }

        } else {
            $mensagem = "Senha incorreta.";
        }

    } else {
        $mensagem = "Usuário não encontrado.";
    }
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="css/style-login.css">
    <link rel="icon" href="img/logoecto(semcorte).jpg">
    <script src="https://kit.fontawesome.com/20745541bf.js" crossorigin="anonymous"></script>
</head>
<body>

<header>
    🌿 EcoConecta
</header>

<main>
    <div class="form-container">

        <h2>Entrar na conta</h2>

        <?php if (!empty($mensagem)): ?>
            <p class="mensagem"><?= htmlspecialchars($mensagem); ?></p>
        <?php endif; ?>

        <form method="POST">
            <label for="email">E-mail</label>
            <input type="email" name="email" placeholder="Digite seu e-mail" required>

            <label for="senha">Senha</label>
            <input type="password" name="senha" placeholder="Digite sua senha" required>

            <input type="submit" value="Entrar">
        </form>

        <div class="links">
            <a href="reset_senha.php">🔑 Esqueci minha senha</a>
            <a href="cadastro.php">🪴 Criar uma conta</a>
            <a href="index.php">Voltar</a>
        </div>

    </div>
</main>

<footer>
    © <?= date('Y'); ?> EcoConecta — Sustentando o Futuro
</footer>

</body>
</html>
