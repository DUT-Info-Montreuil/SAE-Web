<?php

require_once __DIR__ . '/../../Commun/Controleur.php';
require_once __DIR__ . '/../Model/AccueilRepository.php';
require_once __DIR__ . '/../View/AccueilView.php';

class AccueilController extends Controleur
{
    public function afficher(): void
    {
        $repository = new AccueilRepository();
        $vue = new AccueilView();
        $vue->afficher($repository->photographes());
    }
}
