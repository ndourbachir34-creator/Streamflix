<?php

// Model : Film
require_once __DIR__ . '/../config/config.php';

class FilmModel {

    // Lister tous les films + leur catégorie
    public static function listerTous(): array {
        $db = getDB();
        $sql = "SELECT f.*, c.nom AS categorie_nom 
                FROM films f 
                LEFT JOIN categories c ON f.categorie_id = c.id 
                ORDER BY f.titre";
        return $db->query($sql)->fetchAll();
    }

    // Lister les films 
    public static function listerAvecPagination(int $page = 1, int $parPage = 8, ?int $categorieId = null): array {
        $db = getDB();
        $offset = ($page - 1) * $parPage;
        if ($categorieId) {
            $stmt = $db->prepare("SELECT f.*, c.nom AS categorie_nom FROM films f LEFT JOIN categories c ON f.categorie_id = c.id WHERE f.categorie_id = ? ORDER BY f.titre LIMIT ? OFFSET ?");
            $stmt->execute([$categorieId, $parPage, $offset]);
        } else {
            $stmt = $db->prepare("SELECT f.*, c.nom AS categorie_nom FROM films f LEFT JOIN categories c ON f.categorie_id = c.id ORDER BY f.titre LIMIT ? OFFSET ?");
            $stmt->execute([$parPage, $offset]);
        }
        return $stmt->fetchAll();
    }

    // Compter les films 
    public static function compter(?int $categorieId = null): int {
        $db = getDB();
        if ($categorieId) {
            $stmt = $db->prepare("SELECT COUNT(*) FROM films WHERE categorie_id = ?");
            $stmt->execute([$categorieId]);
        } else {
            $stmt = $db->query("SELECT COUNT(*) FROM films");
        }
        return (int) $stmt->fetchColumn();
    }

    // Trouver un film 
    public static function trouverParId(int $id): ?array {
        $db = getDB();
        $stmt = $db->prepare("SELECT f.*, c.nom AS categorie_nom FROM films f LEFT JOIN categories c ON f.categorie_id = c.id WHERE f.id = ?");
        $stmt->execute([$id]);
        $film = $stmt->fetch();
        return $film ?: null;
    }

    // Créer un film
    public static function creer(array $data): bool {
        $db = getDB();
        $sql = "INSERT INTO films (titre, description, annee, duree, note, affiche, categorie_id) VALUES (?,?,?,?,?,?,?)";
        $stmt = $db->prepare($sql);
        return $stmt->execute([$data['titre'], $data['description'], $data['annee'], $data['duree'], $data['note'], $data['affiche'], $data['categorie_id']]);
    }

    // Modifier un film
    public static function modifier(int $id, array $data): bool {
        $db = getDB();
        $sql = "UPDATE films SET titre=?, description=?, annee=?, duree=?, note=?, affiche=?, categorie_id=? WHERE id=?";
        $stmt = $db->prepare($sql);
        return $stmt->execute([$data['titre'], $data['description'], $data['annee'], $data['duree'], $data['note'], $data['affiche'], $data['categorie_id'], $id]);
    }

    // Supprimer un film
    public static function supprimer(int $id): bool {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM films WHERE id=?");
        return $stmt->execute([$id]);
    }

    // Rechercher des films
    public static function rechercher(string $terme): array {
        $db = getDB();
        $stmt = $db->prepare("SELECT f.*, c.nom AS categorie_nom FROM films f LEFT JOIN categories c ON f.categorie_id = c.id WHERE f.titre LIKE ? OR f.description LIKE ?");
        $like = '%' . $terme . '%';
        $stmt->execute([$like, $like]);
        return $stmt->fetchAll();
    }
}
?>
