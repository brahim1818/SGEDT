<?php

namespace App\Models;

class Enseignant extends Personne
{
    protected string $table = 'enseignants';
    protected string $specialite = '';
    protected string $disponibilite = '';

    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }

    public function getSpecialite(): string
    {
        return $this->specialite;
    }

    public function setSpecialite(string $specialite): self
    {
        $this->specialite = $specialite;
        return $this;
    }

    public function getDisponibilite(): string
    {
        return $this->disponibilite;
    }

    public function setDisponibilite(string $disponibilite): self
    {
        $this->disponibilite = $disponibilite;
        return $this;
    }

    public function getType(): string
    {
        return 'Enseignant';
    }

    public function getCharge(): int
    {
        $sql = "SELECT COUNT(*) as count FROM seances WHERE enseignant_id = ?";
        $result = $this->db->fetch($sql, [$this->id]);
        return $result['count'] ?? 0;
    }

    public function getConflits(): array
    {
        $sql = "SELECT s1.id as seance1, s2.id as seance2 
                FROM seances s1 
                JOIN seances s2 ON s1.créneau_id = s2.créneau_id 
                WHERE s1.enseignant_id = ? AND s2.enseignant_id = ? AND s1.id < s2.id";
        return $this->db->fetchAll($sql, [$this->id, $this->id]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'specialite' => $this->specialite,
            'disponibilite' => $this->disponibilite
        ]);
    }
}
