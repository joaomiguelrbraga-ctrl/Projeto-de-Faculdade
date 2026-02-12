<?php
include("conexao.php");
session_start();

if (!isset($_SESSION["reset_email"])) {
    header("Location: reset_senha.php");
    exit();
}

$email = $_SESSION["reset_email"];
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nova_senha = trim($_POST["nova_senha"]);
    $confirmar_senha = trim($_POST["confirmar_senha"]);

    if ($nova_senha !== $confirmar_senha) {
        $mensagem = "❌ As senhas não coincidem.";
    } elseif (strlen($nova_senha) < 6) {
        $mensagem = "⚠️ A senha deve ter pelo menos 6 caracteres.";
    } else {
        // Criptografa a senha (recomendado usar password_hash)
        $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);

        $sql = "UPDATE usuarios SET senha = ?, 2fa_code = NULL, 2fa_expiry = NULL WHERE email = ?";
        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("ss", $senha_hash, $email);

        if ($stmt->execute()) {
            $mensagem = "✅ Senha atualizada com sucesso! Você será redirecionado para o login...";
            unset($_SESSION["reset_email"]);
            header("refresh:2;url=login.php");
        } else {
            $mensagem = "❌ Erro ao atualizar a senha. Tente novamente.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Senha - EcoConecta</title>
    <link rel="stylesheet" href="css/style-nova_senha.css">
    <link rel="icon" href="img/logoecto(semcorte).jpg">
</head>
<body>
    <header>
        <h1>EcoConecta</h1>
    </header>

    <main>
        <div class="form-container">
            <h2>Definir Nova Senha</h2>

            <?php if (!empty($mensagem)): ?>
                <p class="<?= (strpos($mensagem, '✅') !== false) ? 'mensagem-sucesso' : 'mensagem-erro'; ?>">
                    <?= htmlspecialchars($mensagem); ?>
                </p>
            <?php endif; ?>

            <form method="POST">
                <label for="nova_senha">Nova Senha</label>
                <input type="password" id="nova_senha" name="nova_senha" placeholder="Digite sua nova senha" required>

                <label for="confirmar_senha">Confirmar Senha</label>
                <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="Confirme sua nova senha" required>

                <input type="submit" value="Atualizar Senha">
            </form>

            <a href="login.php">Voltar ao login</a>
        </div>
    </main>
</body>
</html>
