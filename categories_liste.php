<?php

// Vue Admin : Catégories (liste + formulaire)
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/CategorieModel.php';
requireAdmin();

if (isset($_GET['supprimer'])) {
    CategorieModel::supprimer((int)$_GET['supprimer']);
    redirect('/views/admin/categories_liste.php');
}

$id        = isset($_GET['id']) ? (int)$_GET['id'] : null;
$cat       = $id ? CategorieModel::trouverParId($id) : null;
$erreur    = '';
$showForm  = isset($_GET['ajouter']) || $cat;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ['nom' => sanitize($_POST['nom'] ?? ''), 'description' => sanitize($_POST['description'] ?? '')];
    if (empty($data['nom'])) {
        $erreur = "Le nom est obligatoire.";
        $showForm = true;
    } elseif ($cat) {
        CategorieModel::modifier($cat['id'], $data);
        redirect('/views/admin/categories_liste.php');
    } else {
        CategorieModel::creer($data);
        redirect('/views/admin/categories_liste.php');
    }
}

$categories = CategorieModel::listerTous();
$pageTitle  = "Gestion des catégories - Admin";
require __DIR__ . '/../layouts/header.php';
?>

<div class="container" style="max-width:800px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-tags text-warning"></i> Catégories</h2>
        <?php if (!$showForm): ?>
        <a href="?ajouter=1" class="btn btn-warning text-dark"><i class="bi bi-plus-circle"></i> Nouvelle catégorie</a>
        <?php endif; ?>
    </div>

    <?php if ($showForm): ?>
    <!-- Formulaire -->
    <div class="card p-4 mb-4">
        <h5 class="mb-3"><?= $cat ? 'Modifier : ' . sanitize($cat['nom']) : 'Nouvelle catégorie' ?></h5>
        <?php if ($erreur): ?><div class="alert alert-danger"><?= sanitize($erreur) ?></div><?php endif; ?>
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label fw-bold">Nom <span class="text-danger">*</span></label>
                <input type="text" name="nom" class="form-control bg-dark border-secondary text-light"
                       value="<?= sanitize($cat['nom'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" rows="2" class="form-control bg-dark border-secondary text-light"><?= sanitize($cat['description'] ?? '') ?></textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning text-dark">
                    <i class="bi bi-check"></i> <?= $cat ? 'Modifier' : 'Créer' ?>
                </button>
                <a href="<?= BASE_URL ?>/views/admin/categories_liste.php" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- Liste -->
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-dark table-hover mb-0">
                <thead><tr><th>#</th><th>Nom</th><th>Description</th><th class="text-center">Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($categories as $c): ?>
                    <tr>
                        <td class="text-muted small"><?= $c['id'] ?></td>
                        <td class="fw-bold"><?= sanitize($c['nom']) ?></td>
                        <td class="text-muted small"><?= sanitize(substr($c['description'] ?? '', 0, 60)) ?>...</td>
                        <td class="text-center">
                            <a href="?id=<?= $c['id'] ?>" class="btn btn-outline-warning btn-sm"><i class="bi bi-pencil"></i></a>
                            <a href="?supprimer=<?= $c['id'] ?>" class="btn btn-outline-danger btn-sm"
                               onclick="return confirm('Supprimer cette catégorie ?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
