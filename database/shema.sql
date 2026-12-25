CREATE DATABASE IF NOT EXISTS skillhub_db;



CREATE TABLE IF NOT EXISTS formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    insitule_formation VARCHAR(100) NOT NULL,
    description TEXT,
    categorie VARCHAR(100) NOT NULL,
    nom_formateur VARCHAR(100) NOT NULL,
    niveau ENUM('Débutant', 'Intermédiaire ' ,'Avancé') NOT NULL,
    duree_heures INT NOT NULL CHECK (duree_heures > 0),
    prix DECIMAL(10,2) NOT NULL CHECK (prix >= 0),
    date_debut DATE NOT NULL,
    nomber_places INT NOT NULL CHECK(nomber_places > 0),
    image VARCHAR(255),

    statut ENUM('Disponible', 'Complet', 'Annulé') DEFAULT 'Disponible',
    
    data_creation DATETIME DEFAULT CURRENT_TIMESTAMP
   
);