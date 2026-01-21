USE `carpooling`;

-- =====================================================
-- Agencies
-- =====================================================
INSERT INTO `agencies` (id, city) VALUES
(1, 'Paris'),
(2, 'Lyon'),
(3, 'Marseille'),
(4, 'Toulouse'),
(5, 'Nice'),
(6, 'Nantes'),
(7, 'Strasbourg'),
(8, 'Montpellier'),
(9, 'Bordeaux'),
(10, 'Lille'),
(11, 'Rennes'),
(12, 'Reims');

-- =====================================================
-- Employees
-- =====================================================
INSERT INTO `employees` (id, lastname, firstname, phone, email, role) VALUES
(1, 'Martin', 'Alexandre', '0612345678', 'alexandre.martin@email.fr', 'EMPLOYEE'),
(2, 'Dubois', 'Sophie', '0698765432', 'sophie.dubois@email.fr', 'EMPLOYEE'),
(3, 'Bernard', 'Julien', '0622446688', 'julien.bernard@email.fr', 'EMPLOYEE'),
(4, 'Moreau', 'Camille', '0611223344', 'camille.moreau@email.fr', 'EMPLOYEE'),
(5, 'Lefèvre', 'Lucie', '0777889900', 'lucie.lefevre@email.fr', 'EMPLOYEE'),
(6, 'Leroy', 'Thomas', '0655443322', 'thomas.leroy@email.fr', 'EMPLOYEE'),
(7, 'Roux', 'Chloé', '0633221199', 'chloe.roux@email.fr', 'EMPLOYEE'),
(8, 'Petit', 'Maxime', '0766778899', 'maxime.petit@email.fr', 'EMPLOYEE'),
(9, 'Garnier', 'Laura', '0688776655', 'laura.garnier@email.fr', 'EMPLOYEE'),
(10, 'Dupuis', 'Antoine', '0744556677', 'antoine.dupuis@email.fr', 'EMPLOYEE'),
(11, 'Lefebvre', 'Emma', '0699887766', 'emma.lefebvre@email.fr', 'EMPLOYEE'),
(12, 'Fontaine', 'Louis', '0655667788', 'louis.fontaine@email.fr', 'EMPLOYEE'),
(13, 'Chevalier', 'Clara', '0788990011', 'clara.chevalier@email.fr', 'EMPLOYEE'),
(14, 'Robin', 'Nicolas', '0644332211', 'nicolas.robin@email.fr', 'EMPLOYEE'),
(15, 'Gauthier', 'Marine', '0677889922', 'marine.gauthier@email.fr', 'EMPLOYEE'),
(16, 'Fournier', 'Pierre', '0722334455', 'pierre.fournier@email.fr', 'EMPLOYEE'),
(17, 'Girard', 'Sarah', '0688665544', 'sarah.girard@email.fr', 'EMPLOYEE'),
(18, 'Lambert', 'Hugo', '0611223366', 'hugo.lambert@email.fr', 'EMPLOYEE'),
(19, 'Masson', 'Julie', '0733445566', 'julie.masson@email.fr', 'EMPLOYEE'),
(20, 'Henry', 'Arthur', '0666554433', 'arthur.henry@email.fr', 'EMPLOYEE'),
(21, 'Admin', 'Super', '0000000000', 'admin@entreprise.fr', 'ADMIN');

-- =====================================================
-- Trips (trajets de test)
-- =====================================================
INSERT INTO trips (id, departure_agency_id, arrival_agency_id, departure_datetime, arrival_datetime, total_seats, available_seats, contact_person_id, author_id) VALUES
(1, 1, 2, '2025-12-16 08:00:00', '2025-12-16 09:00:00', 4, 3, 1, 1),
(2, 2, 3, '2025-12-16 09:30:00', '2025-12-16 10:30:00', 4, 2, 2, 2),
(3, 3, 4, '2025-12-16 11:00:00', '2025-12-16 12:00:00', 4, 4, 3, 3),
(4, 4, 5, '2025-12-16 13:00:00', '2025-12-16 14:00:00', 4, 1, 4, 4),
(5, 5, 6, '2025-12-16 15:00:00', '2025-12-16 16:00:00', 4, 3, 5, 5);

-- =====================================================
-- Add password
-- =====================================================
ALTER TABLE employees ADD COLUMN password VARCHAR(255) NOT NULL;

-- Mettre un mot de passe pour l’admin
UPDATE employees 
SET password = '$2y$10$e0NRkGz9b...' 
WHERE email = 'admin@entreprise.fr';

-- Mot de passe pour un utilisateur
UPDATE employees 
SET password = '$2y$10$e0NRkGz9b...' 
WHERE email = 'alexandre.martin@email.fr';