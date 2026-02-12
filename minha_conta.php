<?php
session_start();

// Se não estiver logado, redireciona
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minha Conta - EcoConecta</title>
    <link rel="stylesheet" href="css/minha_conta.css">
  >

</head>
<body>
    <div class="container">
        <h1>Bem-vindo(a), <?php echo $_SESSION['login']; ?>!</h1>
        <p>Aqui você pode gerenciar suas informações.</p>

        <a href="logout.php" class="logout-btn">Sair</a>
    </div>
</body>
</html>
