CREATE DATABASE bibliotheque;
USE bibliotheque;

CREATE TABLE livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    auteur VARCHAR(100) NOT NULL,
    description TEXT,
    maison_edition VARCHAR(100),
    nombre_exemplaire INT NOT NULL
);
CREATE TABLE lecteurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
);
CREATE TABLE liste_lecture (
    id_livre INT NOT NULL,
    id_lecteur INT NOT NULL,
    date_emprunt DATE,
    date_retour DATE,
    PRIMARY KEY (id_livre, id_lecteur),
    FOREIGN KEY (id_livre) REFERENCES livres(id),
    FOREIGN KEY (id_lecteur) REFERENCES lecteurs(id)
);
INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire)
VALUES
('Le Petit Prince', 'Antoine de Saint-Exupéry', 'Un conte poétique...', 'Gallimard', 5);