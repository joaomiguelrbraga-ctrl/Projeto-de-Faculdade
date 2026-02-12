<?php
session_start();
include("conexao.php");

// --- Verificação de login e perfil ---
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || $_SESSION['perfil'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$nome_admin = $_SESSION['usuario_nome'] ?? 'Administrador';
$msg = "";

// --- Carregar dados do usuário selecionado ---
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: admin_usuarios.php");
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM usuarios WHERE id = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $msg = "❌ Usuário não encontrado.";
} else {
    $usuario = $result->fetch_assoc();
}

// --- Atualizar dados ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome_usuario = trim($_POST['nome_usuario']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $cpf = trim($_POST['cpf']);
    $perfil = $_POST['perfil'];

    $update = $conexao->prepare("UPDATE usuarios SET nome_usuario=?, email=?, telefone=?, cpf=?, perfil=? WHERE id=?");
    $update->bind_param("sssssi", $nome_usuario, $email, $telefone, $cpf, $perfil, $id);

    if ($update->execute()) {
        $msg = "✅ Dados atualizados com sucesso!";
        $usuario['nome_usuario'] = $nome_usuario;
        $usuario['email'] = $email;
        $usuario['telefone'] = $telefone;
        $usuario['cpf'] = $cpf;
        $usuario['perfil'] = $perfil;
    } else {
        $msg = "❌ Erro ao atualizar usuário.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário - EcoConecta</title>
    <link rel="icon" href="img/logoecto(semcorte).jpg">
    <script src="https://kit.fontawesome.com/20745541bf.js" crossorigin="anonymous"></script>

    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background-color: #f1f8f5;
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #145a32, #0b3d1a);
            color: white;
            padding: 25px 20px;
            position: fixed;
            height: 100%;
        }

        .sidebar-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .sidebar-header .logo {
            width: 80px;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .sidebar h2 {
            margin: 5px 0;
            font-size: 22px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin-top: 25px;
        }

        .sidebar ul li {
            margin-bottom: 18px;
        }

        .sidebar ul li a {
            text-decoration: none;
            color: #ecf0f1;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            border-radius: 8px;
            transition: background 0.3s;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background-color: #1d976c;
        }

        .sidebar a.logout {
            background-color: #b71c1c;
            margin-top: 20px;
        }

        .sidebar a.logout:hover {
            background-color: #d32f2f;
        }

        /* CONTEÚDO PRINCIPAL */
        .main-content {
            margin-left: 270px;
            padding: 40px 50px;
            flex: 1;
        }

        header {
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            margin-bottom: 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        header h1 {
            color: #145a32;
            font-size: 26px;
            margin: 0;
        }

        .btn-voltar {
            background: #1d976c;
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-voltar:hover {
            background: #145a32;
            transform: translateY(-2px);
        }

        /* FORMULÁRIO */
        .form-container {
            background: #fff;
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 0 auto;
        }

        .form-container h2 {
            color: #145a32;
            text-align: center;
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            color: #333;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #1d976c;
            box-shadow: 0 0 4px rgba(29, 151, 108, 0.4);
        }

        .btn-salvar {
            display: block;
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #1d976c, #145a32);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-salvar:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(0,0,0,0.2);
        }

        .mensagem {
            text-align: center;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .success {
            background: #d4edda;
            color: #155724;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
        }

        footer {
            text-align: center;
            color: #555;
            margin-top: 40px;
            padding: 15px 0;
        }
    </style>
</head>
<body>

<div class="admin-container">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <img src="img/logoecto(comcorte).png" alt="Logo EcoConecta" class="logo">
            <h2>EcoConecta</h2>
            <p>👤 <?= htmlspecialchars($nome_admin) ?></p>
        </div>

        <nav>
            <ul>
                <li><a href="admin_dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
                <li><a href="admin_orcamentos.php"><i class="fa-solid fa-file-invoice-dollar"></i> Orçamentos</a></li>
                <li><a href="admin_usuarios.php" class="active"><i class="fa-solid fa-users"></i> Usuários</a></li>
                <li><a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Sair</a></li>
            </ul>
        </nav>
    </aside>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">
        <header>
            <h1><i class="fa-solid fa-user-pen"></i> Editar Usuário</h1>
            <a href="admin_usuarios.php" class="btn-voltar"><i class="fa-solid fa-arrow-left"></i> Voltar para Usuários</a>
        </header>

        <?php if (!empty($msg)): ?>
            <div class="mensagem <?= strpos($msg, '✅') !== false ? 'success' : 'error'; ?>">
                <?= $msg ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($usuario)): ?>
        <div class="form-container">
            <h2>Atualizar Informações</h2>
            <form method="POST">
                <label>Nome:</label>
                <input type="text" name="nome_usuario" value="<?= htmlspecialchars($usuario['nome_usuario']) ?>" required>

                <label>E-mail:</label>
                <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>

                <label>Telefone:</label>
                <input type="text" name="telefone" value="<?= htmlspecialchars($usuario['telefone']) ?>">

                <label>CPF:</label>
                <input type="text" name="cpf" value="<?= htmlspecialchars($usuario['cpf']) ?>">

                <label>Perfil:</label>
                <select name="perfil" required>
                    <option value="cliente" <?= $usuario['perfil'] === 'cliente' ? 'selected' : '' ?>>Cliente</option>
                    <option value="admin" <?= $usuario['perfil'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
                </select>

                <button type="submit" class="btn-salvar">💾 Salvar Alterações</button>
            </form>
        </div>
        <?php endif; ?>

        <footer>
            <p>&copy; 2025 EcoConecta - Painel Administrativo</p>
        </footer>
    </main>
</div>

</body>
</html>
