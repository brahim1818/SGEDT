<?php

namespace App\Models;

class Classe extends Entite
{
    protected string $table = 'classes';
    protected string $niveau = '';
    protected int $effectif = 0;

    public function getNiveau(): string
    {
        return $this->niveau;
    }

    public function setNiveau(string $niveau): self
    {
        $this->niveau = $niveau;
        return $this;
    }

    public function getEffectif(): int
    {
        return $this->effectif;
    }

    public function setEffectif(int $effectif): self
    {
        $this->effectif = $effectif;
        return $this;
    }

    public function getType(): string
    {
        return 'Classe';
    }

    public function getSeances(): array
    {
        $sql = "SELECT s.* FROM seances s WHERE s.classe_id = ? ORDER BY s.créneau_id";
        return $this->db->fetchAll($sql, [$this->id]);
    }

    public function getVolumeHoraire(): int
    {
        $sql = "SELECT SUM(TIMESTAMPDIFF(HOUR, cr.heure_debut, cr.heure_fin)) as total 
                FROM seances s 
                JOIN creneaux cr ON s.créneau_id = cr.id 
                WHERE s.classe_id = ?";
        $result = $this->db->fetch($sql, [$this->id]);
        return $result['total'] ?? 0;
    }

    public function getTauxOccupation(): float
    {
        $total = $this->getVolumeHoraire();
        $max = 30; // heures par semaine
        return $total > 0 ? round(($total / $max) * 100, 2) : 0;
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'niveau' => $this->niveau,
            'effectif' => $this->effectif
        ]);
    }
}
