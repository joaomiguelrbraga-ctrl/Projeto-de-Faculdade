<?php
session_start();
include("conexao.php");

// Verifica login do cliente
if (!isset($_SESSION['logado']) || $_SESSION['perfil'] !== 'cliente') {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$mensagem = "";

// Se o formulário for enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $cidade = trim($_POST['cidade']);
    $bairro = trim($_POST['bairro']);
    $rua = trim($_POST['rua']);
    $numero = trim($_POST['numero']);
    $complemento = trim($_POST['complemento']);
    $cep = trim($_POST['cep']);
    $estado = trim($_POST['estado']);

    $sql = "UPDATE usuarios 
            SET nome_usuario=?, email=?, telefone=?, cidade=?, bairro=?, rua=?, numero=?, complemento=?, cep=?, estado=?
            WHERE id=?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ssssssssssi", $nome, $email, $telefone, $cidade, $bairro, $rua, $numero, $complemento, $cep, $estado, $usuario_id);

    if ($stmt->execute()) {
        $mensagem = "<div class='success'>✅ Perfil atualizado com sucesso!</div>";
        $_SESSION['usuario_nome'] = $nome;
        $_SESSION['usuario_email'] = $email;
    } else {
        $mensagem = "<div class='error'>❌ Erro ao atualizar perfil. Tente novamente.</div>";
    }
}

// Busca dados atuais do usuário
$sql = "SELECT nome_usuario, email, telefone, cidade, bairro, rua, numero, complemento, estado, cep 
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
<title>Editar Perfil - EcoConecta</title>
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

/* CONTEÚDO */
main {
  flex: 1;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  padding: 60px 20px;
}

.container {
  background: rgba(255,255,255,0.95);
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

form {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 18px;
}

label {
  font-weight: 600;
  color: #145a32;
  margin-bottom: 3px;
  display: block;
}

input {
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #ccc;
  width: 100%;
  font-size: 0.95em;
}

input:focus {
  border-color: var(--verde-claro);
  outline: none;
  box-shadow: 0 0 4px rgba(29,151,108,0.4);
}

/* BOTÕES */
.botoes {
  grid-column: 1 / 3;
  display: flex;
  justify-content: center;
  gap: 15px;
  margin-top: 25px;
}

button, a {
  background: linear-gradient(135deg, var(--verde-claro), var(--verde-escuro));
  color: var(--branco);
  text-decoration: none;
  padding: 12px 20px;
  border-radius: 10px;
  font-weight: 600;
  border: none;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 8px;
  transition: transform 0.2s, box-shadow 0.2s;
}

button:hover, a:hover {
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

/* MENSAGENS */
.success, .error {
  text-align: center;
  padding: 12px;
  border-radius: 10px;
  margin-bottom: 20px;
  font-weight: 600;
}

.success {
  background: #d4edda;
  color: #155724;
  border-left: 5px solid #2e7d32;
}

.error {
  background: #f8d7da;
  color: #721c24;
  border-left: 5px solid #c62828;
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

/* RESPONSIVO */
@media (max-width: 700px) {
  form {
    grid-template-columns: 1fr;
  }
  .container {
    padding: 25px;
  }
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>

<header>
  <h1>EcoConecta 🌿</h1>
  <div class="user">
    <i class="fa-solid fa-user-circle"></i>
    <span><?= htmlspecialchars($_SESSION['usuario_nome']); ?></span>
  </div>
</header>

<main>
  <div class="container">
    <h2>Editar Perfil</h2>
    <?= $mensagem ?>

    <form method="POST">
      <div>
        <label>Nome:</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome_usuario']); ?>" required>
      </div>

      <div>
        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']); ?>" required>
      </div>

      <div>
        <label>Telefone:</label>
        <input type="text" name="telefone" value="<?= htmlspecialchars($usuario['telefone']); ?>">
      </div>

      <div>
        <label>Cidade:</label>
        <input type="text" name="cidade" value="<?= htmlspecialchars($usuario['cidade']); ?>" required>
      </div>

      <div>
        <label>Bairro:</label>
        <input type="text" name="bairro" value="<?= htmlspecialchars($usuario['bairro']); ?>" required>
      </div>

      <div>
        <label>Rua:</label>
        <input type="text" name="rua" value="<?= htmlspecialchars($usuario['rua']); ?>" required>
      </div>

      <div>
        <label>Número:</label>
        <input type="text" name="numero" value="<?= htmlspecialchars($usuario['numero']); ?>">
      </div>

      <div>
        <label>Complemento:</label>
        <input type="text" name="complemento" value="<?= htmlspecialchars($usuario['complemento']); ?>">
      </div>

      <div>
        <label>CEP:</label>
        <input type="text" name="cep" value="<?= htmlspecialchars($usuario['cep']); ?>">
      </div>

      <div>
        <label>Estado:</label>
        <input type="text" name="estado" value="<?= htmlspecialchars($usuario['estado']); ?>" maxlength="2" required>
      </div>

      <div class="botoes">
        <button type="submit"><i class="fa-solid fa-save"></i> Salvar Alterações</button>
        <a href="perfil.php" class="btn-voltar"><i class="fa-solid fa-arrow-left"></i> Voltar</a>
      </div>
    </form>
  </div>
</main>

<footer>
  © <?= date('Y'); ?> EcoConecta - Atualize seus dados e siga conectado à sustentabilidade 🌱
</footer>

</body>
</html>
