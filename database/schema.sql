-- ============================================================================
-- Base de données : Gestion des emplois du temps scolaires
-- ============================================================================

CREATE DATABASE IF NOT EXISTS emploi_temps;
USE emploi_temps;

-- ============================================================================
-- Table: enseignants
-- ============================================================================
CREATE TABLE IF NOT EXISTS enseignants (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    specialite VARCHAR(100) NOT NULL,
    disponibilite VARCHAR(100) DEFAULT 'Plein temps',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_enseignant (nom, prenom),
    INDEX idx_specialite (specialite)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Table: classes
-- ============================================================================
CREATE TABLE IF NOT EXISTS classes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL UNIQUE,
    niveau VARCHAR(50) NOT NULL,
    effectif INT NOT NULL CHECK (effectif > 0),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_niveau (niveau)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Table: matieres
-- ============================================================================
CREATE TABLE IF NOT EXISTS matieres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL UNIQUE,
    volume_horaire INT NOT NULL CHECK (volume_horaire > 0),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_nom (nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Table: salles
-- ============================================================================
CREATE TABLE IF NOT EXISTS salles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL UNIQUE,
    type VARCHAR(50) NOT NULL,
    capacite INT NOT NULL CHECK (capacite > 0),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_type (type),
    INDEX idx_capacite (capacite)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Table: creneaux
-- ============================================================================
CREATE TABLE IF NOT EXISTS creneaux (
    id INT PRIMARY KEY AUTO_INCREMENT,
    jour VARCHAR(20) NOT NULL,
    heure_debut TIME NOT NULL,
    heure_fin TIME NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_creneau (jour, heure_debut, heure_fin),
    CHECK (heure_debut < heure_fin),
    INDEX idx_jour (jour),
    INDEX idx_horaires (heure_debut, heure_fin)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Table: seances
-- ============================================================================
CREATE TABLE IF NOT EXISTS seances (
    id INT PRIMARY KEY AUTO_INCREMENT,
    classe_id INT NOT NULL,
    enseignant_id INT NOT NULL,
    matiere_id INT NOT NULL,
    salle_id INT NOT NULL,
    créneau_id INT NOT NULL,
    statut VARCHAR(50) DEFAULT 'planifiée',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (classe_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (enseignant_id) REFERENCES enseignants(id) ON DELETE CASCADE,
    FOREIGN KEY (matiere_id) REFERENCES matieres(id) ON DELETE CASCADE,
    FOREIGN KEY (salle_id) REFERENCES salles(id) ON DELETE CASCADE,
    FOREIGN KEY (créneau_id) REFERENCES creneaux(id) ON DELETE CASCADE,
    
    INDEX idx_classe (classe_id),
    INDEX idx_enseignant (enseignant_id),
    INDEX idx_matiere (matiere_id),
    INDEX idx_salle (salle_id),
    INDEX idx_creneau (créneau_id),
    INDEX idx_statut (statut)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Table: logs
-- ============================================================================
CREATE TABLE IF NOT EXISTS logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    action VARCHAR(255) NOT NULL,
    table_name VARCHAR(100),
    record_id INT,
    ancien_valeur TEXT,
    nouveau_valeur TEXT,
    utilisateur VARCHAR(100),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_action (action),
    INDEX idx_table (table_name),
    INDEX idx_date (date_creation)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
