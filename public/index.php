<?php

require_once __DIR__ . '/../src/Commun/Template.php';

date_default_timezone_set('Europe/Paris');

session_start();

$module = $_GET['module'] ?? 'accueil';

$modules = [
    'accueil' => 'Accueil',
    'catalogue' => 'Catalogue',
    'detail' => 'DetailPack',
    'reservation' => 'Reservation'
];

if (!is_string($module) || !isset($modules[$module])) {
    http_response_code(404);
    Template::afficher('Page introuvable', '<h1>Page introuvable</h1>');
    exit;
}

$nomModule = $modules[$module];
$fichierRouteur = __DIR__ . '/../src/' . $nomModule . '/' . $nomModule . 'Router.php';

if (!is_file($fichierRouteur)) {
    http_response_code(404);
    Template::afficher('Module absent', '<h1>Cette partie n’est pas incluse dans ce lot.</h1><p>Elle sera disponible après le regroupement des quatre parties.</p>');
    exit;
}

require_once $fichierRouteur;

$classeRouteur = $nomModule . 'Router';
$routeur = new $classeRouteur();
$routeur->router();
