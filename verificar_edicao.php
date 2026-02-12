<?php
session_start();
include("conexao.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

// ✅ Garante login
if (!isset($_SESSION['logado']) || $_SESSION['perfil'] !== 'cliente') {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['usuario_email'];
$mensagem = "";

// Função para enviar o código por e-mail
function enviarCodigoVerificacao($emailDestino, $nomeUsuario, $codigo) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username = 'ecoconecta09@gmail.com';
        $mail->Password = 'wrby jtbg njay wuxe';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('ecoconecta09@gmail.com', 'EcoConecta');
        $mail->addAddress($emailDestino);
        $mail->isHTML(true);
        $mail->Subject = 'Verificação de Segurança - Edição de Perfil';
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

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// Função para gerar código novo
function gerarCodigo2FA() {
    $codigo = rand(100000, 999999);
    $_SESSION['codigo_2fa_edicao'] = $codigo;
    $_SESSION['expira_2fa_edicao'] = time() + (10 * 60);
    $_SESSION['ultimo_envio_2fa'] = time();
    return $codigo;
}

// Se ainda não tem código ou clicou em "Reenviar"
if (!isset($_SESSION['codigo_2fa_edicao']) || isset($_POST['reenviar'])) {
    $agora = time();
    if (!isset($_SESSION['ultimo_envio_2fa']) || ($agora - $_SESSION['ultimo_envio_2fa']) >= 30) {
        $codigo = gerarCodigo2FA();
        if (enviarCodigoVerificacao($email, $_SESSION['usuario_nome'], $codigo)) {
            $mensagem = "<div class='success'>📧 Um código foi enviado para <strong>$email</strong>.</div>";
        } else {
            $mensagem = "<div class='error'>❌ Erro ao enviar o e-mail. Tente novamente.</div>";
        }
    } else {
        $mensagem = "<div class='error'>⏳ Aguarde 30 segundos antes de reenviar o código.</div>";
    }
}

// Se o usuário enviou o código
if (isset($_POST['codigo'])) {
    $codigo_digitado = trim($_POST['codigo']);

    if (!isset($_SESSION['codigo_2fa_edicao'])) {
        $mensagem = "<div class='error'>❌ Nenhum código ativo. Solicite novamente.</div>";
    } elseif (time() > $_SESSION['expira_2fa_edicao']) {
        unset($_SESSION['codigo_2fa_edicao']);
        $mensagem = "<div class='error'>⏰ Código expirado. Clique em 'Reenviar Código'.</div>";
    } elseif ($codigo_digitado == $_SESSION['codigo_2fa_edicao']) {
        unset($_SESSION['codigo_2fa_edicao']);
        unset($_SESSION['expira_2fa_edicao']);
        $_SESSION['autorizado_edicao'] = true; // ✅ Libera o acesso ao editar_perfil.php
        header("Location: editar_perfil.php");
        exit();
    } else {
        $mensagem = "<div class='error'>❌ Código incorreto. Verifique o e-mail e tente novamente.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Verificação 2FA - Edição de Perfil | EcoConecta</title>
<link rel="icon" href="img/logoecto(semcorte).jpg">
<script src="https://kit.fontawesome.com/20745541bf.js" crossorigin="anonymous"></script>
<style>
:root {
  --verde-escuro: #145a32;
  --verde-claro: #1d976c;
  --sombra: rgba(0, 0, 0, 0.15);
}

body {
  font-family: "Poppins", sans-serif;
  background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
              url('./img/cadastro.fundo.png') center/cover fixed;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  color: #333;
  margin: 0;
}

.container {
  background: rgba(255,255,255,0.95);
  border-radius: 16px;
  box-shadow: 0 6px 20px var(--sombra);
  padding: 40px;
  text-align: center;
  width: 90%;
  max-width: 420px;
  animation: fadeIn 0.6s ease;
}

h2 {
  color: var(--verde-escuro);
  margin-bottom: 10px;
}

p {
  font-size: 15px;
  color: #555;
  margin-bottom: 20px;
}

input {
  width: 100%;
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #ccc;
  margin-bottom: 20px;
  text-align: center;
  font-size: 18px;
  letter-spacing: 2px;
  outline: none;
  transition: 0.2s;
}

input:focus {
  border-color: var(--verde-claro);
  box-shadow: 0 0 4px rgba(29,151,108,0.4);
}

button {
  background: linear-gradient(135deg, var(--verde-claro), var(--verde-escuro));
  color: white;
  padding: 10px 18px;
  border-radius: 10px;
  border: none;
  cursor: pointer;
  font-weight: 600;
  margin: 5px;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

button:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 10px var(--sombra);
}

.success, .error {
  padding: 10px;
  border-radius: 8px;
  margin-bottom: 15px;
  font-size: 14px;
}

.success { background: #d4edda; color: #155724; }
.error { background: #f8d7da; color: #721c24; }

a.voltar {
  display: block;
  margin-top: 15px;
  color: var(--verde-escuro);
  text-decoration: none;
  font-weight: bold;
}

a.voltar:hover {
  text-decoration: underline;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>

<div class="container">
  <h2>🔐 Verificação em Duas Etapas</h2>
  <p>Digite o código enviado para <strong><?= htmlspecialchars($email); ?></strong></p>

  <?= $mensagem ?>

  <form method="POST">
    <input type="text" name="codigo" placeholder="Digite o código" maxlength="6" required>
    <button type="submit"><i class="fa-solid fa-lock"></i> Verificar Código</button>
  </form>

  <form method="POST" style="margin-top:10px;">
    <button type="submit" name="reenviar" id="btn-reenviar"><i class="fa-solid fa-paper-plane"></i> Reenviar Código</button>
  </form>

  <a href="perfil.php" class="voltar">← Voltar ao Perfil</a>
</div>

<script>
// Bloqueia o botão de reenviar por 30s
const btnReenviar = document.getElementById('btn-reenviar');
btnReenviar.disabled = true;
let tempo = 30;

function atualizarBotao() {
  btnReenviar.innerText = `Reenviar Código (${tempo}s)`;
  if (tempo <= 0) {
    btnReenviar.disabled = false;
    btnReenviar.innerText = 'Reenviar Código';
  } else {
    tempo--;
    setTimeout(atualizarBotao, 1000);
  }
}
atualizarBotao();
</script>

</body>
</html>
