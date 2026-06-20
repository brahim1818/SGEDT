<?php

namespace App\Services;

use App\Core\Database;

class DetecteurConflits
{
    private Database $db;
    private array $conflits = [];

    public function __construct()
    {
        $this->db = new Database();
        $this->db->connect();
    }

    /**
     * Détecter tous les conflits
     */
    public function detecterTous(): array
    {
        $this->conflits = [];

        $this->detecterConflitsSalles();
        $this->detecterConflitsEnseignants();
        $this->detecterConflitsClasses();
        $this->detecterVolumesHoraires();

        return $this->conflits;
    }

    /**
     * Détecter les conflits d'occupation de salles
     */
    public function detecterConflitsSalles(): void
    {
        $sql = "SELECT s.salle_id, s.créneau_id, GROUP_CONCAT(s.id) as seance_ids, COUNT(*) as nombre
                FROM seances s
                GROUP BY s.salle_id, s.créneau_id
                HAVING nombre > 1";
        
        $resultats = $this->db->fetchAll($sql);

        foreach ($resultats as $resultat) {
            $this->conflits[] = [
                'type' => 'salle',
                'salle_id' => $resultat['salle_id'],
                'creneau_id' => $resultat['créneau_id'],
                'seances' => explode(',', $resultat['seance_ids']),
                'nombre' => $resultat['nombre'],
                'description' => "Salle {$resultat['salle_id']} occupée par {$resultat['nombre']} séances"
            ];
        }
    }

    /**
     * Détecter les conflits d'enseignants
     */
    public function detecterConflitsEnseignants(): void
    {
        $sql = "SELECT s.enseignant_id, s.créneau_id, GROUP_CONCAT(s.id) as seance_ids, COUNT(*) as nombre
                FROM seances s
                GROUP BY s.enseignant_id, s.créneau_id
                HAVING nombre > 1";
        
        $resultats = $this->db->fetchAll($sql);

        foreach ($resultats as $resultat) {
            $this->conflits[] = [
                'type' => 'enseignant',
                'enseignant_id' => $resultat['enseignant_id'],
                'creneau_id' => $resultat['créneau_id'],
                'seances' => explode(',', $resultat['seance_ids']),
                'nombre' => $resultat['nombre'],
                'description' => "Enseignant {$resultat['enseignant_id']} occupé à {$resultat['nombre']} endroits"
            ];
        }
    }

    /**
     * Détecter les conflits de classes
     */
    public function detecterConflitsClasses(): void
    {
        $sql = "SELECT s.classe_id, s.créneau_id, GROUP_CONCAT(s.id) as seance_ids, COUNT(*) as nombre
                FROM seances s
                GROUP BY s.classe_id, s.créneau_id
                HAVING nombre > 1";
        
        $resultats = $this->db->fetchAll($sql);

        foreach ($resultats as $resultat) {
            $this->conflits[] = [
                'type' => 'classe',
                'classe_id' => $resultat['classe_id'],
                'creneau_id' => $resultat['créneau_id'],
                'seances' => explode(',', $resultat['seance_ids']),
                'nombre' => $resultat['nombre'],
                'description' => "Classe {$resultat['classe_id']} en double réservation"
            ];
        }
    }

    /**
     * Vérifier les volumes horaires
     */
    public function detecterVolumesHoraires(): void
    {
        $sql = "SELECT c.id, c.niveau, m.nom as matiere, m.volume_horaire,
                       SUM(TIMESTAMPDIFF(HOUR, cr.heure_debut, cr.heure_fin)) as affecte
                FROM classes c
                CROSS JOIN matieres m
                LEFT JOIN seances s ON s.classe_id = c.id AND s.matiere_id = m.id
                LEFT JOIN creneaux cr ON s.créneau_id = cr.id
                GROUP BY c.id, m.id
                HAVING affecte < volume_horaire OR affecte IS NULL";
        
        $resultats = $this->db->fetchAll($sql);

        foreach ($resultats as $resultat) {
            $affecte = $resultat['affecte'] ?? 0;
            $this->conflits[] = [
                'type' => 'volume_horaire',
                'classe_id' => $resultat['id'],
                'matiere' => $resultat['matiere'],
                'volume_requis' => $resultat['volume_horaire'],
                'volume_affecte' => $affecte,
                'description' => "Classe {$resultat['niveau']}: {$resultat['matiere']} - " .
                                 "{$affecte}/{$resultat['volume_horaire']} heures planifiées"
            ];
        }
    }

    /**
     * Obtenir les conflits
     */
    public function getConflits(): array
    {
        return $this->conflits;
    }

    /**
     * Compter les conflits
     */
    public function compterConflits(): int
    {
        return count($this->conflits);
    }

    /**
     * Vérifier s'il y a des conflits
     */
    public function aDesConflits(): bool
    {
        return $this->compterConflits() > 0;
    }
}
