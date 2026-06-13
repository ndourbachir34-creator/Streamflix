<?php

// Historique de l'utilisateur
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/OtherModels.php';
requireLogin();

if (isset($_GET['vider'])) {
    HistoriqueModel::viderParUtilisateur($_SESSION['user_id']);
    redirect('/views/user/historique.php');
}

$historique = HistoriqueModel::listerParUtilisateur($_SESSION['user_id']);
$pageTitle  = "Mon historique - StreamFlix";
require __DIR__ . '/../layouts/header.php';
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0"><i class="bi bi-clock-history text-warning"></i> Mon historique</h2>
        <?php if (!empty($historique)): ?>
        <a href="?vider=1" class="btn btn-outline-danger btn-sm"
           onclick="return confirm('Vider tout l\'historique ?')">
            <i class="bi bi-trash"></i> Vider l'historique
        </a>
        <?php endif; ?>
    </div>

    <?php if (empty($historique)): ?>
    <div class="text-center py-5">
        <i class="bi bi-clock text-muted" style="font-size:3rem"></i>
        <p class="text-muted mt-3">Votre historique est vide.</p>
        <a href="<?= BASE_URL ?>/views/user/catalogue.php" class="btn btn-danger">Découvrir des films</a>
    </div>
    <?php else: ?>
    <div class="list-group">
        <?php foreach ($historique as $film): ?>
        <a href="<?= BASE_URL ?>/views/user/film_detail.php?id=<?= $film['id'] ?>"
           class="list-group-item list-group-item-action bg-dark border-secondary text-light d-flex align-items-center gap-3">
            <img src="<?= sanitize($film['affiche']) ?: 'https://via.placeholder.com/60x80/161b22/e22d3b?text=Film' ?>"
                 style="width:50px;height:70px;object-fit:cover;border-radius:4px;" alt="">
            <div class="flex-grow-1">
                <h6 class="mb-0"><?= sanitize($film['titre']) ?></h6>
                <p class="text-muted small mb-0">
                    <i class="bi bi-star-fill text-warning"></i> <?= number_format($film['note'], 1) ?>
                    &bull; <?= $film['annee'] ?>
                    &bull; <span class="badge badge-category"><?= sanitize($film['categorie_nom'] ?? 'N/A') ?></span>
                </p>
            </div>
            <small class="text-muted">
                <i class="bi bi-clock"></i> <?= date('d/m/Y H:i', strtotime($film['date_vue'])) ?>
            </small>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
