<?php
session_start();
include("conexao.php");

$mensagem = "";

// Se o usuário estiver logado como cliente, pega o ID
$usuario_id = $_SESSION['usuario_id'] ?? null;

// PROCESSAR O FORMULÁRIO
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $vaga = trim($_POST['vaga']);
    $mensagem_cand = trim($_POST['mensagem']);
    $curriculo_path = "";

    if (!$nome || !$email || !$vaga) {
        $mensagem = "<div class='alert error'>Preencha nome, e-mail e selecione a vaga.</div>";
    } else {

        // Upload do currículo
        if (!empty($_FILES['curriculo']['name'])) {

            $permitidos = [
                "application/pdf",
                "application/msword",
                "application/vnd.openxmlformats-officedocument.wordprocessingml.document"
            ];

            if (!in_array($_FILES["curriculo"]["type"], $permitidos)) {
                $mensagem = "<div class='alert error'>Envie apenas PDF, DOC ou DOCX.</div>";
            } else {

                if (!is_dir("curriculos")) mkdir("curriculos", 0777);

                $ext = pathinfo($_FILES["curriculo"]["name"], PATHINFO_EXTENSION);
                $novoNome = "CV_" . time() . "_" . rand(1000,9999) . "." . $ext;

                move_uploaded_file($_FILES["curriculo"]["tmp_name"], "curriculos/" . $novoNome);

                $curriculo_path = "curriculos/" . $novoNome;
            }
        }

        // Se tudo está ok → salvar
        if (!$mensagem) {
            $sql = $conexao->prepare("
                INSERT INTO candidaturas (usuario_id, nome, email, telefone, vaga, mensagem, curriculo, enviado_em)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ");

            $sql->bind_param("issssss",
                $usuario_id,
                $nome, $email, $telefone,
                $vaga, $mensagem_cand,
                $curriculo_path
            );

            $sql->execute();

            $mensagem = "<div class='alert success'>Candidatura enviada com sucesso! 🌿</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Trabalhe Conosco - EcoConecta</title>

<style>
/* ======= FUNDO VERDE ======= */
body {
    font-family: "Poppins", sans-serif;
    background: #dff5e4;
    margin: 0;
    padding: 30px 10px;
}

/* ===== CONTAINER ===== */
.container {
    max-width: 650px;
    margin: auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.12);
}

/* ===== CABEÇALHO ===== */
h1 {
    text-align: center;
    color: #1a6f46;
    margin-bottom: 20px;
}

/* ===== FORMULÁRIO ===== */
label {
    font-weight: bold;
    margin-top: 10px;
    display: block;
}

input, textarea, select {
    width: 100%;
    padding: 12px;
    border: 1px solid #cfd8dc;
    border-radius: 10px;
    margin-top: 5px;
    font-size: 15px;
}

textarea {
    resize: none;
}

button {
    width: 100%;
    background: #1a6f46;
    color: white;
    padding: 14px;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 18px;
    transition: .3s;
}

button:hover {
    background: #145a32;
    transform: translateY(-2px);
}

/* ===== MENSAGENS ===== */
.alert {
    padding: 14px;
    border-radius: 10px;
    margin-bottom: 15px;
    text-align: center;
    font-weight: bold;
}

.alert.error {
    background: #ffebee;
    color: #c62828;
}

.alert.success {
    background: #e8f5e9;
    color: #2e7d32;
}

/* ===== BOTÃO VOLTAR ===== */
.voltar-box {
    margin-top: 22px;
    text-align: center;
}

.btn-voltar {
    background: #4fa96d;
    color: #fff;
    padding: 12px 22px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: bold;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    transition: 0.3s;
}

.btn-voltar:hover {
    background: #388e3c;
    transform: translateY(-3px);
}
</style>

</head>
<body>

<div class="container">
    <h1>Trabalhe Conosco 🌿</h1>

    <?= $mensagem ?>

    <form method="post" enctype="multipart/form-data">

        <label>Nome Completo *</label>
        <input type="text" name="nome" required>

        <label>E-mail *</label>
        <input type="email" name="email" required>

        <label>Telefone</label>
        <input type="text" name="telefone">

        <label>Vaga *</label>
        <select name="vaga" required>
            <option value="">Selecione...</option>
            <option>Coletor</option>
            <option>Assistente de Logística</option>
            <option>Analista Administrativo</option>
            <option>Engenheiro Ambiental</option>
            <option>Auxiliar de Triagem</option>
            <option>Técnico em Logística Reversa</option>
            <option>Analista de Sustentabilidade</option>
        </select>

        <label>Mensagem / Experiência</label>
        <textarea name="mensagem" rows="4"></textarea>

        <label>Currículo (PDF/DOC/DOCX)</label>
        <input type="file" name="curriculo">

        <button type="submit">Enviar Candidatura</button>

        <div class="voltar-box">
            <a class="btn-voltar" href="bemvindo.php">← Voltar</a>
        </div>

    </form>
</div>

</body>
</html>
