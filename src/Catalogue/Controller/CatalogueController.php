<?php

require_once __DIR__ . '/../../Commun/Controleur.php';
require_once __DIR__ . '/../Model/CatalogueRepository.php';
require_once __DIR__ . '/../View/CatalogueView.php';

class CatalogueController extends Controleur
{
    public function liste(): void
    {
        $repository = new CatalogueRepository();
        $packs = $repository->findAll();

        $vue = new CatalogueView();
        $vue->liste($packs);
    }
}
