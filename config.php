<?php

// StreamFlix - Configuration centrale

// Paramètres de la base de données

// Pour Render : remplacement par les variables d'environnement
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'streamflix');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// URL de base du projet
define('BASE_URL', getenv('BASE_URL') ?: 'http://localhost/streamflix');

// Démarrage automatique de la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Connexion PDO 
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die("Erreur de connexion à la base de données : " . $e->getMessage());
        }
    }
    return $pdo;
}

// Fonctions 
function redirect(string $url): void {
    header("Location: " . BASE_URL . $url);
    exit();
}

function isConnected(): bool {
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin(): void {
    if (!isConnected()) {
        redirect('/views/user/login.php');
    }
}

function requireAdmin(): void {
    if (!isAdmin()) {
        redirect('/views/user/login.php');
    }
}

function sanitize(string $str): string {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}
?>
