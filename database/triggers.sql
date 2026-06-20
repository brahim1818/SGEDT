-- ============================================================================
-- Triggers - Prévention des conflits
-- ============================================================================

USE emploi_temps;

-- ============================================================================
-- TRIGGER 1 : Vérifier que la salle n'est pas occupée
-- ============================================================================
DELIMITER //

CREATE TRIGGER check_salle_occupée BEFORE INSERT ON seances
FOR EACH ROW
BEGIN
    DECLARE conflits INT;
    
    SELECT COUNT(*) INTO conflits
    FROM seances
    WHERE salle_id = NEW.salle_id 
    AND créneau_id = NEW.créneau_id
    AND id != NEW.id;
    
    IF conflits > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Erreur: La salle est déjà occupée durant ce créneau';
    END IF;
END //

-- ============================================================================
-- TRIGGER 2 : Vérifier que l'enseignant n'est pas déjà occupé
-- ============================================================================
CREATE TRIGGER check_enseignant_occupé BEFORE INSERT ON seances
FOR EACH ROW
BEGIN
    DECLARE conflits INT;
    
    SELECT COUNT(*) INTO conflits
    FROM seances
    WHERE enseignant_id = NEW.enseignant_id 
    AND créneau_id = NEW.créneau_id
    AND id != NEW.id;
    
    IF conflits > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Erreur: L''enseignant est déjà occupé durant ce créneau';
    END IF;
END //

-- ============================================================================
-- TRIGGER 3 : Vérifier que la classe n'est pas déjà en cours
-- ============================================================================
CREATE TRIGGER check_classe_occupée BEFORE INSERT ON seances
FOR EACH ROW
BEGIN
    DECLARE conflits INT;
    
    SELECT COUNT(*) INTO conflits
    FROM seances
    WHERE classe_id = NEW.classe_id 
    AND créneau_id = NEW.créneau_id
    AND id != NEW.id;
    
    IF conflits > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Erreur: La classe est déjà en cours durant ce créneau';
    END IF;
END //

-- ============================================================================
-- TRIGGER 4 : Logger les insertions de séances
-- ============================================================================
CREATE TRIGGER log_seance_insert AFTER INSERT ON seances
FOR EACH ROW
BEGIN
    INSERT INTO logs (action, table_name, record_id, nouveau_valeur)
    VALUES ('INSERT', 'seances', NEW.id, 
            CONCAT('Séance créée: classe=', NEW.classe_id, 
                   ', enseignant=', NEW.enseignant_id,
                   ', matière=', NEW.matiere_id));
END //

-- ============================================================================
-- TRIGGER 5 : Logger les modifications de séances
-- ============================================================================
CREATE TRIGGER log_seance_update AFTER UPDATE ON seances
FOR EACH ROW
BEGIN
    IF OLD.statut != NEW.statut THEN
        INSERT INTO logs (action, table_name, record_id, ancien_valeur, nouveau_valeur)
        VALUES ('UPDATE', 'seances', NEW.id, OLD.statut, NEW.statut);
    END IF;
END //

-- ============================================================================
-- TRIGGER 6 : Logger les suppressions de séances
-- ============================================================================
CREATE TRIGGER log_seance_delete AFTER DELETE ON seances
FOR EACH ROW
BEGIN
    INSERT INTO logs (action, table_name, record_id, ancien_valeur)
    VALUES ('DELETE', 'seances', OLD.id, 
            CONCAT('Séance supprimée: classe=', OLD.classe_id));
END //

-- ============================================================================
-- TRIGGER 7 : Vérifier les heures consécutives pour un enseignant (max 4)
-- ============================================================================
CREATE TRIGGER check_heures_consecutives BEFORE INSERT ON seances
FOR EACH ROW
BEGIN
    DECLARE heures_consecutives INT;
    DECLARE creneau_jour VARCHAR(20);
    DECLARE creneau_debut TIME;
    
    -- Récupérer les infos du créneau
    SELECT jour, heure_debut INTO creneau_jour, creneau_debut
    FROM creneaux WHERE id = NEW.créneau_id;
    
    -- Compter les cours consécutifs de l'enseignant ce jour-là
    SELECT COUNT(*) INTO heures_consecutives
    FROM seances s
    JOIN creneaux cr ON s.créneau_id = cr.id
    WHERE s.enseignant_id = NEW.enseignant_id
    AND cr.jour = creneau_jour
    AND cr.heure_debut >= creneau_debut;
    
    IF heures_consecutives >= 4 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Erreur: Trop de cours consécutifs pour cet enseignant (max 4)';
    END IF;
END //

DELIMITER ;
