<?php
session_start();
include("conexao.php");

// --- Verificação de login e perfil ---
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || $_SESSION['perfil'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$nome_admin = $_SESSION['usuario_nome'] ?? 'Administrador';

// --- Consultas SQL ---
$total_usuarios = $conexao->query("SELECT COUNT(*) AS total FROM usuarios")->fetch_assoc()['total'] ?? 0;
$total_orcamentos = $conexao->query("SELECT COUNT(*) AS total FROM orcamento")->fetch_assoc()['total'] ?? 0;
$orcamentos_pendentes = $conexao->query("SELECT COUNT(*) AS total FROM orcamento WHERE status_orcamento = 'Pendente'")->fetch_assoc()['total'] ?? 0;
$orcamentos_concluidos = $conexao->query("SELECT COUNT(*) AS total FROM orcamento WHERE status_orcamento = 'Concluído'")->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Painel Administrativo - EcoConecta</title>
<link rel="icon" href="img/logoecto(semcorte).jpg">
<script src="https://kit.fontawesome.com/20745541bf.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

/* ------------------------------------
   ECOCONECTA — ADMIN DASHBOARD PREMIUM
------------------------------------ */

body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    background: #e9f4ee;
    display: flex;
    min-height: 100vh;
}

/* =================== SIDEBAR =================== */
.sidebar {
    width: 260px;
    background: linear-gradient(180deg, #1a6f46, #0f3a21);
    color: #fff;
    padding: 28px 20px;
    position: fixed;
    height: 100%;
    box-shadow: 3px 0 12px rgba(0,0,0,0.18);
    border-right: 2px solid #1d8b5c;
}

.sidebar-header {
    text-align: center;
    margin-bottom: 35px;
}
.sidebar-header .logo {
    width: 85px;
    margin-bottom: 8px;
}
.sidebar-header h2 {
    margin: 5px 0;
    font-size: 22px;
}
.sidebar-header p { opacity: .85; font-size: 14px; }

.sidebar ul { list-style: none; padding: 0; margin: 0; }
.sidebar ul li { margin-bottom: 18px; }

.sidebar ul li a {
    text-decoration: none;
    color: #e8fff4;
    font-weight: 600;
    padding: 12px;
    display: flex;
    align-items: center;
    gap: 12px;
    border-radius: 10px;
    transition: .25s;
}

.sidebar ul li a:hover {
    background: rgba(255,255,255,0.18);
    transform: translateX(4px);
}

.sidebar ul li a.active {
    background: #1d8b5c;
}

.sidebar a.logout {
    background: #b71c1c !important;
}
.sidebar a.logout:hover {
    background: #d32f2f !important;
}

/* =================== MAIN CONTENT =================== */
.main-content {
    margin-left: 260px;
    padding: 30px;
    flex: 1;
}

/* HEADER */
header {
    background: #ffffff;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}
header h1 {
    margin: 0;
    color: #1d6f4f;
}
header p {
    margin-top: 5px;
    color: #4a5c4d;
}

/* =================== DASHBOARD CARDS =================== */
.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 25px;
}

.card {
    background: white;
    padding: 26px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    transition: .25s;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 7px 20px rgba(0,0,0,0.14);
}

.card i {
    font-size: 38px;
    margin-bottom: 10px;
    color: #1d8b5c;
}

.card h3 {
    margin: 0 0 8px;
    color: #2d3e35;
}

.card p {
    font-size: 26px;
    font-weight: bold;
    color: #1a6f46;
}

/* =================== GRÁFICOS =================== */
.grafico-box {
    width: 100%;
    max-width: 900px;
    margin: 40px auto;
    padding: 25px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.grafico-box canvas {
    width: 100% !important;
    height: 350px !important;
}

/* FOOTER */
footer {
    text-align: center;
    margin: 30px 0;
    color: #4a5c4d;
}

/* =================== RESPONSIVO =================== */
@media (max-width: 900px) {
    .sidebar { display: none; }
    .main-content { margin-left: 0; padding: 18px; }
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-header">
        <img src="img/logoecto(comcorte).png" class="logo">
        <h2>EcoConecta</h2>
        <p>👤 <?= htmlspecialchars($nome_admin) ?></p>
    </div>

    <ul>
        <li><a href="admin_dashboard.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
        <li><a href="admin_orcamentos.php"><i class="fa-solid fa-file-invoice-dollar"></i> Orçamentos</a></li>
        <li><a href="admin_usuarios.php"><i class="fa-solid fa-users"></i> Usuários</a></li>
        <li><a href="admin_candidaturas.php"><i class="fa-solid fa-id-card"></i> Candidaturas</a></li>
        <li><a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Sair</a></li>
    </ul>
</aside>

<!-- MAIN CONTENT -->
<main class="main-content">

<header>
    <h1><i class="fa-solid fa-leaf"></i> Painel Administrativo</h1>
    <p>Bem-vindo(a), <strong><?= htmlspecialchars($nome_admin) ?></strong> 🌿</p>
</header>

<!-- CARDS -->
<section class="dashboard-cards">

    <div class="card">
        <i class="fa-solid fa-users"></i>
        <h3>Usuários Cadastrados</h3>
        <p><?= $total_usuarios ?></p>
    </div>

    <div class="card">
        <i class="fa-solid fa-file-invoice-dollar"></i>
        <h3>Orçamentos Totais</h3>
        <p><?= $total_orcamentos ?></p>
    </div>

    <div class="card">
        <i class="fa-solid fa-hourglass-half"></i>
        <h3>Orçamentos Pendentes</h3>
        <p><?= $orcamentos_pendentes ?></p>
    </div>

    <div class="card">
        <i class="fa-solid fa-circle-check"></i>
        <h3>Orçamentos Concluídos</h3>
        <p><?= $orcamentos_concluidos ?></p>
    </div>

</section>

<!-- ==================== GRÁFICOS ==================== -->
<h2 style="margin-top:40px; color:#1d6f4f;"><i class="fa-solid fa-chart-line"></i> Relatórios Visuais</h2>
<p>Acompanhe os dados em tempo real da plataforma EcoConecta.</p>

<div class="grafico-box">
    <canvas id="graficoOrcamentos"></canvas>
</div>

<div class="grafico-box">
    <canvas id="graficoUsuarios"></canvas>
</div>

</main>

<!-- ==================== SCRIPTS GRÁFICOS ==================== -->
<script>
const totalUsuarios = <?= $total_usuarios ?>;
const totalOrcamentos = <?= $total_orcamentos ?>;
const pendentes = <?= $orcamentos_pendentes ?>;
const concluidos = <?= $orcamentos_concluidos ?>;

/* GRÁFICO DE ORÇAMENTOS */
new Chart(document.getElementById("graficoOrcamentos"), {
    type: "pie",
    data: {
        labels: ["Pendentes", "Concluídos"],
        datasets: [{
            data: [pendentes, concluidos],
            backgroundColor: ["#ffcc00", "#1d8b5c"],
            borderWidth: 2,
            borderColor: "#fff"
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});

/* GRÁFICO DE USUÁRIOS */
new Chart(document.getElementById("graficoUsuarios"), {
    type: "bar",
    data: {
        labels: ["Usuários", "Orçamentos"],
        datasets: [{
            label: "Totais",
            data: [totalUsuarios, totalOrcamentos],
            backgroundColor: ["#1a6f46", "#3dbf86"],
            borderRadius: 10
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true } }
    }
});
</script>

</body>
</html>
