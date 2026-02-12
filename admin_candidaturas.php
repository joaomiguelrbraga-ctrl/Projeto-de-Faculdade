<?php
// admin_candidaturas.php
session_start();
include("conexao.php");

// Proteção admin
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || ($_SESSION['perfil'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

$nome_admin = $_SESSION['usuario_nome'] ?? 'Administrador';

// --- Garantir tabela de notas (idempotente) ---
$create_notes = "
CREATE TABLE IF NOT EXISTS candidaturas_notas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    candidatura_id INT NOT NULL,
    autor VARCHAR(150) NOT NULL,
    nota TEXT NOT NULL,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (candidatura_id) REFERENCES candidaturas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";
$conexao->query($create_notes);

// --- Ações: excluir candidatura ---
$mensagem = "";

if (isset($_GET['excluir']) && is_numeric($_GET['excluir'])) {

    $id = intval($_GET['excluir']);

    // Buscar currículo antes de excluir
    $stmt = $conexao->prepare("SELECT curriculo FROM candidaturas WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    // Excluir candidatura
    $stmt = $conexao->prepare("DELETE FROM candidaturas WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $mensagem = "<div class='success'>Candidatura #$id excluída com sucesso.</div>";
    } else {
        $mensagem = "<div class='error'>Erro ao excluir: " . htmlspecialchars($conexao->error) . "</div>";
    }
}

// --- Filtros (GET) ---
$where  = "1=1";
$params = [];
$types  = "";

// Filtro: vaga
if (!empty($_GET['vaga'])) {
    $where .= " AND vaga = ?";
    $params[] = $_GET['vaga'];
    $types   .= "s";
}

// Filtro: com currículo / sem currículo
if (!empty($_GET['com_curriculo'])) {
    if ($_GET['com_curriculo'] === 'sim') {
        $where .= " AND curriculo IS NOT NULL AND curriculo <> ''";
    }
    if ($_GET['com_curriculo'] === 'nao') {
        $where .= " AND (curriculo IS NULL OR curriculo = '')";
    }
}

// Filtro: pesquisa livre
if (!empty($_GET['q'])) {
    $q = "%" . strtolower(trim($_GET['q'])) . "%";
    $where .= " AND (LOWER(nome) LIKE ? OR LOWER(email) LIKE ? OR LOWER(vaga) LIKE ?)";
    $params[] = $q;
    $params[] = $q;
    $params[] = $q;
    $types   .= "sss";
}

// Filtro: período
if (!empty($_GET['periodo']) && in_array($_GET['periodo'], ['1', '7', '30'])) {
    $days = intval($_GET['periodo']);
    $where .= " AND enviado_em >= DATE_SUB(NOW(), INTERVAL ? DAY)";
    $params[] = $days;
    $types   .= "i";
}

// --- Exportar CSV ---
if (isset($_GET['export']) && $_GET['export'] === '1') {

    $sql = "
        SELECT id, usuario_id, nome, email, telefone, vaga, mensagem, curriculo, enviado_em
        FROM candidaturas
        WHERE $where
        ORDER BY enviado_em DESC
    ";

    $stmt = $conexao->prepare($sql);

    if ($types !== "") {
        $refs = [];
        $refs[] = &$types;
        foreach ($params as $k => $p) {
            $refs[] = &$params[$k];
        }
        call_user_func_array([$stmt, "bind_param"], $refs);
    }

    $stmt->execute();
    $res = $stmt->get_result();

    header("Content-Type: text/csv; charset=UTF-8");
    header("Content-Disposition: attachment; filename=\"candidaturas_export_" . date('Ymd_His') . ".csv\"");

    $out = fopen("php://output", "w");

    // Cabeçalho CSV
    fputcsv($out, [
        'id', 'usuario_id', 'nome', 'email', 'telefone',
        'vaga', 'mensagem', 'curriculo', 'enviado_em'
    ]);

    // Linhas
    while ($row = $res->fetch_assoc()) {
        fputcsv($out, $row);
    }

    fclose($out);
    exit;
}

// --- Contadores ---
$total          = $conexao->query("SELECT COUNT(*) AS t FROM candidaturas")->fetch_assoc()['t'] ?? 0;
$com_curriculo  = $conexao->query("SELECT COUNT(*) AS t FROM candidaturas WHERE curriculo IS NOT NULL AND curriculo <> ''")->fetch_assoc()['t'] ?? 0;
$sem_curriculo  = $total - $com_curriculo;
$ultima_semana  = $conexao->query("SELECT COUNT(*) AS t FROM candidaturas WHERE enviado_em >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch_assoc()['t'] ?? 0;

// --- Lista por vaga
$vagas_lista = $conexao->query("
    SELECT 
        vaga,
        COUNT(*) AS total_candidatos,
        SUM(CASE WHEN curriculo IS NOT NULL AND curriculo <> '' THEN 1 ELSE 0 END) AS com_curriculo,
        SUM(CASE WHEN curriculo IS NULL OR curriculo = '' THEN 1 ELSE 0 END) AS sem_curriculo
    FROM candidaturas
    GROUP BY vaga
    ORDER BY total_candidatos DESC
");

// --- Lista para select de vagas ---
$gap = $conexao->query("SELECT DISTINCT vaga FROM candidaturas WHERE vaga IS NOT NULL ORDER BY vaga ASC");

// --- Consulta principal ---
$sql = "
    SELECT id, usuario_id, nome, email, telefone, vaga, curriculo, enviado_em
    FROM candidaturas
    WHERE $where
    ORDER BY enviado_em DESC
";

$stmt = $conexao->prepare($sql);

if ($types !== "") {
    $refs = [];
    $refs[] = &$types;
    foreach ($params as $k => $p) {
        $refs[] = &$params[$k];
    }
    call_user_func_array([$stmt, "bind_param"], $refs);
}

$stmt->execute();
$result = $stmt->get_result();
?>
<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <title>Candidaturas</title>
    <link rel="icon" href="img/logoecto(semcorte).jpg">
    <script src="https://kit.fontawesome.com/20745541bf.js" crossorigin="anonymous"></script>

    <style>
        /* ESTILO DO PAINEL */
        :root {
            --verde: #145a32;
            --verde2: #1d976c;
            --bg: #f4f9f4;
        }

        * { box-sizing: border-box; }

        body {
            font-family: Poppins, Segoe UI, Arial, sans-serif;
            margin: 0;
            background: var(--bg);
            color: #222;
        }

        .admin-container { display: flex; min-height: 100vh; }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: var(--verde);
            color: #fff;
            padding: 22px;
        }

        .sidebar img { width: 120px; margin-bottom: 8px; }
        .sidebar h2 { margin: 6px 0; }
        .sidebar ul { list-style: none; padding: 0; margin-top: 18px; }
        .sidebar li { margin-bottom: 10px; }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 8px;
            border-radius: 6px;
            font-weight: 600;
        }

        .sidebar a:hover, .sidebar a.active { background: var(--verde2); }

        /* MAIN */
        .main-content { flex: 1; padding: 26px; }

        header {
            background: #fff;
            padding: 18px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
            margin-bottom: 18px;
        }

        header h1 { color: var(--verde); margin: 0; }
        header p { margin: 6px 0 0 0; color: #444; }

        .counters { display: flex; gap: 14px; margin-top: 12px; flex-wrap: wrap; }
        .counter {
            background: #fff;
            padding: 12px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,.06);
            min-width: 160px;
            flex: 1;
        }

        .counter h3 { margin: 0; font-size: 18px; color: var(--verde); }
        .counter p { margin: 6px 0 0 0; font-size: 20px; font-weight: 700; color: #333; }

        .success, .error {
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 14px;
        }

        .success { background: #d4edda; color: #155724; }
        .error { background: #ffe6e6; color: #7a1a1a; }

        .controls {
            display: flex;
            gap: 10px;
            margin: 18px 0;
            flex-wrap: wrap;
            align-items: center;
        }

        .controls select, .controls input {
            padding: 8px;
            border-radius: 8px;
            border: 1px solid #e0efe0;
        }

        .controls .btn {
            background: var(--verde2);
            color: #fff;
            padding: 8px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 10px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
            vertical-align: middle;
        }

        th { background: var(--verde); color: white; font-weight: 600; }
        tbody tr:hover td { background: #fafcf9; }

        .actions a {
            padding: 8px 10px;
            border-radius: 8px;
            color: white;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            margin-right: 6px;
        }

        .details { background: #1e88e5; }
        .delete  { background: #c62828; }
        .download { background: var(--verde2); }

        footer { margin-top: 20px; color: #666; font-size: 14px; }
    </style>
</head>

<body>
<div class="admin-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <img src="img/logoecto(comcorte).png" alt="Logo EcoConecta">
        <h2>EcoConecta</h2>
        <p>👤 <?= htmlspecialchars($nome_admin) ?></p>

        <ul>
            <li><a href="admin_dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
            <li><a href="admin_orcamentos.php"><i class="fa-solid fa-file-invoice-dollar"></i> Orçamentos</a></li>
            <li><a href="admin_usuarios.php"><i class="fa-solid fa-users"></i> Usuários</a></li>
            <li><a class="active" href="admin_candidaturas.php"><i class="fa-solid fa-id-card"></i> Candidaturas</a></li>
            <li><a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Sair</a></li>
        </ul>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header>
            <h1><i class="fa-solid fa-id-card"></i> Candidaturas</h1>
            <p>Gerencie, filtre e exporte as candidaturas recebidas.</p>

            <div class="counters">
                <div class="counter">
                    <h3>Total</h3>
                    <p><?= $total ?></p>
                </div>

                <div class="counter">
                    <h3>Com currículo</h3>
                    <p><?= $com_curriculo ?></p>
                </div>

                <div class="counter">
                    <h3>Sem currículo</h3>
                    <p><?= $sem_curriculo ?></p>
                </div>

                <div class="counter">
                    <h3>Última semana</h3>
                    <p><?= $ultima_semana ?></p>
                </div>
            </div>
        </header>

        <?= $mensagem ?>

        <!-- SEÇÃO: VAGAS -->
        <?php if ($vagas_lista && $vagas_lista->num_rows > 0): ?>
            <section style="margin:20px 0;">
                <h2 style="color:#145a32; margin-bottom:10px;">
                    <i class="fa-solid fa-briefcase"></i> Vagas Recebidas & Candidatos
                </h2>

                <div style="display:flex;flex-wrap:wrap;gap:18px;">
                    <?php while ($v = $vagas_lista->fetch_assoc()): ?>
                        <div style="
                            background:white;
                            padding:18px;
                            width:260px;
                            border-radius:14px;
                            box-shadow:0 4px 12px rgba(0,0,0,.10);
                        ">
                            <h3 style="margin:0 0 6px;font-size:18px;color:#145a32;"><?= htmlspecialchars($v['vaga']) ?></h3>

                            <p style="margin:4px 0;font-size:15px;color:#444;">
                                👥 <strong><?= $v['total_candidatos'] ?></strong> candidato(s)
                            </p>

                            <p style="margin:4px 0;font-size:14px;color:#2e7d51;">
                                ✔ <?= $v['com_curriculo'] ?> com currículo
                            </p>

                            <p style="margin:4px 0;font-size:14px;color:#b71c1c;">
                                ✖ <?= $v['sem_curriculo'] ?> sem currículo
                            </p>
                        </div>
                    <?php endwhile; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- FILTROS -->
        <form method="get" class="controls" style="align-items:center;">
            <select name="vaga">
                <option value="">Todas as vagas</option>
                <?php while ($row = $gap->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($row['vaga']) ?>"
                        <?= (($_GET['vaga'] ?? '') == $row['vaga']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($row['vaga']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <select name="com_curriculo">
                <option value="">Qualquer currículo</option>
                <option value="sim" <?= (($_GET['com_curriculo'] ?? '') == 'sim') ? 'selected' : '' ?>>Com currículo</option>
                <option value="nao"  <?= (($_GET['com_curriculo'] ?? '') == 'nao') ? 'selected' : '' ?>>Sem currículo</option>
            </select>

            <select name="periodo">
                <option value="">Período</option>
                <option value="1"  <?= (($_GET['periodo'] ?? '') == '1') ? 'selected' : '' ?>>Hoje</option>
                <option value="7"  <?= (($_GET['periodo'] ?? '') == '7') ? 'selected' : '' ?>>7 dias</option>
                <option value="30" <?= (($_GET['periodo'] ?? '') == '30') ? 'selected' : '' ?>>30 dias</option>
            </select>

            <input name="q" placeholder="Pesquisar..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">

            <button class="btn" type="submit">Filtrar</button>
            <a class="btn" href="admin_candidaturas.php?export=1">Exportar CSV</a>
        </form>

        <!-- TABELA -->
        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Vaga</th>
                        <th>Email</th>
                        <th>Telefone</th>
                        <th>Enviado em</th>
                        <th>Currículo</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($c = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $c['id'] ?></td>
                        <td><?= htmlspecialchars($c['nome']) ?></td>
                        <td><?= htmlspecialchars($c['vaga']) ?></td>
                        <td><?= htmlspecialchars($c['email']) ?></td>
                        <td><?= htmlspecialchars($c['telefone']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($c['enviado_em'])) ?></td>

                        <td>
                            <?php if (!empty($c['curriculo']) && file_exists($c['curriculo'])): ?>
                                <a class="download" href="<?= htmlspecialchars($c['curriculo']) ?>" download>
                                    <i class="fa-solid fa-file-arrow-down"></i> Baixar
                                </a>
                            <?php elseif (!empty($c['curriculo'])): ?>
                                <span style="color:#777">Arquivo ausente</span>
                            <?php else: ?>
                                <span style="color:#777">—</span>
                            <?php endif; ?>
                        </td>

                        <td class="actions">
                            <a class="details" href="admin_candidatura_detalhes.php?id=<?= $c['id'] ?>">
                                <i class="fa-solid fa-eye"></i> Ver
                            </a>

                            <a class="delete" href="admin_candidaturas.php?excluir=<?= $c['id'] ?>"
                               onclick="return confirm('Excluir a candidatura #<?= $c['id'] ?>?')">
                                <i class="fa-solid fa-trash"></i> Excluir
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align:center;margin-top:20px;">Nenhuma candidatura encontrada.</p>
        <?php endif; ?>

        <footer>
            <p>© <?= date('Y') ?> EcoConecta — Painel Administrativo</p>
        </footer>

    </main>
</div>
</body>
</html>
