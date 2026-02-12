<?php
session_start();
include("conexao.php");

// Verifica se há email armazenado (login 2FA ou reset)
$email = $_SESSION['2fa_email'] ?? $_SESSION['reset_email'] ?? null;

if (!$email) {
    header("Location: login.php");
    exit();
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $codigo = trim($_POST['codigo'] ?? '');

    // Busca código e expiração (COLUNAS CORRETAS)
    $sql = "SELECT 
                id, 
                nome_usuario, 
                perfil, 
                two_fa_code, 
                two_fa_expiry
            FROM usuarios
            WHERE email = ?
            LIMIT 1";

    $stmt = $conexao->prepare($sql);
    if (!$stmt) {
        die("Erro no SELECT 2FA: " . $conexao->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {

        $stmt->bind_result(
            $id,
            $nome_usuario,
            $perfil,
            $codigo_bd,
            $expiracao
        );
        $stmt->fetch();

        // Validação do código
        if (
            !empty($codigo_bd) &&
            hash_equals($codigo_bd, $codigo) &&
            time() <= strtotime($expiracao)
        ) {

            // Limpa código após uso
            $sql_clear = "UPDATE usuarios 
                          SET two_fa_code = NULL, two_fa_expiry = NULL 
                          WHERE email = ?";

            $stmt_clear = $conexao->prepare($sql_clear);
            if (!$stmt_clear) {
                die("Erro ao limpar 2FA: " . $conexao->error);
            }

            $stmt_clear->bind_param("s", $email);
            $stmt_clear->execute();

            // Fluxo de RESET DE SENHA
            if (isset($_SESSION['reset_email'])) {
                unset($_SESSION['2fa_email']);
                header("Location: nova_senha.php");
                exit();
            }

            // Fluxo de LOGIN NORMAL
            $_SESSION['logado'] = true;
            $_SESSION['usuario_id'] = $id;
            $_SESSION['id'] = $id; // compatibilidade
            $_SESSION['usuario_nome'] = $nome_usuario;
            $_SESSION['usuario_email'] = $email;
            $_SESSION['perfil'] = $perfil;

            unset($_SESSION['2fa_email']);
            session_write_close();

            // Redirecionamento por perfil
            if ($perfil === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: bemvindo.php");
            }
            exit();

        } else {
            $mensagem = "❌ Código incorreto ou expirado.";
        }

    } else {
        $mensagem = "❌ Usuário não encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificação de Dois Fatores</title>
    <link rel="stylesheet" href="css/style-verificar_codigo.css">
    <link rel="icon" href="img/logoecto(semcorte).jpg">
</head>
<body>
    <header>
        <h1>EcoConecta</h1>
    </header>

    <main>
        <div class="form-container">
            <h2>Verificação em Duas Etapas</h2>

            <?php if (!empty($mensagem)): ?>
                <p class="<?= (strpos($mensagem, '❌') !== false) ? 'mensagem-erro' : 'mensagem-sucesso'; ?>">
                    <?= htmlspecialchars($mensagem); ?>
                </p>
            <?php endif; ?>

            <form method="POST">
                <label for="codigo">Digite o código recebido</label>
                <input type="text" id="codigo" name="codigo" maxlength="6" placeholder="______" required>
                <input type="submit" value="Verificar">
            </form>

            <a href="login.php">Voltar ao login</a>
        </div>
    </main>
</body>
</html>
