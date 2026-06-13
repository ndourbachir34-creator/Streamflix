

CREATE DATABASE IF NOT EXISTS streamflix CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE streamflix;


-- Table : utilisateurs
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,       
    role ENUM('user', 'admin') DEFAULT 'user',
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
);


-- Table : categories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT
);


-- Table : films
CREATE TABLE films (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    description TEXT,
    annee YEAR,
    duree INT COMMENT 'Durée en minutes',
    note DECIMAL(3,1) DEFAULT 0.0,
    affiche VARCHAR(255) COMMENT 'URL ou chemin de l\'image',
    categorie_id INT,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
);


-- Table : favoris
CREATE TABLE favoris (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    film_id INT NOT NULL,
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (film_id) REFERENCES films(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favori (utilisateur_id, film_id)  -- évite les doublons
);


-- Table : historiques
CREATE TABLE historiques (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    film_id INT NOT NULL,
    date_vue DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (film_id) REFERENCES films(id) ON DELETE CASCADE
);


-- Table : recommandations
CREATE TABLE recommandations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    film_id INT NOT NULL,
    score DECIMAL(3,2) DEFAULT 0.00 COMMENT 'Score de pertinence entre 0 et 1',
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (film_id) REFERENCES films(id) ON DELETE CASCADE,
    UNIQUE KEY unique_reco (utilisateur_id, film_id)
);


-- TEST 
-- Catégories
INSERT INTO categories (nom, description) VALUES
('Action', 'Films d\'action et d\'aventure'),
('Comédie', 'Films humoristiques'),
('Drame', 'Films dramatiques'),
('Science-Fiction', 'Films de science-fiction'),
('Horreur', 'Films d\'horreur et suspense'),
('Animation', 'Films d\'animation');

-- Administrateur (mot de passe : admin123)
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES
('Admin', 'StreamFlix', 'admin@streamflix.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Utilisateurs de test (mot de passe : password)
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES
('Dupont', 'Jean', 'jean.dupont@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
('Martin', 'Sophie', 'sophie.martin@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Films
INSERT INTO films (titre, description, annee, duree, note, affiche, categorie_id) VALUES
('Inception', 'Un voleur qui s\'infiltre dans les rêves.', 2010, 148, 8.8, 'inception.jpg', 4),
('The Dark Knight', 'Batman affronte le Joker à Gotham.', 2008, 152, 9.0, 'darkknight.jpg', 1),
('Forrest Gump', 'La vie extraordinaire d\'un homme ordinaire.', 1994, 142, 8.8, 'forrestgump.jpg', 3),
('Interstellar', 'Des astronautes explorent l\'univers.', 2014, 169, 8.6, 'interstellar.jpg', 4),
('Le Roi Lion', 'Un jeune lion devient roi de la savane.', 1994, 88, 8.5, 'roilion.jpg', 6),
('Get Out', 'Un homme découvre un secret troublant.', 2017, 104, 7.7, 'getout.jpg', 5),
('Intouchables', 'Amitié entre un riche handicapé et son aide.', 2011, 112, 8.5, 'intouchables.jpg', 2),
('Avatar', 'Un humain découvre la planète Pandora.', 2009, 162, 7.8, 'avatar.jpg', 4);

-- Favoris
INSERT INTO favoris (utilisateur_id, film_id) VALUES (2, 1), (2, 4), (3, 5), (3, 7);

-- Historiques
INSERT INTO historiques (utilisateur_id, film_id) VALUES (2, 1), (2, 2), (2, 4), (3, 5), (3, 6), (3, 7);

-- Recommandations
INSERT INTO recommandations (utilisateur_id, film_id, score) VALUES
(2, 3, 0.85), (2, 8, 0.78), (3, 1, 0.90), (3, 4, 0.72);
