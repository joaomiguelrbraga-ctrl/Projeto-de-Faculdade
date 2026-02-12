<?php
include "protecao.php";

// Produtos cadastrados
$produtos = [
    1 => ["nome" => "Garrafas PET", "preco" => 0.50],
    2 => ["nome" => "Latinhas de Alumínio", "preco" => 0.75],
    3 => ["nome" => "Papelão", "preco" => 2.00],
    4 => ["nome" => "Vidros", "preco" => 1.00],
    5 => ["nome" => "Papel", "preco" => 1.25],
    6 => ["nome" => "Papel Laminado", "preco" => 1.00],
    7 => ["nome" => "Tampinhas de Metal", "preco" => 2.50],
    8 => ["nome" => "Peças Eletrônicas", "preco" => 5.00]
];

// Recebe dados com segurança
$id  = intval($_POST['id'] ?? 0);
$qtd = intval($_POST['quantidade'] ?? 0);

if (!isset($produtos[$id]) || $qtd <= 0) {
    header("Location: produtos.php");
    exit();
}

$p = $produtos[$id];
$total = $p['preco'] * $qtd;

// Gera código do pedido
$codigo = strtoupper(substr(md5(uniqid()), 0, 8));
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Resumo da Venda - EcoConecta</title>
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

/* CAIXA */
.form-container {
    background: rgba(255,255,255,.92);
    padding: 45px;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,.35);
}

/* LABELS */
.label-info {
    font-size: 18px;
    font-weight: 600;
    color: #2a2a2a;
    margin-bottom: 8px;
}

/* CÓDIGO */
.codigo-box {
    font-size: 32px;
    font-weight: 700;
    letter-spacing: 2px;
    margin: 12px 0;
    padding: 12px;
    border-radius: 12px;
    background: rgba(29,151,108,0.10);
    border: 2px solid var(--verde-claro);
    color: var(--verde-escuro);
}

/* BOTÕES */
.btn-duplo {
    display: flex;
    gap: 15px;
    margin-top: 25px;
}

.btn-opcao {
    flex: 1;
    text-align: center;
    padding: 14px;
    background: linear-gradient(135deg, var(--verde-claro), var(--verde-escuro));
    border-radius: 12px;
    color: white;
    font-size: 17px;
    font-weight: 700;
    cursor: pointer;
    border: none;
    transition: .25s;
}

.btn-opcao:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 18px var(--sombra);
}

/* BOTÃO VOLTAR */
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
    margin-top: 30px;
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

    <h2>Resumo da Venda</h2>

    <p class="label-info">Produto: <?= htmlspecialchars($p['nome']) ?></p>
    <p class="label-info">Quantidade: <?= $qtd ?></p>
    <p class="label-info">Preço unitário: R$ <?= number_format($p['preco'],2,',','.') ?></p>
    <p class="label-info">Total: <strong>R$ <?= number_format($total,2,',','.') ?></strong></p>

    <p style="margin-top:15px;font-weight:bold;">Código do Pedido:</p>
    <div class="codigo-box"><?= $codigo ?></div>

    <form action="salvar.php" method="post">

        <input type="hidden" name="produto" value="<?= $p['nome'] ?>">
        <input type="hidden" name="quantidade" value="<?= $qtd ?>">
        <input type="hidden" name="preco" value="<?= $p['preco'] ?>">
        <input type="hidden" name="total" value="<?= $total ?>">
        <input type="hidden" name="codigo" value="<?= $codigo ?>">

        <div class="btn-duplo">
            <button class="btn-opcao" name="tipo" value="predio">Levar ao Prédio</button>
            <button class="btn-opcao" name="tipo" value="casa">Retirar no Endereço</button>
        </div>

    </form>

    <a href="venda.php?id=<?= $id ?>" class="btn-voltar">← Voltar</a>

</div>
</main>

<footer>© <?= date('Y') ?> EcoConecta — Sustentando o Futuro</footer>

</body>
</html>
