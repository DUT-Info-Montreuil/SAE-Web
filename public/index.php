<?php

require_once __DIR__ . '/../src/Commun/Template.php';

date_default_timezone_set('Europe/Paris');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
    'path' => '/'
]);
session_start();
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

try {
    $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

    if (PHP_SAPI === 'cli-server' && !in_array($chemin, ['/', '/index.php'], true)) {
        http_response_code(404);
        Template::afficher('Page introuvable', '<h1>Page introuvable</h1>');
        exit;
    }

    $module = $_GET['module'] ?? 'accueil';
    $modules = [
        'accueil' => 'Accueil',
        'utilisateur' => 'Utilisateur',
        'suivi' => 'Suivi',
        'catalogue' => 'Catalogue',
        'detail' => 'DetailPack',
        'reservation' => 'Reservation'
    ];

    if (!is_string($module) || !isset($modules[$module])) {
        http_response_code(404);
        Template::afficher('Page introuvable', '<h1>Page introuvable</h1>');
        exit;
    }

    $nom = $modules[$module];
    $fichier = __DIR__ . '/../src/' . $nom . '/' . $nom . 'Router.php';

    if (!is_file($fichier)) {
        http_response_code(404);
        Template::afficher('Module à intégrer', '<h1>Cette partie n’est pas incluse dans ce lot.</h1><p>Elle sera disponible après intégration du module concerné.</p>');
        exit;
    }

    require_once $fichier;
    $classe = $nom . 'Router';
    $routeur = new $classe();
    $routeur->router();
} catch (Throwable $erreur) {
    error_log((string) $erreur);

    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    http_response_code(500);
    Template::afficher('Service indisponible', '<h1>Le service est temporairement indisponible.</h1><p>Réessayez plus tard.</p>');
}
