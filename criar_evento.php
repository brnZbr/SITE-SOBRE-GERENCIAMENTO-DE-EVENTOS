<?php
require 'includes/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $local = $_POST['local'];
    $data = $_POST['data'];
    $horario = $_POST['horario'];
    $categoria = $_POST['categoria'];
    $usuario_id = $_SESSION['user_id'];

    // Upload da imagem
    $nomeArquivo = $_FILES['imagem']['name'];
    $caminhoTemporario = $_FILES['imagem']['tmp_name'];

    // Cria nome único para evitar conflitos
    $nomeFinal = uniqid() . '_' . $nomeArquivo;
    $caminhoFinal = 'assets/img/' . $nomeFinal;

    // Move o arquivo para a pasta final
    move_uploaded_file($caminhoTemporario, $caminhoFinal);

    // Salva no banco
    $sql = "INSERT INTO eventos (titulo, descricao, local, data, horario, categoria, imagem, usuario_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sssssssi", $titulo, $descricao, $local, $data, $horario, $categoria, $nomeFinal, $usuario_id);
    $stmt->execute();

    header("Location: dashboard.php?sucesso=1");
    exit();
}
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-5">
     <a class="nav-link" href="dashboard.php">
    <i class="bi bi-arrow-left-short fs-5"></i> Voltar
  </a>
    <h2>Criar Novo Evento</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" class="form-control" id="titulo" name="titulo" required>
        </div>
        <div class="mb-3">
            <label for="descricao" class="form-label">Descrição</label>
            <textarea class="form-control" id="descricao" name="descricao" required></textarea>
        </div>
        <div class="mb-3">
            <label for="local" class="form-label">Local</label>
            <input type="text" class="form-control" id="local" name="local" required>
        </div>
        <div class="mb-3">
            <label for="data" class="form-label">Data</label>
            <input type="date" class="form-control" id="data" name="data" required min="2000-01-01" max="2100-12-31">
        </div>
        <div class="mb-3">
            <label for="horario" class="form-label">Horário</label>
            <input type="time" class="form-control" id="horario" name="horario" required>
        </div>
        <div class="mb-3">
            <label for="categoria" class="form-label">Categoria</label>
            <select class="form-control" id="categoria" name="categoria" required>
                <option value="Acadêmico">Acadêmico</option>
                <option value="Cultural">Cultural</option>
                <option value="Esportivo">Esportivo</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="imagem" class="form-label">Imagem do Evento</label>
            <input type="file" class="form-control" id="imagem" name="imagem" accept="image/*">
        </div>
        <button type="submit" class="btn btn-success">Salvar Evento</button>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
