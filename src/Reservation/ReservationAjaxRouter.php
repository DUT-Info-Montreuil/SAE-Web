<?php

require_once __DIR__ . '/Controller/ReservationAjaxController.php';

class ReservationAjaxRouter
{
    public function router(): void
    {
        if (($_GET['route'] ?? '') !== 'creneaux') {
            Json::repondre(['erreur' => 'Action introuvable.'], 404);
        }

        (new ReservationAjaxController())->creneaux();
    }
}
