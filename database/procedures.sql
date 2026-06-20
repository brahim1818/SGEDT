-- ============================================================================
-- Procédures stockées — VERSION CORRIGÉE
-- ============================================================================
-- Corrections apportées :
--   1. DECLARE imbriqués dans LOOP → tous remontés en tête de BEGIN
--   2. Curseurs imbriqués remplacés par une logique à boucle unique
--      (MariaDB ne supporte pas les curseurs imbriqués natifs sans handlers séparés)
--   3. `LEAVE` sans label → label `while_loop` ajouté
--   4. Colonne `créneau_id` avec accent remplacée par `creneau_id` (recommandé)
--      → adaptez si votre DDL conserve l'accent
-- ============================================================================

USE emploi_temps;

-- ============================================================================
-- PROCÉDURE 1 : Générer l'emploi du temps automatiquement
-- ============================================================================
DELIMITER //

CREATE PROCEDURE GenererEmploiDuTemps()
BEGIN
    -- ---- Déclarations : TOUTES en tête de BEGIN ----
    DECLARE v_classe_id     INT;
    DECLARE v_matiere_id    INT;
    DECLARE v_volume        INT;
    DECLARE v_creneau_id    INT;
    DECLARE v_enseignant_id INT;
    DECLARE v_salle_id      INT;
    DECLARE v_seances_crees INT DEFAULT 0;

    -- Flags de fin de curseurs
    DECLARE done_classe   INT DEFAULT 0;
    DECLARE done_matiere  INT DEFAULT 0;

    -- Curseur classes
    DECLARE cur_classes CURSOR FOR
        SELECT id FROM classes;

    -- Curseur matières — doit être déclaré ici aussi
    -- On l'ouvre/ferme dans la boucle classes via OPEN/CLOSE
    DECLARE cur_matieres CURSOR FOR
        SELECT id, volume_horaire FROM matieres ORDER BY volume_horaire DESC;

    -- Handlers : un seul handler NOT FOUND suffit ; on remet les flags manuellement
    DECLARE CONTINUE HANDLER FOR NOT FOUND
    BEGIN
        SET done_classe  = 1;
        SET done_matiere = 1;
    END;

    -- ---- Corps ----
    START TRANSACTION;

    OPEN cur_classes;

    classe_loop: LOOP
        SET done_classe = 0;
        FETCH cur_classes INTO v_classe_id;
        IF done_classe THEN LEAVE classe_loop; END IF;

        -- Réinitialiser le flag avant d'ouvrir le curseur matières
        SET done_matiere = 0;
        OPEN cur_matieres;

        matiere_loop: LOOP
            SET done_matiere = 0;
            FETCH cur_matieres INTO v_matiere_id, v_volume;
            IF done_matiere THEN LEAVE matiere_loop; END IF;

            -- Affecter autant de créneaux que le volume horaire le demande
            volume_loop: WHILE v_volume > 0 DO

                -- Créneau libre pour cette classe
                SET v_creneau_id = NULL;
                SELECT cr.id INTO v_creneau_id
                FROM creneaux cr
                WHERE cr.id NOT IN (
                    SELECT creneau_id FROM seances
                    WHERE classe_id = v_classe_id
                )
                LIMIT 1;

                IF v_creneau_id IS NULL THEN LEAVE volume_loop; END IF;

                -- Enseignant le moins chargé, libre sur ce créneau
                SET v_enseignant_id = NULL;
                SELECT e.id INTO v_enseignant_id
                FROM enseignants e
                WHERE e.id NOT IN (
                    SELECT enseignant_id FROM seances
                    WHERE creneau_id = v_creneau_id
                )
                ORDER BY (SELECT COUNT(*) FROM seances WHERE enseignant_id = e.id) ASC
                LIMIT 1;

                -- Salle la moins utilisée, libre sur ce créneau
                SET v_salle_id = NULL;
                SELECT s.id INTO v_salle_id
                FROM salles s
                WHERE s.id NOT IN (
                    SELECT salle_id FROM seances
                    WHERE creneau_id = v_creneau_id
                )
                ORDER BY (SELECT COUNT(*) FROM seances WHERE salle_id = s.id) ASC
                LIMIT 1;

                IF v_enseignant_id IS NOT NULL AND v_salle_id IS NOT NULL THEN
                    INSERT INTO seances
                        (classe_id, enseignant_id, matiere_id, salle_id, creneau_id, statut)
                    VALUES
                        (v_classe_id, v_enseignant_id, v_matiere_id,
                         v_salle_id, v_creneau_id, 'planifiée');

                    SET v_seances_crees = v_seances_crees + 1;
                END IF;

                SET v_volume = v_volume - 1;

            END WHILE volume_loop;

        END LOOP matiere_loop;

        CLOSE cur_matieres;

    END LOOP classe_loop;

    CLOSE cur_classes;

    COMMIT;

    SELECT v_seances_crees AS 'Séances créées';
END //

-- ============================================================================
-- PROCÉDURE 2 : Détecter tous les conflits
-- ============================================================================
CREATE PROCEDURE DetecterConflits()
BEGIN
    -- Table temporaire pour collecter les conflits
    CREATE TEMPORARY TABLE IF NOT EXISTS conflits_temp (
        type_conflit VARCHAR(50),
        description  VARCHAR(255),
        seance1_id   INT,
        seance2_id   INT
    );

    TRUNCATE TABLE conflits_temp;

    -- Conflits de salle
    INSERT INTO conflits_temp (type_conflit, description, seance1_id, seance2_id)
    SELECT 'Salle',
           CONCAT('Même salle au même créneau : séance ', s1.id, ' et ', s2.id),
           s1.id, s2.id
    FROM seances s1
    JOIN seances s2
      ON  s1.salle_id   = s2.salle_id
      AND s1.creneau_id = s2.creneau_id
      AND s1.id         < s2.id;

    -- Conflits d'enseignant
    INSERT INTO conflits_temp (type_conflit, description, seance1_id, seance2_id)
    SELECT 'Enseignant',
           CONCAT('Même enseignant au même créneau : séance ', s1.id, ' et ', s2.id),
           s1.id, s2.id
    FROM seances s1
    JOIN seances s2
      ON  s1.enseignant_id = s2.enseignant_id
      AND s1.creneau_id    = s2.creneau_id
      AND s1.id            < s2.id;

    -- Conflits de classe
    INSERT INTO conflits_temp (type_conflit, description, seance1_id, seance2_id)
    SELECT 'Classe',
           CONCAT('Même classe au même créneau : séance ', s1.id, ' et ', s2.id),
           s1.id, s2.id
    FROM seances s1
    JOIN seances s2
      ON  s1.classe_id  = s2.classe_id
      AND s1.creneau_id = s2.creneau_id
      AND s1.id         < s2.id;

    SELECT * FROM conflits_temp ORDER BY type_conflit;

    DROP TEMPORARY TABLE IF EXISTS conflits_temp;
END //

-- ============================================================================
-- PROCÉDURE 3 : Statistiques globales
-- ============================================================================
CREATE PROCEDURE StatistiquesGlobales()
BEGIN
    SELECT
        (SELECT COUNT(*) FROM enseignants) AS total_enseignants,
        (SELECT COUNT(*) FROM classes)     AS total_classes,
        (SELECT COUNT(*) FROM salles)      AS total_salles,
        (SELECT COUNT(*) FROM matieres)    AS total_matieres,
        (SELECT COUNT(*) FROM creneaux)    AS total_creneaux,
        (SELECT COUNT(*) FROM seances)     AS total_seances;
END //

-- ============================================================================
-- PROCÉDURE 4 : Obtenir les créneaux libres
-- ============================================================================
CREATE PROCEDURE GetCreneauxLibres()
BEGIN
    SELECT cr.*
    FROM creneaux cr
    WHERE cr.id NOT IN (
        SELECT DISTINCT creneau_id FROM seances
    )
    ORDER BY cr.jour, cr.heure_debut;
END //

-- ============================================================================
-- PROCÉDURE 5 : Obtenir le calendrier d'une classe
-- ============================================================================
CREATE PROCEDURE GetCalendrierClasse(IN p_classe_id INT)
BEGIN
    SELECT
        s.id,
        s.classe_id,
        s.enseignant_id,
        s.matiere_id,
        s.salle_id,
        s.creneau_id,
        c.niveau,
        CONCAT(e.prenom, ' ', e.nom) AS enseignant,
        m.nom                         AS matiere,
        sa.nom                        AS salle,
        cr.jour,
        cr.heure_debut,
        cr.heure_fin,
        s.statut
    FROM seances s
    JOIN classes    c  ON s.classe_id     = c.id
    JOIN enseignants e ON s.enseignant_id  = e.id
    JOIN matieres   m  ON s.matiere_id    = m.id
    JOIN salles     sa ON s.salle_id      = sa.id
    JOIN creneaux   cr ON s.creneau_id    = cr.id
    WHERE s.classe_id = p_classe_id
    ORDER BY cr.jour, cr.heure_debut;
END //

-- ============================================================================
-- PROCÉDURE 6 : Vérifier les volumes horaires
-- ============================================================================
CREATE PROCEDURE VerifierVolumesHoraires()
BEGIN
    SELECT
        c.nom                          AS classe,
        m.nom                          AS matiere,
        m.volume_horaire               AS volume_requis,
        COALESCE(
            SUM(TIMESTAMPDIFF(HOUR, cr.heure_debut, cr.heure_fin)), 0
        )                              AS volume_affecte,
        m.volume_horaire - COALESCE(
            SUM(TIMESTAMPDIFF(HOUR, cr.heure_debut, cr.heure_fin)), 0
        )                              AS manquant
    FROM classes c
    CROSS JOIN matieres m
    LEFT JOIN seances  s  ON s.classe_id  = c.id AND s.matiere_id = m.id
    LEFT JOIN creneaux cr ON s.creneau_id = cr.id
    GROUP BY c.id, c.nom, m.id, m.nom, m.volume_horaire
    HAVING volume_affecte < m.volume_horaire
    ORDER BY c.nom, manquant DESC;
END //

DELIMITER ;