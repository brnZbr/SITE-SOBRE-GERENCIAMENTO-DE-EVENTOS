<?php
require 'includes/db.php';
include 'includes/header.php';

//  MENSAGENS DO CRUD
 if (isset($_GET['editado']) && $_GET['editado'] == 1): ?>
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Evento atualizado com sucesso!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    </div>
<?php endif; 
 if (isset($_GET['sucesso'])): ?>
    <div class="alert alert-success">Evento criado com sucesso!</div>
<?php endif;

if (isset($_GET['removido'])): ?>
    <div class="alert alert-danger">Evento excluído com sucesso.</div>
<?php endif; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
//

$user_id = $_SESSION['user_id'];
if (!empty($_GET['categoria'])) {
    $categoria = $_GET['categoria'];
    $stmt = $conexao->prepare("SELECT * FROM eventos WHERE usuario_id = ? AND categoria = ? ORDER BY data DESC");
    $stmt->bind_param("is", $user_id, $categoria);
} else {
    $stmt = $conexao->prepare("SELECT * FROM eventos WHERE usuario_id = ? ORDER BY data DESC");
    $stmt->bind_param("i", $user_id);
}
$stmt->execute();
$resultado = $stmt->get_result(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mural Privado </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
     <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dash-page">
    <div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-dark">Meus Eventos</h2>
        
        <a href="criar_evento.php" class="btn btn-dark btn-criar">
            <i class="bi bi-plus-circle"></i> Criar Novo Evento
        </a>
    </div>

     <!-- Botões de filtro -->
    <div class="mb-4">
        <h5 class="text-dark">Filtrar por Categoria:</h5>
        <div class="btn-group" role="group">
            <a href="dashboard.php" class="btn btn-outline-secondary <?= empty($_GET['categoria']) ? 'active' : '' ?>">Todos</a>
            <a href="dashboard.php?categoria=Acadêmico" class="btn btn-outline-dark <?= (isset($_GET['categoria']) && $_GET['categoria'] === 'Acadêmico') ? 'active' : '' ?>">Acadêmico</a>
            <a href="dashboard.php?categoria=Cultural" class="btn btn-outline-dark <?= (isset($_GET['categoria']) && $_GET['categoria'] === 'Cultural') ? 'active' : '' ?>">Cultural</a>
            <a href="dashboard.php?categoria=Esportivo" class="btn btn-outline-dark <?= (isset($_GET['categoria']) && $_GET['categoria'] === 'Esportivo') ? 'active' : '' ?>">Esportivo</a>
        </div>
    </div>

     <!-- Lista de eventos -->
    <?php if ($resultado->num_rows > 0): ?>
        <div class="row">
            <?php while ($evento = $resultado->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-6 mb-4">
                    <div class="card h-100">
                        <img src="assets/img/<?= htmlspecialchars($evento['imagem']) ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($evento['titulo']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($evento['descricao']) ?></p>
                            <p class="card-text">
                                <?= htmlspecialchars($evento['data']) ?> às <?= htmlspecialchars($evento['horario']) ?><br>
                                Local: <?= htmlspecialchars($evento['local']) ?>
                            </p>
                           
                             <div class="d-flex justify-content-between mt-auto"> <!-- mt-auto é a chave! -->
                             <a href="editar_evento.php?id=<?= $evento['id'] ?>" class="btn btn-sm btn-dark btn-editar">
                             <i class="bi bi-pencil"></i> Editar
                            </a>
                             <a href="deletar_evento.php?id=<?= $evento['id'] ?>" class="btn btn-sm btn-dark btn-excluir" onclick="return confirm('Tem certeza?');">
                             <i class="bi bi-trash"></i> Excluir
                            </a>
                    </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">Nenhum evento encontrado.</div>
    <?php endif; ?>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>




    <script>
    // Faz alertas sumirem automaticamente após 4 segundos
    setTimeout(() => {
        const alertas = document.querySelectorAll('.alert');
        alertas.forEach(alerta => {
            alerta.classList.add('fade');
            setTimeout(() => alerta.remove(), 500); // remove do DOM após o fade
        });
    }, 4000); // tempo em milissegundos
</script>
<?php include 'includes/footer.php'; ?>
</body>
</html>

