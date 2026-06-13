<?php

// Inscription
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/UtilisateurModel.php';

if (isConnected()) redirect('/views/user/catalogue.php');

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom      = sanitize($_POST['nom'] ?? '');
    $prenom   = sanitize($_POST['prenom'] ?? '');
    $email    = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['mot_de_passe'] ?? '';
    $confirm  = $_POST['confirmer'] ?? '';

    if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Adresse email invalide.";
    } elseif (strlen($password) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } elseif ($password !== $confirm) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } elseif (UtilisateurModel::emailExiste($email)) {
        $erreur = "Cet email est déjà utilisé.";
    } else {
        UtilisateurModel::creer(['nom' => $nom, 'prenom' => $prenom, 'email' => $email, 'mot_de_passe' => $password]);
        $_SESSION['success'] = "Inscription réussie ! Connectez-vous.";
        redirect('/views/user/login.php');
    }
}

$pageTitle = "Inscription - StreamFlix";
require __DIR__ . '/../layouts/header.php';
?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-6">
        <div class="card p-4 shadow">
            <div class="text-center mb-4">
                <h2 class="text-danger fw-bold"><i class="bi bi-play-circle-fill"></i> StreamFlix</h2>
                <p class="text-muted">Créez votre compte gratuitement</p>
            </div>

            <?php if ($erreur): ?>
            <div class="alert alert-danger alert-dismissible">
                <i class="bi bi-exclamation-triangle"></i> <?= sanitize($erreur) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" class="form-control bg-dark border-secondary text-light"
                               placeholder="Dupont" required value="<?= sanitize($_POST['nom'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="prenom" class="form-control bg-dark border-secondary text-light"
                               placeholder="Jean" required value="<?= sanitize($_POST['prenom'] ?? '') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Adresse email</label>
                        <input type="email" name="email" class="form-control bg-dark border-secondary text-light"
                               placeholder="jean.dupont@email.com" required
                               value="<?= sanitize($_POST['email'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="mot_de_passe" class="form-control bg-dark border-secondary text-light"
                               placeholder="Min. 6 caractères" required minlength="6">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirmer le mot de passe</label>
                        <input type="password" name="confirmer" class="form-control bg-dark border-secondary text-light"
                               placeholder="••••••••" required>
                    </div>
                    <div class="col-12 d-grid mt-2">
                        <button type="submit" class="btn btn-danger btn-lg">
                            <i class="bi bi-person-plus"></i> Créer mon compte
                        </button>
                    </div>
                </div>
            </form>

            <hr class="border-secondary">
            <p class="text-center text-muted mb-0">
                Déjà un compte ?
                <a href="<?= BASE_URL ?>/views/user/login.php" class="text-danger">Se connecter</a>
            </p>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
