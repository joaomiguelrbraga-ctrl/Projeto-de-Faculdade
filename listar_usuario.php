<?php
// INÍCIO: Verificação de Sessão e Perfil (RBAC)
session_start();

// 1. Inclui a conexão com o banco
include("conexao.php");

// 2. Garante que o usuário esteja logado
if (!isset($_SESSION['usuario_perfil'])) {
    header("Location: index.php"); // Redireciona para o login/página inicial
    exit;
}

// 3. Garante que o usuário logado é um ADMINISTRADOR
$is_admin = ($_SESSION['usuario_perfil'] === 'admin');
if (!$is_admin) {
    // Redireciona Clientes para o painel deles ou mostra Acesso Negado
    header("Location: cliente_dashboard.php"); 
    exit;
}
// FIM: Verificação de Sessão e Perfil

// Consulta SQL: Note que agora o 'perfil' será buscado também.
$sql = "SELECT id, nome_usuario, email, perfil FROM usuarios ORDER BY id DESC";
$result = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuários - EcoConecta (ADMIN)</title>
    
    <link rel="stylesheet" href="style-login.css">
    
    <style>
        /* Ajusta o 'main' para ocupar toda a altura sem o header */
        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 0;
        }
        
        /* Aumenta a largura do contêiner para caber a tabela */
        .form-container.listagem {
            width: 90%; /* Aumentado para caber a coluna 'Perfil' */
            max-width: 1000px; 
        }
        
        /* Estilos da Tabela */
        .tabela-usuarios {
            width: 100%;
            border-collapse: collapse; 
            margin-top: 20px;
        }

        .tabela-usuarios th, .tabela-usuarios td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .tabela-usuarios th {
            background-color: #f8f8f8;
            color: #333;
            font-weight: bold;
        }

        .tabela-usuarios tr:hover {
            background-color: #f9f9f9;
        }
        
        /* Estilos dos botões de Ação para seguir o padrão do submit do login */
        .botao {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            text-align: center;
            margin-right: 5px;
            transition: 0.3s ease;
        }

        .botao.editar {
            background-color: #119928; /* Verde */
            color: white;
        }

        .botao.excluir {
            background-color: #d3491f; /* Laranja/Vermelho */
            color: white;
        }
        
        .botoes-rodape {
            margin-top: 20px;
            text-align: right;
        }

        /* Ajuste do Título H2 para centralizar */
        .form-container h2 {
            text-align: center;
        }
    </style>
</head>
<body>
    <header>
        <h1><a href="admin_dashboard.php" style="color:white; text-decoration:none;">Painel Admin EcoConecta</a></h1>
        <a href="logout.php" style="color:white; margin-left: 20px;">Sair</a>
    </header>

    <main class="container">
        
        <div class="form-container listagem"> 
            
            <h2>Gerenciamento de Usuários (Admin)</h2>

            <?php if ($result->num_rows > 0): ?>
            
            <table class="tabela-usuarios">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Perfil</th> 
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['nome_usuario']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['perfil']) ?></td>
                        <td>
                            <a class="botao editar" href="editar_usuario.php?id=<?= $row['id'] ?>">Editar</a>
                            
                            <?php if ($row['id'] != $_SESSION['usuario_id']): ?>
                               <a class="botao excluir" href="delete_usuario.php?id=<?= $row['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir este usuário?')">Excluir</a>
                            <?php else: ?>
                                <span style="color: #d3491f; font-weight: bold;">(Você)</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <?php else: ?>
                <p style="text-align:center;">Nenhum usuário cadastrado ainda.</p>
            <?php endif; ?>

            <div class="botoes-rodape">
                <a class="botao editar" href="cadastro.php">+ Novo Cadastro</a>
            </div>

        </div> </main>

    </body>
</html>