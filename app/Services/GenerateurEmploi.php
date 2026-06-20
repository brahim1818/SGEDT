<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Seance;

class GenerateurEmploi
{
    private Database $db;
    private array $conflits = [];

    public function __construct()
    {
        $this->db = new Database();
        $this->db->connect();
    }

    /**
     * Génération automatique des emplois du temps
     * Approche gloutonne : pour chaque classe, affecter les matières
     * aux créneaux disponibles en évitant les conflits
     */
    public function generer(): array
    {
        $this->conflits = [];
        $seances_creees = 0;
        $erreurs = [];

        // Récupérer toutes les classes
        $classes = $this->db->fetchAll("SELECT * FROM classes");
        
        foreach ($classes as $classe) {
            // Récupérer les matières avec volume horaire
            $matieres = $this->db->fetchAll(
                "SELECT * FROM matieres ORDER BY volume_horaire DESC"
            );

            foreach ($matieres as $matiere) {
                // Planifier le volume horaire requis
                $heures_a_planifier = $matiere['volume_horaire'];
                
                while ($heures_a_planifier > 0) {
                    // Trouver les créneaux libres
                    $creneaux_libres = $this->getCreneauxLibres();
                    
                    if (empty($creneaux_libres)) {
                        $erreurs[] = "Pas de créneau libre pour {$matiere['nom']} en classe {$classe['niveau']}";
                        break;
                    }

                    // Sélectionner le meilleur créneau
                    $creneau = $this->selectionnerMeilleurCreneau(
                        $creneaux_libres,
                        $classe['id'],
                        $matiere['id']
                    );

                    if ($creneau === null) {
                        break;
                    }

                    // Trouver un enseignant disponible
                    $enseignant = $this->trouverEnseignant(
                        $matiere['id'],
                        $creneau['id']
                    );

                    if ($enseignant === null) {
                        $erreurs[] = "Pas d'enseignant disponible pour {$matiere['nom']}";
                        break;
                    }

                    // Trouver une salle disponible
                    $salle = $this->trouverSalle(
                        $creneau['id'],
                        $classe['id']
                    );

                    if ($salle === null) {
                        $erreurs[] = "Pas de salle disponible pour le créneau {$creneau['jour']}";
                        break;
                    }

                    // Créer la séance
                    $seance = new Seance([
                        'classe_id' => $classe['id'],
                        'enseignant_id' => $enseignant['id'],
                        'matiere_id' => $matiere['id'],
                        'salle_id' => $salle['id'],
                        'créneau_id' => $creneau['id'],
                        'statut' => 'planifiée'
                    ]);

                    if ($seance->valider()) {
                        $id = $seance->create($seance->toArray());
                        $seances_creees++;
                        $heures_a_planifier -= 1; // 1 heure par créneau
                    } else {
                        $erreurs[] = "Conflit détecté lors de la création de la séance";
                        break;
                    }
                }
            }
        }

        return [
            'success' => count($erreurs) === 0,
            'seances_creees' => $seances_creees,
            'erreurs' => $erreurs,
            'conflits' => $this->conflits
        ];
    }

    /**
     * Obtenir les créneaux disponibles
     */
    private function getCreneauxLibres(): array
    {
        $sql = "SELECT cr.* FROM creneaux cr 
                WHERE cr.id NOT IN (
                    SELECT DISTINCT créneau_id FROM seances
                )
                ORDER BY cr.jour ASC, cr.heure_debut ASC
                LIMIT 100";
        return $this->db->fetchAll($sql);
    }

    /**
     * Sélectionner le meilleur créneau (le plus tôt)
     */
    private function selectionnerMeilleurCreneau(array $creneaux, int $classe_id, int $matiere_id): ?array
    {
        foreach ($creneaux as $creneau) {
            if ($this->estDisponible($creneau, $classe_id, null, null)) {
                return $creneau;
            }
        }
        return null;
    }

    /**
     * Trouver un enseignant disponible et qualifié
     */
    private function trouverEnseignant(int $matiere_id, int $creneau_id): ?array
    {
        $sql = "SELECT e.*, COUNT(s.id) as charge 
                FROM enseignants e 
                LEFT JOIN seances s ON e.id = s.enseignant_id
                WHERE e.id NOT IN (
                    SELECT enseignant_id FROM seances WHERE créneau_id = ?
                )
                GROUP BY e.id 
                ORDER BY charge ASC
                LIMIT 1";
        return $this->db->fetch($sql, [$creneau_id]);
    }

    /**
     * Trouver une salle disponible
     */
    private function trouverSalle(int $creneau_id, int $classe_id): ?array
    {
        $sql = "SELECT s.*, COUNT(se.id) as occupation 
                FROM salles s 
                LEFT JOIN seances se ON s.id = se.salle_id
                WHERE s.id NOT IN (
                    SELECT salle_id FROM seances WHERE créneau_id = ?
                )
                GROUP BY s.id 
                ORDER BY occupation ASC
                LIMIT 1";
        return $this->db->fetch($sql, [$creneau_id]);
    }

    /**
     * Vérifier la disponibilité pour une séance
     */
    private function estDisponible(array $creneau, int $classe_id, ?int $enseignant_id, ?int $salle_id): bool
    {
        // Vérifier que la classe est libre
        $sql_classe = "SELECT COUNT(*) as count FROM seances WHERE classe_id = ? AND créneau_id = ?";
        $classe_result = $this->db->fetch($sql_classe, [$classe_id, $creneau['id']]);
        
        if ($classe_result['count'] > 0) {
            return false;
        }

        // Vérifier que l'enseignant est libre
        if ($enseignant_id !== null) {
            $sql_ens = "SELECT COUNT(*) as count FROM seances WHERE enseignant_id = ? AND créneau_id = ?";
            $ens_result = $this->db->fetch($sql_ens, [$enseignant_id, $creneau['id']]);
            
            if ($ens_result['count'] > 0) {
                return false;
            }
        }

        // Vérifier que la salle est libre
        if ($salle_id !== null) {
            $sql_salle = "SELECT COUNT(*) as count FROM seances WHERE salle_id = ? AND créneau_id = ?";
            $salle_result = $this->db->fetch($sql_salle, [$salle_id, $creneau['id']]);
            
            if ($salle_result['count'] > 0) {
                return false;
            }
        }

        return true;
    }

    /**
     * Vérifier les limites d'heures consécutives
     */
    private function verifierHeureConsecutives(int $enseignant_id, int $creneau_id): bool
    {
        $creneau = $this->db->fetch("SELECT * FROM creneaux WHERE id = ?", [$creneau_id]);
        
        // Vérifier maximum 3 heures consécutives
        $sql = "SELECT COUNT(*) as count FROM seances s
                JOIN creneaux cr ON s.créneau_id = cr.id
                WHERE s.enseignant_id = ? AND cr.jour = ? AND cr.heure_debut >= ?";
        
        $result = $this->db->fetch($sql, [$enseignant_id, $creneau['jour'], $creneau['heure_debut']]);
        
        return $result['count'] < 3;
    }

    /**
     * Obtenir les conflits détectés
     */
    public function getConflits(): array
    {
        return $this->conflits;
    }
}
