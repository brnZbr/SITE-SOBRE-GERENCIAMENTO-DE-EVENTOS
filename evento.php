<?php
require 'includes/db.php';
include 'includes/header.php';
if (!isset($_GET['id'])) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Evento não encontrado.</div></div>";
    exit();
}
$evento_id = $_GET['id'];

// === TRATAR EDIÇÃO DE COMENTÁRIO ===
if (isset($_POST['salvar_edicao'], $_POST['comentario_id'], $_SESSION['user_id'])) {
    $comentario_editado = trim($_POST['comentario_editado']);
    $comentario_id = (int)$_POST['comentario_id'];
    $usuario_id = $_SESSION['user_id'];

    if (!empty($comentario_editado)) {
        // Verificar se o comentário pertence ao usuário
        $stmt = $conexao->prepare("SELECT usuario_id FROM comentarios_publicos WHERE id = ?");
        $stmt->bind_param("i", $comentario_id);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            if ($row['usuario_id'] == $usuario_id) {
                // Atualizar o comentário
                $stmt = $conexao->prepare("UPDATE comentarios_publicos SET comentario = ? WHERE id = ?");
                $stmt->bind_param("si", $comentario_editado, $comentario_id);
                $stmt->execute();
            }
        }
    }
    header("Location: evento.php?id=" . $evento_id);
    exit();
}

// === TRATAR NOVO COMENTÁRIO ===
if (isset($_POST['enviar_comentario']) && isset($_SESSION['user_id'])) {
    $comentario = trim($_POST['comentario']);
    $usuario_id = $_SESSION['user_id'];

    if (!empty($comentario)) {
        $stmt = $conexao->prepare("INSERT INTO comentarios_publicos (evento_id, usuario_id, comentario) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $evento_id, $usuario_id, $comentario);
        $stmt->execute();
        header("Location: evento.php?id=" . $evento_id);
        exit();
    }
}

// Pegar o id do comentário que será editado (se houver)
$editar_comentario_id = isset($_GET['editar_comentario']) ? (int)$_GET['editar_comentario'] : 0;

// Buscar dados do evento público
$stmt = $conexao->prepare("SELECT * FROM eventos_publicos WHERE id = ?");
$stmt->bind_param("i", $evento_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Evento não encontrado.</div></div>";
    exit();
}

$evento = $result->fetch_assoc();

// Buscar comentários do evento, incluindo id e usuario_id para controle de edição/exclusão
$stmt = $conexao->prepare("SELECT c.id, c.usuario_id, c.comentario, c.data_comentario, u.nome, u.foto_perfil FROM comentarios_publicos c 
                           JOIN usuarios u ON c.usuario_id = u.id 
                           WHERE c.evento_id = ? 
                           ORDER BY c.data_comentario DESC");
$stmt->bind_param("i", $evento_id);
$stmt->execute();
$comentarios = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title><?= htmlspecialchars($evento['titulo']) ?></title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
</head>
<body>

<div class="container mt-5">
  <a class="nav-link" href="index.php">
    <i class="bi bi-arrow-left-short fs-5"></i> Voltar
  </a>
  <h2><?= htmlspecialchars($evento['titulo']) ?></h2>
  <img src="assets/IMG-HTML/<?= htmlspecialchars($evento['imagem']) ?>" class="img-fluid rounded mb-3" alt="Imagem do Evento" />
  <p><?= nl2br(htmlspecialchars($evento['descricao'])) ?></p>
  <hr>

  <h4>Comentários</h4>

  <?php while ($coment = $comentarios->fetch_assoc()): ?>
  <div class="comentario position-relative p-3 border rounded mb-3" data-id="<?= $coment['id'] ?>">
    <div class="d-flex align-items-start">
      <img src="assets/perfis/<?= htmlspecialchars($coment['foto_perfil'] ?: 'default.png') ?>" width="40" height="40" class="rounded-circle me-2" alt="Foto de perfil" />
      <div>
        <strong><?= htmlspecialchars($coment['nome']) ?></strong><br />
        <small class="text-muted"><?= date('d/m/Y H:i', strtotime($coment['data_comentario'])) ?></small>
        <div class="comentario-texto">
          <p class="mb-0"><?= nl2br(htmlspecialchars($coment['comentario'])) ?></p>
        </div>
      </div>
    </div>

    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $coment['usuario_id']): ?>
    <div class="acoes-comentario position-absolute top-0 end-0 me-2 mt-2">
      <button type="button" class="btn btn-link btn-sm btn-editar-comentario p-1 text-dark">
        <i class="bi bi-brush"></i>
      </button>
      <a href="excluir_comentario.php?id=<?= $evento_id ?>&comentario=<?= $coment['id'] ?>" class="text-decoration-none text-danger  ms-2" onclick="return confirm('Deseja realmente excluir este comentário?')">
        <i class="bi bi-trash"></i>
      </a>
    </div>
    <?php endif; ?>
  </div>
  <?php endwhile; ?>

  <?php if (isset($_SESSION['user_id'])): ?>
  <form method="post" class="mt-4">
    <div class="mb-3">
      <label for="comentario" class="form-label">Comentar</label>
      <textarea class="form-control" name="comentario" id="comentario" rows="3" required></textarea>
    </div>
    <button type="submit" name="enviar_comentario" class="btn btn-primary">Enviar</button>
  </form>
  <?php else: ?>
  <p class="text-muted mt-3">Você precisa estar logado para comentar.</p>
  <?php endif; ?>
</div>

<script>



//codigo dos comentarios-edicao inline
document.querySelectorAll('.comentario').forEach(comentarioDiv => {
  const btnEditar = comentarioDiv.querySelector('.btn-editar-comentario');
  if (!btnEditar) return;

  const comentarioTextoDiv = comentarioDiv.querySelector('.comentario-texto');
  const comentarioTextoP = comentarioTextoDiv.querySelector('p');
  const textoOriginal = comentarioTextoP.innerText;

  btnEditar.addEventListener('click', () => {
    comentarioTextoP.contentEditable = true;
    comentarioTextoP.focus();
    btnEditar.style.display = 'none';

    const divBotoes = document.createElement('div');
    divBotoes.className = 'd-flex mt-2';

    const btnSalvar = document.createElement('button');
    btnSalvar.textContent = 'Salvar';
    btnSalvar.className = 'btn btn-success btn-sm me-2';

    const btnCancelar = document.createElement('button');
    btnCancelar.textContent = 'Cancelar';
    btnCancelar.className = 'btn btn-secondary btn-sm';

    divBotoes.appendChild(btnSalvar);
    divBotoes.appendChild(btnCancelar);
    comentarioTextoDiv.appendChild(divBotoes);

    btnSalvar.addEventListener('click', () => {
      const novoTexto = comentarioTextoP.innerText.trim();

      if (novoTexto.length === 0) {
        alert('O comentário não pode ficar vazio.');
        return;
      }

      fetch('editar_comentario.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${comentarioDiv.dataset.id}&comentario=${encodeURIComponent(novoTexto)}`
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          comentarioTextoP.contentEditable = false;
          btnEditar.style.display = 'inline-block';
          divBotoes.remove();
        } else {
          alert('Erro ao salvar comentário: ' + data.message);
        }
      })
      .catch(() => {
        alert('Erro na comunicação com o servidor.');
      });
    });

    btnCancelar.addEventListener('click', () => {
      comentarioTextoP.innerText = textoOriginal;
      comentarioTextoP.contentEditable = false;
      divBotoes.remove();
      btnEditar.style.display = 'inline-block';
    });
  });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


