<?php
// admin_candidatura_detalhes.php
session_start();
include("conexao.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

// Proteção admin
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || ($_SESSION['perfil'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

$nome_admin = $_SESSION['usuario_nome'] ?? 'Administrador';

// Cria tabela de notas se necessário (idempotente)
$conexao->query("
    CREATE TABLE IF NOT EXISTS candidaturas_notas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        candidatura_id INT NOT NULL,
        autor VARCHAR(150) NOT NULL,
        nota TEXT NOT NULL,
        criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (candidatura_id) REFERENCES candidaturas(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

// Pega ID
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    echo "ID inválido.";
    exit;
}

// Carregar candidatura
$stmt = $conexao->prepare("SELECT * FROM candidaturas WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$c = $stmt->get_result()->fetch_assoc();

if (!$c) {
    echo "Candidatura não encontrada.";
    exit;
}

// POST — adicionar nota ou responder
$feedback = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Adicionar nota
    if (isset($_POST['acao']) && $_POST['acao'] === 'nota') {
        $nota  = trim($_POST['nota'] ?? '');
        $autor = $_SESSION['usuario_nome'] ?? 'admin';

        if ($nota !== '') {
            $stmtn = $conexao->prepare("
                INSERT INTO candidaturas_notas (candidatura_id, autor, nota)
                VALUES (?, ?, ?)
            ");
            $stmtn->bind_param("iss", $id, $autor, $nota);

            if ($stmtn->execute()) {
                $feedback = "<div class='success'>Nota salva.</div>";
            } else {
                $feedback = "<div class='error'>Erro ao salvar nota.</div>";
            }
        }
    }

    // Responder por e-mail
    if (isset($_POST['acao']) && $_POST['acao'] === 'responder') {
        $to      = $c['email'];
        $subject = trim($_POST['assunto'] ?? "Resposta — EcoConecta");
        $body    = trim($_POST['mensagem'] ?? "");

        $mail = new PHPMailer(true);

        try {
            // Config SMTP
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'ecoconecta09@gmail.com';
            $mail->Password   = 'wrby jtbg njay wuxe';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('no-reply@ecoconecta.com', 'EcoConecta');
            $mail->addAddress($to);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = nl2br(htmlspecialchars($body));
            $mail->AltBody = strip_tags($body);

            // Anexo opcional
            if (!empty($_FILES['anexo']['name'])) {
                $mail->addAttachment($_FILES['anexo']['tmp_name'], $_FILES['anexo']['name']);
            }

            $mail->send();
            $feedback = "<div class='success'>E-mail enviado para {$to}.</div>";

            // Nota automática
            $nota_auto = "E-mail enviado pelo admin ({$nome_admin}). Assunto: $subject";

            $stmtn = $conexao->prepare("
                INSERT INTO candidaturas_notas (candidatura_id, autor, nota)
                VALUES (?, ?, ?)
            ");
            $stmtn->bind_param("iss", $id, $nome_admin, $nota_auto);
            $stmtn->execute();

        } catch (Exception $e) {
            $feedback = "<div class='error'>Falha ao enviar e-mail: " . htmlspecialchars($mail->ErrorInfo) . "</div>";
        }
    }
}

// Carregar notas
$notes_res = $conexao->query("
    SELECT *
    FROM candidaturas_notas
    WHERE candidatura_id = " . intval($id) . "
    ORDER BY criado_em DESC
");
?>
<!doctype html>
    <html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Detalhes da Candidatura #<?= $c['id'] ?></title>
    <link rel="icon" href="img/logoecto(semcorte).jpg">
    <script src="https://kit.fontawesome.com/20745541bf.js" crossorigin="anonymous"></script>

    <style>
        body {
            font-family: Poppins, Arial, Helvetica, sans-serif;
            background: #f4f9f4;
            margin: 0;
            color: #222;
        }

        .container {
            max-width: 1100px;
            margin: 28px auto;
            padding: 16px;
        }

        .top {
            display: flex;
            gap: 18px;
            align-items: center;
            justify-content: space-between;
        }

        .card {
            background: #fff;
            padding: 18px;
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .06);
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 18px;
            margin-top: 16px;
        }

        @media(max-width:980px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }

        .meta p {
            margin: 6px 0;
            color: #555;
        }

        .btn {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 8px;
            text-decoration: none;
            color: #fff;
            font-weight: 700;
        }

        .btn-download {
            background: #1d976c;
        }

        .btn-back {
            background: #6c757d;
        }

        .form-row {
            margin-bottom: 12px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #334;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #e2efe2;
        }

        textarea {
            min-height: 120px;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .error {
            background: #ffe6e6;
            color: #7a1a1a;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .notes {
            margin-top: 12px;
        }

        .note {
            background: #fbfff9;
            border-left: 4px solid #1d976c;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 8px;
        }

        .small {
            font-size: 13px;
            color: #666;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="top">
            <h2>Detalhes — Candidatura #<?= $c['id'] ?></h2>

            <div>
                <a href="admin_candidaturas.php" class="btn btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Voltar
                </a>

                <?php if (!empty($c['curriculo']) && file_exists($c['curriculo'])): ?>
                    <a href="<?= htmlspecialchars($c['curriculo']) ?>" class="btn btn-download" download>
                        <i class="fa-solid fa-file-arrow-down"></i> Baixar currículo
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($feedback)) echo $feedback; ?>

        <div class="grid">

            <!-- CARD PRINCIPAL -->
            <div class="card">

                <h3>
                    <?= htmlspecialchars($c['nome']) ?>
                    <span class="small">(vaga: <?= htmlspecialchars($c['vaga']) ?>)</span>
                </h3>

                <div class="meta">
                    <p><strong>Email:</strong> <?= htmlspecialchars($c['email']) ?></p>
                    <p><strong>Telefone:</strong> <?= htmlspecialchars($c['telefone']) ?></p>
                    <p><strong>Enviado em:</strong> <?= date('d/m/Y H:i', strtotime($c['enviado_em'])) ?></p>
                </div>

                <hr style="margin:12px 0">

                <h4>Mensagem do candidato</h4>
                <div style="white-space:pre-wrap;background:#f9fff7;padding:12px;border-radius:8px;margin-top:8px">
                    <?= htmlspecialchars($c['mensagem']) ?>
                </div>

                <div class="notes">
                    <h4>Notas internas</h4>

                    <?php if ($notes_res && $notes_res->num_rows > 0): ?>
                        <?php while ($n = $notes_res->fetch_assoc()): ?>
                            <div class="note">
                                <div>
                                    <strong><?= htmlspecialchars($n['autor']) ?></strong>
                                    — <span class="small"><?= date('d/m/Y H:i', strtotime($n['criado_em'])) ?></span>
                                </div>

                                <div style="margin-top:6px">
                                    <?= nl2br(htmlspecialchars($n['nota'])) ?>
                                </div>
                            </div>
                        <?php endwhile; ?>

                    <?php else: ?>
                        <p class="small">Nenhuma nota ainda.</p>
                    <?php endif; ?>
                </div>

            </div>

            <!-- SIDEBAR / FORMULÁRIOS -->
            <aside class="card">

                <h4>Responder candidato (email)</h4>

                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="acao" value="responder">

                    <div class="form-row">
                        <label>Para</label>
                        <input type="email" value="<?= htmlspecialchars($c['email']) ?>" readonly>
                    </div>

                    <div class="form-row">
                        <label>Assunto</label>
                        <input type="text" name="assunto"
                            value="Resposta sobre sua candidatura - <?= htmlspecialchars($c['vaga']) ?>">
                    </div>

                    <div class="form-row">
                        <label>Mensagem</label>
                        <textarea name="mensagem">Olá <?= htmlspecialchars($c['nome']) ?>,

Obrigado por se candidatar à vaga "<?= htmlspecialchars($c['vaga']) ?>".</textarea>
                    </div>

                    <div class="form-row">
                        <label>Anexar (opcional)</label>
                        <input type="file" name="anexo">
                    </div>

                    <div style="display:flex;gap:8px">
                        <button type="submit" class="btn btn-download">Enviar e-mail</button>
                    </div>
                </form>

                <hr style="margin:14px 0">

                <h4>Adicionar nota interna</h4>

                <form method="post">
                    <input type="hidden" name="acao" value="nota">

                    <div class="form-row">
                        <label>Nota</label>
                        <textarea name="nota" required></textarea>
                    </div>

                    <div style="display:flex;gap:8px">
                        <button type="submit" class="btn btn-back">Salvar nota</button>
                    </div>
                </form>

            </aside>

        </div>

        <div style="margin-top:18px" class="small">
            ID do candidato: <?= $c['id'] ?> —
            usuário vinculado: <?= htmlspecialchars($c['usuario_id'] ?? '—') ?>
        </div>

    </div>

</body>

</html>
