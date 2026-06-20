<?php

namespace App\Models;

use App\Core\Model;

abstract class Entite extends Model
{
    protected int $id = 0;
    protected string $nom = '';

    public function __construct(array $data = [])
    {
        parent::__construct();
        $this->hydrate($data);
    }

    protected function hydrate(array $data): void
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    abstract public function getType(): string;

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom
        ];
    }
}
