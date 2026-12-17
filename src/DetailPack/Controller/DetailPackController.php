<?php

require_once __DIR__ . '/../../Commun/Controleur.php';
require_once __DIR__ . '/../Model/DetailPackRepository.php';
require_once __DIR__ . '/../View/DetailPackView.php';

class DetailPackController extends Controleur
{
    private DetailPackRepository $repository;
    private DetailPackView $vue;

    public function __construct()
    {
        $this->repository = new DetailPackRepository();
        $this->vue = new DetailPackView();
    }

    public function liste(): void
    {
        $photographe = $this->entier($_GET, 'photographe');

        if (isset($_GET['photographe']) && $photographe === null) {
            $this->erreur(400, 'Photographe invalide.');
        }

        $this->vue->liste($this->repository->findAll($photographe));
    }

    public function afficher(): void
    {
        $id = $this->entier($_GET, 'id');
        $repository = new DetailPackRepository();
        $pack = $id === null ? null : $repository->findById($id);

        /*if ($id === null) {
            $pack = null;
        } else {
            $pack = $repository->findById($id);
        }
        */    

        if ($pack === null) {
            $this->erreur(404, 'Pack introuvable.');
        }

        $vue = new DetailPackView();
        $vue->afficher($pack);
    }

     private function packDuPhotographe(int $photographe, array $donnees): ?Pack
    {
        $id = $this->entier($donnees, 'id');
        $pack = $id === null ? null : $this->repository->findById($id, false);

        if ($pack === null || $pack->getIdPhotographe() !== $photographe) {
            $this->erreur(404, 'Pack introuvable dans vos offres.');
        }

        return $pack;
    }

    public function gerer(): void
    {
        $photographe = Autorisations::exiger();
        $this->vue->gerer($this->repository->findAll((int) $photographe['id'], false));
    }

    public function formulaire(): void
    {
        $photographe = Autorisations::exiger();
        $pack = isset($_GET['id']) ? $this->packDuPhotographe((int) $photographe['id'], $_GET) : null;
        $this->vue->formulaire($pack, [], []);
    }

    public function enregistrer(): void
    {
        $photographe = Autorisations::exiger();
        $this->verifierPost();
        $pack = isset($_POST['id']) ? $this->packDuPhotographe((int) $photographe['id'], $_POST) : null;
        $nom = $this->texte($_POST, 'nom');
        $description = $this->texte($_POST, 'description');
        $prix = str_replace(',', '.', $this->texte($_POST, 'prix'));
        $duree = $this->entier($_POST, 'duree_minutes');
        $photos = $this->entier($_POST, 'nombre_photos');
        $delai = $this->entier($_POST, 'delai_jours');
        $actif = $this->texte($_POST, 'actif') === '1';
        $erreurs = [];

        if ($nom === '' || mb_strlen($nom) > 80 || $description === '' || mb_strlen($description) > 2000) {
            $erreurs[] = 'Indiquez un nom de 1 à 80 caractères et une description de 1 à 2 000 caractères.';
        }

        if (!preg_match('/\A[0-9]{1,5}(\.[0-9]{1,2})?\z/', $prix) || (float) $prix <= 0) {
            $erreurs[] = 'Indiquez un tarif positif, avec deux décimales au maximum.';
        }

        if ($duree === null || $duree < 30 || $duree > 720 || $duree % 30 !== 0) {
            $erreurs[] = 'La durée doit aller de 30 à 720 minutes, par pas de 30 minutes.';
        }

        if ($photos === null || $photos > 2000 || $delai === null || $delai > 365) {
            $erreurs[] = 'Vérifiez le nombre de photos (1 à 2 000) et le délai (1 à 365 jours).';
        }

        if ($erreurs !== []) {
            http_response_code(422);
            $this->vue->formulaire($pack, $_POST, $erreurs);
            return;
        }

        $this->repository->enregistrer($pack ? $pack->getId() : null, (int) $photographe['id'], [
            'nom' => $nom, 'description' => $description, 'prix' => (int) round((float) $prix * 100),
            'duree' => $duree, 'photos' => $photos, 'delai' => $delai, 'actif' => (int) $actif
        ]);
        $_SESSION['message'] = 'Votre pack a été enregistré. Les demandes existantes conservent le prix et la durée convenus.';
        $this->rediriger('index.php?module=detail&route=gerer');
    }

    public function desactiver(): void
    {
        $photographe = Autorisations::exiger();
        $this->verifierPost();
        $pack = $this->packDuPhotographe((int) $photographe['id'], $_POST);
        $this->repository->desactiver($pack->getId(), (int) $photographe['id']);
        $_SESSION['message'] = 'Le pack a été masqué. Les anciennes demandes sont conservées.';
        $this->rediriger('index.php?module=detail&route=gerer');
    }
}
