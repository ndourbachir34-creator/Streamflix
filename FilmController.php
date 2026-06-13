<?php

// Controller : Films (CRUD)
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/FilmModel.php';
require_once __DIR__ . '/../models/CategorieModel.php';
require_once __DIR__ . '/../models/OtherModels.php';

class FilmController {

    // Catalogue public
    public static function catalogue(): void {
        $page       = (int)($_GET['page'] ?? 1);
        $categorieId = isset($_GET['categorie']) ? (int)$_GET['categorie'] : null;
        $recherche  = sanitize($_GET['q'] ?? '');

        if ($recherche) {
            $films = FilmModel::rechercher($recherche);
            $total = count($films);
        } else {
            $films = FilmModel::listerAvecPagination($page, 8, $categorieId);
            $total = FilmModel::compter($categorieId);
        }

        $categories = CategorieModel::listerTous();
        $totalPages = ceil($total / 8);

        require __DIR__ . '/../views/user/catalogue.php';
    }

    // Détail d'un film
    public static function detail(int $id): void {
        $film = FilmModel::trouverParId($id);
        if (!$film) {
            echo "Film introuvable."; exit();
        }

        // Enregistrer dans l'historique 
        if (isConnected()) {
            HistoriqueModel::enregistrer($_SESSION['user_id'], $id);
            $estFavori = FavoriModel::estFavori($_SESSION['user_id'], $id);
        } else {
            $estFavori = false;
        }

        require __DIR__ . '/../views/user/film_detail.php';
    }
}



// Controller : Administration

class AdminController {

    // Dashboard avec les statistiques
    public static function dashboard(): void {
        requireAdmin();
        $stats = [
            'films'       => FilmModel::compter(),
            'utilisateurs' => UtilisateurModel::compter(),
            'categories'  => CategorieModel::compter(),
            'favoris'     => FavoriModel::compterTotal(),
            'historiques' => HistoriqueModel::compterTotal(),
        ];
        require __DIR__ . '/../views/admin/dashboard.php';
    }

    // CRUD Films (Admin) 
    public static function filmsListe(): void {
        requireAdmin();
        $films = FilmModel::listerTous();
        require __DIR__ . '/../views/admin/films_liste.php';
    }

    public static function filmCreer(): void {
        requireAdmin();
        $categories = CategorieModel::listerTous();
        $erreur = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'titre'        => sanitize($_POST['titre'] ?? ''),
                'description'  => sanitize($_POST['description'] ?? ''),
                'annee'        => (int)($_POST['annee'] ?? date('Y')),
                'duree'        => (int)($_POST['duree'] ?? 0),
                'note'         => (float)($_POST['note'] ?? 0),
                'affiche'      => sanitize($_POST['affiche'] ?? ''),
                'categorie_id' => (int)($_POST['categorie_id'] ?? 0),
            ];
            if (empty($data['titre'])) {
                $erreur = "Le titre est obligatoire.";
            } else {
                FilmModel::creer($data);
                $_SESSION['success'] = "Film ajouté avec succès.";
                redirect('/views/admin/films_liste.php');
            }
        }
        require __DIR__ . '/../views/admin/film_form.php';
    }

    public static function filmModifier(int $id): void {
        requireAdmin();
        $film = FilmModel::trouverParId($id);
        $categories = CategorieModel::listerTous();
        $erreur = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'titre'        => sanitize($_POST['titre'] ?? ''),
                'description'  => sanitize($_POST['description'] ?? ''),
                'annee'        => (int)($_POST['annee'] ?? date('Y')),
                'duree'        => (int)($_POST['duree'] ?? 0),
                'note'         => (float)($_POST['note'] ?? 0),
                'affiche'      => sanitize($_POST['affiche'] ?? ''),
                'categorie_id' => (int)($_POST['categorie_id'] ?? 0),
            ];
            FilmModel::modifier($id, $data);
            $_SESSION['success'] = "Film modifié avec succès.";
            redirect('/views/admin/films_liste.php');
        }
        require __DIR__ . '/../views/admin/film_form.php';
    }

    public static function filmSupprimer(int $id): void {
        requireAdmin();
        FilmModel::supprimer($id);
        $_SESSION['success'] = "Film supprimé.";
        redirect('/views/admin/films_liste.php');
    }

    // CRUD Catégories (Admin) 
    public static function categoriesListe(): void {
        requireAdmin();
        $categories = CategorieModel::listerTous();
        require __DIR__ . '/../views/admin/categories_liste.php';
    }

    public static function categorieCreer(): void {
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CategorieModel::creer([
                'nom'         => sanitize($_POST['nom'] ?? ''),
                'description' => sanitize($_POST['description'] ?? ''),
            ]);
            redirect('/views/admin/categories_liste.php');
        }
        require __DIR__ . '/../views/admin/categorie_form.php';
    }

    public static function categorieModifier(int $id): void {
        requireAdmin();
        $categorie = CategorieModel::trouverParId($id);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CategorieModel::modifier($id, [
                'nom'         => sanitize($_POST['nom'] ?? ''),
                'description' => sanitize($_POST['description'] ?? ''),
            ]);
            redirect('/views/admin/categories_liste.php');
        }
        require __DIR__ . '/../views/admin/categorie_form.php';
    }

    public static function categorieSupprimer(int $id): void {
        requireAdmin();
        CategorieModel::supprimer($id);
        redirect('/views/admin/categories_liste.php');
    }
}
?>
