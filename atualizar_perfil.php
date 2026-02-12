<?php
session_start();
include("conexao.php");

// Apenas admin pode alterar
if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) exit("ID inválido.");

$sql = "SELECT perfil FROM usuarios WHERE id = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($perfil_atual);
$stmt->fetch();
$stmt->close();

$novo_perfil = ($perfil_atual === 'admin') ? 'cliente' : 'admin';

$stmt_update = $conexao->prepare("UPDATE usuarios SET perfil=? WHERE id=?");
$stmt_update->bind_param("si", $novo_perfil, $id);
$stmt_update->execute();

header("Location: admin_usuarios.php");
exit();
