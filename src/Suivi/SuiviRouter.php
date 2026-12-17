<?php

require_once __DIR__ . '/Controller/SuiviController.php';

class SuiviRouter
{
    public function router(): void
    {
        $controleur = new SuiviController();
        $route = $_GET['route'] ?? 'afficher';

        if ($route !== 'afficher') {
            $controleur->erreur(404, 'Page introuvable.');
        }

        $controleur->afficher();
    }
}
