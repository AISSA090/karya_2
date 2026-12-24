DROP DATABASE IF EXISTS kraya_db;
CREATE DATABASE kraya_db;
USE kraya_db;



CREATE Table client ( 
    client_id INT AUTO_INCREMENT Primary Key ,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL ,
    telephone  VARCHAR(10) NOT NULL Unique,
    email VARCHAR(150) NOT NULL  ,
    ville VARCHAR(50) NOT NULL , 
    date_obt_permis DATE NOT NULL ,
    CHECK (telephone REGEXP '^0[67][0-9]{8}$'),
    CHECK ( email like '%_@_%._%')
);


 CREATE TABLE vehicule (
    vehicule_id INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(20) NOT NULL UNIQUE,
    marque VARCHAR(50) NOT NULL,
    modele VARCHAR(50) NOT NULL,
    annee INT NOT NULL,
    carburant VARCHAR(20) NOT NULL,
    couleur VARCHAR(30) NOT NULL,
    prix_par_jour INT NOT NULL CHECK (prix_par_jour > 0),
    kilometrage INT NOT NULL DEFAULT 0 CHECK (kilometrage >= 0)
);

CREATE TABLE reservation (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    vehicule_id INT NOT NULL,
    date_de_debut DATE NOT NULL,
    date_de_fin DATE NOT NULL,
    prix_par_jour INT NOT NULL CHECK (prix_par_jour > 0),
    caution INT NOT NULL DEFAULT 0 CHECK (caution BETWEEN 0 AND 500000),
    status ENUM('en_attente', 'confirmee', 'en_cours', 'terminee', 'annulee') NOT NULL DEFAULT 'en_attente',
    date_de_creation DATE NOT NULL,
    UNIQUE (client_id, date_de_debut),
    CHECK (date_de_fin > date_de_debut),
    FOREIGN KEY (client_id) REFERENCES client(client_id) ON DELETE RESTRICT,
    FOREIGN KEY (vehicule_id) REFERENCES vehicule(vehicule_id) ON DELETE RESTRICT
);
CREATE TABLE entretien (
    entretien_id INT  AUTO_INCREMENT PRIMARY KEY ,
    vehicule_id INT Not NUll ,
    type VARCHAR(50) NOT NULL ,
    date_prevue Date NOT NULL ,
    date_realisee Date NULL , 
    cout  INT NOT NULL , 
    CHECK ( date_realisee IS NULL OR date_realisee >= date_prevue),
    FOREIGN KEY (vehicule_id) REFERENCES vehicule(vehicule_id) ON DELETE RESTRICT , 
    CHECK ( cout >=0)
);
 CREATE TABLE paiement (
    paiement_id INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT NOT NULL,
    montant INT NOT NULL CHECK (montant > 0),
    mode ENUM('especes', 'carte', 'virement') NOT NULL,
    date_paiement DATE NOT NULL,
    FOREIGN KEY (reservation_id) REFERENCES reservation(reservation_id) ON DELETE CASCADE
);