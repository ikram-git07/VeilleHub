CREATE database id not exists veillehub;
use veillehub;

CREATE TABLE formateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE
);

CREATE TABLE sujets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    categorie ENUM('front','back','bdd','outils','soft_skills') NOT NULL,
    difficulte INT NOT NULL CHECK (difficulte IN (1,2,3)),
    description TEXT,
    date_creation DATE DEFAULT (CURRENT_DATE),
    formateur_id INT NOT NULL,
    FOREIGN KEY (formateur_id) REFERENCES formateurs(id)
);

CREATE TABLE apprenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    classe VARCHAR(20) DEFAULT 'A1'
);

CREATE TABLE presentations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    apprenant_id INT NOT NULL,
    sujet_id INT NOT NULL,
    date_presentation DATE NOT NULL,
    note DECIMAL(4,2) DEFAULT NULL,
    feedback TEXT,
    UNIQUE(apprenant_id, sujet_id),
    CHECK(note IS NULL OR note BETWEEN 0 AND 20),
    FOREIGN KEY (apprenant_id) REFERENCES apprenants(id)
        ON DELETE CASCADE,
    FOREIGN KEY (sujet_id) REFERENCES sujets(id)
        ON DELETE RESTRICT
);