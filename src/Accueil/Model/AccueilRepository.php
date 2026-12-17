<?php

require_once __DIR__ . '/../../Commun/BDD.php';

class AccueilRepository extends BDD
{
    public function photographes(): array
    {
        return self::$pdo->query('SELECT p.id, p.prenom, p.nom, p.ville, s.libelle AS specialite
            FROM photographe p JOIN specialite s ON s.id = p.id_specialite
            WHERE p.actif = 1 ORDER BY p.id LIMIT 3')->fetchAll();
    }
}
