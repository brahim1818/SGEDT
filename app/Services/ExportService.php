<?php

namespace App\Services;

use App\Core\Database;

class ExportService
{
    private Database $db;

    public function __construct()
    {
        $this->db = new Database();
        $this->db->connect();
    }

    /**
     * Exporter en CSV
     */
    public function exportCSV(string $type = 'seances'): string
    {
        $data = [];

        if ($type === 'seances') {
            $data = $this->db->fetchAll("
                SELECT s.id, c.niveau as classe, e.nom, e.prenom, m.nom as matiere, 
                       sa.nom as salle, cr.jour, cr.heure_debut, cr.heure_fin, s.statut
                FROM seances s
                JOIN classes c ON s.classe_id = c.id
                JOIN enseignants e ON s.enseignant_id = e.id
                JOIN matieres m ON s.matiere_id = m.id
                JOIN salles sa ON s.salle_id = sa.id
                JOIN creneaux cr ON s.créneau_id = cr.id
                ORDER BY cr.jour, cr.heure_debut
            ");
        } elseif ($type === 'classes') {
            $data = $this->db->fetchAll("SELECT * FROM classes");
        } elseif ($type === 'enseignants') {
            $data = $this->db->fetchAll("SELECT * FROM enseignants");
        }

        return $this->arrayToCSV($data);
    }

    /**
     * Convertir un array en CSV
     */
    private function arrayToCSV(array $data): string
    {
        if (empty($data)) {
            return '';
        }

        $csv = '';
        $headers = array_keys($data[0]);
        $csv .= implode(',', $headers) . "\n";

        foreach ($data as $row) {
            $values = array_map(function($v) {
                return '"' . str_replace('"', '""', $v) . '"';
            }, array_values($row));
            $csv .= implode(',', $values) . "\n";
        }

        return $csv;
    }

    /**
     * Obtenir les statistiques
     */
    public function getStatistiques(): array
    {
        return [
            'total_enseignants' => $this->db->fetch(
                "SELECT COUNT(*) as count FROM enseignants"
            )['count'] ?? 0,
            'total_classes' => $this->db->fetch(
                "SELECT COUNT(*) as count FROM classes"
            )['count'] ?? 0,
            'total_salles' => $this->db->fetch(
                "SELECT COUNT(*) as count FROM salles"
            )['count'] ?? 0,
            'total_matieres' => $this->db->fetch(
                "SELECT COUNT(*) as count FROM matieres"
            )['count'] ?? 0,
            'total_seances' => $this->db->fetch(
                "SELECT COUNT(*) as count FROM seances"
            )['count'] ?? 0,
            'total_creneaux' => $this->db->fetch(
                "SELECT COUNT(*) as count FROM creneaux"
            )['count'] ?? 0,
            'taux_occupation_salles' => $this->calculerTauxOccupation(),
            'charges_enseignants' => $this->calculerChargesEnseignants()
        ];
    }

    /**
     * Calculer le taux d'occupation des salles
     */
    private function calculerTauxOccupation(): array
    {
        $sql = "SELECT sa.nom, COUNT(s.id) as seances, 
                       (SELECT COUNT(*) FROM creneaux) as total_creneaux,
                       ROUND((COUNT(s.id) / (SELECT COUNT(*) FROM creneaux)) * 100, 2) as taux
                FROM salles sa
                LEFT JOIN seances s ON sa.id = s.salle_id
                GROUP BY sa.id
                ORDER BY taux DESC";
        
        return $this->db->fetchAll($sql);
    }

    /**
     * Calculer les charges des enseignants
     */
    private function calculerChargesEnseignants(): array
    {
        $sql = "SELECT e.nom, e.prenom, COUNT(s.id) as seances,
                       SUM(TIMESTAMPDIFF(HOUR, cr.heure_debut, cr.heure_fin)) as heures
                FROM enseignants e
                LEFT JOIN seances s ON e.id = s.enseignant_id
                LEFT JOIN creneaux cr ON s.créneau_id = cr.id
                GROUP BY e.id
                ORDER BY heures DESC";
        
        return $this->db->fetchAll($sql);
    }

    /**
     * Obtenir le calendrier pour une classe
     */
    public function getCalendrierClasse(int $classe_id): array
    {
        $sql = "SELECT s.*, e.nom, e.prenom, m.nom as matiere, 
                       sa.nom as salle, cr.jour, cr.heure_debut, cr.heure_fin
                FROM seances s
                JOIN enseignants e ON s.enseignant_id = e.id
                JOIN matieres m ON s.matiere_id = m.id
                JOIN salles sa ON s.salle_id = sa.id
                JOIN creneaux cr ON s.créneau_id = cr.id
                WHERE s.classe_id = ?
                ORDER BY cr.jour, cr.heure_debut";
        
        return $this->db->fetchAll($sql, [$classe_id]);
    }

    /**
     * Générer le HTML pour un calendrier
     */
    public function genererHTMLCalendrier(array $seances): string
    {
        $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi'];
        
        $html = '<table class="table table-bordered">';
        $html .= '<thead><tr><th>Heure</th>';
        foreach ($jours as $jour) {
            $html .= "<th>$jour</th>";
        }
        $html .= '</tr></thead><tbody>';

        // Extraire les créneaux horaires
        $creneaux = [];
        foreach ($seances as $seance) {
            $clé = $seance['heure_debut'] . '-' . $seance['heure_fin'];
            if (!in_array($clé, $creneaux)) {
                $creneaux[] = $clé;
            }
        }
        sort($creneaux);

        // Afficher le calendrier
        foreach ($creneaux as $creneau) {
            [$h_debut, $h_fin] = explode('-', $creneau);
            $html .= "<tr><td>$h_debut - $h_fin</td>";

            foreach ($jours as $jour) {
                $html .= '<td>';
                foreach ($seances as $seance) {
                    if ($seance['jour'] === $jour && 
                        $seance['heure_debut'] === $h_debut &&
                        $seance['heure_fin'] === $h_fin) {
                        $html .= "<small>{$seance['matiere']}<br>";
                        $html .= "{$seance['nom']} {$seance['prenom']}<br>";
                        $html .= "{$seance['salle']}</small>";
                    }
                }
                $html .= '</td>';
            }
            $html .= '</tr>';
        }

        $html .= '</tbody></table>';
        return $html;
    }
}
