<?php

require_once __DIR__ . '/../../Commun/BDD.php';

class SuiviRepository extends BDD
{
    public function findByCode(string $code): ?array
    {
        $requete = self::$pdo->prepare('SELECT r.*, p.prenom AS prenom_photographe, p.nom AS nom_photographe
            FROM reservation r JOIN photographe p ON p.id = r.id_photographe
            WHERE suivi_hash = :hash AND suivi_expiration > :maintenant');
        $requete->execute(['hash' => hash('sha256', $code), 'maintenant' => date('Y-m-d H:i:s')]);

        return $requete->fetch() ?: null;
    }
}
