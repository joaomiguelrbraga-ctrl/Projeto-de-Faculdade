<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_perfil'])) {
    header("Location: index.php"); // Redireciona para o login se não estiver logado
    exit;
}

// Opcional: Redireciona admins para a área deles caso tentem acessar esta página diretamente
if ($_SESSION['usuario_perfil'] === 'admin') {
    header("Location: admin_dashboard.php"); 
    exit;
}
// Se chegou aqui, o usuário está logado e não é um admin (presumivelmente um cliente).

$nome_cliente = $_SESSION['usuario_nome'];
$id_cliente = $_SESSION['usuario_id'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do Cliente - EcoConecta</title>
</head>
<body>
    <header>
        <h1>Painel do Cliente</h1>
        <p>Olá, **<?= htmlspecialchars($nome_cliente) ?>** (Cliente)</p>
        <nav>
            <a href="editar_usuario.php?id=<?= $id_cliente ?>">Minha Conta</a> | 
            <a href="solicitar_orcamento.php">Solicitar Novo Orçamento</a> | 
            <a href="meus_orcamentos.php">Ver Meus Orçamentos</a> | 
            <a href="logout.php">Sair</a>
        </nav>
    </header>

    <main>
        <h2>Bem-vindo à Sua Área Pessoal</h2>
        <p>Aqui você pode gerenciar suas informações e solicitações de orçamento.</p>
        </main>
</body>
</html>