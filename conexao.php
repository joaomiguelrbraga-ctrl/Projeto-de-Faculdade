<?php
// Dados do servidor (incluindo a porta)
$servidor = "localhost:3306";
$usuario  = "root";
$senha    = "";
$banco    = "ecoconecta";

// Criar conexão
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

// Verificar erro
if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}

// Deixar acentos funcionando
$conexao->set_charset("utf8");

?>
