<?php

require_once __DIR__ . '/Controller/ReservationController.php';

class ReservationRouter
{
    public function router(): void
    {
        $controleur = new ReservationController();
        $route = $_GET['route'] ?? 'formulaire';
        $routes = ['formulaire', 'ajouter', 'planning', 'ajouter_disponibilite', 'supprimer_disponibilite', 'bloquer', 'debloquer', 'gerer', 'detail', 'decider'];

        if (!is_string($route) || !in_array($route, $routes, true)) {
            $controleur->erreur(404, 'Page introuvable.');
        }

        $controleur->$route();
    }
}
