<?php

require_once __DIR__ . '/Controller/CatalogueAjaxController.php';

class CatalogueAjaxRouter
{
    public function router(): void
    {
        if (($_GET['route'] ?? '') !== 'rechercher') {
            Json::repondre(['erreur' => 'Route inconnue.'], 404);
        }

        $controleur = new CatalogueAjaxController();
        $controleur->rechercher();
    }
}
