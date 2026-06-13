<?php

// Vue : Détail d'un film
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/FilmModel.php';
require_once __DIR__ . '/../../models/OtherModels.php';

$id   = (int)($_GET['id'] ?? 0);
$film = FilmModel::trouverParId($id);
if (!$film) { echo "Film introuvable."; exit(); }

// Enregistrer dans l'historique 
if (isConnected()) {
    HistoriqueModel::enregistrer($_SESSION['user_id'], $id);
    $estFavori = FavoriModel::estFavori($_SESSION['user_id'], $id);

    // Action favori
    if (isset($_GET['action'])) {
        if ($_GET['action'] === 'ajouter_favori') {
            FavoriModel::ajouter($_SESSION['user_id'], $id);
            $estFavori = true;
        } elseif ($_GET['action'] === 'retirer_favori') {
            FavoriModel::supprimer($_SESSION['user_id'], $id);
            $estFavori = false;
        }
    }
} else {
    $estFavori = false;
}

$pageTitle = sanitize($film['titre']) . " - StreamFlix";
require __DIR__ . '/../layouts/header.php';
?>

<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php" class="text-danger">Accueil</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/views/user/catalogue.php" class="text-danger">Catalogue</a></li>
            <li class="breadcrumb-item active"><?= sanitize($film['titre']) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Affiche -->
        <div class="col-md-4 col-lg-3">
            <img src="<?= sanitize($film['affiche']) ?: 'https://via.placeholder.com/300x450/161b22/e22d3b?text=' . urlencode($film['titre']) ?>"
                 class="img-fluid rounded shadow" alt="<?= sanitize($film['titre']) ?>"
                 style="width:100%; max-height:400px; object-fit:cover;">
        </div>

        <!-- Informations -->
        <div class="col-md-8 col-lg-9">
            <h1 class="h2 fw-bold"><?= sanitize($film['titre']) ?></h1>

            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge bg-warning text-dark">
                    <i class="bi bi-star-fill"></i> <?= number_format($film['note'], 1) ?>/10
                </span>
                <span class="badge bg-secondary"><i class="bi bi-calendar"></i> <?= $film['annee'] ?></span>
                <span class="badge bg-secondary"><i class="bi bi-clock"></i> <?= $film['duree'] ?> min</span>
                <?php if ($film['categorie_nom']): ?>
                <span class="badge bg-danger"><?= sanitize($film['categorie_nom']) ?></span>
                <?php endif; ?>
            </div>

            <p class="lead text-muted"><?= sanitize($film['description']) ?></p>

            <div class="d-flex gap-2 mt-4">
                <!-- Bouton de lecture -->
                <button class="btn btn-danger btn-lg" onclick="alert('Fonctionnalité de streaming non incluse dans ce projet.')">
                    <i class="bi bi-play-circle-fill"></i> Regarder
                </button>

                <!-- Bouton favori -->
                <?php if (isConnected()): ?>
                <?php if ($estFavori): ?>
                <a href="?id=<?= $id ?>&action=retirer_favori" class="btn btn-outline-danger btn-lg">
                    <i class="bi bi-heart-fill"></i> Retirer des favoris
                </a>
                <?php else: ?>
                <a href="?id=<?= $id ?>&action=ajouter_favori" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-heart"></i> Ajouter aux favoris
                </a>
                <?php endif; ?>
                <?php else: ?>
                <a href="<?= BASE_URL ?>/views/user/login.php" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-heart"></i> Connectez-vous pour ajouter aux favoris
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
