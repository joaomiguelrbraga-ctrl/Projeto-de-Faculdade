<?php
session_start();
include("conexao.php");

// --- Verificação de login e perfil ---
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || $_SESSION['perfil'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$nome_admin = $_SESSION['usuario_nome'] ?? 'Administrador';

// --- Verifica se o ID foi passado ---
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("<div style='text-align:center; color:red; margin-top:30px;'>ID de orçamento inválido.</div>");
}

$id = intval($_GET['id']);
$mensagem = "";

// --- Atualização de status ou valor ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status_orcamento'] ?? '';
    $orcamento_valor = $_POST['orcamento'] ?? null;

    $sql_update = "UPDATE orcamento SET status_orcamento = ?, orcamento = ?, data_conclusao = 
                    CASE 
                        WHEN ? IN ('concluido', 'aprovado') THEN NOW() 
                        ELSE NULL 
                    END
                    WHERE id = ?";
    $stmt = $conexao->prepare($sql_update);
    $stmt->bind_param("sdsi", $status, $orcamento_valor, $status, $id);

    if ($stmt->execute()) {
        $mensagem = "<div class='success'>✅ Orçamento atualizado com sucesso!</div>";
    } else {
        $mensagem = "<div class='error'>Erro ao atualizar: {$conexao->error}</div>";
    }
}

// --- Busca os dados do orçamento ---
$sql = "SELECT 
            o.id, 
            o.nome, 
            o.email, 
            o.telefone, 
            o.servico, 
            o.descricao, 
            o.orcamento, 
            o.status_orcamento, 
            o.data_solicitacao, 
            o.data_conclusao, 
            u.nome_usuario AS nome_cliente
        FROM orcamento o
        LEFT JOIN usuarios u ON o.usuario_id = u.id
        WHERE o.id = $id";

$result = $conexao->query($sql);

if (!$result || $result->num_rows === 0) {
    die("<div style='text-align:center; color:red; margin-top:30px;'>Orçamento não encontrado.</div>");
}

$orc = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Orçamento | Painel EcoConecta</title>
    <link rel="stylesheet" href="style-editar_orcamento.css">
    <link rel="icon" href="img/logoecto(semcorte).jpg">
    <script src="https://kit.fontawesome.com/20745541bf.js" crossorigin="anonymous"></script>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            margin: 0;
            background: #f4f9f4;
            color: #333;
        }
        .container {
            max-width: 850px;
            margin: 60px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            padding: 40px;
        }
        h1 {
            text-align: center;
            color: #1b5e20;
        }
        form {
            margin-top: 20px;
        }
        label {
            font-weight: 600;
            color: #2e7d32;
            display: block;
            margin-top: 15px;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 0.95em;
            outline: none;
        }
        textarea {
            resize: none;
            height: 100px;
        }
        .btn-salvar {
            background-color: #2e7d32;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
            margin-top: 25px;
            width: 100%;
            transition: 0.3s;
        }
        .btn-salvar:hover {
            background-color: #256428;
        }
        .success, .error {
            padding: 12px;
            border-radius: 8px;
            margin: 10px 0;
            text-align: center;
        }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        .info {
            background: #f1f8e9;
            border-left: 5px solid #81c784;
            padding: 15px;
            margin-top: 20px;
            border-radius: 6px;
        }
        a.voltar {
            text-decoration: none;
            color: #2e7d32;
            font-weight: bold;
            display: inline-block;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1><i class="fa-solid fa-pen-to-square"></i> Editar Orçamento</h1>

    <?= $mensagem ?>

    <div class="info">
        <p><strong>Cliente:</strong> <?= htmlspecialchars($orc['nome_cliente'] ?? $orc['nome']) ?></p>
        <p><strong>E-mail:</strong> <?= htmlspecialchars($orc['email']) ?></p>
        <p><strong>Telefone:</strong> <?= htmlspecialchars($orc['telefone']) ?></p>
        <p><strong>Serviço:</strong> <?= htmlspecialchars($orc['servico']) ?></p>
        <p><strong>Descrição:</strong> <?= nl2br(htmlspecialchars($orc['descricao'])) ?></p>
        <p><strong>Data de Solicitação:</strong> <?= date('d/m/Y H:i', strtotime($orc['data_solicitacao'])) ?></p>
        <?php if ($orc['data_conclusao']): ?>
            <p><strong>Data de Conclusão:</strong> <?= date('d/m/Y H:i', strtotime($orc['data_conclusao'])) ?></p>
        <?php endif; ?>
    </div>

    <form method="POST">
        <label for="status_orcamento">Status do Orçamento:</label>
        <select name="status_orcamento" id="status_orcamento" required>
            <?php
            $status_opcoes = ['solicitado', 'em_analise', 'aprovado', 'rejeitado', 'concluido'];
            foreach ($status_opcoes as $status_op):
                $selected = ($orc['status_orcamento'] === $status_op) ? 'selected' : '';
                echo "<option value='$status_op' $selected>" . ucfirst(str_replace('_', ' ', $status_op)) . "</option>";
            endforeach;
            ?>
        </select>

        <label for="orcamento">Valor do Orçamento (R$):</label>
        <input type="number" name="orcamento" id="orcamento" min="0" step="0.01"
               value="<?= htmlspecialchars($orc['orcamento']) ?>">

        <button type="submit" class="btn-salvar">Salvar Alterações</button>
    </form>

    <a href="admin_orcamentos.php" class="voltar"><i class="fa-solid fa-arrow-left"></i> Voltar</a>
</div>

</body>
</html>
