-- ============================================================================
-- Données de démonstration
-- ============================================================================

USE emploi_temps;

-- Enseignants
INSERT INTO enseignants (nom, prenom, specialite, disponibilite) VALUES
('Dupont', 'Jean', 'Mathématiques', 'Plein temps'),
('Martin', 'Marie', 'Français', 'Plein temps'),
('Bernard', 'Pierre', 'Sciences', 'Plein temps'),
('Dubois', 'Sophie', 'Anglais', 'Plein temps'),
('Moreau', 'Luc', 'Histoire-Géographie', 'Plein temps'),
('Laurent', 'Claire', 'Éducation Physique', 'Plein temps'),
('Simon', 'Patrick', 'Informatique', 'Plein temps'),
('Michel', 'Christelle', 'Arts Plastiques', 'Plein temps'),
('Garcia', 'Marc', 'Chimie', 'Mi-temps'),
('Rodríguez', 'Anne', 'Philosophie', 'Plein temps');

-- Classes
INSERT INTO classes (nom, niveau, effectif) VALUES
('6A', '6ème', 28),
('6B', '6ème', 30),
('5A', '5ème', 27),
('5B', '5ème', 29),
('4A', '4ème', 26),
('4B', '4ème', 28),
('3A', '3ème', 25),
('3B', '3ème', 27);

-- Matières
INSERT INTO matieres (nom, volume_horaire) VALUES
('Mathématiques', 4),
('Français', 4),
('Sciences', 3),
('Anglais', 3),
('Histoire-Géographie', 3),
('Éducation Physique', 3),
('Informatique', 2),
('Arts Plastiques', 2),
('Technologie', 2),
('Philosophie', 2);

-- Salles
INSERT INTO salles (nom, type, capacite) VALUES
('Salle 101', 'Cours standard', 30),
('Salle 102', 'Cours standard', 28),
('Salle 103', 'Cours standard', 32),
('Labo sciences', 'Laboratoire', 24),
('Labo informatique', 'Informatique', 20),
('Gymnase', 'Éducation Physique', 60),
('Atelier arts', 'Arts plastiques', 25),
('Amphithéâtre', 'Grand groupe', 80);

-- Créneaux horaires (semaine complète)
INSERT INTO creneaux (jour, heure_debut, heure_fin) VALUES
('Lundi', '08:00', '09:00'),
('Lundi', '09:15', '10:15'),
('Lundi', '10:30', '11:30'),
('Lundi', '11:45', '12:45'),
('Lundi', '13:30', '14:30'),
('Lundi', '14:45', '15:45'),
('Lundi', '16:00', '17:00'),

('Mardi', '08:00', '09:00'),
('Mardi', '09:15', '10:15'),
('Mardi', '10:30', '11:30'),
('Mardi', '11:45', '12:45'),
('Mardi', '13:30', '14:30'),
('Mardi', '14:45', '15:45'),
('Mardi', '16:00', '17:00'),

('Mercredi', '08:00', '09:00'),
('Mercredi', '09:15', '10:15'),
('Mercredi', '10:30', '11:30'),

('Jeudi', '08:00', '09:00'),
('Jeudi', '09:15', '10:15'),
('Jeudi', '10:30', '11:30'),
('Jeudi', '11:45', '12:45'),
('Jeudi', '13:30', '14:30'),
('Jeudi', '14:45', '15:45'),
('Jeudi', '16:00', '17:00'),

('Vendredi', '08:00', '09:00'),
('Vendredi', '09:15', '10:15'),
('Vendredi', '10:30', '11:30'),
('Vendredi', '11:45', '12:45'),
('Vendredi', '13:30', '14:30'),
('Vendredi', '14:45', '15:45'),
('Vendredi', '16:00', '17:00');

-- Quelques séances d'exemple
INSERT INTO seances (classe_id, enseignant_id, matiere_id, salle_id, créneau_id, statut) VALUES
(1, 1, 1, 1, 1, 'planifiée'),
(1, 2, 2, 2, 2, 'planifiée'),
(1, 3, 3, 4, 3, 'planifiée'),
(1, 4, 4, 1, 4, 'planifiée'),
(2, 1, 1, 3, 5, 'planifiée'),
(2, 2, 2, 2, 6, 'planifiée'),
(3, 5, 5, 1, 8, 'planifiée'),
(3, 6, 6, 6, 9, 'planifiée');
