<?php

namespace App\Models;

class Salle extends Entite
{
    protected string $table = 'salles';
    protected string $type = '';
    protected int $capacite = 0;

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getCapacite(): int
    {
        return $this->capacite;
    }

    public function setCapacite(int $capacite): self
    {
        $this->capacite = $capacite;
        return $this;
    }

    public function getTypeEntite(): string
    {
        return 'Salle';
    }

    public function getCreneauxLibres(): array
    {
        $sql = "SELECT cr.* FROM creneaux cr 
                WHERE cr.id NOT IN (
                    SELECT DISTINCT créneau_id FROM seances WHERE salle_id = ?
                )
                ORDER BY cr.jour, cr.heure_debut";
        return $this->db->fetchAll($sql, [$this->id]);
    }

    public function getOccupation(): int
    {
        $sql = "SELECT COUNT(*) as count FROM seances WHERE salle_id = ?";
        $result = $this->db->fetch($sql, [$this->id]);
        return $result['count'] ?? 0;
    }

    public function getTauxOccupation(): float
    {
        $total = $this->getOccupation();
        $sql = "SELECT COUNT(*) as count FROM creneaux";
        $result = $this->db->fetch($sql);
        $max = $result['count'] ?? 1;
        return $total > 0 ? round(($total / $max) * 100, 2) : 0;
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'type' => $this->type,
            'capacite' => $this->capacite
        ]);
    }
}
