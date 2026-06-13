<?php

// Connexion
require_once __DIR__ . '/../../config/config.php';

// Redirection après connexion
if (isConnected()) {
    redirect(isAdmin() ? '/views/admin/dashboard.php' : '/views/user/catalogue.php');
}

// Traitement du formulaire de connexion
require_once __DIR__ . '/../../models/UtilisateurModel.php';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['mot_de_passe'] ?? '';
    $user     = UtilisateurModel::trouverParEmail($email);

    if ($user && password_verify($password, $user['mot_de_passe'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nom']     = $user['nom'];
        $_SESSION['prenom']  = $user['prenom'];
        $_SESSION['role']    = $user['role'];

        redirect($user['role'] === 'admin' ? '/views/admin/dashboard.php' : '/views/user/catalogue.php');
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}

$pageTitle = "Connexion - StreamFlix";
require __DIR__ . '/../layouts/header.php';
?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="col-md-5">
        <div class="card p-4 shadow">
            <div class="text-center mb-4">
                <h2 class="text-danger fw-bold"><i class="bi bi-play-circle-fill"></i> StreamFlix</h2>
                <p class="text-muted">Connectez-vous à votre compte</p>
            </div>

            <?php if ($erreur): ?>
            <div class="alert alert-danger alert-dismissible">
                <i class="bi bi-exclamation-triangle"></i> <?= sanitize($erreur) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= sanitize($_SESSION['success']) ?></div>
            <?php unset($_SESSION['success']); endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Adresse email</label>
                    <input type="email" name="email" class="form-control bg-dark border-secondary text-light"
                           placeholder="votre@email.com" required
                           value="<?= sanitize($_POST['email'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Mot de passe</label>
                    <input type="password" name="mot_de_passe" class="form-control bg-dark border-secondary text-light"
                           placeholder="••••••••" required>
                </div>
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-danger btn-lg">
                        <i class="bi bi-box-arrow-in-right"></i> Se connecter
                    </button>
                </div>
            </form>

            <hr class="border-secondary">
            <p class="text-center text-muted mb-0">
                Pas encore de compte ?
                <a href="<?= BASE_URL ?>/views/user/register.php" class="text-danger">S'inscrire</a>
            </p>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
