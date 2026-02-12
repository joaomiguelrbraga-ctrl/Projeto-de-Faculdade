<?php
session_start();
include("conexao.php");

// ✅ Verifica se o usuário está logado e é cliente
if (!isset($_SESSION['logado']) || $_SESSION['perfil'] !== 'cliente') {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$nome_usuario = $_SESSION['usuario_nome'];
$email_usuario = $_SESSION['usuario_email'];

// Busca dados do usuário
$sql = "SELECT nome_usuario, email, telefone, cpf, cidade, bairro, rua, numero, complemento, estado, cep
        FROM usuarios WHERE id = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Meu Perfil - EcoConecta</title>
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
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", "Segoe UI", sans-serif;
}

body {
  background: linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.35)),
              url('./img/cadastro.fundo.png') center/cover fixed;
  display: flex;
  flex-direction: column;
  min-height: 100vh;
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
  box-shadow: 0 4px 10px var(--sombra);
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
  justify-content: center;
  align-items: flex-start;
  padding: 60px 20px;
}

.container {
  background: rgba(255,255,255,0.95);
  backdrop-filter: blur(5px);
  border-radius: 16px;
  box-shadow: 0 6px 20px var(--sombra);
  padding: 40px 50px;
  width: 100%;
  max-width: 700px;
  animation: fadeIn 0.6s ease;
}

h2 {
  color: var(--verde-escuro);
  text-align: center;
  margin-bottom: 25px;
}

.perfil-info {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 18px;
  margin-bottom: 30px;
}

.info-box {
  background: var(--verde-pastel);
  padding: 12px 15px;
  border-radius: 10px;
  border-left: 4px solid var(--verde-escuro);
}

.info-box strong {
  display: block;
  font-size: 0.9em;
  color: #145a32;
  margin-bottom: 4px;
}

.info-box span {
  font-weight: 600;
  color: #333;
}

/* BOTÕES */
.botoes {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 15px;
}

.botoes a {
  background: linear-gradient(135deg, var(--verde-claro), var(--verde-escuro));
  color: var(--branco);
  text-decoration: none;
  padding: 12px 20px;
  border-radius: 10px;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 8px;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.botoes a:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 10px var(--sombra);
}

.btn-voltar {
  background-color: var(--verde-pastel);
  color: var(--verde-escuro);
  border: 2px solid var(--verde-escuro);
}

.btn-voltar:hover {
  background-color: var(--verde-escuro);
  color: white;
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

/* ANIMAÇÃO */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

/* RESPONSIVO */
@media (max-width: 700px) {
  .perfil-info {
    grid-template-columns: 1fr;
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
    <h2>Meu Perfil</h2>

    <div class="perfil-info">
      <div class="info-box"><strong>Nome:</strong><span><?= htmlspecialchars($usuario['nome_usuario']); ?></span></div>
      <div class="info-box"><strong>Email:</strong><span><?= htmlspecialchars($usuario['email']); ?></span></div>
      <div class="info-box"><strong>Telefone:</strong><span><?= htmlspecialchars($usuario['telefone'] ?? 'Não informado'); ?></span></div>
      <div class="info-box"><strong>CPF:</strong><span><?= htmlspecialchars($usuario['cpf']); ?></span></div>
      <div class="info-box"><strong>Cidade:</strong><span><?= htmlspecialchars($usuario['cidade']); ?></span></div>
      <div class="info-box"><strong>Bairro:</strong><span><?= htmlspecialchars($usuario['bairro']); ?></span></div>
      <div class="info-box"><strong>Rua:</strong><span><?= htmlspecialchars($usuario['rua']); ?>, nº <?= htmlspecialchars($usuario['numero']); ?></span></div>
      <div class="info-box"><strong>CEP:</strong><span><?= htmlspecialchars($usuario['cep']); ?></span></div>
    </div>

    <div class="botoes">
      <!-- Agora com verificação de dois fatores -->
      <a href="verificar_edicao.php"><i class="fa-solid fa-shield-halved"></i> Editar Perfil com Verificação</a>
      <a href="bemvindo.php" class="btn-voltar"><i class="fa-solid fa-arrow-left"></i> Voltar</a>
    </div>
  </div>
</main>

<footer>
  © <?= date('Y'); ?> EcoConecta - Cuidando do planeta com você ♻️
</footer>

</body>
</html>
