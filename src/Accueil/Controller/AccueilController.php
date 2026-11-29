<?php

require_once __DIR__ . '/../../Commun/Controleur.php';
require_once __DIR__ . '/../View/AccueilView.php';

class AccueilController extends Controleur
{
    public function afficher(): void
    {
        $vue = new AccueilView();
        $vue->afficher();
    }
}
