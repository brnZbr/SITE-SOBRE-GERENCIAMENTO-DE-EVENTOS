<?php
require 'includes/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$id = $_GET['id'];

$stmt = $conexao->prepare("DELETE FROM eventos WHERE id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();

header("Location: dashboard.php?removido=1");
exit();
?>