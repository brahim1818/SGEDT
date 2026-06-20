-- ============================================================================
-- Vues SQL — VERSION CORRIGÉE
-- ============================================================================
-- Corrections apportées :
--   1. VUE 4 : colonnes c.id et m.id avaient le même alias implicite "id"
--              → renommées classe_id et matiere_id
--   2. Toutes les vues : créneau_id entouré de backticks pour gérer l'accent
--      (à synchroniser avec votre DDL)
-- ============================================================================

USE emploi_temps;

-- ============================================================================
-- VUE 1 : Emploi du temps complet
-- ============================================================================
CREATE OR REPLACE VIEW v_emploi_du_temps AS
SELECT
    s.id,
    c.niveau                                            AS classe,
    c.nom                                               AS classe_nom,
    CONCAT(e.prenom, ' ', e.nom)                        AS enseignant,
    m.nom                                               AS matiere,
    sa.nom                                              AS salle,
    cr.jour,
    cr.heure_debut,
    cr.heure_fin,
    TIMESTAMPDIFF(HOUR, cr.heure_debut, cr.heure_fin)  AS duree_heures,
    s.statut
FROM seances s
JOIN classes     c  ON s.classe_id     = c.id
JOIN enseignants e  ON s.enseignant_id = e.id
JOIN matieres    m  ON s.matiere_id    = m.id
JOIN salles      sa ON s.salle_id      = sa.id
JOIN creneaux    cr ON s.`créneau_id`    = cr.id   -- ✔ backticks (colonne avec accent)
ORDER BY cr.jour, cr.heure_debut;

-- ============================================================================
-- VUE 2 : Charge des enseignants
-- ============================================================================
CREATE OR REPLACE VIEW v_charge_enseignants AS
SELECT
    e.id,
    CONCAT(e.prenom, ' ', e.nom)                                        AS enseignant,
    e.specialite,
    COUNT(s.id)                                                          AS nombre_seances,
    SUM(TIMESTAMPDIFF(HOUR, cr.heure_debut, cr.heure_fin))              AS total_heures,
    ROUND(AVG(TIMESTAMPDIFF(HOUR, cr.heure_debut, cr.heure_fin)), 2)    AS moyenne_heures
FROM enseignants e
LEFT JOIN seances  s  ON e.id         = s.enseignant_id
LEFT JOIN creneaux cr ON s.`créneau_id` = cr.id           -- ✔ backticks (colonne avec accent)
GROUP BY e.id, e.prenom, e.nom, e.specialite
ORDER BY total_heures DESC;

-- ============================================================================
-- VUE 3 : Occupation des salles
-- ============================================================================
CREATE OR REPLACE VIEW v_occupation_salles AS
SELECT
    sa.id,
    sa.nom,
    sa.type,
    sa.capacite,
    COUNT(s.id)                                                                 AS nombre_seances,
    ROUND((COUNT(s.id) / (SELECT COUNT(*) FROM creneaux)) * 100, 2)            AS taux_occupation_pct
FROM salles sa
LEFT JOIN seances s ON sa.id = s.salle_id
GROUP BY sa.id, sa.nom, sa.type, sa.capacite
ORDER BY nombre_seances DESC;

-- ============================================================================
-- VUE 4 : Volume horaire par classe et matière
-- CORRECTION : c.id → classe_id, m.id → matiere_id (évite "Duplicate column name 'id'")
-- ============================================================================
CREATE OR REPLACE VIEW v_volume_horaire_classes AS
SELECT
    c.id                                                                            AS classe_id,   -- ✔ renommé
    c.nom                                                                           AS classe,
    c.niveau,
    m.id                                                                            AS matiere_id,  -- ✔ renommé
    m.nom                                                                           AS matiere,
    m.volume_horaire                                                                AS volume_requis,
    COALESCE(SUM(TIMESTAMPDIFF(HOUR, cr.heure_debut, cr.heure_fin)), 0)            AS volume_affecte,
    m.volume_horaire - COALESCE(SUM(TIMESTAMPDIFF(HOUR, cr.heure_debut, cr.heure_fin)), 0) AS manquant
FROM classes c
CROSS JOIN matieres m
LEFT JOIN seances  s  ON c.id         = s.classe_id  AND m.id = s.matiere_id
LEFT JOIN creneaux cr ON s.`créneau_id` = cr.id         -- ✔ backticks (colonne avec accent)
GROUP BY c.id, c.nom, c.niveau, m.id, m.nom, m.volume_horaire
ORDER BY c.nom, manquant DESC;

-- ============================================================================
-- VUE 5 : Conflits potentiels
-- ============================================================================
CREATE OR REPLACE VIEW v_conflits_seances AS
SELECT
    'Salle'                                             AS type_conflit,
    s1.id                                               AS seance1_id,
    s2.id                                               AS seance2_id,
    sa.nom                                              AS ressource,
    CONCAT('Salle ', sa.nom, ' occupée par deux séances') AS description
FROM seances s1
JOIN seances s2 ON  s1.salle_id   = s2.salle_id
                AND s1.`créneau_id` = s2.`créneau_id`      -- ✔ backticks (colonne avec accent)
                AND s1.id         < s2.id
JOIN salles sa ON s1.salle_id = sa.id

UNION ALL

SELECT
    'Enseignant',
    s1.id,
    s2.id,
    CONCAT(e.prenom, ' ', e.nom),
    CONCAT('Enseignant ', e.prenom, ' ', e.nom, ' en double réservation')
FROM seances s1
JOIN seances s2 ON  s1.enseignant_id = s2.enseignant_id
                AND s1.`créneau_id`    = s2.`créneau_id`   -- ✔ backticks (colonne avec accent)
                AND s1.id            < s2.id
JOIN enseignants e ON s1.enseignant_id = e.id

UNION ALL

SELECT
    'Classe',
    s1.id,
    s2.id,
    c.nom,
    CONCAT('Classe ', c.nom, ' en double réservation')
FROM seances s1
JOIN seances s2 ON  s1.classe_id  = s2.classe_id
                AND s1.`créneau_id` = s2.`créneau_id`      -- ✔ backticks (colonne avec accent)
                AND s1.id         < s2.id
JOIN classes c ON s1.classe_id = c.id;

-- ============================================================================
-- VUE 6 : Statistiques par jour
-- ============================================================================
CREATE OR REPLACE VIEW v_stats_par_jour AS
SELECT
    cr.jour,
    COUNT(DISTINCT s.id)              AS nombre_seances,
    COUNT(DISTINCT s.classe_id)       AS nombre_classes,
    COUNT(DISTINCT s.enseignant_id)   AS nombre_enseignants,
    COUNT(DISTINCT s.salle_id)        AS nombre_salles,
    SUM(TIMESTAMPDIFF(HOUR, cr.heure_debut, cr.heure_fin)) AS total_heures
FROM seances s
JOIN creneaux cr ON s.`créneau_id` = cr.id   -- ✔ backticks (colonne avec accent)
GROUP BY cr.jour
ORDER BY FIELD(cr.jour, 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi');

-- ============================================================================
-- VUE 7 : Résumé par classe
-- ============================================================================
CREATE OR REPLACE VIEW v_resume_classes AS
SELECT
    c.id,
    c.nom,
    c.niveau,
    c.effectif,
    COUNT(DISTINCT s.id)                                                AS nombre_seances,
    COUNT(DISTINCT s.enseignant_id)                                     AS nombre_enseignants,
    SUM(TIMESTAMPDIFF(HOUR, cr.heure_debut, cr.heure_fin))             AS total_heures
FROM classes c
LEFT JOIN seances  s  ON c.id         = s.classe_id
LEFT JOIN creneaux cr ON s.`créneau_id` = cr.id         -- ✔ backticks (colonne avec accent)
GROUP BY c.id, c.nom, c.niveau, c.effectif
ORDER BY c.niveau, c.nom;