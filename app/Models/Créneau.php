<?php

namespace App\Models;

class Créneau extends Entite
{
    protected string $table = 'creneaux';
    protected string $jour = '';
    protected string $heure_debut = '';
    protected string $heure_fin = '';

    public function getJour(): string
    {
        return $this->jour;
    }

    public function setJour(string $jour): self
    {
        $this->jour = $jour;
        return $this;
    }

    public function getHeureDebut(): string
    {
        return $this->heure_debut;
    }

    public function setHeureDebut(string $heure): self
    {
        $this->heure_debut = $heure;
        return $this;
    }

    public function getHeureFin(): string
    {
        return $this->heure_fin;
    }

    public function setHeureFin(string $heure): self
    {
        $this->heure_fin = $heure;
        return $this;
    }

    public function getType(): string
    {
        return 'Créneau';
    }

    public function getLibelle(): string
    {
        return "{$this->jour} {$this->heure_debut}-{$this->heure_fin}";
    }

    public function isLibre(): bool
    {
        $sql = "SELECT COUNT(*) as count FROM seances WHERE créneau_id = ?";
        $result = $this->db->fetch($sql, [$this->id]);
        return ($result['count'] ?? 0) === 0;
    }

    public function getSeances(): array
    {
        $sql = "SELECT s.* FROM seances s WHERE s.créneau_id = ?";
        return $this->db->fetchAll($sql, [$this->id]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'jour' => $this->jour,
            'heure_debut' => $this->heure_debut,
            'heure_fin' => $this->heure_fin
        ]);
    }
}
