<?php
require 'includes/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Pega os dados do usuário
$stmt = $conexao->prepare("SELECT nome, email, foto_perfil FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $novo_nome = $_POST['nome'];
    $novo_email = $_POST['email'];

    // Verifica se uma nova imagem foi enviada
    if (!empty($_FILES['foto_perfil']['name'])) {
        $nomeArquivo = $_FILES['foto_perfil']['name'];
        $tmp = $_FILES['foto_perfil']['tmp_name'];
        $nomeFinal = uniqid() . '_' . $nomeArquivo;
        $caminhoFinal = 'assets/perfis/' . $nomeFinal;
        move_uploaded_file($tmp, $caminhoFinal);
    } else {
        $nomeFinal = $usuario['foto_perfil'];
    }

    // Atualiza o usuário
    $update = $conexao->prepare("UPDATE usuarios SET nome = ?, email = ?, foto_perfil = ? WHERE id = ?");
    $update->bind_param("sssi", $novo_nome, $novo_email, $nomeFinal, $user_id);
    $update->execute();

    $_SESSION['nome'] = $novo_nome;
    header("Location: conta.php?sucesso=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Conta</title>

    <!-- Bootstrap + ícones -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Estilo personalizado -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="conta-page">

    <div class="container mt-5 mb-5">
        <a class="nav-link" href="dashboard.php">
    <i class="bi bi-arrow-left-short fs-5"></i> Voltar
  </a>
        <h2 class="mb-4">Minha Conta</h2>

        <?php if (isset($_GET['sucesso'])): ?>
            <div class="alert alert-success">Perfil atualizado com sucesso!</div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Foto de Perfil Atual</label><br>
                <img src="assets/perfis/<?= htmlspecialchars($usuario['foto_perfil']) ?>" width="100" height="100" class="rounded-circle mb-2">
                <input type="file" class="form-control" name="foto_perfil" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Salvar Alterações</button>
        </form>
    </div>

    <?php include 'includes/footer.php'; ?>

    <!-- JS do Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
