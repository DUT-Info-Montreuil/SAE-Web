<?php

require_once __DIR__ . '/Controller/UtilisateurController.php';

class UtilisateurRouter
{
    public function router(): void
    {
        $controleur = new UtilisateurController();
        $route = $_GET['route'] ?? 'connexion';

        switch ($route) {
            case 'connexion':
                $controleur->connexion();
                break;
            case 'connecter':
                $controleur->connecter();
                break;
            case 'deconnecter':
                $controleur->deconnecter();
                break;
            case 'espace':
                $controleur->espace();
                break;
            case 'courriers':
                $controleur->courriers();
                break;
            case 'envoyer':
                $controleur->envoyer();
                break;
            default:
                $controleur->erreur(404, 'Page introuvable.');
        }
    }
}
