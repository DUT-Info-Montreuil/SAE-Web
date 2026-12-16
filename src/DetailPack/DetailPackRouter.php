<?php

require_once __DIR__ . '/Controller/DetailPackController.php';

class DetailPackRouter
{
    public function router(): void
    {
        $controleur = new DetailPackController();
        $route = $_GET['route'] ?? 'liste';

        switch ($route) {
            case 'liste': $controleur->liste(); break;
            case 'afficher': $controleur->afficher(); break;
            case 'gerer': $controleur->gerer(); break;
            case 'formulaire': $controleur->formulaire(); break;
            case 'enregistrer': $controleur->enregistrer(); break;
            case 'desactiver': $controleur->desactiver(); break;
            default:
                $controleur->erreur(404, 'Page introuvable.');
        }
    }
}
