-- BDD du CV

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

CREATE DATABASE IF NOT EXISTS resume CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE resume;

DROP TABLE IF EXISTS skills;
DROP TABLE IF EXISTS educations;
DROP TABLE IF EXISTS experiences;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lastname VARCHAR(100) NOT NULL,
    firstname VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30),
    picture VARCHAR(255)
);

CREATE TABLE experiences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    startdate DATE,
    enddate DATE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE educations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    startdate DATE,
    enddate DATE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    level ENUM('Beginner','Proficient','Expert') NOT NULL DEFAULT 'Beginner',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- jeu de donnees

INSERT INTO users (lastname, firstname, email, phone, picture) VALUES
('Saire', 'Elias', 'saireelias@gmail.com', '0768305559', 'https://i.pravatar.cc/300?img=12');

INSERT INTO experiences (user_id, name, description, startdate, enddate) VALUES
(1, 'Freelance Java Software Engineer @ Premier Studios',
 'Développement de systèmes backend Java.\nIntégration d''API et optimisation des performances.\nCollaboration sur des projets multi-serveurs.',
 '2023-11-01', NULL),

(1, 'Founder and CEO @ Oreo Studios',
 'Développement de systèmes backend et fonctionnalités multijoueurs (Java).\nConception d''architectures scalables pour applications web et jeux.\nCollaboration technique et gestion de projets en équipe.\nFondateur d''Oreo Studios : développement de solutions sur mesure.',
 '2023-09-01', NULL),

(1, 'Freelance Java Software Engineer @ Arcane Studios',
 'Développement de plugins et systèmes backend en Java (Paper/Folia).\nImplémentation de communications inter-serveurs (RabbitMQ).\nDéveloppement de logiques de gameplay (NPC, interactions, événements).\nConception de systèmes multijoueurs scalables.',
 '2022-11-01', NULL),

(1, 'Java Software Engineer @ Devnic',
 'Développement et maintenance d''applications backend en Java (web et systèmes de jeu).\nIntégration d''API pour la gestion et l''interopérabilité des données.\nOptimisation des performances et de la scalabilité.\nCollaboration avec des équipes techniques.',
 '2022-05-01', '2024-12-31'),

(1, 'Hotel Receptionist @ Liv&co - Larnaca, Cyprus',
 'Accueil clients et gestion des opérations hôtelières.\nCoordination avec les équipes et résolution d''incidents.\nGestion des réservations et paiements.\nApplication des procédures de sécurité.',
 '2023-10-01', '2025-12-31'),

(1, 'Night Shift Receptionist @ Liv Mackenzy - Larnaca, Cyprus',
 'Accueil clients de nuit (check-in / check-out).\nGestion des demandes clients et coordination avec les équipes.\nApplication des procédures de sécurité et surveillance.\nRédaction de rapports et transmission des informations.',
 '2023-01-01', '2025-12-31'),

(1, 'Night Shift Receptionist @ Achilleos City Hotel',
 'Accueil clients de nuit et gestion des opérations (check-in / check-out).\nGestion des réservations, paiements et facturation.\nCoordination avec les équipes et résolution d''incidents.\nSurveillance des accès et rédaction de rapports.',
 '2022-01-01', '2023-12-31');

INSERT INTO educations (user_id, name, description, startdate, enddate) VALUES
(1, 'Bachelor en Informatique - Ynov Campus',
 'Strasbourg, France.\nDéveloppement d''applications en Java, Python et Go dans le cadre de projets académiques.\nProjets en équipe avec Git pour le versioning.\nConcepts de génie logiciel : architecture, modularité, bonnes pratiques.',
 '2025-09-01', NULL),

(1, 'DUT en Entrepreneuriat - Pépite Étena',
 'University of Strasbourg, France.\nProgramme entrepreneurial Pépite Étena.',
 '2026-01-01', NULL),

(1, 'Bachelor en Droit - UCLan',
 'Larnaca, Cyprus.\nÉtudes de droit à UCLan Cyprus.',
 '2020-09-01', '2023-06-30'),

(1, 'Art Culinaire - City & Guilds UK',
 'Nicosia, Cyprus.\nDiplôme niveau 2 en préparation alimentaire et arts culinaires (Distinction).',
 '2017-09-01', '2019-08-31'),

(1, 'Bac S spécialité Mathématiques - Elysée',
 'Hazmieh, Liban.\nBaccalauréat scientifique, spécialité Mathématiques.',
 '2011-09-01', '2014-06-30');

INSERT INTO skills (user_id, name, level) VALUES
(1, 'Java',                 'Expert'),
(1, 'Spring Boot',           'Expert'),
(1, 'Backend Architecture',  'Expert'),
(1, 'Game Plugin Dev',       'Expert'),
(1, 'RabbitMQ',              'Expert'),
(1, 'JWT / OTP Auth',        'Expert'),
(1, 'MongoDB',               'Proficient'),
(1, 'SQL',                   'Proficient'),
(1, 'WebSockets',            'Proficient'),
(1, 'Python',                'Proficient'),
(1, 'Git',                   'Proficient'),
(1, 'Docker',                'Proficient'),
(1, 'Documentation',         'Proficient'),
(1, 'Go',                    'Beginner'),
(1, 'PHP',                   'Beginner'),
(1, 'Français',              'Expert'),
(1, 'English',               'Expert'),
(1, 'Arabic',                'Expert'),
(1, 'Greek (A2)',            'Beginner'),
(1, 'Spanish',               'Beginner');
