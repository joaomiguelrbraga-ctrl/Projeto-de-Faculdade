<?php
include "conexao.php";
include "protecao.php";

$codigo = $_GET['codigo'];
$tipo = $_GET['tipo'];

$endereco_predio = "Av. Rio Branco Nº215, 2ºAndar EcoConecta";

$sql = $conexao->query("SELECT * FROM pedidos WHERE codigo='$codigo' LIMIT 1");
$pedido = $sql->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Pedido Confirmado</title>
<link rel="icon" href="img/logoecto(semcorte).jpg">

<style>
<?php include "css/style-login.css"; ?>
</style>

<style>

body {
    background:
    linear-gradient(rgba(0, 0, 0, 0.4), rgba(121, 81, 81, 0.4)),
    url("img/login.fundo.png") no-repeat center center fixed;
    background-size: cover;
}

.form-container {
    background: rgba(255,255,255,.92);
    padding: 45px;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,.35);
}

.codigo-box {
    font-size: 34px;
    font-weight: 800;
    color: var(--verde-escuro);
    border: 2px solid var(--verde-claro);
    background: rgba(29,151,108,0.10);
    padding: 15px;
    border-radius: 12px;
    text-align: center;
    margin-bottom: 20px;
}

.texto {
    font-size: 18px;
    font-weight: 500;
    color: #2b2b2b;
    margin: 8px 0;
}

.endereco-box {
    margin-top: 15px;
    background: rgba(255,255,255,.75);
    border-left: 5px solid var(--verde-claro);
    padding: 12px 15px;
    border-radius: 10px;
    font-size: 17px;
    color: var(--verde-escuro);
}

.links {
    display: block;
    text-align: center;
    margin-top: 20px;
    font-weight: bold;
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

<h2>Pedido Confirmado!</h2>

<p class="texto"><b>Código:</b></p>
<div class="codigo-box"><?= $pedido['codigo'] ?></div>

<p class="texto"><b>Produto:</b> <?= $pedido['produto'] ?></p>
<p class="texto"><b>Quantidade:</b> <?= $pedido['quantidade'] ?></p>
<p class="texto"><b>Total:</b> R$ <?= number_format($pedido['total'],2,',','.') ?></p>

<hr style="margin:20px 0;border:1px solid #ccc;">

<?php if ($tipo == "predio"): ?>
    <p class="texto"><b>Levar ao endereço:</b></p>
    <p class="texto"><?= $endereco_predio ?></p>
<?php else: ?>
    <p class="texto"><b>Retirada no endereço do cliente</b></p>
    <p class="texto">Nossa equipe entrará em contato.</p>
<?php endif; ?>

<a href="produtos.php" class="btn-voltar">← Voltar</a>

</a>

</div>
</main>

<footer>© <?= date('Y') ?> EcoConecta — Sustentando o Futuro</footer>

</body>
</html>
