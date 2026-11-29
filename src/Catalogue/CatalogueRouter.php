<?php

require_once __DIR__ . '/Controller/CatalogueController.php';

class CatalogueRouter
{
    public function router(): void
    {
        $controleur = new CatalogueController();
        $route = $_GET['route'] ?? 'liste';

        switch ($route) {
            case 'liste':
                $controleur->liste();
                break;
            default:
                $controleur->erreur(404, 'Page introuvable.');
        }
    }
}
