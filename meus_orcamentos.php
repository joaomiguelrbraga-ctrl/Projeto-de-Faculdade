<?php
session_start();
include("conexao.php");

// Verifica login do cliente
if (!isset($_SESSION['logado']) || $_SESSION['perfil'] !== 'cliente') {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$nome_usuario = $_SESSION['usuario_nome'] ?? 'Usuário';

// Busca orçamentos do cliente
$sql = "SELECT id, tipo, servico, material, quantidade, local, descricao, orcamento, status_orcamento, data_solicitacao, data_conclusao
        FROM orcamento
        WHERE usuario_id = ?
        ORDER BY data_solicitacao DESC";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Meus Orçamentos - EcoConecta</title>
<link rel="icon" href="img/logoecto(semcorte).jpg">
<script src="https://kit.fontawesome.com/20745541bf.js" crossorigin="anonymous"></script>
<style>
:root {
  --verde-escuro: #145a32;
  --verde-claro: #1d976c;
  --verde-pastel: #e8f5e9;
  --branco: #fff;
  --sombra: rgba(0, 0, 0, 0.15);
}

* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: "Poppins", "Segoe UI", sans-serif;
}

body {
  background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
              url('./img/cadastro.fundo.png') center/cover fixed;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  color: #333;
}

/* HEADER */
header {
  background: linear-gradient(90deg, var(--verde-escuro), var(--verde-claro));
  color: var(--branco);
  padding: 18px 35px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 3px 10px var(--sombra);
}

header h1 {
  font-size: 1.8em;
  letter-spacing: 1px;
}

header .user {
  display: flex;
  align-items: center;
  gap: 8px;
}

header .user i {
  font-size: 1.3em;
}

/* CONTEÚDO PRINCIPAL */
main {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 50px 20px;
}

.container {
  background: rgba(255,255,255,0.95);
  border-radius: 16px;
  box-shadow: 0 6px 20px var(--sombra);
  padding: 35px 45px;
  max-width: 900px;
  width: 100%;
  animation: fadeIn 0.6s ease;
}

h2 {
  text-align: center;
  color: var(--verde-escuro);
  margin-bottom: 25px;
}

table {
  width: 100%;
  border-collapse: collapse;
  border-radius: 10px;
  overflow: hidden;
  background: var(--branco);
  box-shadow: 0 3px 8px var(--sombra);
}

th, td {
  padding: 12px 15px;
  text-align: left;
  border-bottom: 1px solid #eee;
}

th {
  background: var(--verde-escuro);
  color: var(--branco);
  font-weight: 600;
}

tr:hover {
  background: #f5f5f5;
}

/* STATUS */
.status {
  font-weight: 600;
  padding: 6px 10px;
  border-radius: 8px;
  text-align: center;
  display: inline-block;
}

.status.Pendente { background: #fff3cd; color: #856404; }
.status.Aprovado { background: #d4edda; color: #155724; }
.status.Rejeitado { background: #f8d7da; color: #721c24; }
.status.Concluido { background: #cce5ff; color: #004085; }
.status.Em_analise { background: #fff8e1; color: #8d6e63; }

/* BOTÃO VOLTAR */
.voltar-container {
  text-align: center;
  margin-top: 25px;
}

.btn-voltar {
  background-color: var(--verde-pastel);
  color: var(--verde-escuro);
  border: 2px solid var(--verde-escuro);
  border-radius: 8px;
  padding: 10px 20px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;
}

.btn-voltar:hover {
  background-color: var(--verde-escuro);
  color: var(--branco);
  transform: translateY(-2px);
}

/* FOOTER */
footer {
  background: var(--verde-escuro);
  color: var(--branco);
  text-align: center;
  padding: 15px 0;
  font-size: 0.9em;
  box-shadow: 0 -3px 10px var(--sombra);
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

@media (max-width: 700px) {
  th, td {
    font-size: 0.9em;
    padding: 10px;
  }
  .container {
    padding: 25px;
  }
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
    <h2>Meus Orçamentos</h2>

    <?php if ($result->num_rows > 0): ?>
    <table>
      <thead>
        <tr>
          <th>Meu ID</th>
          <th>Tipo</th>
          <th>Serviço / Material</th>
          <th>Data</th>
          <th>Status</th>
          <th>Valor (R$)</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()):
          $servico = $row['tipo'] === 'coleta' ? $row['material'] : $row['servico'];
          $valor = $row['orcamento'] ? number_format($row['orcamento'], 2, ',', '.') : '-';
          $status = ucfirst($row['status_orcamento']);
        ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= ucfirst($row['tipo']) ?></td>
          <td><?= htmlspecialchars($servico) ?></td>
          <td><?= date('d/m/Y H:i', strtotime($row['data_solicitacao'])) ?></td>
          <td><span class="status <?= $status ?>"><?= $status ?></span></td>
          <td><?= $valor ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <?php else: ?>
      <p style="text-align:center;">🌱 Nenhum orçamento encontrado.</p>
    <?php endif; ?>

    <div class="voltar-container">
      <button class="btn-voltar" onclick="window.location.href='bemvindo.php'">
        <i class="fa-solid fa-arrow-left"></i> Voltar
      </button>
    </div>
  </div>
</main>

<footer>
  © <?= date('Y'); ?> EcoConecta - Cuidando do planeta com você 🌎
</footer>

</body>
</html>
