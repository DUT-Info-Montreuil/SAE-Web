<?php

require_once __DIR__ . '/../../Commun/Controleur.php';
require_once __DIR__ . '/../Model/ReservationRepository.php';
require_once __DIR__ . '/../View/ReservationView.php';

class ReservationController extends Controleur
{
    private ReservationRepository $packs;
    private ReservationView $vue;

    public function __construct()
    {
        $this->packs = new ReservationRepository();
        $this->vue = new ReservationView();
    }

    private function trouverPack(array $donnees, string $cle): Pack
    {
        $id = $this->entier($donnees, $cle);
        $pack = $id === null ? null : $this->packs->findById($id);

        if ($pack === null || !$pack->estActif()) {
            $this->erreur(404, 'Choisissez un pack disponible.');
        }

        return $pack;
    }

    public function formulaire(): void
    {
        $pack = $this->trouverPack($_GET, 'pack');
        $this->vue->formulaire($pack);
    }

    public function verifier(): void
    {
        $this->verifierPost();
        $pack = $this->trouverPack($_POST, 'id_pack');
        $donnees = [
            'nom' => $this->texte($_POST, 'nom'),
            'email' => $this->texte($_POST, 'email'),
            'date' => $this->texte($_POST, 'date')
        ];

        $erreurs = [];

        if ($donnees['nom'] === '' || mb_strlen($donnees['nom']) > 80) {
            $erreurs[] = 'Indiquez un nom de 1 à 80 caractères.';
        }

        if (!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($donnees['email']) > 254) {
            $erreurs[] = 'Indiquez une adresse e-mail valide.';
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $donnees['date']);

        if (!$date || $date->format('Y-m-d') !== $donnees['date'] || $date <= new DateTimeImmutable('today')) {
            $erreurs[] = 'Choisissez une date à partir de demain.';
        }

        if ($erreurs !== []) {
            http_response_code(422);
            $this->vue->formulaire($pack, $donnees, $erreurs);
            return;
        }

        $this->vue->recapitulatif($pack, $donnees);
    }
}
