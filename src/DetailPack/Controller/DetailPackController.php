<?php

require_once __DIR__ . '/../../Commun/Controleur.php';
require_once __DIR__ . '/../Model/DetailPackRepository.php';
require_once __DIR__ . '/../View/DetailPackView.php';

class DetailPackController extends Controleur
{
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
}
