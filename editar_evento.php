<?php
require 'includes/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['user_id'];

// Verifica se foi passado o ID
if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID do evento não fornecido.</div>";
    exit();
}

$id = $_GET['id'];

// Busca o evento do usuário logado
$stmt = $conexao->prepare("SELECT * FROM eventos WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $id, $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "<div class='alert alert-danger'>Evento não encontrado ou você não tem permissão para editá-lo.</div>";
    exit();
}

$evento = $resultado->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $local = $_POST['local'];
    $data = $_POST['data'];
    $horario = $_POST['horario'];
    $categoria = $_POST['categoria'];

    // Verifica se uma nova imagem foi enviada
    if (!empty($_FILES['imagem']['name'])) {
        $nomeArquivo = $_FILES['imagem']['name'];
        $caminhoTemporario = $_FILES['imagem']['tmp_name'];
        $nomeFinal = uniqid() . '_' . $nomeArquivo;
        $caminhoFinal = 'assets/img/' . $nomeFinal;
        move_uploaded_file($caminhoTemporario, $caminhoFinal);
    } else {
        $nomeFinal = $evento['imagem']; // mantém a imagem antiga
    }

    // Atualiza o evento
    $sql = "UPDATE eventos SET titulo = ?, descricao = ?, local = ?, data = ?, horario = ?, categoria = ?, imagem = ? 
            WHERE id = ? AND usuario_id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sssssssii", $titulo, $descricao, $local, $data, $horario, $categoria, $nomeFinal, $id, $usuario_id);
    $stmt->execute();

    header("Location: dashboard.php?editado=1");
    exit();
}
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-5">
    <a class="nav-link" href="dashboard.php">
    <i class="bi bi-arrow-left-short fs-5"></i> Voltar
  </a>
    <h2>Editar Evento</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" class="form-control" id="titulo" name="titulo" value="<?= htmlspecialchars($evento['titulo']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="descricao" class="form-label">Descrição</label>
            <textarea class="form-control" id="descricao" name="descricao" required><?= htmlspecialchars($evento['descricao']) ?></textarea>
        </div>
        <div class="mb-3">
            <label for="local" class="form-label">Local</label>
            <input type="text" class="form-control" id="local" name="local" value="<?= htmlspecialchars($evento['local']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="data" class="form-label">Data</label>
            <input type="date" class="form-control" id="data" name="data" value="<?= $evento['data'] ?>" required>
        </div>
        <div class="mb-3">
            <label for="horario" class="form-label">Horário</label>
            <input type="time" class="form-control" id="horario" name="horario" value="<?= $evento['horario'] ?>" required>
        </div>
        <div class="mb-3">
            <label for="categoria" class="form-label">Categoria</label>
            <select class="form-control" id="categoria" name="categoria" required>
                <option value="Acadêmico" <?= $evento['categoria'] === 'Acadêmico' ? 'selected' : '' ?>>Acadêmico</option>
                <option value="Cultural" <?= $evento['categoria'] === 'Cultural' ? 'selected' : '' ?>>Cultural</option>
                <option value="Esportivo" <?= $evento['categoria'] === 'Esportivo' ? 'selected' : '' ?>>Esportivo</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Imagem atual</label><br>
            <img src="assets/img/<?= $evento['imagem'] ?>" width="200" class="rounded mb-2"><br>
            <label for="imagem" class="form-label">Alterar imagem (opcional)</label>
            <input type="file" class="form-control" id="imagem" name="imagem" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
