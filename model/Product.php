<?php

class Product
{
    private int $id;
    private string $nom;
    private float $prix;
    private string $description;

    public function __construct(int $id, string $nom, float $prix, string $description='')
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prix = $prix;
        $this->description = $description;
    }

    public function getId(): int{
        return $this->id;
    }

    public function getNom(): string{
        return $this->nom;
    }
    public function getPrix(): float{
        return $this->prix;
    }
    
    public function getDescription(): string{
        return $this->description;
    }
}
