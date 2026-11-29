<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/../../Commun/Model/Pack.php';

class CatalogueRepository extends BDD
{
    public function findAll(): array
    {
        $requete = self::$pdo->query('SELECT * FROM pack WHERE actif = 1 ORDER BY prix_centimes, id');
        $packs = [];

        foreach ($requete->fetchAll() as $ligne) {
            $packs[] = Pack::fromLigne($ligne);
        }

        return $packs;
    }
}
