<?php
// Controller : Authentification
// Gère inscription, connexion, déconnexion
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/UtilisateurModel.php';

class AuthController {

    // Afficher le formulaire d'inscription
    public static function showRegister(): void {
        require __DIR__ . '/../views/user/register.php';
    }

    // Traiter l'inscription
    public static function register(): void {
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom      = sanitize($_POST['nom'] ?? '');
            $prenom   = sanitize($_POST['prenom'] ?? '');
            $email    = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
            $password = $_POST['mot_de_passe'] ?? '';
            $confirm  = $_POST['confirmer'] ?? '';

            // Validations simples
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
                // Création de l'utilisateur
                $succes = UtilisateurModel::creer([
                    'nom'          => $nom,
                    'prenom'       => $prenom,
                    'email'        => $email,
                    'mot_de_passe' => $password
                ]);
                if ($succes) {
                    $_SESSION['success'] = "Inscription réussie ! Connectez-vous.";
                    redirect('/views/user/login.php');
                } else {
                    $erreur = "Erreur lors de l'inscription.";
                }
            }
        }

        require __DIR__ . '/../views/user/register.php';
    }

    // Afficher le formulaire de connexion
    public static function showLogin(): void {
        require __DIR__ . '/../views/user/login.php';
    }

    // Traiter la connexion
    public static function login(): void {
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
            $password = $_POST['mot_de_passe'] ?? '';

            $user = UtilisateurModel::trouverParEmail($email);

            if ($user && password_verify($password, $user['mot_de_passe'])) {
                // Stockage des infos utilisateur dans la session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nom']     = $user['nom'];
                $_SESSION['prenom']  = $user['prenom'];
                $_SESSION['role']    = $user['role'];

                if ($user['role'] === 'admin') {
                    redirect('/views/admin/dashboard.php');
                } else {
                    redirect('/views/user/catalogue.php');
                }
            } else {
                $erreur = "Email ou mot de passe incorrect.";
            }
        }

        require __DIR__ . '/../views/user/login.php';
    }

    // Déconnexion
    public static function logout(): void {
        session_destroy();
        redirect('/index.php');
    }
}
?>
