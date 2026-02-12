<?php
session_start();

// Verifica se o usuário está logado e é cliente
if (!isset($_SESSION['logado']) || $_SESSION['perfil'] !== 'cliente') {
    header("Location: login.php");
    exit();
}

$nome_usuario = $_SESSION['usuario_nome'] ?? 'Usuário';
$email_usuario = $_SESSION['usuario_email'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem-vindo - EcoConecta</title>
    <link rel="icon" href="img/logoecto(semcorte).jpg">
    <script src="https://kit.fontawesome.com/20745541bf.js" crossorigin="anonymous"></script>
    <style>
        :root {
            --verde-escuro: #145a32;
            --verde-claro: #1d976c;
            --verde-pastel: #e8f5e9;
            --branco: #fff;
            --sombra: rgba(0, 0, 0, 0.2);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Poppins", "Segoe UI", sans-serif;
        }

        body {
            background: linear-gradient(rgba(0, 0, 0, 0.35), rgba(0, 0, 0, 0.35)),
                        url('./img/cadastro.fundo.png') center center / cover no-repeat fixed;
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background: linear-gradient(90deg, var(--verde-escuro), var(--verde-claro));
            color: var(--branco);
            padding: 18px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 10px var(--sombra);
        }

        header h1 {
            font-size: 26px;
            font-weight: 700;
        }

        header .user {
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 10px;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(6px);
            border-radius: 18px;
            box-shadow: 0 6px 20px var(--sombra);
            padding: 50px 60px;
            text-align: center;
            max-width: 650px;
            width: 90%;
            animation: fadeIn 0.6s ease-in;
        }

        .container h2 {
            color: var(--verde-escuro);
            font-size: 26px;
            margin-bottom: 10px;
        }

        .botoes {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
        }

        .botoes a {
            background: linear-gradient(135deg, var(--verde-claro), var(--verde-escuro));
            color: var(--branco);
            font-weight: 600;
            border-radius: 10px;
            padding: 14px 20px;
            text-decoration: none;
            width: 80%;
            max-width: 320px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        footer {
            background: var(--verde-escuro);
            color: var(--branco);
            text-align: center;
            padding: 15px 0;
            font-size: 0.9em;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

<header>
    <h1>EcoConecta 🌿</h1>
    <div class="user">
        <i class="fa-solid fa-user-circle"></i>
        <span><?= htmlspecialchars($nome_usuario); ?></span>
    </div>
</header>

<main>
    <div class="container">
        <h2>Bem-vindo(a), <?= htmlspecialchars($nome_usuario); ?>!</h2>
        <p>Você faz parte da nossa rede verde 🌱<br>Escolha o que deseja fazer:</p>

        <div class="botoes">
            <a href="orcamento.php"><i class="fa-solid fa-recycle"></i> Solicitar Coleta / Orçamento</a>
            <a href="meus_orcamentos.php"><i class="fa-solid fa-list-check"></i> Meus Pedidos</a>
            <a href="vagas.php"><i class="fa-solid fa-briefcase"></i> Vagas de Emprego</a>
            <a href="perfil.php"><i class="fa-solid fa-user-gear"></i> Meu Perfil</a>
            <a href="minhas_candidaturas.php"><i class="fa-solid fa-id-card"></i> Minhas Candidaturas</a>
             <a href="produtos.php"><i class="fa-solid fa-id-card"></i> Vendas dos itens</a>
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>
            
        </div>
    </div>
</main>

<footer>
    © <?= date('Y'); ?> EcoConecta - Conectando você à sustentabilidade ♻️
</footer>

</body>
</html>
