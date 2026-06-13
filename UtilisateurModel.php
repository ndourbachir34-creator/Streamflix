<?php

// Model : Utilisateur
// Gère toutes les interactions avec la table utilisateurs
require_once __DIR__ . '/../config/config.php';

class UtilisateurModel {

    // Créer un utilisateur 
    public static function creer(array $data): bool {
        $db = getDB();
        $sql = "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe) VALUES (?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        $motDePasseHash = password_hash($data['mot_de_passe'], PASSWORD_DEFAULT);
        return $stmt->execute([$data['nom'], $data['prenom'], $data['email'], $motDePasseHash]);
    }

    // Trouver un utilisateur par email 
    public static function trouverParEmail(string $email): ?array {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    // Trouver un utilisateur par ID
    public static function trouverParId(int $id): ?array {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    // Lister tous les utilisateurs (Admin)
    public static function listerTous(): array {
        $db = getDB();
        return $db->query("SELECT id, nom, prenom, email, role, date_inscription FROM utilisateurs ORDER BY date_inscription DESC")->fetchAll();
    }

    // Modifier un utilisateur (Admin)
    public static function modifier(int $id, array $data): bool {
        $db = getDB();
        $stmt = $db->prepare("UPDATE utilisateurs SET nom=?, prenom=?, email=?, role=? WHERE id=?");
        return $stmt->execute([$data['nom'], $data['prenom'], $data['email'], $data['role'], $id]);
    }

    // Supprimer un utilisateur (Admin)
    public static function supprimer(int $id): bool {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM utilisateurs WHERE id=?");
        return $stmt->execute([$id]);
    }

    // Compter les utilisateurs (Stats admin)
    public static function compter(): int {
        $db = getDB();
        return (int) $db->query("SELECT COUNT(*) FROM utilisateurs WHERE role='user'")->fetchColumn();
    }

    // Vérifier si un email existe déjà
    public static function emailExiste(string $email): bool {
        $db = getDB();
        $stmt = $db->prepare("SELECT COUNT(*) FROM utilisateurs WHERE email=?");
        $stmt->execute([$email]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
?>
