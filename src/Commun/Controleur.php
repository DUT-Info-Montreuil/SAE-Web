<?php

require_once __DIR__ . '/Template.php';

abstract class Controleur
{
    protected function texte(array $donnees, string $cle): string
    {
        $valeur = $donnees[$cle] ?? '';

        return is_string($valeur) ? trim($valeur) : '';
    }

    protected function entier(array $donnees, string $cle): ?int
    {
        $valeur = $donnees[$cle] ?? null;

        if (!is_string($valeur)) {
            return null;
        }

        $nombre = filter_var($valeur, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        return $nombre === false ? null : $nombre;
    }

    protected function verifierPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Allow: POST');
            $this->erreur(405, 'Cette action attend un formulaire envoyé en POST.');
        }

        if (!Csrf::verifier($_POST['csrf'] ?? null)) {
            $this->erreur(403, 'Le formulaire est invalide. Rechargez la page et réessayez.');
        }
    }

    protected function rediriger(string $adresse): void
    {
        header('Location: ' . $adresse, true, 303);
        exit;
    }

    public function erreur(int $statut, string $message): void
    {
        http_response_code($statut);
        ob_start();
        require __DIR__ . '/templates/erreur.php';
        Template::afficher('Impossible de continuer', ob_get_clean());
        exit;
    }
}
