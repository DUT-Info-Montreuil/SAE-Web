<?php

require_once __DIR__ . '/../src/Commun/Json.php';

date_default_timezone_set('Europe/Paris');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        header('Allow: GET');
        Json::repondre(['erreur' => 'Méthode refusée.'], 405);
    }

    $module = $_GET['module'] ?? '';
    $modules = ['catalogue' => 'Catalogue', 'reservation' => 'Reservation'];

    if (!is_string($module) || !isset($modules[$module])) {
        Json::repondre(['erreur' => 'Module inconnu.'], 404);
    }

    $nom = $modules[$module];
    $fichier = __DIR__ . '/../src/' . $nom . '/' . $nom . 'AjaxRouter.php';

    if (!is_file($fichier)) {
        Json::repondre(['erreur' => 'Module absent de ce lot.'], 404);
    }

    require_once $fichier;
    $classe = $nom . 'AjaxRouter';
    $routeur = new $classe();
    $routeur->router();
} catch (Throwable $erreur) {
    error_log((string) $erreur);
    Json::repondre(['erreur' => 'Service temporairement indisponible.'], 500);
}
