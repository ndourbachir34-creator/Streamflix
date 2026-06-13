<?php

// Admin : Liste des films (CRUD)
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/FilmModel.php';
requireAdmin();

// Suppression
if (isset($_GET['supprimer'])) {
    FilmModel::supprimer((int)$_GET['supprimer']);
    $_SESSION['success'] = "Film supprimé avec succès.";
    redirect('/views/admin/films_liste.php');
}

$films     = FilmModel::listerTous();
$pageTitle = "Gestion des films - Admin";
require __DIR__ . '/../layouts/header.php';
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-film text-danger"></i> Gestion des films</h2>
        <a href="<?= BASE_URL ?>/views/admin/film_form.php" class="btn btn-danger">
            <i class="bi bi-plus-circle"></i> Ajouter un film
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-dark table-hover mb-0">
                <thead class="table-secondary text-dark">
                    <tr>
                        <th>#</th><th>Titre</th><th>Catégorie</th><th>Année</th>
                        <th>Durée</th><th>Note</th><th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($films)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Aucun film enregistré.</td></tr>
                    <?php else: ?>
                    <?php foreach ($films as $f): ?>
                    <tr>
                        <td class="text-muted small"><?= $f['id'] ?></td>
                        <td><?= sanitize($f['titre']) ?></td>
                        <td><span class="badge badge-category"><?= sanitize($f['categorie_nom'] ?? 'N/A') ?></span></td>
                        <td><?= $f['annee'] ?></td>
                        <td><?= $f['duree'] ?> min</td>
                        <td><i class="bi bi-star-fill text-warning"></i> <?= number_format($f['note'], 1) ?></td>
                        <td class="text-center">
                            <a href="<?= BASE_URL ?>/views/user/film_detail.php?id=<?= $f['id'] ?>" class="btn btn-outline-secondary btn-sm" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/views/admin/film_form.php?id=<?= $f['id'] ?>" class="btn btn-outline-warning btn-sm" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="?supprimer=<?= $f['id'] ?>" class="btn btn-outline-danger btn-sm" title="Supprimer"
                               onclick="return confirm('Supprimer ce film ?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <p class="text-muted small mt-2"><?= count($films) ?> film(s) au total</p>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
