<?php
session_start();
include("conexao.php");

// Verifica login do usuário
if (!isset($_SESSION['logado']) || $_SESSION['perfil'] !== 'cliente') {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$nome_usuario = $_SESSION['usuario_nome'] ?? "Usuário";

// Buscar candidaturas do usuário
$sql = $conexao->prepare("SELECT * FROM candidaturas WHERE usuario_id = ? ORDER BY enviado_em DESC");
$sql->bind_param("i", $usuario_id);
$sql->execute();
$resultado = $sql->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Minhas Candidaturas - EcoConecta</title>
<link rel="icon" href="img/logoecto(semcorte).jpg">
<script src="https://kit.fontawesome.com/20745541bf.js" crossorigin="anonymous"></script>

<style>
:root {
    --verde: #1d8b5c;
    --verde-escuro: #145a32;
    --fundo: #e9f5ec;
    --branco: #ffffff;
}

body {
    margin: 0;
    background: var(--fundo);
    font-family: "Poppins", sans-serif;
}

header {
    background: linear-gradient(90deg, var(--verde-escuro), var(--verde));
    padding: 18px 30px;
    color: var(--branco);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header .user {
    display: flex;
    gap: 10px;
    font-size: 16px;
    align-items: center;
}

main {
    padding: 40px 20px;
}

h1 {
    text-align: center;
    color: var(--verde-escuro);
    margin-bottom: 25px;
}

.candidaturas-container {
    max-width: 900px;
    margin: auto;
}

.card {
    background: var(--branco);
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 18px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.10);
    border-left: 6px solid var(--verde);
}

.card h3 {
    margin: 0;
    color: var(--verde-escuro);
    font-size: 22px;
}

.card p {
    margin: 8px 0;
    color: #444;
}

.card small {
    color: #777;
}

.btn-download {
    display: inline-block;
    margin-top: 10px;
    background: var(--verde);
    color: var(--branco);
    padding: 10px 15px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    transition: .3s;
}

.btn-download:hover {
    background: var(--verde-escuro);
}

.voltar {
    display: block;
    width: max-content;
    margin: 30px auto 0;
    background: #b71c1c;
    padding: 12px 20px;
    color: #fff;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.voltar:hover {
    background: #d32f2f;
}
</style>

</head>
<body>

<header>
    <h2>Minhas Candidaturas 🌿</h2>

    <div class="user">
        <i class="fa-solid fa-user-circle"></i>
        <?= htmlspecialchars($nome_usuario) ?>
    </div>
</header>

<main>
    <h1>Suas Candidaturas</h1>

    <div class="candidaturas-container">

        <?php if ($resultado->num_rows == 0): ?>
            <p style="text-align:center; color:#444; font-size:18px;">
                Você ainda não enviou nenhuma candidatura.
            </p>
        <?php endif; ?>

        <?php while ($c = $resultado->fetch_assoc()): ?>
            <div class="card">
                <h3><i class="fa-solid fa-briefcase"></i> <?= htmlspecialchars($c['vaga']) ?></h3>

                <p><strong>Mensagem:</strong><br>
                    <?= nl2br(htmlspecialchars($c['mensagem'] ?: "Nenhuma mensagem enviada.")) ?>
                </p>

                <p><strong>Email:</strong> <?= htmlspecialchars($c['email']) ?></p>
                <p><strong>Telefone:</strong> <?= htmlspecialchars($c['telefone'] ?: "Não informado") ?></p>

                <small>Enviado em: <?= date("d/m/Y H:i", strtotime($c['enviado_em'])) ?></small><br>

                <?php if (!empty($c['curriculo']) && file_exists($c['curriculo'])): ?>
                    <a class="btn-download" href="<?= $c['curriculo'] ?>" download>
                        <i class="fa-solid fa-file-arrow-down"></i> Baixar Currículo
                    </a>
                <?php else: ?>
                    <p><em style="color:#777;">Nenhum currículo enviado.</em></p>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>

        <a class="voltar" href="bemvindo.php">
            <i class="fa-solid fa-arrow-left"></i> Voltar
        </a>

    </div>
</main>

</body>
</html>
