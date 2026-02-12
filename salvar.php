<?php
session_start();
include "protecao.php";
include "conexao.php";

// IMPORTA PHPMailer (TEM QUE FICAR NO TOPO)
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


// ===============================
// 1. RECEBER DADOS DO FORMULÁRIO
// ===============================
$produto  = $_POST['produto']      ?? '';
$qtd      = intval($_POST['quantidade'] ?? 0);
$preco    = floatval($_POST['preco']    ?? 0);
$total    = floatval($_POST['total']    ?? 0);
$codigo   = $_POST['codigo']       ?? '';
$tipo     = $_POST['tipo']         ?? 'predio';

// Endereço automático
$endereco_cliente = ($tipo === 'casa') ? "A combinar via WhatsApp" : null;


// ===============================
// 2. VALIDAÇÃO BÁSICA
// ===============================
if (empty($produto) || $qtd <= 0 || $total <= 0 || empty($codigo)) {
    header("Location: produtos.php");
    exit();
}


// ===============================
// 3. SALVAR NO BANCO
// ===============================
$sql = "
    INSERT INTO pedidos 
    (produto, quantidade, preco_unitario, total, codigo, tipo_entrega, endereco_cliente)
    VALUES (?, ?, ?, ?, ?, ?, ?)
";

$stmt = $conexao->prepare($sql);

if (!$stmt) {
    error_log("ERRO SQL PREPARE: " . $conexao->error);
    header("Location: produtos.php");
    exit();
}

$stmt->bind_param(
    "sidisss",
    $produto,
    $qtd,
    $preco,
    $total,
    $codigo,
    $tipo,
    $endereco_cliente
);

if (!$stmt->execute()) {
    error_log("ERRO SQL EXECUTE: " . $stmt->error);
    header("Location: produtos.php");
    exit();
}


// ===============================
// 4. ENVIAR O EMAIL PARA O CLIENTE
// ===============================
$cliente_email = $_SESSION['usuario_email'] ?? null;

if ($cliente_email && filter_var($cliente_email, FILTER_VALIDATE_EMAIL)) {

    try {

        $mail = new PHPMailer(true);

        // SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username = 'ecoconecta09@gmail.com';
        $mail->Password = 'wrby jtbg njay wuxe';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Remetente
        $mail->setFrom('ecoconecta09@gmail.com', 'EcoConecta');

        // Destinatário: CLIENTE
        $mail->addAddress($cliente_email);

        // Email
        $mail->isHTML(true);
        $mail->Subject = "Confirmação do Pedido — Código $codigo";

        $descricaoEntrega = ($tipo === 'predio')
            ? "Você escolheu entregar o material na nossa sede."
            : "Você escolheu retirada no seu endereço.";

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

    } catch (Exception $e) {
        error_log("ERRO EMAIL: " . $mail->ErrorInfo);
    }
}


// ===============================
// 5. REDIRECIONAR
// ===============================
header("Location: entrega.php?codigo=$codigo&tipo=$tipo");
exit();
?>
