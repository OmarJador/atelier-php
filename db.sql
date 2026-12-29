-- Active: 1797354237434@@127.0.0.1@3306@gestion_formation
CREATE Table apprenants (
    id int AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(25) NOT NULL,
    prenom VARCHAR(30) NOT NULL,
    photo VARCHAR(100) 
)

CREATE Table formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(50) NOT NULL
)

create  TABLE cours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    id_formation INT NOT NULL,
    Foreign Key (id_formation) REFERENCES formations(id)
)

create Table inscriptions (
    id_apprenant INT NOT NULL,
    id_formation INT NOT NULL,
    date_debut DATE,
    date_fin DATE,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_apprenant, id_formation),
    Foreign Key (id_formation) REFERENCES formations(id),
    Foreign Key (id_apprenant) REFERENCES apprenants(id)
)