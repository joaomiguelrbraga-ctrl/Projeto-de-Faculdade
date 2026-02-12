<?php
session_start();
include("conexao.php");

if (!isset($_SESSION['usuario_logado']) || $_SESSION['tipo_usuario'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$nome_admin = explode('@', $_SESSION['usuario_logado'])[0];
$nome_admin = ucfirst($nome_admin);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - EcoConecta</title>
    <link rel="stylesheet" href="style-admin.css">
    <link class="logo" rel="icon" href="img/logoecto(semcorte).jpg">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="sidebar">
        <h2>EcoConecta</h2>
        <ul>
            <li><a href="admin_dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php' ? 'active' : '' ?>">🏠 Início</a></li>
            <li><a href="admin_usuarios.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_usuarios.php' ? 'active' : '' ?>">👥 Usuários</a></li>
            <li><a href="admin_orcamentos.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_orcamentos.php' ? 'active' : '' ?>">💼 Orçamentos</a></li>
            <li><a href="admin.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin.php' ? 'active' : '' ?>">⚙️ Configurações</a></li>
            <li><a href="logout.php" class="logout">🚪 Sair</a></li>
        </ul>
    </div>

    <div class="main-content">
        <header>
            <h1>Painel Administrativo</h1>
            <p>Bem-vindo, <strong><?php echo htmlspecialchars($nome_admin); ?></strong> 👋</p>
        </header>

        <section class="conteudo">
            <?php include($conteudo); ?>
        </section>

        <footer>
            <p>© 2025 EcoConecta - Painel Administrativo</p>
        </footer>
    </div>
</body>
</html>
