<?php

require_once __DIR__ . '/Controller/DetailPackController.php';

class DetailPackRouter
{
    public function router(): void
    {
        $controleur = new DetailPackController();
        $route = $_GET['route'] ?? 'afficher';

        switch ($route) {
            case 'afficher':
                $controleur->afficher();
                break;
            default:
                $controleur->erreur(404, 'Page introuvable.');
        }
    }
}
