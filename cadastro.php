<?php
// Arquivo: cadastro.php

include("conexao.php");

// Em produção, desative relatórios de erro detalhados
mysqli_report(MYSQLI_REPORT_OFF);

$erros = [];
$sucesso = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- Recebendo e limpando dados ---
    $nome_usuario   = trim($_POST['login'] ?? '');
    $data_nascimento = $_POST['data_nascimento'] ?? '';
    $genero         = $_POST['genero'] ?? '';
    $nome_materno   = trim($_POST['nome_materno'] ?? '');
    $cpf            = trim($_POST['cpf'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $telefone       = trim($_POST['telefone'] ?? '');
    $telefone_fixo  = trim($_POST['telefone_fixo'] ?? '');
    $cep            = trim($_POST['cep'] ?? '');
    $cidade         = trim($_POST['cidade'] ?? '');
    $bairro         = trim($_POST['bairro'] ?? '');
    $rua            = trim($_POST['logradouro'] ?? '');
    $numero         = trim($_POST['numero'] ?? '');
    $complemento    = trim($_POST['complemento'] ?? '');
    $uf             = trim($_POST['uf'] ?? '');
    $estado         = trim($_POST['estado'] ?? '');
    $login          = trim($_POST['login'] ?? '');
    $senha          = $_POST['senha'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';

    // --- Validações básicas ---
    if ($senha !== $confirmar_senha) {
        $erros[] = "❌ As senhas não coincidem.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "❌ E-mail inválido.";
    }

    if (empty($nome_usuario) || empty($cpf) || empty($email) || empty($login)) {
        $erros[] = "❌ Preencha todos os campos obrigatórios.";
    }

    if (!preg_match("/^[0-9]{11}$/", $cpf)) {
        $erros[] = "❌ CPF deve conter exatamente 11 números (somente dígitos).";
    }

    if (!empty($cep) && !preg_match("/^[0-9]{8}$/", $cep)) {
        $erros[] = "❌ CEP deve conter 8 dígitos numéricos.";
    }

    // --- Validação da senha (força e complexidade) ---
    $tipos = 0;
    if (preg_match('/[A-Z]/', $senha)) $tipos++; // maiúsculas
    if (preg_match('/[a-z]/', $senha)) $tipos++; // minúsculas
    if (preg_match('/[0-9]/', $senha)) $tipos++; // números
    if (preg_match('/[^A-Za-z0-9]/', $senha)) $tipos++; // especiais

    if (strlen($senha) < 6) {
        $erros[] = "❌ A senha deve conter pelo menos 6 caracteres.";
    } elseif ($tipos < 3) {
        $erros[] = "❌ A senha deve conter ao menos 3 dos 4 tipos: letras maiúsculas, minúsculas, números e caracteres especiais.";
    }

    // --- Verificações no banco ---
    if (empty($erros)) {
        // E-mail
        $stmt = $conexao->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $erros[] = "❌ Este e-mail já está cadastrado.";
        }
        $stmt->close();

        // CPF
        $stmt = $conexao->prepare("SELECT id FROM usuarios WHERE cpf = ?");
        $stmt->bind_param("s", $cpf);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $erros[] = "❌ Este CPF já está cadastrado.";
        }
        $stmt->close();

        // Login
        $stmt = $conexao->prepare("SELECT id FROM usuarios WHERE login = ?");
        $stmt->bind_param("s", $login);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $erros[] = "❌ Já existe um usuário com este login.";
        }
        $stmt->close();
    }

    // --- Inserção no banco ---
    if (empty($erros)) {
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (
            nome_usuario, data_nascimento, genero, nome_materno, cpf, email,
            telefone, telefone_fixo, cep, cidade, bairro, rua, numero,
            complemento, uf, estado, login, senha, data_cadastro, ultimo_login
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NULL)";

        $stmt = $conexao->prepare($sql);
        $stmt->bind_param(
            "ssssssssssssssssss",
            $nome_usuario,
            $data_nascimento,
            $genero,
            $nome_materno,
            $cpf,
            $email,
            $telefone,
            $telefone_fixo,
            $cep,
            $cidade,
            $bairro,
            $rua,
            $numero,
            $complemento,
            $uf,
            $estado,
            $login,
            $senha_hash
        );

        if ($stmt->execute()) {
            $sucesso = "✅ Cadastro realizado com sucesso!";
            $_POST = array();
        } else {
            $erros[] = "❌ Erro ao cadastrar. Tente novamente.";
        }

        $stmt->close();
    }

    if (isset($conexao)) {
        $conexao->close();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro EcoConecta</title>
    <link rel="stylesheet" href="css/style-cadastro.css">
    <style>
        .mensagem-erro {
            color: red;
            background-color: #ffe0e0;
            border: 1px solid red;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .mensagem-sucesso {
            color: green;
            background-color: #e0ffe0;
            border: 1px solid green;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
     <header>
        <h1><a href="index.php" style="color:white; text-decoration:none;">EcoConecta</a></h1>
    </header>
    <main>
        <div class="form-container">
            <?php if ($sucesso): ?>
                <p class="mensagem-sucesso"><?php echo $sucesso; ?></p>
            <?php elseif (!empty($erros)): ?>
                <?php foreach ($erros as $erro): ?>
                    <p class="mensagem-erro"><?php echo $erro; ?></p>
                <?php endforeach; ?>
            <?php endif; ?>

            <h2>Cadastro</h2>
            <form action="cadastro.php" method="post">
                <label for="nome_usuario">Nome completo</label>
                <input type="text" name="nome_usuario" id="nome_usuario" value="<?php echo htmlspecialchars($_POST['nome_usuario'] ?? ''); ?>" required>

                <label for="data_nascimento">Data de nascimento</label>
                <input type="date" name="data_nascimento" id="data_nascimento" value="<?php echo htmlspecialchars($_POST['data_nascimento'] ?? ''); ?>" required>

                <label for="genero">Gênero</label>
                <select name="genero" id="genero" required>
                    <option value="">Selecione...</option>
                    <option value="masculino" <?php echo (($_POST['genero'] ?? '') === 'masculino') ? 'selected' : ''; ?>>Masculino</option>
                    <option value="feminino" <?php echo (($_POST['genero'] ?? '') === 'feminino') ? 'selected' : ''; ?>>Feminino</option>
                    <option value="outro" <?php echo (($_POST['genero'] ?? '') === 'outro') ? 'selected' : ''; ?>>Outro</option>
                </select>

                <label for="nome_materno">Nome materno</label>
                <input type="text" name="nome_materno" id="nome_materno" value="<?php echo htmlspecialchars($_POST['nome_materno'] ?? ''); ?>" required>

                <label for="cpf">CPF</label>
                <input type="text" name="cpf" id="cpf" value="<?php echo htmlspecialchars($_POST['cpf'] ?? ''); ?>" required>

                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>

                <label for="telefone">Telefone</label>
                <input type="tel" name="telefone" id="telefone" value="<?php echo htmlspecialchars($_POST['telefone'] ?? ''); ?>">

                <label for="telefone_fixo">Telefone fixo</label>
                <input type="tel" name="telefone_fixo" id="telefone_fixo" value="<?php echo htmlspecialchars($_POST['telefone_fixo'] ?? ''); ?>">

                <h3>Endereço</h3>

                <label for="cep">CEP</label>
                <input type="text" name="cep" id="cep" value="<?php echo htmlspecialchars($_POST['cep'] ?? ''); ?>" required>

                <label for="cidade">Cidade</label>
                <input type="text" name="cidade" id="cidade" value="<?php echo htmlspecialchars($_POST['cidade'] ?? ''); ?>" required>

                <label for="bairro">Bairro</label>
                <input type="text" name="bairro" id="bairro" value="<?php echo htmlspecialchars($_POST['bairro'] ?? ''); ?>" required>

                <label for="logradouro">Rua</label>
                <input type="text" name="logradouro" id="logradouro" value="<?php echo htmlspecialchars($_POST['logradouro'] ?? ''); ?>" required>

                <label for="numero">Número</label>
                <input type="text" name="numero" id="numero" value="<?php echo htmlspecialchars($_POST['numero'] ?? ''); ?>" required>

                <label for="complemento">Complemento</label>
                <input type="text" name="complemento" id="complemento" value="<?php echo htmlspecialchars($_POST['complemento'] ?? ''); ?>">

                <label for="uf">UF</label>
                <input type="text" name="uf" id="uf" maxlength="2" value="<?php echo htmlspecialchars($_POST['uf'] ?? ''); ?>" required>

                <label for="estado">Estado</label>
                <input type="text" name="estado" id="estado" value="<?php echo htmlspecialchars($_POST['estado'] ?? ''); ?>" required>

                <label for="login">Usuário (login)</label>
                <input type="text" name="login" id="login" value="<?php echo htmlspecialchars($_POST['login'] ?? ''); ?>" required>

                <label for="senha">Senha</label>
                <input type="password" name="senha" id="senha" required>

                <label for="confirmar_senha">Confirmar Senha</label>
                <input type="password" name="confirmar_senha" id="confirmar_senha" required>

                <input type="submit" value="Cadastrar">
            </form>
            <p>Já tem conta? Faça então o  <a href="login.php">login</a></p>

        </div>
    </main>
 <script>
    document.addEventListener("DOMContentLoaded", function() {
        // CORRIGIDO: ID do CEP para minúsculo
        const cepInput = document.getElementById('cep');

        cepInput.addEventListener('blur', function () {
            let cep = this.value.replace(/\D/g, ''); // só números

            if (cep.length === 8) {
                fetch(`https://viacep.com.br/ws/${cep}/json/`)
                    .then(response => response.json())
                    .then(data => {
                        if (!data.erro) {
                            document.getElementById('logradouro').value = data.logradouro || "";
                            document.getElementById('bairro').value = data.bairro || "";
                            document.getElementById('cidade').value = data.localidade || "";
                            document.getElementById('uf').value = data.uf || "";
                            document.getElementById('estado').value = data.uf || "";
                        } else {
                            alert("CEP não encontrado!");
                        }
                    })
                    .catch(error => console.error('Erro ao buscar o CEP:', error));
            }
        });
    });
    </script>
    </body>
</html>