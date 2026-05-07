-- Création de la base de données
CREATE DATABASE IF NOT EXISTS gestion_projets;
USE gestion_projets;

-- Table utilisateurs
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE
);

-- Table projets
CREATE TABLE IF NOT EXISTS projets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    description TEXT,
    date_debut DATE NOT NULL,
    date_fin DATE,
    statut ENUM('En attente', 'En cours', 'Terminé', 'Annulé') DEFAULT 'En attente'
);

-- Table projets_utilisateurs
CREATE TABLE IF NOT EXISTS projets_utilisateurs (
    id_utilisateur INT NOT NULL,
    id_projet INT NOT NULL,
    PRIMARY KEY (id_utilisateur, id_projet),
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (id_projet) REFERENCES projets(id) ON DELETE CASCADE
);

-- Insertion de donnees pour les utilisateurs
INSERT INTO utilisateurs (nom, prenom, email) VALUES
('ELFADIL1', 'Hanane1', 'hananeelfadil217@gmail.com'),
('ELFADIL2', 'Hanane2', 'hananeelfadil2172@gmail.com'),
('ELFADIL3', 'Hanane3', 'hananeelfadil2173@gmail.com');

-- Insertion de donnees pour les projets
INSERT INTO projets (titre, description, date_debut, date_fin, statut) VALUES
('Site web agence de voyages', 'Développement du nouveau site pour une agence de voyages', '2023-12-15', '2023-02-10', 'terminé'),
('Application mobile', 'Création application iOS/Android', '2023-03-01', NULL, 'en cours'),
('Jeux', 'Nouvelle jeux pour les enfants', '2023-05-10', '2023-06-05', 'en attente');

-- Insertion d'affectations utilisateurs-projets
INSERT INTO projets_utilisateurs (id_utilisateur, id_projet) VALUES
(1, 1), -- Hanane1 ELFADIL1 sur Site web agence de voyages
(2, 1), -- Hanane2 ELFADIL2 sur Site web agence de voyages
(2, 2), -- Hanane2 ELFADIL2 sur Application mobile
(3, 3);-- Hanane3 ELFADIL3 sur Jeux
