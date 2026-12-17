<?php

require_once __DIR__ . '/Controller/AccueilController.php';

class AccueilRouter
{
    public function router(): void
    {
        $controleur = new AccueilController();
        $route = $_GET['route'] ?? 'afficher';

        if ($route !== 'afficher') {
            $controleur->erreur(404, 'Page introuvable.');
        }

        $controleur->afficher();
    }
}
