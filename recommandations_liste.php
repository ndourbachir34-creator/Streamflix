<?php

// Vue Admin : Recommandations (CRUD)
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/OtherModels.php';
require_once __DIR__ . '/../../models/UtilisateurModel.php';
require_once __DIR__ . '/../../models/FilmModel.php';
requireAdmin();

// Suppression
if (isset($_GET['supprimer'])) {
    RecommandationModel::supprimer((int)$_GET['supprimer']);
    $_SESSION['success'] = "Recommandation supprimée.";
    redirect('/views/admin/recommandations_liste.php');
}

$erreur = '';

// Création manuelle
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = (int)($_POST['utilisateur_id'] ?? 0);
    $filmId = (int)($_POST['film_id'] ?? 0);
    $score  = min(1.0, max(0.0, (float)($_POST['score'] ?? 0)));

    if (!$userId || !$filmId) {
        $erreur = "Utilisateur et film sont obligatoires.";
    } else {
        $ok = RecommandationModel::creer($userId, $filmId, $score);
        if ($ok) {
            $_SESSION['success'] = "Recommandation ajoutée.";
            redirect('/views/admin/recommandations_liste.php');
        } else {
            $erreur = "Cette recommandation existe déjà pour cet utilisateur.";
        }
    }
}

$recommandations = RecommandationModel::listerTous();
$utilisateurs    = UtilisateurModel::listerTous();
$films           = FilmModel::listerTous();
$pageTitle       = "Recommandations - Admin";
require __DIR__ . '/../layouts/header.php';
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-stars text-success"></i> Recommandations</h2>
        <button class="btn btn-success" data-bs-toggle="collapse" data-bs-target="#formAjouter">
            <i class="bi bi-plus-circle"></i> Ajouter manuellement
        </button>
    </div>

    <!-- Formulaire d'ajout -->
    <div class="collapse mb-4 <?= $erreur ? 'show' : '' ?>" id="formAjouter">
        <div class="card p-4 border-success">
            <h5 class="mb-3 text-success">Nouvelle recommandation</h5>
            <?php if ($erreur): ?>
            <div class="alert alert-danger"><?= sanitize($erreur) ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Utilisateur</label>
                        <select name="utilisateur_id" class="form-select bg-dark border-secondary text-light" required>
                            <option value="">-- Choisir un utilisateur --</option>
                            <?php foreach ($utilisateurs as $u): ?>
                            <?php if ($u['role'] === 'user'): ?>
                            <option value="<?= $u['id'] ?>"><?= sanitize($u['prenom'] . ' ' . $u['nom']) ?></option>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Film</label>
                        <select name="film_id" class="form-select bg-dark border-secondary text-light" required>
                            <option value="">-- Choisir un film --</option>
                            <?php foreach ($films as $f): ?>
                            <option value="<?= $f['id'] ?>"><?= sanitize($f['titre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Score (0-1)</label>
                        <input type="number" name="score" step="0.01" min="0" max="1" value="0.75"
                               class="form-control bg-dark border-secondary text-light">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check"></i> Ajouter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des recommandations -->
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-dark table-hover mb-0">
                <thead>
                    <tr><th>#</th><th>Utilisateur</th><th>Film recommandé</th><th>Score</th><th class="text-center">Action</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($recommandations)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Aucune recommandation.</td></tr>
                    <?php else: ?>
                    <?php foreach ($recommandations as $r): ?>
                    <tr>
                        <td class="text-muted small"><?= $r['id'] ?></td>
                        <td>
                            <i class="bi bi-person-circle text-info"></i>
                            <?= sanitize($r['user_prenom'] . ' ' . $r['user_nom']) ?>
                        </td>
                        <td>
                            <i class="bi bi-film text-danger"></i>
                            <?= sanitize($r['film_titre']) ?>
                        </td>
                        <td>
                            <!-- Barre de progression pour le score -->
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:6px;background:#21262d;">
                                    <div class="progress-bar bg-success" style="width:<?= ($r['score'] * 100) ?>%"></div>
                                </div>
                                <small class="text-muted"><?= number_format($r['score'] * 100, 0) ?>%</small>
                            </div>
                        </td>
                        <td class="text-center">
                            <a href="?supprimer=<?= $r['id'] ?>" class="btn btn-outline-danger btn-sm"
                               onclick="return confirm('Supprimer cette recommandation ?')">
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
    <p class="text-muted small mt-2"><?= count($recommandations) ?> recommandation(s) au total</p>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
