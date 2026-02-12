<?php
include "protecao.php"; // exige login 2FA
include "conexao.php";

$nomeUsuario = $_SESSION['usuario_nome'] ?? 'Usuário';

// Produtos do catálogo
$produtos = [
    1 => ["nome" => "Garrafas PET", "preco" => 0.50, "descricao" => "Transparente, verde ou colorida. Aceitamos todas.", "img" => "img/garrafa.png", "unidade" => "unidade"],
    2 => ["nome" => "Latinhas de Alumínio", "preco" => 0.75, "descricao" => "Material 100% reciclável e de alto valor.", "img" => "img/latinha.png", "unidade" => "unidade"],
    3 => ["nome" => "Papelão", "preco" => 2.00, "descricao" => "Caixas, embalagens e papéis grossos.", "img" => "img/papelao.png", "unidade" => "kg"],
    4 => ["nome" => "Vidros", "preco" => 1.00, "descricao" => "Garrafas, potes e recipientes limpos.", "img" => "img/vidro.png", "unidade" => "unidade"],
    5 => ["nome" => "Papel", "preco" => 1.25, "descricao" => "Cartolina, jornais e livros.", "img" => "img/papel.png", "unidade" => "kg"],
    6 => ["nome" => "Papel Laminado", "preco" => 1.00, "descricao" => "Embalagens de biscoito e similares.", "img" => "img/laminado.png", "unidade" => "10 un"],
    7 => ["nome" => "Tampinhas de Metal", "preco" => 2.50, "descricao" => "Tampas de garrafa de vidro.", "img" => "img/tampinha.png", "unidade" => "20 un"],
    8 => ["nome" => "Peças Eletrônicas", "preco" => 5.00, "descricao" => "Placas e componentes variados.", "img" => "img/lixotec.png", "unidade" => "unidade"]
];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Materiais para Venda - EcoConecta</title>
<link rel="icon" href="img/logoecto(semcorte).jpg">

<style>
:root{ 
    --verde-claro:#1d976c; 
    --verde-escuro:#145a32; 
    --fundo:rgba(255,255,255,0.80); 
    --sombra:rgba(0,0,0,0.25); 
}
*{box-sizing:border-box}
body{
    margin:0;
    font-family:"Poppins",Arial,sans-serif;
    background:linear-gradient(rgba(0,0,0,0.4),rgba(121,81,81,0.4)), url("img/login.fundo.png") no-repeat center center fixed;
    background-size:cover;
    min-height:100vh;
    display:flex; 
    flex-direction:column;
}

/* HEADER */
header{ 
    color:#fff; 
    text-align:center; 
    padding:30px 0 10px; 
    font-size:32px; 
    font-weight:700; 
    text-shadow:2px 2px 8px rgba(0,0,0,0.4); 
}

/* BOAS VINDAS */
.top-info{
    text-align:center; 
    color:white; 
    margin-bottom:20px; 
    font-size:18px; 
}

/* CATÁLOGO */
.container{
    max-width:1100px;
    margin:auto;
    padding:20px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:20px;
}

.card{
    background:var(--fundo);
    padding:22px;
    border-radius:15px;
    backdrop-filter:blur(6px);
    box-shadow:0 8px 25px var(--sombra);
    text-align:center;
    transition:transform .25s;
}
.card:hover{ transform:translateY(-6px); }

.card img{ width:120px; height:120px; object-fit:contain; margin-bottom:8px; }

.card h3{ margin:8px 0; color:var(--verde-escuro); }

.card p{ color:#333; font-size:14px; min-height:40px; }

.preco{
    display:block;
    font-size:17px;
    font-weight:700;
    color:var(--verde-claro);
    margin:10px 0;
}

.btn{
    display:inline-block;
    width:100%;
    padding:12px;
    background:linear-gradient(135deg,var(--verde-claro),var(--verde-escuro));
    color:#fff;
    border-radius:10px;
    text-decoration:none;
    font-weight:700;
    transition:.25s;
}
.btn:hover{
    transform:translateY(-3px);
    box-shadow:0 8px 20px rgba(0,0,0,0.25);
}

/* BOTÃO VOLTAR AO FINAL */
.voltar-wrapper{
    text-align:center;
    margin:30px 0 20px;
}
.voltar-btn{
    padding:13px 22px;
    background:linear-gradient(135deg,var(--verde-claro),var(--verde-escuro));
    color:white;
    font-weight:700;
    font-size:16px;
    border-radius:12px;
    text-decoration:none;
    box-shadow:0 6px 15px rgba(0,0,0,.25);
    transition:.25s;
}
.voltar-btn:hover{
    transform:translateY(-3px);
}

/* FOOTER */
footer{
    color:#fff;
    text-align:center;
    padding:14px;
    margin-top:auto;
    opacity:.95;
}
</style>

</head>
<body>

<header>🌿 EcoConecta</header>

<div class="top-info">
    Olá, <strong><?= htmlspecialchars($nomeUsuario) ?></strong> — escolha o material e clique em <em>Vender</em>
</div>

<div class="container">
    <?php foreach($produtos as $id => $p): ?>
        <div class="card">
            <img src="<?= htmlspecialchars($p['img']) ?>" alt="<?= htmlspecialchars($p['nome']) ?>">
            <h3><?= htmlspecialchars($p['nome']) ?></h3>
            <p><?= htmlspecialchars($p['descricao']) ?></p>
            <span class="preco">R$ <?= number_format($p['preco'],2,',','.') ?> — <?= $p['unidade'] ?></span>
            <a href="venda.php?id=<?= $id ?>" class="btn">Vender</a>
        </div>
    <?php endforeach; ?>
</div>

<!-- BOTÃO VOLTAR NO FINAL -->
<div class="voltar-wrapper">
    <a href="bemvindo.php" class="voltar-btn">← Voltar</a>
</div>

<footer>© <?= date('Y') ?> EcoConecta — Sustentando o Futuro</footer>

</body>
</html>
