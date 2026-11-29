<?php

function e(string $valeur): string
{
    return htmlspecialchars($valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function prix(int $centimes): string
{
    return number_format($centimes / 100, 2, ',', ' ') . ' €';
}

function dateFr(string $date): string
{
    return (new DateTimeImmutable($date))->format('d/m/Y à H:i');
}
