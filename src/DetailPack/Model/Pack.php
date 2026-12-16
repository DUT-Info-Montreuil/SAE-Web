<?php

class Pack 
{
    private ?int $id;
    private int $idPhotographe;
    private string $nom;
    private string $description;
    private int $prixCentimes;
    private int $dureeMinutes;
    private int $nombrePhotos;
    private int $delaiJours;
    private bool $actif;
    private string $photographe;

    public static function fromLigne(array $ligne): self
    {
        $pack = new self();
        $pack->id = isset($ligne['id']) ? (int) $ligne['id'] : null;
        $pack->idPhotographe = (int) $ligne['id_photographe'];
        $pack->nom = $ligne['nom'];
        $pack->description = $ligne['description'];
        $pack->prixCentimes = (int) $ligne['prix_centimes'];
        $pack->dureeMinutes = (int) $ligne['duree_minutes'];
        $pack->nombrePhotos = (int) $ligne['nombre_photos'];
        $pack->delaiJours = (int) $ligne['delai_jours'];
        $pack->actif = (bool) $ligne['actif'];
        $pack->photographe = $ligne['photographe'] ?? '';

        return $pack;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdPhotographe(): int
    {
        return $this->idPhotographe;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPrixCentimes(): int
    {
        return $this->prixCentimes;
    }

    public function getDureeMinutes(): int
    {
        return $this->dureeMinutes;
    }

    public function getNombrePhotos(): int
    {
        return $this->nombrePhotos;
    }

    public function getDelaiJours(): int
    {
        return $this->delaiJours;
    }

    public function estActif(): bool
    {
        return $this->actif;
    }

    public function getPhotographe(): string
    {
        return $this->photographe;
    }
}