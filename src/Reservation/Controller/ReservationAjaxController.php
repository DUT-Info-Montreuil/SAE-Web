<?php

require_once __DIR__ . '/ReservationController.php';
require_once __DIR__ . '/../../Commun/Json.php';

class ReservationAjaxController
{
    public function creneaux(): void
    {
        $id = is_string($_GET['pack'] ?? null) ? filter_var($_GET['pack'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : false;
        $date = is_string($_GET['date'] ?? null) ? $_GET['date'] : '';

        if (!$id || !ReservationController::dateValide($date)) {
            Json::repondre(['erreur' => 'Pack ou date invalide.'], 400);
        }

        $repository = new ReservationRepository();
        $pack = $repository->pack($id);

        if ($pack === null) {
            Json::repondre(['erreur' => 'Pack indisponible.'], 404);
        }

        Json::repondre(['creneaux' => $repository->creneaux($pack, $date)]);
    }
}
