<?php

// Model : Favori
require_once __DIR__ . '/../config/config.php';

class FavoriModel {

    public static function listerParUtilisateur(int $userId): array {
        $stmt = getDB()->prepare("SELECT f.*, c.nom AS categorie_nom FROM favoris fav JOIN films f ON fav.film_id = f.id LEFT JOIN categories c ON f.categorie_id = c.id WHERE fav.utilisateur_id = ? ORDER BY fav.date_ajout DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function ajouter(int $userId, int $filmId): bool {
        try {
            $stmt = getDB()->prepare("INSERT INTO favoris (utilisateur_id, film_id) VALUES (?,?)");
            return $stmt->execute([$userId, $filmId]);
        } catch (PDOException $e) {
            return false; 
        }
    }

    public static function supprimer(int $userId, int $filmId): bool {
        $stmt = getDB()->prepare("DELETE FROM favoris WHERE utilisateur_id=? AND film_id=?");
        return $stmt->execute([$userId, $filmId]);
    }

    public static function estFavori(int $userId, int $filmId): bool {
        $stmt = getDB()->prepare("SELECT COUNT(*) FROM favoris WHERE utilisateur_id=? AND film_id=?");
        $stmt->execute([$userId, $filmId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function compterTotal(): int {
        return (int) getDB()->query("SELECT COUNT(*) FROM favoris")->fetchColumn();
    }
}



// Model : Historique

class HistoriqueModel {

    public static function listerParUtilisateur(int $userId): array {
        $stmt = getDB()->prepare("SELECT f.*, c.nom AS categorie_nom, h.date_vue FROM historiques h JOIN films f ON h.film_id = f.id LEFT JOIN categories c ON f.categorie_id = c.id WHERE h.utilisateur_id = ? ORDER BY h.date_vue DESC LIMIT 20");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function enregistrer(int $userId, int $filmId): bool {
        $stmt = getDB()->prepare("INSERT INTO historiques (utilisateur_id, film_id) VALUES (?,?)");
        return $stmt->execute([$userId, $filmId]);
    }

    public static function supprimerParId(int $id, int $userId): bool {
        $stmt = getDB()->prepare("DELETE FROM historiques WHERE id=? AND utilisateur_id=?");
        return $stmt->execute([$id, $userId]);
    }

    public static function viderParUtilisateur(int $userId): bool {
        $stmt = getDB()->prepare("DELETE FROM historiques WHERE utilisateur_id=?");
        return $stmt->execute([$userId]);
    }

    public static function compterTotal(): int {
        return (int) getDB()->query("SELECT COUNT(*) FROM historiques")->fetchColumn();
    }
}



// Model : Recommandation
class RecommandationModel {

    public static function listerParUtilisateur(int $userId): array {
        $stmt = getDB()->prepare("SELECT f.*, c.nom AS categorie_nom, r.score FROM recommandations r JOIN films f ON r.film_id = f.id LEFT JOIN categories c ON f.categorie_id = c.id WHERE r.utilisateur_id = ? ORDER BY r.score DESC LIMIT 6");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function listerTous(): array {
        $stmt = getDB()->query("SELECT r.*, u.nom AS user_nom, u.prenom AS user_prenom, f.titre AS film_titre FROM recommandations r JOIN utilisateurs u ON r.utilisateur_id = u.id JOIN films f ON r.film_id = f.id ORDER BY r.score DESC");
        return $stmt->fetchAll();
    }

    public static function creer(int $userId, int $filmId, float $score): bool {
        try {
            $stmt = getDB()->prepare("INSERT INTO recommandations (utilisateur_id, film_id, score) VALUES (?,?,?)");
            return $stmt->execute([$userId, $filmId, $score]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function modifier(int $id, float $score): bool {
        $stmt = getDB()->prepare("UPDATE recommandations SET score=? WHERE id=?");
        return $stmt->execute([$score, $id]);
    }

    public static function supprimer(int $id): bool {
        $stmt = getDB()->prepare("DELETE FROM recommandations WHERE id=?");
        return $stmt->execute([$id]);
    }

    // Recommandations pour un utilisateur 
    public static function genererPourUtilisateur(int $userId): void {
        $db = getDB();
        // Récupérer les catégories des films favoris
        $stmt = $db->prepare("SELECT DISTINCT f.categorie_id FROM favoris fav JOIN films f ON fav.film_id = f.id WHERE fav.utilisateur_id=?");
        $stmt->execute([$userId]);
        $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if (empty($categories)) return;

        // Trouver des films pas encore en fav
        $placeholders = implode(',', array_fill(0, count($categories), '?'));
        $stmt = $db->prepare("SELECT id FROM films WHERE categorie_id IN ($placeholders) AND id NOT IN (SELECT film_id FROM favoris WHERE utilisateur_id=?) LIMIT 5");
        $params = array_merge($categories, [$userId]);
        $stmt->execute($params);
        $films = $stmt->fetchAll(PDO::FETCH_COLUMN);

        foreach ($films as $filmId) {
            self::creer($userId, $filmId, round(mt_rand(60, 95) / 100, 2));
        }
    }
}
?>
