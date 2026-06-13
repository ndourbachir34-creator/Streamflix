<?php

// Formulaire film (création & modification)
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/FilmModel.php';
require_once __DIR__ . '/../../models/CategorieModel.php';
requireAdmin();

$id         = isset($_GET['id']) ? (int)$_GET['id'] : null;
$film       = $id ? FilmModel::trouverParId($id) : null;
$categories = CategorieModel::listerTous();
$erreur     = '';
$modeEdition = ($film !== null);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'titre'        => sanitize($_POST['titre'] ?? ''),
        'description'  => sanitize($_POST['description'] ?? ''),
        'annee'        => (int)($_POST['annee'] ?? date('Y')),
        'duree'        => (int)($_POST['duree'] ?? 0),
        'note'         => min(10, max(0, (float)($_POST['note'] ?? 0))),
        'affiche'      => sanitize($_POST['affiche'] ?? ''),
        'categorie_id' => (int)($_POST['categorie_id'] ?? 0) ?: null,
    ];
    if (empty($data['titre'])) {
        $erreur = "Le titre est obligatoire.";
    } elseif ($modeEdition) {
        FilmModel::modifier($id, $data);
        $_SESSION['success'] = "Film modifié avec succès.";
        redirect('/views/admin/films_liste.php');
    } else {
        FilmModel::creer($data);
        $_SESSION['success'] = "Film ajouté avec succès.";
        redirect('/views/admin/films_liste.php');
    }
}

$pageTitle = ($modeEdition ? "Modifier" : "Ajouter") . " un film - Admin";
require __DIR__ . '/../layouts/header.php';
?>

<div class="container" style="max-width:700px;">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/views/admin/dashboard.php" class="text-danger">Admin</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/views/admin/films_liste.php" class="text-danger">Films</a></li>
            <li class="breadcrumb-item active"><?= $modeEdition ? 'Modifier' : 'Ajouter' ?></li>
        </ol>
    </nav>

    <div class="card p-4">
        <h3 class="fw-bold mb-4">
            <i class="bi bi-<?= $modeEdition ? 'pencil' : 'plus-circle' ?> text-danger"></i>
            <?= $modeEdition ? 'Modifier : ' . sanitize($film['titre']) : 'Ajouter un film' ?>
        </h3>

        <?php if ($erreur): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= sanitize($erreur) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-bold">Titre <span class="text-danger">*</span></label>
                    <input type="text" name="titre" class="form-control bg-dark border-secondary text-light"
                           value="<?= sanitize($film['titre'] ?? '') ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" rows="3" class="form-control bg-dark border-secondary text-light"><?= sanitize($film['description'] ?? '') ?></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Année</label>
                    <input type="number" name="annee" class="form-control bg-dark border-secondary text-light"
                           min="1900" max="<?= date('Y') + 2 ?>" value="<?= $film['annee'] ?? date('Y') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Durée (min)</label>
                    <input type="number" name="duree" class="form-control bg-dark border-secondary text-light"
                           min="1" value="<?= $film['duree'] ?? '' ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Note (/10)</label>
                    <input type="number" name="note" class="form-control bg-dark border-secondary text-light"
                           min="0" max="10" step="0.1" value="<?= $film['note'] ?? '' ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Catégorie</label>
                    <select name="categorie_id" class="form-select bg-dark border-secondary text-light">
                        <option value="">-- Aucune catégorie --</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($film['categorie_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                            <?= sanitize($cat['nom']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">URL de l'affiche</label>
                    <input type="text" name="affiche" class="form-control bg-dark border-secondary text-light"
                           placeholder="https://... ou nom-fichier.jpg"
                           value="<?= sanitize($film['affiche'] ?? '') ?>">
                </div>
                <div class="col-12 d-flex gap-2 mt-2">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-check-circle"></i> <?= $modeEdition ? 'Enregistrer les modifications' : 'Ajouter le film' ?>
                    </button>
                    <a href="<?= BASE_URL ?>/views/admin/films_liste.php" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
