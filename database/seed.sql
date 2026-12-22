
INSERT INTO formateurs (nom, email)
 VALUES
('Ahmed', 'ahmed@gmail.com'),
('Sara', 'sara@gmail.com'),
('Youssef', 'youssef@gmail.com');


INSERT INTO sujets (titre, categorie, difficulte, description, formateur_id) 
VALUES
('HTML et CSS', 'front', 1, 'Les bases du web', 1),
('JavaScript DOM', 'front', 2, 'Manipulation du DOM', 1),
('PHP', 'back', 2, 'Programmation PHP', 2),
('MySQL', 'bdd', 2, 'Gestion des bases de données', 2),
('Git et GitHub', 'outils', 1, 'Gestion de versions', 3),
('API REST', 'back', 3, 'Création des API', 2),
('Tailwind CSS', 'front', 2, 'Framework CSS', 1),
('Communication', 'soft_skills', 1, 'Communication professionnelle', 3),
('Docker', 'outils', 3, 'Conteneurisation', 2),
('Sécurité SQL', 'bdd', 3, 'Sécurisation des requêtes SQL', 2);


INSERT INTO apprenants (nom, email, classe)
 VALUES
('Ikram', 'ikram@gmail.com', 'A1'),
('Salma', 'salma@gmail.com', 'A1'),
('Amine', 'amine@gmail.com', 'A1'),
('Nour El Houda', 'nour@gmail.com', 'A1'),
('Omar', 'omar@gmail.com', 'A1'),
('Yasmine', 'yasmine@gmail.com', 'A1'),
('Hamza', 'hamza@gmail.com', 'A1'),
('Imane', 'imane@gmail.com', 'A1'),
('Anas', 'anas@gmail.com', 'A1'),
('Hiba', 'hiba@gmail.com', 'A1'),
('Mehdi', 'mehdi@gmail.com', 'A1'),
('Sara', 'sara.apprenant@gmail.com', 'A1');


INSERT INTO presentations
(apprenant_id, sujet_id, date_presentation, note, feedback)
 VALUES
(1, 1, '2026-12-20', 16, 'Bon travail'),
(2, 1, '2026-12-20', 14, 'Bien'),
(3, 2, '2026-12-21', 17, 'Très bien'),
(4, 2, '2026-12-21', NULL, NULL),
(5, 3, '2026-12-21', 15, 'Bon travail'),
(6, 3, '2026-12-22', NULL, NULL),
(7, 4, '2026-12-22', 18, 'Excellent'),
(8, 4, '2026-12-22', 13, 'Peut mieux faire'),
(9, 5, '2026-12-22', NULL, NULL),
(10, 5, '2026-12-23', 16, 'Bien'),
(1, 6, '2026-12-23', 19, 'Excellent'),
(2, 7, '2026-12-23', 14, 'Bien'),
(3, 7, '2026-12-24', 15, 'Bon travail'),
(4, 8, '2026-12-24', 17, 'Très bien'),
(5, 8, '2026-12-24', 12, 'À améliorer');