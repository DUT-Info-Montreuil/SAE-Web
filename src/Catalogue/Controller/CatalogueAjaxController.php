<?php

require_once __DIR__ . '/../../Commun/Json.php';
require_once __DIR__ . '/../Model/CatalogueRepository.php';

class CatalogueAjaxController
{
    public function rechercher(): void
    {
        $valeur = $_GET['specialite'] ?? '';

        if (!is_string($valeur)) {
            Json::repondre(['erreur' => 'Spécialité invalide.'], 400);
        }

        $id = $valeur === '' ? null : filter_var($valeur, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($id === false) {
            Json::repondre(['erreur' => 'Spécialité invalide.'], 400);
        }

        $repository = new CatalogueRepository();
        Json::repondre(['photographes' => $repository->findAll($id)]);
    }
}
