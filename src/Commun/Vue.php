<?php

require_once __DIR__ . '/Template.php';

abstract class Vue
{
    protected function champ(array $donnees, string $cle): string
    {
        $valeur = $donnees[$cle] ?? '';

        return is_string($valeur) ? $valeur : '';
    }

    protected function afficherPage(string $titre): void
    {
        $contenu = ob_get_clean();
        Template::afficher($titre, $contenu);
    }
}
