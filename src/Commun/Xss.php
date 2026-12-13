<?php

function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function prix(int $centimes): string
{
    return number_format($centimes / 100, 2, ',', ' ') . ' €';
}

function dateFr(string $date): string
{
    return (new DateTimeImmutable($date))->format('d/m/Y à H:i');
}

function duree(int $minutes): string
{
    $heures = intdiv($minutes, 60);
    $reste = $minutes % 60;

    return $heures . ' h' . ($reste > 0 ? ' ' . $reste : '');
}

function statut(string $valeur): string
{
    $libelles = ['en_attente' => 'En attente', 'acceptee' => 'Acceptée', 'refusee' => 'Refusée'];

    return $libelles[$valeur] ?? $valeur;
}

function moduleDisponible(string $dossier): bool
{
    return is_file(__DIR__ . '/../' . $dossier . '/' . $dossier . 'Router.php');
}
