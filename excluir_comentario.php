<?php
require 'includes/db.php';
session_start();

if (!isset($_SESSION['user_id'], $_GET['comentario'], $_GET['id'])) {
    header('Location: index.php');
    exit();
}

$comentario_id = (int)$_GET['comentario'];
$evento_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Verifica se o comentário pertence ao usuário
$stmt = $conexao->prepare("DELETE FROM comentarios_publicos WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $comentario_id, $user_id);
$stmt->execute();

header("Location: evento.php?id=" . $evento_id);
exit();
