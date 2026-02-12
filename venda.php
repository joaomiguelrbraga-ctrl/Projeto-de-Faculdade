<?php
include "protecao.php";
$produtos = [
    1 => ["nome" => "Garrafas PET", "preco" => 0.50, "unidade" => "unidade"],
    2 => ["nome" => "Latinhas de Alumínio", "preco" => 0.75, "unidade" => "unidade"],
    3 => ["nome" => "Papelão", "preco" => 2.00, "unidade" => "kg"],
    4 => ["nome" => "Vidros", "preco" => 1.00, "unidade" => "unidade"],
    5 => ["nome" => "Papel", "preco" => 1.25, "unidade" => "kg"],
    6 => ["nome" => "Papel Laminado", "preco" => 1.00, "unidade" => "10 un"],
    7 => ["nome" => "Tampinhas de Metal", "preco" => 2.50, "unidade" => "20 un"],
    8 => ["nome" => "Peças Eletrônicas", "preco" => 5.00, "unidade" => "unidade"]
];

$id = $_GET['id'] ?? null;
if (!$id || !isset($produtos[$id])) die("Produto inválido.");

$p = $produtos[$id];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Quantidade - <?= $p['nome'] ?>
</title>
<link rel="icon" href="img/logoecto(semcorte).jpg">

<style>
/* TEMA ECOCONECTA — PREMIUM UI */
:root {
    --verde-claro: #1d976c;
    --verde-escuro: #145a32;
    --fundo-branco: rgba(255, 255, 255, 0.90);
    --sombra: rgba(0,0,0,0.35);
    --radius: 18px;
}

body {
    margin: 0;
    font-family: "Poppins", Arial, sans-serif;
    background:
    linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.55)),
    url("img/login.fundo.png") center/cover no-repeat fixed;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* HEADER */
header {
    color: #fff;
    text-align: center;
    padding: 35px 0 15px;
    font-size: 34px;
    font-weight: 700;
    text-shadow: 2px 4px 10px #000;
}

/* CONTAINER */
.form-container {
    background: var(--fundo-branco);
    backdrop-filter: blur(10px);
    width: 100%;
    max-width: 450px;
    margin: auto;
    padding: 45px;
    border-radius: var(--radius);
    box-shadow: 0px 10px 35px var(--sombra);
    animation: fadeIn .8s ease;
}

.form-container h2 {
    color: var(--verde-escuro);
    font-size: 25px;
    margin-bottom: 15px;
    font-weight: 700;
}

/* LABEL */
label {
    font-weight: 600;
    color: #2a2a2a;
    font-size: 16px;
}

/* INPUT */
input[type="number"] {
    width: 100%;
    padding: 14px;
    border: 1px solid #cfcfcf;
    border-radius: 10px;
    margin-top: 8px;
    font-size: 16px;
    transition: .2s;
}
input[type="number"]:focus {
    border-color: var(--verde-claro);
    box-shadow: 0 0 6px rgba(29,151,108,.35);
    outline: none;
}

/* BOTÃO PRINCIPAL */
input[type="submit"] {
    width: 100%;
    padding: 14px;
    margin-top: 25px;
    background: linear-gradient(135deg, var(--verde-claro), var(--verde-escuro));
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    transition: .25s;
}
input[type="submit"]:hover {
    transform: translateY(-3px);
    box-shadow: 0px 8px 18px var(--sombra);
}

/* LINK VOLTAR */
.voltar {
    margin-top: 25px;
    display: block;
    text-align: center;
    color: var(--verde-escuro);
    font-weight: bold;
    font-size: 16px;
    text-decoration: none;
}
.voltar:hover {
    color: var(--verde-claro);
}

/* FOOTER */
footer {
    color: white;
    text-align: center;
    padding: 20px;
    margin-top: auto;
    opacity: .85;
}

/* ANIMAÇÃO */
@keyframes fadeIn {
    from { opacity:0; transform: translateY(20px); }
    to { opacity:1; transform: translateY(0); }
}
.btn-voltar {
    display: inline-block;
    padding: 12px 22px;
    background: linear-gradient(135deg, var(--verde-claro), var(--verde-escuro));
    color: #fff !important;
    text-decoration: none;
    font-weight: 700;
    border-radius: 12px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.25);
    transition: .25s;
    margin-top: 25px;
    text-align: center;
}
.btn-voltar:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 22px rgba(0,0,0,0.35);
}

</style>


</head>
<body>

<header>🌿 EcoConecta</header>

<main>
<div class="form-container">

<h2><?= $p['nome'] ?></h2>

<p style="font-size:16px;"><b>Preço:</b> R$ <?= number_format($p['preco'],2,',','.') ?> / <?= $p['unidade'] ?></p>

<form action="finalizar.php" method="post">

    <input type="hidden" name="id" value="<?= $id ?>">

    <label>Quantidade</label>
    <input type="number" name="quantidade" min="1" value="1" required>

    <input type="submit" value="Continuar">

</form>

<div style="text-align:center;">
    <a href="produtos.php" class="btn-voltar">← Voltar</a>
</div>

</div>
</main>

<footer>© <?= date('Y') ?> EcoConecta — Sustentando o Futuro</footer>

</body>
</html>
