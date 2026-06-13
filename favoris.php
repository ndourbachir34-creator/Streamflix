<?php

// Favoris de l'utilisateur
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/OtherModels.php';
requireLogin();

// Supprimer un favori
if (isset($_GET['supprimer'])) {
    FavoriModel::supprimer($_SESSION['user_id'], (int)$_GET['supprimer']);
    redirect('/views/user/favoris.php');
}

$favoris   = FavoriModel::listerParUtilisateur($_SESSION['user_id']);
$pageTitle = "Mes favoris - StreamFlix";
require __DIR__ . '/../layouts/header.php';
?>

<div class="container">
    <h2 class="fw-bold mb-4"><i class="bi bi-heart-fill text-danger"></i> Mes favoris</h2>

    <?php if (empty($favoris)): ?>
    <div class="text-center py-5">
        <i class="bi bi-heart text-muted" style="font-size:3rem"></i>
        <p class="text-muted mt-3">Vous n'avez pas encore de favoris.</p>
        <a href="<?= BASE_URL ?>/views/user/catalogue.php" class="btn btn-danger">Parcourir le catalogue</a>
    </div>
    <?php else: ?>
    <div class="row g-3">
        <?php foreach ($favoris as $film): ?>
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card film-card h-100">
                <img src="<?= sanitize($film['affiche']) ?: 'https://via.placeholder.com/300x400/161b22/e22d3b?text=' . urlencode($film['titre']) ?>"
                     class="card-img-top" alt="<?= sanitize($film['titre']) ?>" style="height:200px;object-fit:cover;">
                <div class="card-body d-flex flex-column p-2">
                    <h6 class="card-title mb-1"><?= sanitize($film['titre']) ?></h6>
                    <p class="text-muted small mb-2">
                        <i class="bi bi-star-fill text-warning"></i> <?= number_format($film['note'], 1) ?>
                        &bull; <?= $film['annee'] ?>
                    </p>
                    <div class="d-flex gap-1 mt-auto">
                        <a href="<?= BASE_URL ?>/views/user/film_detail.php?id=<?= $film['id'] ?>" class="btn btn-danger btn-sm flex-grow-1">
                            <i class="bi bi-play-fill"></i> Voir
                        </a>
                        <a href="?supprimer=<?= $film['id'] ?>" class="btn btn-outline-secondary btn-sm"
                           onclick="return confirm('Retirer des favoris ?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
