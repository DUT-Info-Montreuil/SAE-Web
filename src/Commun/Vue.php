<?php

require_once __DIR__ . '/Template.php';

abstract class Vue
{
    protected function champ(array $donnees, string $cle, string $defaut = ''): string
    {
        $valeur = $donnees[$cle] ?? $defaut;

        return is_string($valeur) ? $valeur : '';
    }

    protected function afficherPage(string $titre): void
    {
        Template::afficher($titre, ob_get_clean());
    }
}
