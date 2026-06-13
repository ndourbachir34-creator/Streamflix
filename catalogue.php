<?php

// Vue : Catalogue des films
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/FilmModel.php';
require_once __DIR__ . '/../../models/CategorieModel.php';

$page        = max(1, (int)($_GET['page'] ?? 1));
$categorieId = isset($_GET['categorie']) ? (int)$_GET['categorie'] : null;
$recherche   = sanitize($_GET['q'] ?? '');
$parPage     = 8;

if ($recherche) {
    $films      = FilmModel::rechercher($recherche);
    $total      = count($films);
    $totalPages = 1;
} else {
    $films      = FilmModel::listerAvecPagination($page, $parPage, $categorieId);
    $total      = FilmModel::compter($categorieId);
    $totalPages = max(1, ceil($total / $parPage));
}

$categories  = CategorieModel::listerTous();
$pageTitle   = "Catalogue - StreamFlix";
require __DIR__ . '/../layouts/header.php';
?>

<div class="container">
    <div class="row">

        <!-- Filtres -->
        <div class="col-lg-3 mb-4">
            <div class="card p-3">
                <h5 class="mb-3 fw-bold"><i class="bi bi-funnel"></i> Filtres</h5>

                <!-- Recherche -->
                <form method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="q" class="form-control bg-dark border-secondary text-light"
                               placeholder="Titre du film..." value="<?= sanitize($recherche) ?>">
                        <button class="btn btn-danger" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </form>

                <!-- Catégories -->
                <p class="text-muted small fw-bold mb-2">CATÉGORIES</p>
                <div class="list-group list-group-flush">
                    <a href="<?= BASE_URL ?>/views/user/catalogue.php"
                       class="list-group-item list-group-item-action bg-transparent border-secondary text-light <?= !$categorieId && !$recherche ? 'active' : '' ?>">
                        <i class="bi bi-film"></i> Tous les films
                        <span class="badge bg-secondary float-end"><?= FilmModel::compter() ?></span>
                    </a>
                    <?php foreach ($categories as $cat): ?>
                    <a href="<?= BASE_URL ?>/views/user/catalogue.php?categorie=<?= $cat['id'] ?>"
                       class="list-group-item list-group-item-action bg-transparent border-secondary text-light <?= $categorieId == $cat['id'] ? 'active' : '' ?>">
                        <i class="bi bi-tag"></i> <?= sanitize($cat['nom']) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Grille de films -->
        <div class="col-lg-9">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0">
                    <?php if ($recherche): ?>
                        Résultats pour "<span class="text-danger"><?= sanitize($recherche) ?></span>"
                    <?php elseif ($categorieId): ?>
                        Catégorie : <span class="text-danger"><?= sanitize($categories[array_search($categorieId, array_column($categories, 'id'))]['nom'] ?? '') ?></span>
                    <?php else: ?>
                        Tous les films
                    <?php endif; ?>
                </h4>
                <span class="text-muted small"><?= $total ?> film(s)</span>
            </div>

            <!-- Grille -->
            <?php if (empty($films)): ?>
            <div class="text-center py-5">
                <i class="bi bi-camera-video text-muted" style="font-size:3rem"></i>
                <p class="text-muted mt-3">Aucun film trouvé.</p>
                <a href="<?= BASE_URL ?>/views/user/catalogue.php" class="btn btn-outline-danger btn-sm">Voir tout le catalogue</a>
            </div>
            <?php else: ?>
            <div class="row g-3">
                <?php foreach ($films as $film): ?>
                <div class="col-sm-6 col-xl-3">
                    <div class="card film-card h-100">
                        <img src="<?= sanitize($film['affiche']) ?: 'https://via.placeholder.com/300x400/161b22/e22d3b?text=' . urlencode($film['titre']) ?>"
                             class="card-img-top" alt="<?= sanitize($film['titre']) ?>"
                             style="height:200px; object-fit:cover;">
                        <div class="card-body d-flex flex-column p-2">
                            <h6 class="card-title mb-1" style="font-size:0.85rem"><?= sanitize($film['titre']) ?></h6>
                            <p class="text-muted mb-1" style="font-size:0.75rem">
                                <i class="bi bi-star-fill text-warning"></i> <?= number_format($film['note'], 1) ?>
                                &bull; <?= $film['annee'] ?> &bull; <?= $film['duree'] ?> min
                            </p>
                            <span class="badge badge-category mb-2"><?= sanitize($film['categorie_nom'] ?? 'Non classé') ?></span>
                            <a href="<?= BASE_URL ?>/views/user/film_detail.php?id=<?= $film['id'] ?>" class="btn btn-danger btn-sm mt-auto">
                                <i class="bi bi-play-fill"></i> Voir
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a class="page-link bg-dark border-secondary text-light"
                           href="?page=<?= $i ?><?= $categorieId ? '&categorie='.$categorieId : '' ?>">
                            <?= $i ?>
                        </a>
                    </li>
                    <?php endfor; ?>
                </ul>
            </nav>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
