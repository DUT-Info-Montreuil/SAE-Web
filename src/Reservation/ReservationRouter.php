<?php

require_once __DIR__ . '/Controller/ReservationController.php';

class ReservationRouter
{
    public function router(): void
    {
        $controleur = new ReservationController();
        $route = $_GET['route'] ?? 'formulaire';

        switch ($route) {
            case 'formulaire':
                $controleur->formulaire();
                break;
            case 'verifier':
                $controleur->verifier();
                break;
            default:
                $controleur->erreur(404, 'Page introuvable.');
        }
    }
}
