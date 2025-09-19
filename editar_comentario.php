<?php
session_start();
require 'includes/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
    exit;
}

if (!isset($_POST['id'], $_POST['comentario'])) {
    echo json_encode(['success' => false, 'message' => 'Dados incompletos']);
    exit;
}

$id = intval($_POST['id']);
$comentario = trim($_POST['comentario']);
$usuario_id = $_SESSION['user_id'];

// Verificar se o comentário pertence ao usuário
$stmt = $conexao->prepare("SELECT usuario_id FROM comentarios_publicos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Comentário não encontrado']);
    exit;
}

$dados = $res->fetch_assoc();

if ($dados['usuario_id'] != $usuario_id) {
    echo json_encode(['success' => false, 'message' => 'Você não pode editar este comentário']);
    exit;
}

// Atualizar comentário
$stmt = $conexao->prepare("UPDATE comentarios_publicos SET comentario = ? WHERE id = ?");
$stmt->bind_param("si", $comentario, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao atualizar comentário']);
}
