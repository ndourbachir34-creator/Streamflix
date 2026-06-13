<?php require_once __DIR__ . '/../../config/config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'StreamFlix' ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #0d1117; color: #e6edf3; }
        .navbar { background-color: #161b22 !important; border-bottom: 1px solid #30363d; }
        .navbar-brand { color: #e22d3b !important; font-weight: 700; font-size: 1.4rem; }
        .card { background-color: #161b22; border: 1px solid #30363d; color: #e6edf3; }
        .card:hover { border-color: #e22d3b; transition: border-color 0.2s; }
        .btn-danger { background-color: #e22d3b; border-color: #e22d3b; }
        .badge-category { background-color: #21262d; color: #8b949e; font-size: 0.75rem; }
        .film-card img { height: 280px; object-fit: cover; }
        .hero { background: linear-gradient(135deg, #161b22 0%, #0d1117 100%); }
        .text-muted { color: #8b949e !important; }
        .footer { background-color: #161b22; border-top: 1px solid #30363d; }
        .alert-success-msg { position: fixed; top: 70px; right: 20px; z-index: 9999; }
    </style>
</head>
<body>

<!-- Barre de navigation -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>/index.php">
            <i class="bi bi-play-circle-fill"></i> StreamFlix
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/index.php">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/views/user/catalogue.php">Catalogue</a>
                </li>
                <?php if (isConnected()): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/views/user/favoris.php">
                        <i class="bi bi-heart"></i> Favoris
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/views/user/historique.php">
                        <i class="bi bi-clock-history"></i> Historique
                    </a>
                </li>
                <?php endif; ?>
            </ul>

            <!-- Recherche rapide -->
            <form class="d-flex me-3" action="<?= BASE_URL ?>/views/user/catalogue.php" method="GET">
                <input class="form-control form-control-sm bg-dark border-secondary text-light me-2" type="search" name="q" placeholder="Rechercher un film..." style="width:200px">
                <button class="btn btn-outline-secondary btn-sm" type="submit"><i class="bi bi-search"></i></button>
            </form>

            <!-- Menu utilisateur -->
            <ul class="navbar-nav">
                <?php if (isConnected()): ?>
                    <?php if (isAdmin()): ?>
                    <li class="nav-item">
                        <a class="nav-link text-warning" href="<?= BASE_URL ?>/views/admin/dashboard.php">
                            <i class="bi bi-gear"></i> Admin
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= sanitize($_SESSION['prenom']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/controllers/AuthController.php?action=logout">
                                <i class="bi bi-box-arrow-right"></i> Déconnexion
                            </a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/views/user/login.php">Connexion</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-danger btn-sm ms-2 nav-link" href="<?= BASE_URL ?>/views/user/register.php">S'inscrire</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Message de succès -->
<?php if (isset($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible alert-success-msg" role="alert">
    <?= sanitize($_SESSION['success']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['success']); endif; ?>

<!-- Contenu principal -->
<main class="py-4">
