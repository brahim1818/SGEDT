<?php

namespace App\Models;

class Matiere extends Entite
{
    protected string $table = 'matieres';
    protected int $volume_horaire = 0;

    public function getVolumeHoraire(): int
    {
        return $this->volume_horaire;
    }

    public function setVolumeHoraire(int $volume): self
    {
        $this->volume_horaire = $volume;
        return $this;
    }

    public function getType(): string
    {
        return 'Matière';
    }

    public function getSeances(): array
    {
        $sql = "SELECT s.* FROM seances s WHERE s.matiere_id = ? ORDER BY s.créneau_id";
        return $this->db->fetchAll($sql, [$this->id]);
    }

    public function getVolumeAffecte(int $classeId): int
    {
        $sql = "SELECT SUM(TIMESTAMPDIFF(HOUR, cr.heure_debut, cr.heure_fin)) as total 
                FROM seances s 
                JOIN creneaux cr ON s.créneau_id = cr.id 
                WHERE s.matiere_id = ? AND s.classe_id = ?";
        $result = $this->db->fetch($sql, [$this->id, $classeId]);
        return $result['total'] ?? 0;
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'volume_horaire' => $this->volume_horaire
        ]);
    }
}
