<?php

require_once __DIR__ . '/Xss.php';
require_once __DIR__ . '/Csrf.php';
require_once __DIR__ . '/Autorisations.php';

class Template
{
    public static function afficher(string $titre, string $contenu): void
    {
        $utilisateur = Autorisations::utilisateur();
        $message = $_SESSION['message'] ?? null;
        unset($_SESSION['message']);

        require __DIR__ . '/templates/page.php';
    }
}
