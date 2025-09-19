
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mural de Eventos Públicos</title>
   <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
 
</head>
<body class="index-page">
  <?php include 'includes/header.php'; ?>
  <h2 class="text-center mt-5 p-3 text-dark">Mural de Eventos Públicos</h2>
  <div class="container-fluid px-5 mt-5">
    <div class="row g-4">
      <?php
      $stmt = $conexao->query("SELECT * FROM eventos_publicos ORDER BY id ASC");
      while ($evento = $stmt->fetch_assoc()):
      ?>
        <div class="col-12 col-md-6 col-lg-2 ">
          <div class="card h-100 d-flex flex-column">
            <img src="assets/IMG-HTML/<?= htmlspecialchars($evento['imagem']) ?>" class="card-img-top object-fit-cover" alt="Imagem">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($evento['titulo']) ?></h5>
              <p class="card-text"><?= htmlspecialchars(substr($evento['descricao'], 0, 100)) ?>...</p>
              <a href="evento.php?id=<?= $evento['id'] ?>" class="btn btn-dark">Ver Detalhes</a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
