<?php

class Pack
{
    private ?int $id;
    private string $nom;
    private string $description;
    private int $prixCentimes;
    private int $nombrePhotos;
    private int $delaiJours;
    private bool $actif;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
    }

    public static function fromLigne(array $ligne): self
    {
        return self::fromFormulaire($ligne, (int) $ligne['id']);
    }

    public static function fromFormulaire(array $donnees, ?int $id = null): self
    {
        $pack = new self($id);
        $pack->nom = $donnees['nom'];
        $pack->description = $donnees['description'];
        $pack->prixCentimes = (int) $donnees['prix_centimes'];
        $pack->nombrePhotos = (int) $donnees['nombre_photos'];
        $pack->delaiJours = (int) $donnees['delai_jours'];
        $pack->actif = (bool) $donnees['actif'];

        return $pack;
    }

    public function getId(): ?int
    {
        return $this->id;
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
}
