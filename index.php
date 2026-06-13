<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/models/FilmModel.php';
require_once __DIR__ . '/models/CategorieModel.php';

$pageTitle = "StreamFlix - Accueil";
$derniersFilms = FilmModel::listerAvecPagination(1, 4); // 4 films récents
$categories    = CategorieModel::listerTous();
?>
<?php require __DIR__ . '/views/layouts/header.php'; ?>

<!-- Hero Section -->
<div class="hero py-5 mb-4">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">
            <span class="text-danger"><i class="bi bi-play-circle-fill"></i> StreamFlix</span>
        </h1>
        <p class="lead text-muted mb-4">Découvrez des milliers de films. Créez vos listes de favoris.<br>Recevez des recommandations personnalisées.</p>
        <?php if (!isConnected()): ?>
        <a href="<?= BASE_URL ?>/views/user/register.php" class="btn btn-danger btn-lg me-2">
            <i class="bi bi-person-plus"></i> S'inscrire gratuitement
        </a>
        <a href="<?= BASE_URL ?>/views/user/catalogue.php" class="btn btn-outline-light btn-lg">
            <i class="bi bi-film"></i> Voir le catalogue
        </a>
        <?php else: ?>
        <a href="<?= BASE_URL ?>/views/user/catalogue.php" class="btn btn-danger btn-lg">
            <i class="bi bi-film"></i> Accéder au catalogue
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="container">

    <!-- Catégories -->
    <section class="mb-5">
        <h2 class="h4 mb-3 fw-bold">Parcourir par catégorie</h2>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($categories as $cat): ?>
            <a href="<?= BASE_URL ?>/views/user/catalogue.php?categorie=<?= $cat['id'] ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-tag"></i> <?= sanitize($cat['nom']) ?>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Films à la une -->
    <section class="mb-5">
        <h2 class="h4 mb-3 fw-bold">Films à la une</h2>
        <div class="row g-3">
            <?php foreach ($derniersFilms as $film): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="card film-card h-100">
                    <img src="<?= sanitize($film['affiche']) ?: 'https://via.placeholder.com/300x400/161b22/e22d3b?text=' . urlencode($film['titre']) ?>"
                         class="card-img-top" alt="<?= sanitize($film['titre']) ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fs-6"><?= sanitize($film['titre']) ?></h5>
                        <p class="text-muted small mb-2">
                            <i class="bi bi-star-fill text-warning"></i> <?= number_format($film['note'], 1) ?>
                            &bull; <?= $film['annee'] ?>
                        </p>
                        <span class="badge badge-category mb-2"><?= sanitize($film['categorie_nom'] ?? 'Non classé') ?></span>
                        <a href="<?= BASE_URL ?>/views/user/film_detail.php?id=<?= $film['id'] ?>" class="btn btn-danger btn-sm mt-auto">
                            <i class="bi bi-play-fill"></i> Voir le film
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-3">
            <a href="<?= BASE_URL ?>/views/user/catalogue.php" class="btn btn-outline-danger">
                Voir tous les films <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </section>

    <!-- Avantages -->
    <section class="row g-4 text-center mb-5 py-4">
        <div class="col-md-4">
            <i class="bi bi-heart-fill text-danger fs-2"></i>
            <h5 class="mt-2">Favoris personnels</h5>
            <p class="text-muted small">Sauvegardez vos films préférés pour les retrouver facilement.</p>
        </div>
        <div class="col-md-4">
            <i class="bi bi-clock-history text-warning fs-2"></i>
            <h5 class="mt-2">Historique de visionnage</h5>
            <p class="text-muted small">Retrouvez les films que vous avez consultés récemment.</p>
        </div>
        <div class="col-md-4">
            <i class="bi bi-stars text-info fs-2"></i>
            <h5 class="mt-2">Recommandations</h5>
            <p class="text-muted small">Découvrez des films similaires à vos coups de cœur.</p>
        </div>
    </section>

</div>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
