<?php

// Admin : Gestion des utilisateurs
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/UtilisateurModel.php';
requireAdmin();

// Suppression
if (isset($_GET['supprimer'])) {
    $idSuppr = (int)$_GET['supprimer'];
    if ($idSuppr !== (int)$_SESSION['user_id']) { 
        UtilisateurModel::supprimer($idSuppr);
        $_SESSION['success'] = "Utilisateur supprimé.";
    }
    redirect('/views/admin/utilisateurs_liste.php');
}

// Modification du rôle
$id   = isset($_GET['id']) ? (int)$_GET['id'] : null;
$user = $id ? UtilisateurModel::trouverParId($id) : null;
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
    $data = [
        'nom'    => sanitize($_POST['nom'] ?? ''),
        'prenom' => sanitize($_POST['prenom'] ?? ''),
        'email'  => filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL),
        'role'   => in_array($_POST['role'] ?? '', ['user', 'admin']) ? $_POST['role'] : 'user',
    ];
    UtilisateurModel::modifier($user['id'], $data);
    $_SESSION['success'] = "Utilisateur modifié.";
    redirect('/views/admin/utilisateurs_liste.php');
}

$utilisateurs = UtilisateurModel::listerTous();
$pageTitle    = "Gestion des utilisateurs - Admin";
require __DIR__ . '/../layouts/header.php';
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-people text-info"></i> Utilisateurs</h2>
        <span class="badge bg-info text-dark"><?= count($utilisateurs) ?> compte(s)</span>
    </div>

    <!-- Formulaire de modification -->
    <?php if ($user): ?>
    <div class="card p-4 mb-4 border-warning">
        <h5 class="mb-3 text-warning"><i class="bi bi-pencil"></i> Modifier : <?= sanitize($user['prenom'] . ' ' . $user['nom']) ?></h5>
        <form method="POST" action="">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control bg-dark border-secondary text-light"
                           value="<?= sanitize($user['nom']) ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" class="form-control bg-dark border-secondary text-light"
                           value="<?= sanitize($user['prenom']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control bg-dark border-secondary text-light"
                           value="<?= sanitize($user['email']) ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Rôle</label>
                    <select name="role" class="form-select bg-dark border-secondary text-light">
                        <option value="user"  <?= $user['role'] === 'user'  ? 'selected' : '' ?>>Utilisateur</option>
                        <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-warning text-dark"><i class="bi bi-check"></i> Enregistrer</button>
                    <a href="<?= BASE_URL ?>/views/admin/utilisateurs_liste.php" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- Tableau des utilisateurs -->
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-dark table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom complet</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Inscription</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($utilisateurs)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Aucun utilisateur.</td></tr>
                    <?php else: ?>
                    <?php foreach ($utilisateurs as $u): ?>
                    <tr <?= $u['id'] == $_SESSION['user_id'] ? 'class="table-warning text-dark"' : '' ?>>
                        <td class="text-muted small"><?= $u['id'] ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center"
                                     style="width:32px;height:32px;font-size:12px;font-weight:600;flex-shrink:0;">
                                    <?= strtoupper(substr($u['prenom'],0,1) . substr($u['nom'],0,1)) ?>
                                </div>
                                <?= sanitize($u['prenom'] . ' ' . $u['nom']) ?>
                                <?php if ($u['id'] == $_SESSION['user_id']): ?>
                                <span class="badge bg-info text-dark" style="font-size:10px;">Vous</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="small text-muted"><?= sanitize($u['email']) ?></td>
                        <td>
                            <span class="badge <?= $u['role'] === 'admin' ? 'bg-warning text-dark' : 'bg-secondary' ?>">
                                <?= $u['role'] === 'admin' ? '⭐ Admin' : 'Utilisateur' ?>
                            </span>
                        </td>
                        <td class="small text-muted"><?= date('d/m/Y', strtotime($u['date_inscription'])) ?></td>
                        <td class="text-center">
                            <a href="?id=<?= $u['id'] ?>" class="btn btn-outline-warning btn-sm" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if ($u['id'] != $_SESSION['user_id']): ?>
                            <a href="?supprimer=<?= $u['id'] ?>" class="btn btn-outline-danger btn-sm" title="Supprimer"
                               onclick="return confirm('Supprimer cet utilisateur et toutes ses données ?')">
                                <i class="bi bi-trash"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
