<?php

namespace App\Models;

use App\Core\Model;

class Seance extends Model
{
    protected string $table = 'seances';
    protected int $id = 0;
    protected int $classe_id = 0;
    protected int $enseignant_id = 0;
    protected int $matiere_id = 0;
    protected int $salle_id = 0;
    protected int $créneau_id = 0;
    protected string $statut = 'planifiée';
    protected string $date_creation = '';

    public function __construct(array $data = [])
    {
        parent::__construct();
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

    public function getId(): int { return $this->id; }
    public function getClasseId(): int { return $this->classe_id; }
    public function setClasseId(int $id): self { $this->classe_id = $id; return $this; }

    public function getEnseignantId(): int { return $this->enseignant_id; }
    public function setEnseignantId(int $id): self { $this->enseignant_id = $id; return $this; }

    public function getMatiereId(): int { return $this->matiere_id; }
    public function setMatiereId(int $id): self { $this->matiere_id = $id; return $this; }

    public function getSalleId(): int { return $this->salle_id; }
    public function setSalleId(int $id): self { $this->salle_id = $id; return $this; }

    public function getCreneau_id(): int { return $this->créneau_id; }
    public function setCreneau_id(int $id): self { $this->créneau_id = $id; return $this; }

    public function getStatut(): string { return $this->statut; }
    public function setStatut(string $statut): self { $this->statut = $statut; return $this; }

    public function getDateCreation(): string { return $this->date_creation; }

    public function getDetails(): array
    {
        $sql = "SELECT s.*, c.niveau as classe_niveau, e.nom as ens_nom, e.prenom as ens_prenom, 
                       m.nom as mat_nom, sa.nom as salle_nom, cr.jour, cr.heure_debut, cr.heure_fin
                FROM seances s
                JOIN classes c ON s.classe_id = c.id
                JOIN enseignants e ON s.enseignant_id = e.id
                JOIN matieres m ON s.matiere_id = m.id
                JOIN salles sa ON s.salle_id = sa.id
                JOIN creneaux cr ON s.créneau_id = cr.id
                WHERE s.id = ?";
        return $this->db->fetch($sql, [$this->id]) ?? [];
    }

    public function getConflits(): array
    {
        $sql = "SELECT COUNT(*) as conflits FROM (
                    SELECT 1 FROM seances WHERE créneau_id = ? AND salle_id = ? AND id != ?
                    UNION ALL
                    SELECT 1 FROM seances WHERE créneau_id = ? AND enseignant_id = ? AND id != ?
                    UNION ALL
                    SELECT 1 FROM seances WHERE créneau_id = ? AND classe_id = ? AND id != ?
                ) as c";
        $result = $this->db->fetch($sql, [
            $this->créneau_id, $this->salle_id, $this->id,
            $this->créneau_id, $this->enseignant_id, $this->id,
            $this->créneau_id, $this->classe_id, $this->id
        ]);
        return $result ?? ['conflits' => 0];
    }

    public function valider(): bool
    {
        $conflits = $this->getConflits();
        return $conflits['conflits'] == 0;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'classe_id' => $this->classe_id,
            'enseignant_id' => $this->enseignant_id,
            'matiere_id' => $this->matiere_id,
            'salle_id' => $this->salle_id,
            'créneau_id' => $this->créneau_id,
            'statut' => $this->statut
        ];
    }
}
