<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titulo_pagina) ? $titulo_pagina . ' - ' : ''; ?>MercadoMax</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?php echo SITE_URL; ?>">
                <i class="fas fa-shopping-bag"></i> MercadoMax
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <form class="d-flex me-3" action="<?php echo SITE_URL; ?>pages/busca.php" method="GET" style="width: 300px;">
                            <input class="form-control me-2" type="search" name="q" placeholder="Buscar produtos...">
                            <button class="btn btn-outline-light" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </li>
                    <?php if (usuario_logado()): 
                        $usuario = usuario_atual();
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>pages/carrinho.php">
                                <i class="fas fa-shopping-cart"></i> Carrinho
                                <?php 
                                if (isset($_SESSION['carrinho']) && count($_SESSION['carrinho']) > 0) {
                                    echo '<span class="badge bg-danger">' . count($_SESSION['carrinho']) . '</span>';
                                }
                                ?>
                            </a>
                        </li>
                        <?php if ($usuario['role'] == ROLE_SELLER || $usuario['role'] == ROLE_ADMIN): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo SITE_URL; ?>seller/">
                                    <i class="fas fa-store"></i> Minha Loja
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if ($usuario['role'] == ROLE_ADMIN): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo SITE_URL; ?>admin/">
                                    <i class="fas fa-cog"></i> Admin
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($usuario['nome']); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>pages/perfil.php">Meu Perfil</a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>pages/pedidos.php">Meus Pedidos</a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>pages/enderecos.php">Meus Endereços</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>auth/logout.php">Sair</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>auth/login.php">
                                <i class="fas fa-sign-in-alt"></i> Entrar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>auth/registro.php">
                                <i class="fas fa-user-plus"></i> Registrar
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Conteúdo Principal -->
    <main class="py-4">
        <div class="container">
