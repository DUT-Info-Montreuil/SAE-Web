<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/../../Commun/Model/Pack.php';

class ReservationRepository extends BDD
{
    public function findById(int $id): ?Pack
    {
        $requete = self::$pdo->prepare('SELECT * FROM pack WHERE id = :id AND actif = 1');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();

        return $ligne ? Pack::fromLigne($ligne) : null;
    }
}
