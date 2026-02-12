<?php
session_start();
include("conexao.php");

// Garante login
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit();
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario_id = $_SESSION['usuario_id'];
    $tipo = $_POST['tipo']; // coleta ou servico
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $descricao = trim($_POST['descricao']);
    $orcamento = isset($_POST['orcamento']) ? trim($_POST['orcamento']) : null;
    $status_orcamento = 'Pendente';
    $data_solicitacao = date('Y-m-d H:i:s');

    $servico = ($tipo === "servico") ? trim($_POST['servico']) : "Coleta de Material";
    $material = ($tipo === "coleta") ? trim($_POST['material']) : null;
    $quantidade = ($tipo === "coleta") ? trim($_POST['quantidade']) : null;
    $local = ($tipo === "coleta") ? trim($_POST['local']) : null;

    $sql = "INSERT INTO orcamento (usuario_id, tipo, nome, email, telefone, servico, material, quantidade, local, descricao, orcamento, status_orcamento, data_solicitacao)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param(
        "issssssssssss",
        $usuario_id,
        $tipo,
        $nome,
        $email,
        $telefone,
        $servico,
        $material,
        $quantidade,
        $local,
        $descricao,
        $orcamento,
        $status_orcamento,
        $data_solicitacao
    );

    if ($stmt->execute()) {
        $mensagem = "<div class='success'>🌱 Sua solicitação foi enviada com sucesso! Entraremos em contato em breve.</div>";
    } else {
        $mensagem = "<div class='error'>Erro ao salvar solicitação. Tente novamente mais tarde.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Orçamento - EcoConecta</title>
<link rel="icon" href="img/logoecto(semcorte).jpg">
<script src="https://kit.fontawesome.com/20745541bf.js" crossorigin="anonymous"></script>
<style>
/* =============================
   🌿 ESTILO GERAL
============================= */
:root {
  --verde-escuro: #145a32;
  --verde-claro: #1d976c;
  --verde-pastel: #e8f5e9;
  --branco: #fff;
  --sombra: rgba(0, 0, 0, 0.2);
  --transicao: 0.3s ease;
}

* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: "Poppins", "Segoe UI", sans-serif;
}

body {
  background: linear-gradient(rgba(0, 0, 0, 0.35), rgba(0, 0, 0, 0.35)),
              url('./img/cadastro.fundo.png') center/cover no-repeat fixed;
  color: #333;
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

/* =============================
   HEADER
============================= */
header {
  background: linear-gradient(90deg, var(--verde-escuro), var(--verde-claro));
  padding: 18px 35px;
  color: var(--branco);
  display: flex;
  align-items: center;
  justify-content: space-between;
  box-shadow: 0 4px 10px var(--sombra);
}

header img {
  height: 55px;
  transition: transform var(--transicao);
}

header img:hover {
  transform: scale(1.05);
}

/* =============================
   CONTEÚDO PRINCIPAL
============================= */
main {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: flex-start;
  padding: 50px 20px;
}

.container {
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(5px);
  border-radius: 16px;
  box-shadow: 0 6px 20px var(--sombra);
  padding: 40px 50px;
  max-width: 700px;
  width: 100%;
  animation: fadeIn 0.6s ease;
}

h1 {
  color: var(--verde-escuro);
  font-size: 2em;
  text-align: center;
  margin-bottom: 10px;
}

.intro {
  color: #555;
  text-align: center;
  margin-bottom: 25px;
  line-height: 1.5;
}

/* =============================
   BOTÕES DE TIPO
============================= */
.tipo-container {
  display: flex;
  justify-content: center;
  gap: 10px;
  margin-bottom: 25px;
  flex-wrap: wrap;
}

.btn-tipo {
  background: var(--verde-pastel);
  border: 2px solid var(--verde-escuro);
  color: var(--verde-escuro);
  font-weight: 600;
  padding: 10px 18px;
  border-radius: 8px;
  cursor: pointer;
  transition: var(--transicao);
}

.btn-tipo.ativo,
.btn-tipo:hover {
  background: var(--verde-claro);
  color: var(--branco);
}

/* =============================
   FORMULÁRIOS
============================= */
.formulario {
  display: none;
  flex-direction: column;
  gap: 15px;
}

.formulario.ativo {
  display: flex;
}

label {
  font-weight: 600;
  color: #333;
  margin-bottom: 3px;
}

input, select, textarea {
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 0.95em;
}

textarea {
  resize: none;
}

.btn-enviar {
  background: linear-gradient(135deg, var(--verde-claro), var(--verde-escuro));
  color: var(--branco);
  font-weight: 600;
  padding: 12px;
  border-radius: 8px;
  cursor: pointer;
  border: none;
  transition: var(--transicao);
}

.btn-enviar:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 12px rgba(0, 0, 0, 0.25);
}

/* =============================
   MENSAGENS
============================= */
.success, .error {
  text-align: center;
  padding: 12px;
  border-radius: 10px;
  margin-bottom: 15px;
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

/* =============================
   BOTÃO VOLTAR
============================= */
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
  transition: var(--transicao);
}

.btn-voltar:hover {
  background-color: var(--verde-escuro);
  color: white;
  transform: translateY(-2px);
}

.btn-voltar i {
  margin-right: 6px;
}

/* =============================
   FOOTER
============================= */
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
</style>
</head>
<body>

<header>
  <a href="bemvindo.php"><img src="img/logoecto(comcorte).png" alt="Logo EcoConecta"></a>
</header>

<main>
  <div class="container">
    <h1>Solicite seu orçamento 🌿</h1>
    <p class="intro">Escolha abaixo o tipo de solicitação que deseja realizar:</p>

    <div class="tipo-container">
      <button id="btn-servico" class="btn-tipo">🌱 Quero contratar a EcoConecta</button>
    </div>

    <?= $mensagem ?>

    <!-- Formulário Coleta -->
    <form action="orcamento.php" method="POST" id="form-coleta" class="formulario ativo">
      <input type="hidden" name="tipo" value="coleta">

      <label>Nome:</label>
      <input type="text" name="nome" required>

      <label>E-mail:</label>
      <input type="email" name="email" required>

      <label>Telefone:</label>
      <input type="tel" name="telefone">

      <label>Tipo de material reciclável:</label>
      <select name="material" required>
        <option value="">Selecione...</option>
        <option value="Plástico">Plástico</option>
        <option value="Papel / Papelão">Papel / Papelão</option>
        <option value="Metal">Metal</option>
        <option value="Vidro">Vidro</option>
        <option value="Eletrônicos">Eletrônicos</option>
        <option value="Outros">Outros</option>
      </select>

      <label>Quantidade estimada:</label>
      <input type="text" name="quantidade" placeholder="Ex: 10kg, 3 caixas..." required>

      <label>Local de coleta:</label>
      <input type="text" name="local" placeholder="Rua, bairro, cidade" required>

      <label>Descrição (opcional):</label>
      <textarea name="descricao" rows="4"></textarea>

      <button type="submit" class="btn-enviar"><i class="fa-solid fa-paper-plane"></i> Enviar Solicitação</button>
    </form>

    <!-- Formulário Serviço -->
    <form action="orcamento.php" method="POST" id="form-servico" class="formulario">
      <input type="hidden" name="tipo" value="servico">

      <label>Nome:</label>
      <input type="text" name="nome" required>

      <label>E-mail:</label>
      <input type="email" name="email" required>

      <label>Telefone:</label>
      <input type="tel" name="telefone">

      <label>Serviço desejado:</label>
      <select name="servico" required>
        <option value="">Selecione...</option>
        <option value="Coleta Recorrente">Coleta Recorrente</option>
        <option value="Consultoria Ambiental">Consultoria Ambiental</option>
        <option value="Logística Reversa">Logística Reversa</option>
        <option value="Educação Ambiental">Educação Ambiental</option>
        <option value="Outro">Outro</option>
      </select>

      <label>Descrição:</label>
      <textarea name="descricao" rows="4" placeholder="Descreva o serviço desejado..."></textarea>

      <label>Orçamento estimado (opcional):</label>
      <input type="number" name="orcamento" step="0.01" placeholder="Ex: 500.00">

      <button type="submit" class="btn-enviar"><i class="fa-solid fa-seedling"></i> Solicitar Orçamento</button>
    </form>

    <div class="voltar-container">
      <button class="btn-voltar" onclick="window.history.back()">
        <i class="fa-solid fa-arrow-left"></i> Voltar
      </button>
    </div>
  </div>
</main>

<footer>
  © <?= date('Y'); ?> EcoConecta - Cuidando do planeta com você 🌎
</footer>

<script>
const btnColeta = document.getElementById("btn-coleta");
const btnServico = document.getElementById("btn-servico");
const formColeta = document.getElementById("form-coleta");
const formServico = document.getElementById("form-servico");

btnColeta.addEventListener("click", () => {
  btnColeta.classList.add("ativo");
  btnServico.classList.remove("ativo");
  formColeta.classList.add("ativo");
  formServico.classList.remove("ativo");
});

btnServico.addEventListener("click", () => {
  btnServico.classList.add("ativo");
  btnColeta.classList.remove("ativo");
  formServico.classList.add("ativo");
  formColeta.classList.remove("ativo");
});
</script>

</body>
</html>
