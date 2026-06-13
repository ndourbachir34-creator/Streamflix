<?php

// Tableau de bord Administrateur
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/FilmModel.php';
require_once __DIR__ . '/../../models/UtilisateurModel.php';
require_once __DIR__ . '/../../models/CategorieModel.php';
require_once __DIR__ . '/../../models/OtherModels.php';
requireAdmin();

// Statistiques
$stats = [
    'films'        => FilmModel::compter(),
    'utilisateurs' => UtilisateurModel::compter(),
    'categories'   => CategorieModel::compter(),
    'favoris'      => FavoriModel::compterTotal(),
    'historiques'  => HistoriqueModel::compterTotal(),
];

// Derniers utilisateurs
$derniersUsers = array_slice(UtilisateurModel::listerTous(), 0, 5);
// Derniers films
$derniersFilms = array_slice(FilmModel::listerTous(), 0, 5);

$pageTitle = "Administration - StreamFlix";
require __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid px-4">

    <!-- En-tête admin -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            <i class="bi bi-speedometer2 text-warning"></i> Tableau de bord Admin
        </h2>
        <span class="badge bg-warning text-dark"><i class="bi bi-person-fill-gear"></i> Administrateur</span>
    </div>

    <!-- Cartes statistiques -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg">
            <div class="card text-center p-3">
                <i class="bi bi-film text-danger fs-2 mb-2"></i>
                <h3 class="fw-bold text-danger"><?= $stats['films'] ?></h3>
                <p class="text-muted mb-0 small">Films</p>
            </div>
        </div>
        <div class="col-sm-6 col-lg">
            <div class="card text-center p-3">
                <i class="bi bi-people text-info fs-2 mb-2"></i>
                <h3 class="fw-bold text-info"><?= $stats['utilisateurs'] ?></h3>
                <p class="text-muted mb-0 small">Utilisateurs</p>
            </div>
        </div>
        <div class="col-sm-6 col-lg">
            <div class="card text-center p-3">
                <i class="bi bi-tags text-warning fs-2 mb-2"></i>
                <h3 class="fw-bold text-warning"><?= $stats['categories'] ?></h3>
                <p class="text-muted mb-0 small">Catégories</p>
            </div>
        </div>
        <div class="col-sm-6 col-lg">
            <div class="card text-center p-3">
                <i class="bi bi-heart text-danger fs-2 mb-2"></i>
                <h3 class="fw-bold text-danger"><?= $stats['favoris'] ?></h3>
                <p class="text-muted mb-0 small">Favoris total</p>
            </div>
        </div>
        <div class="col-sm-6 col-lg">
            <div class="card text-center p-3">
                <i class="bi bi-eye text-success fs-2 mb-2"></i>
                <h3 class="fw-bold text-success"><?= $stats['historiques'] ?></h3>
                <p class="text-muted mb-0 small">Visionnages</p>
            </div>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="row g-2 mb-4">
        <div class="col-auto"><a href="<?= BASE_URL ?>/views/admin/films_liste.php" class="btn btn-danger"><i class="bi bi-film"></i> Gérer les films</a></div>
        <div class="col-auto"><a href="<?= BASE_URL ?>/views/admin/categories_liste.php" class="btn btn-warning"><i class="bi bi-tags"></i> Gérer les catégories</a></div>
        <div class="col-auto"><a href="<?= BASE_URL ?>/views/admin/utilisateurs_liste.php" class="btn btn-info"><i class="bi bi-people"></i> Gérer les utilisateurs</a></div>
        <div class="col-auto"><a href="<?= BASE_URL ?>/views/admin/recommandations_liste.php" class="btn btn-outline-success"><i class="bi bi-stars"></i> Recommandations</a></div>
    </div>

    <!-- Tableaux récents -->
    <div class="row g-4">

        <!-- Derniers utilisateurs -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center py-2">
                    <span class="fw-bold"><i class="bi bi-people"></i> Derniers utilisateurs</span>
                    <a href="<?= BASE_URL ?>/views/admin/utilisateurs_liste.php" class="btn btn-outline-info btn-sm">Voir tout</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-dark table-hover mb-0">
                        <thead><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Inscription</th></tr></thead>
                        <tbody>
                            <?php foreach ($derniersUsers as $u): ?>
                            <tr>
                                <td><?= sanitize($u['prenom'] . ' ' . $u['nom']) ?></td>
                                <td class="small text-muted"><?= sanitize($u['email']) ?></td>
                                <td><span class="badge <?= $u['role'] === 'admin' ? 'bg-warning text-dark' : 'bg-secondary' ?>"><?= $u['role'] ?></span></td>
                                <td class="small text-muted"><?= date('d/m/Y', strtotime($u['date_inscription'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Derniers films -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center py-2">
                    <span class="fw-bold"><i class="bi bi-film"></i> Films récents</span>
                    <a href="<?= BASE_URL ?>/views/admin/films_liste.php" class="btn btn-outline-danger btn-sm">Voir tout</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-dark table-hover mb-0">
                        <thead><tr><th>Titre</th><th>Catégorie</th><th>Note</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($derniersFilms as $f): ?>
                            <tr>
                                <td><?= sanitize($f['titre']) ?></td>
                                <td class="small"><span class="badge badge-category"><?= sanitize($f['categorie_nom'] ?? 'N/A') ?></span></td>
                                <td><i class="bi bi-star-fill text-warning"></i> <?= number_format($f['note'], 1) ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>/views/admin/film_form.php?id=<?= $f['id'] ?>" class="btn btn-outline-warning btn-sm py-0"><i class="bi bi-pencil"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
