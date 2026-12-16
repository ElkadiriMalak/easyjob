CREATE DATABASE IF NOT EXISTS easyjob CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE easyjob;

CREATE TABLE IF NOT EXISTS offres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    entreprise VARCHAR(150) NOT NULL,
    ville VARCHAR(100) NOT NULL,
    type_offre ENUM('Stage', 'Emploi') NOT NULL,
    description TEXT NOT NULL,
    competences TEXT,
    recruteur VARCHAR(150),
    email VARCHAR(150),
    lien_candidature VARCHAR(500),
    date_publication DATE NOT NULL
);

CREATE TABLE IF NOT EXISTS administrateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_utilisateur VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
);

INSERT INTO offres
(titre, entreprise, ville, type_offre, description, competences, recruteur, email, lien_candidature, date_publication)
VALUES
('Développeur Web', 'TechSolutions', 'Rabat', 'Stage',
 'Participation au développement et à la maintenance de sites web.',
 'HTML, CSS, PHP, MySQL', 'Service recrutement', 'contact@techsolutions.ma', 'https://example.com', CURDATE()),
('Data Analyst', 'DataPro', 'Casablanca', 'Emploi',
 'Analyse des données et création de tableaux de bord.',
 'Python, Excel, SQL', 'Service RH', 'recrutement@datapro.ma', 'https://example.com', CURDATE());
