<?php

require_once __DIR__ . '/Controller/CatalogueController.php';

class CatalogueRouter
{
    public function router(): void
    {
        $controleur = new CatalogueController();
        $route = $_GET['route'] ?? 'liste';

        switch ($route) {
            case 'liste': $controleur->liste(); break;
            case 'fiche': $controleur->fiche(); break;
            case 'profil': $controleur->profil(); break;
            case 'enregistrer': $controleur->enregistrer(); break;
            case 'ajouter_photo': $controleur->ajouterPhoto(); break;
            case 'supprimer_photo': $controleur->supprimerPhoto(); break;
            case 'photo': $controleur->photo(); break;
            default: $controleur->erreur(404, 'Page introuvable.');
        }
    }
}
