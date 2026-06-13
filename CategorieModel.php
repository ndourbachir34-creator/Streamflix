<?php

// Model : Categorie
require_once __DIR__ . '/../config/config.php';

class CategorieModel {

    public static function listerTous(): array {
        return getDB()->query("SELECT * FROM categories ORDER BY nom")->fetchAll();
    }

    public static function trouverParId(int $id): ?array {
        $stmt = getDB()->prepare("SELECT * FROM categories WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function creer(array $data): bool {
        $stmt = getDB()->prepare("INSERT INTO categories (nom, description) VALUES (?,?)");
        return $stmt->execute([$data['nom'], $data['description']]);
    }

    public static function modifier(int $id, array $data): bool {
        $stmt = getDB()->prepare("UPDATE categories SET nom=?, description=? WHERE id=?");
        return $stmt->execute([$data['nom'], $data['description'], $id]);
    }

    public static function supprimer(int $id): bool {
        $stmt = getDB()->prepare("DELETE FROM categories WHERE id=?");
        return $stmt->execute([$id]);
    }

    public static function compter(): int {
        return (int) getDB()->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    }
}
?>
