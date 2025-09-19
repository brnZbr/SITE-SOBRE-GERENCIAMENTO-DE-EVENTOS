<?php
session_start();
require 'includes/db.php';
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-journal-check"></i> Sistema De Gestão De Eventos Estudantis
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
            <ul class="navbar-nav d-flex align-items-center">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php
                        $user_id = $_SESSION['user_id'];
                        $stmt = $conexao->prepare("SELECT foto_perfil FROM usuarios WHERE id = ?");
                        $stmt->bind_param("i", $user_id);
                        $stmt->execute();
                        $res = $stmt->get_result();
                        $user = $res->fetch_assoc();
                        $foto = (!empty($user['foto_perfil']) && file_exists("assets/perfis/" . $user['foto_perfil']))
                            ? $user['foto_perfil']
                            : 'default.png';
                    ?>

                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="bi bi-clipboard2-data-fill"></i> Meus Eventos
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-houses-fill"></i> Home
                        </a>
                    </li>

                    <!-- DROPDOWN DE PERFIL -->
                    <li class="nav-item dropdown ms-3">
                        <a href="#" class="nav-link dropdown-toggle p-0" id="perfilDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="assets/perfis/<?= htmlspecialchars($foto) ?>" alt="Foto de Perfil" width="38" height="38" class="rounded-circle">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="perfilDropdown">
                            <li><a class="dropdown-item" href="conta.php">Personalizar Perfil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Sair</a></li>
                        </ul>
                    </li>

                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            <i class="bi bi-box-arrow-in-right"></i> Entrar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">
                            <i class="bi bi-person-plus"></i> Cadastrar
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
