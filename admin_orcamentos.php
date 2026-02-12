<?php
session_start();
include("conexao.php");

// --- Verificação de login e perfil ---
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || $_SESSION['perfil'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$nome_admin = $_SESSION['usuario_nome'] ?? 'Administrador';
$mensagem = "";

// --- Excluir orçamento ---
if (isset($_GET['excluir']) && is_numeric($_GET['excluir'])) {
    $id_excluir = intval($_GET['excluir']);

    $sql_excluir = "DELETE FROM orcamento WHERE id = ?";
    $stmt = $conexao->prepare($sql_excluir);
    $stmt->bind_param("i", $id_excluir);

    if ($stmt->execute()) {
        $mensagem = "<div class='success'>✅ Orçamento #$id_excluir excluído com sucesso!</div>";
    } else {
        $mensagem = "<div class='error'>❌ Erro ao excluir orçamento: {$conexao->error}</div>";
    }
}

// --- Consulta dos orçamentos ---
$sql = "
    SELECT 
        o.id,
        o.nome AS nome_orcamento,
        o.email,
        o.telefone,
        o.servico,
        o.status_orcamento,
        o.orcamento,
        o.data_solicitacao,
        u.nome_usuario AS nome_cliente
    FROM orcamento o
    LEFT JOIN usuarios u ON o.usuario_id = u.id
    ORDER BY o.data_solicitacao DESC
";

$result = $conexao->query($sql);

if (!$result) {
    $erro_sql = "Erro ao buscar orçamentos: " . $conexao->error;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Orçamentos</title>

    <link rel="stylesheet" href="style-admin_orcamentos.css">
    <link rel="icon" href="img/logoecto(semcorte).jpg">
    <script src="https://kit.fontawesome.com/20745541bf.js" crossorigin="anonymous"></script>

    <style>
        body {
            font-family: "Poppins", sans-serif;
            margin: 0;
            background: #f4f9f4;
            color: #333;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #145a32;
            color: #fff;
            padding: 25px 15px;
        }

        .sidebar h2 {
            margin: 0 0 10px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            margin-bottom: 10px;
        }

        .sidebar ul li a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 8px;
            border-radius: 6px;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background: #1d976c;
        }

        .main-content {
            flex: 1;
            padding: 30px;
        }

        header {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }

        header h1 {
            color: #145a32;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #145a32;
            color: #fff;
        }

        tr:hover td {
            background: #f9f9f9;
        }

        .status {
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .status.solicitado { background: #ffefc2; color: #795548; }
        .status.em_analise { background: #bbdefb; color: #0d47a1; }
        .status.aprovado   { background: #c8e6c9; color: #2e7d32; }
        .status.rejeitado  { background: #ffcdd2; color: #c62828; }
        .status.concluido  { background: #b2dfdb; color: #004d40; }

        .botao,
        .botao-excluir {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            color: #fff;
            font-weight: bold;
            transition: 0.3s;
        }

        .botao {
            background: #1d976c;
        }

        .botao:hover {
            background: #145a32;
        }

        .botao-excluir {
            background: #c62828;
            margin-left: 6px;
        }

        .botao-excluir:hover {
            background: #b71c1c;
        }

        .success,
        .error {
            text-align: center;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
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
    </style>
</head>

<body>
<div class="admin-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <img src="img/logoecto(comcorte).png" alt="Logo EcoConecta" style="width:120px; margin-bottom:10px;">
            
            <h2>EcoConecta</h2>
            <p>👤 <?= htmlspecialchars($nome_admin) ?></p>
        </div>

        <nav>
            <ul>
                <li><a href="admin_dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
                <li><a href="admin_orcamentos.php" class="active"><i class="fa-solid fa-file-invoice-dollar"></i> Orçamentos</a></li>
                <li><a href="admin_usuarios.php"><i class="fa-solid fa-users"></i> Usuários</a></li>
                <li><a href="admin_candidaturas.php"><i class="fa-solid fa-id-card"></i> Candidaturas</a></li>
                <li><a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Sair</a></li>
            </ul>
        </nav>
    </aside>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">
        <header>
            <h1><i class="fa-solid fa-briefcase"></i> Gerenciar Orçamentos</h1>
            <p>Bem-vindo(a), <strong><?= htmlspecialchars($nome_admin) ?></strong> 🌿</p>
        </header>

        <?= $mensagem ?>

        <?php if (isset($erro_sql)): ?>
            <div class="error"><?= $erro_sql ?></div>

        <?php elseif ($result->num_rows > 0): ?>
            
            <table class="tabela-orcamento">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Email</th>
                        <th>Serviço</th>
                        <th>Data</th>
                        <th>Status</th>
                        <th>Valor (R$)</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($orc = $result->fetch_assoc()):

                        $nome  = $orc['nome_cliente'] ?? $orc['nome_orcamento'];
                        $valor = $orc['orcamento'] 
                                 ? number_format($orc['orcamento'], 2, ',', '.') 
                                 : 'Aguardando';

                        $status      = strtolower(str_replace(' ', '_', $orc['status_orcamento']));
                        $status_text = ucfirst(str_replace('_', ' ', $orc['status_orcamento']));
                    ?>

                    <tr>
                        <td><?= $orc['id'] ?></td>
                        <td><?= htmlspecialchars($nome) ?></td>
                        <td><?= htmlspecialchars($orc['email']) ?></td>
                        <td><?= htmlspecialchars($orc['servico']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($orc['data_solicitacao'])) ?></td>

                        <td>
                            <span class="status <?= $status ?>">
                                <?= $status_text ?>
                            </span>
                        </td>

                        <td><?= $valor ?></td>

                        <td>
                            <a class="botao" href="editar_orcamento.php?id=<?= $orc['id'] ?>">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>

                            <a class="botao-excluir"
                               href="admin_orcamentos.php?excluir=<?= $orc['id'] ?>"
                               onclick="return confirm('Tem certeza que deseja excluir este orçamento?');">
                                <i class="fa-solid fa-trash-can"></i>
                            </a>
                        </td>
                    </tr>

                    <?php endwhile; ?>
                </tbody>
            </table>

        <?php else: ?>
            <p style="text-align:center;">Nenhuma solicitação de orçamento encontrada.</p>
        <?php endif; ?>
    </main>
</div>

</body>
</html>
