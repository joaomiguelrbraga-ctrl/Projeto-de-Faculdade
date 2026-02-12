<?php include("header.php"); ?>

<?php
$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'candidatar') {

    $nome = trim($_POST['nome'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $telefone = trim($_POST['telefone'] ?? '');
    $vaga = trim($_POST['vaga'] ?? '');
    $msg = trim($_POST['mensagem'] ?? '');

    if (!$nome || !$email || !$vaga) {
        $mensagem = "<div class='form-alert error'>Preencha Nome, Email e selecione a vaga.</div>";
    } else {

        $curriculo_path = "";

        if (!empty($_FILES['curriculo']['name'])) {

            $permitidos = [
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            ];

            $file = $_FILES['curriculo'];

            if (!in_array($file['type'], $permitidos)) {
                $mensagem = "<div class='form-alert error'>Envie PDF, DOC ou DOCX.</div>";
            } elseif ($file['size'] > 5 * 1024 * 1024) {
                $mensagem = "<div class='form-alert error'>Máximo de 5MB.</div>";
            } else {

                if (!is_dir('uploads')) mkdir('uploads', 0755);

                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $nomeSeguro = preg_replace('/[^a-z0-9_\-]/i', '_', pathinfo($file['name'], PATHINFO_FILENAME));
                $novo = $nomeSeguro . "_" . time() . "." . $ext;

                if (move_uploaded_file($file['tmp_name'], "uploads/$novo")) {
                    $curriculo_path = "uploads/$novo";
                }
            }
        }

        if (!$mensagem) {

            $fp = fopen("applications.csv", "a");
            fputcsv($fp, [
                date('Y-m-d H:i:s'),
                $vaga,
                $nome,
                $email,
                $telefone,
                str_replace(["\r","\n"], " ", $msg),
                $curriculo_path
            ]);
            fclose($fp);

            $mensagem = "<div class='form-alert success'>Candidatura enviada com sucesso! 🌿</div>";
            $_POST = [];
        }
    }
}

// LISTA DE VAGAS
$vagas = [
    ["titulo"=>"Coletor (Motorista) — Meio Período", "meta"=>"RJ • Meio Período • Salário a Combinar", "categoria"=>"operacional", "nivel"=>"junior", "desc"=>"Coletas domiciliares, manuseio correto de recicláveis e atendimento ao cliente.", "img"=>"img/vagacoletor.png"],
    ["titulo"=>"Assistente de Logística", "meta"=>"Remoto/Híbrido • CLT • Salário a Combinar", "categoria"=>"logistica", "nivel"=>"pleno", "desc"=>"Gestão de rotas e integração com parceiros industriais.", "img"=>"img/vagalogistica.png"],
    ["titulo"=>"Analista Administrativo", "meta"=>"Escritório • CLT • Salário a Combinar", "categoria"=>"administrativo", "nivel"=>"pleno", "desc"=>"Atividades administrativas e controle financeiro das operações.", "img"=>"img/vagaanal.png"],
    ["titulo"=>"Engenheiro Ambiental / Coordenador", "meta"=>"Escritório • CLT • Salário a Combinar", "categoria"=>"tecnico", "nivel"=>"senior", "desc"=>"Projetos de logística reversa e certificações ambientais.", "img"=>"img/vagaengenheiro.png"],
    ["titulo"=>"Auxiliar de Triagem", "meta"=>"Centro de Triagem • Temporário • Salário a Combinar", "categoria"=>"operacional", "nivel"=>"junior", "desc"=>"Triagem de materiais e operação de máquinas simples.", "img"=>"img/vagaauxiliar.png"],
    ["titulo"=>"Supervisor de Coletas Urbanas", "meta"=>"RJ • CLT •Salário a Combinar", "categoria"=>"operacional", "nivel"=>"pleno", "desc"=>"Supervisão das equipes de coleta, planejamento de rotas e garantia de cumprimento dos padrões da EcoConecta.", "img"=>"img/vagasupervisor.png"],
    ["titulo"=>"Analista de Sustentabilidade", "meta"=>"Híbrido • CLT • Salário a Combinar", "categoria"=>"tecnico", "nivel"=>"pleno", "desc"=>"Desenvolvimento de relatórios ESG, acompanhamento de indicadores ambientais e apoio a novos projetos verdes.", "img"=>"img/vagasustentabilidade.png"],
    ["titulo"=>"Auxiliar de Educação Ambiental", "meta"=>"RJ • Meio período • Salário a Combinar", "categoria"=>"administrativo", "nivel"=>"junior", "desc"=>"Auxilia em campanhas educativas, palestras e ações de conscientização sobre reciclagem e logística reversa.", "img"=>"img/vagaeducacao.png"],
    ["titulo"=>"Técnico em Logística Reversa", "meta"=>"Escritório • CLT • Salário a Combinar", "categoria"=>"logistica", "nivel"=>"pleno", "desc"=>"Acompanha resíduos, emite certificados e se comunica com empresas parceiras.", "img"=>"img/vagareversa.png"],
    ["titulo"=>"Operador de Prensa", "meta"=>"Centro de Triagem • CLT • R$ 1.900", "categoria"=>"operacional", "nivel"=>"junior", "desc"=>"Opera prensa hidráulica para compactação dos materiais seguindo normas de segurança.", "img"=>"img/vagaprensa.png"],
    ["titulo"=>"Coordenador de Projetos Ambientais", "meta"=>"Híbrido • CLT • Salário a Combinar", "categoria"=>"tecnico", "nivel"=>"senior", "desc"=>"Coordena projetos de reciclagem comunitária, parcerias públicas e implementação de sistemas de coleta seletiva.", "img"=>"img/vagaambiental.png"],
    ["titulo"=>"Atendente de Unidade de Entrega Sustentável", "meta"=>"RJ • CLT • Salário a Combinar", "categoria"=>"operacional", "nivel"=>"junior", "desc"=>"Atendimento ao público, recebimento de recicláveis e orientação sobre descarte correto.", "img"=>"img/vagasustentavel.png"],
];
?>

<section class="job-hero">
    <h1>Trabalhe Conosco 🌿</h1>
    <p>Oportunidades reais para quem quer transformar o futuro.</p>
</section>

<div class="jobs-container">

    <div class="jobs-list-area">

        <div class="jobs-header">
            <h2>Vagas Disponíveis</h2>

            <input id="searchBox" class="search-input" 
                   placeholder="Pesquisar por vaga, cidade ou palavra..." 
                   oninput="filtrarVagas()">
        </div>

        <div class="jobs-filters">
            <select id="filtro" onchange="filtrarVagas()">
                <option value="todas">Todas categorias</option>
                <option value="operacional">Operacional</option>
                <option value="logistica">Logística</option>
                <option value="administrativo">Administrativo</option>
                <option value="tecnico">Técnico</option>
            </select>

            <select id="nivelFiltro" onchange="filtrarVagas()">
                <option value="todos">Todos os níveis</option>
                <option value="junior">Júnior</option>
                <option value="pleno">Pleno</option>
                <option value="senior">Sênior</option>
            </select>
        </div>

        <div class="job-list" id="jobList">

            <?php foreach($vagas as $v): ?>
            <div class="job-card"
                 data-categoria="<?=$v['categoria']?>"
                 data-nivel="<?=$v['nivel']?>"
                 data-titulo="<?=strtolower($v['titulo'])?>">

                <img src="<?=$v['img']?>" class="job-img" alt="<?=$v['titulo']?>">

                <div class="job-info">
                    <h3><?=$v['titulo']?></h3>
                    <p class="job-meta"><?=$v['meta']?></p>
                    <p class="job-desc"><?=mb_strimwidth($v['desc'],0,130,'...')?></p>

                    <div class="job-actions">
                        <button class="btn-outline" 
                                onclick="abrirDetalhes('<?=$v['titulo']?>','<?=$v['meta']?>','<?=$v['desc']?>','<?=$v['img']?>')">
                            Ver detalhes
                        </button>

                        <a class="btn-apply" href="cadastro.php">Candidatar</a>
                    </div>
                </div>

            </div>
            <?php endforeach; ?>

        </div>
    </div>

</div>

<!-- MODAL -->
<div class="modal" id="jobModal">
    <div class="modal-box">
        <button class="modal-close" onclick="fecharModal()">×</button>
        <div id="modalContent"></div>
    </div>
</div>

<script>
function filtrarVagas(){
    let cat = document.getElementById('filtro').value;
    let niv = document.getElementById('nivelFiltro').value;
    let search = document.getElementById('searchBox').value.toLowerCase();

    document.querySelectorAll('.job-card').forEach(card => {
        let ok = true;
        if(cat !== "todas" && card.dataset.categoria !== cat) ok = false;
        if(niv !== "todos" && card.dataset.nivel !== niv) ok = false;
        if(search && !card.dataset.titulo.includes(search)) ok = false;

        card.style.display = ok ? "flex" : "none";
    });
}

function abrirDetalhes(t,m,d,i){
    document.getElementById('modalContent').innerHTML = `
    <img src="${i}" class="modal-img">
    <h2>${t}</h2>
    <p class="modal-meta">${m}</p>
    <p class="modal-desc">${d}</p>

    <div class="modal-content-btn">
        <a class="btn-apply" href="vagas.php">Candidatar</a>
    </div>
`;
    document.getElementById('jobModal').classList.add('show');
}

function fecharModal(){
    document.getElementById('jobModal').classList.remove('show');
}
</script>

<?php include("footer.php"); ?>
