<?php
session_start();
include("conexao.php");

// --- Verificação de login e perfil ---
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || $_SESSION['perfil'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$nome_admin = $_SESSION['usuario_nome'] ?? 'Administrador';

// --- Exclusão de usuário ---
if (isset($_GET['excluir'])) {
    $id = intval($_GET['excluir']);
    $sql_delete = "DELETE FROM usuarios WHERE id = ?";
    $stmt = $conexao->prepare($sql_delete);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $msg = "✅ Usuário excluído com sucesso!";
    } else {
        $msg = "❌ Erro ao excluir usuário.";
    }
}

// --- Consulta de usuários ---
$sql = "SELECT id, nome_usuario, email, perfil, data_cadastro FROM usuarios ORDER BY data_cadastro DESC";
$result = $conexao->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Usuários</title>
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
        }

        header h1 {
            color: #145a32;
            font-size: 26px;
            margin-bottom: 10px;
        }

        header p {
            margin: 0;
            color: #333;
        }

        .mensagem {
            text-align: center;
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 15px;
        }
        .mensagem.success { background: #d4edda; color: #155724; }
        .mensagem.error { background: #f8d7da; color: #721c24; }

        /* TABELA */
        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        th, td {
            padding: 16px 20px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background-color: #145a32;
            color: white;
            font-size: 16px;
        }

        td {
            font-size: 15px;
            color: #333;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .acoes {
            display: flex;
            gap: 8px;
        }

        .acoes a {
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 6px;
            color: white;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .editar {
            background: #1d976c;
        }

        .excluir {
            background: #c0392b;
        }

        .editar:hover { background: #145a32; }
        .excluir:hover { background: #e74c3c; }

        footer {
            text-align: center;
            color: #555;
            margin-top: 50px;
            padding: 15px 0;
        }

        @media (max-width: 800px) {
            .sidebar {
                display: none;
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            table {
                font-size: 14px;
            }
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
                <li><a href="admin_candidaturas.php"><i class="fa-solid fa-id-card"></i> Candidaturas</a></li>
                <li><a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Sair</a></li>
                
            </ul>
        </nav>
    </aside>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">
        <header>
            <h1><i class="fa-solid fa-users"></i> Gerenciar Usuários</h1>
            <p>Bem-vindo(a), <strong><?= htmlspecialchars($nome_admin) ?></strong> 🌿</p>
        </header>

        <?php if (isset($msg)): ?>
            <div class="mensagem <?= strpos($msg, '✅') !== false ? 'success' : 'error'; ?>">
                <?= htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <?php if ($result && $result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Perfil</th>
                        <th>Data de Cadastro</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($usuario = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $usuario['id'] ?></td>
                            <td><?= htmlspecialchars($usuario['nome_usuario']) ?></td>
                            <td><?= htmlspecialchars($usuario['email']) ?></td>
                            <td><?= ucfirst($usuario['perfil']) ?></td>
                            <td><?= date('d/m/Y', strtotime($usuario['data_cadastro'])) ?></td>
                            <td class="acoes">
                                <a href="editar_usuario.php?id=<?= $usuario['id'] ?>" class="editar"><i class="fa-solid fa-pen"></i></a>
                                <a href="admin_usuarios.php?excluir=<?= $usuario['id'] ?>" class="excluir" onclick="return confirm('Tem certeza que deseja excluir este usuário?');"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align:center; margin-top: 20px;">Nenhum usuário cadastrado no momento.</p>
        <?php endif; ?>

        <footer>
            <p>&copy; 2025 EcoConecta - Painel Administrativo</p>
        </footer>
    </main>
</div>

</body>
</html>
