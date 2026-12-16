<?php

require_once __DIR__ . '/../../Commun/BDD.php';

class UtilisateurRepository extends BDD
{
    public function findByEmail(string $email): ?array
    {
        $requete = self::$pdo->prepare('SELECT u.* FROM utilisateur u
            JOIN photographe p ON p.id = u.id_photographe
            WHERE u.email = :email AND u.actif = 1 AND p.actif = 1');
        $requete->execute(['email' => $email]);

        return $requete->fetch() ?: null;
    }

    public function chiffres(int $photographe): array
    {
        $requete = self::$pdo->prepare("SELECT
            SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) AS attente,
            SUM(CASE WHEN statut = 'acceptee' AND fin > :maintenant THEN 1 ELSE 0 END) AS a_venir,
            COUNT(*) AS total
            FROM reservation WHERE id_photographe = :id");
        $requete->execute(['id' => $photographe, 'maintenant' => date('Y-m-d H:i:s')]);

        return $requete->fetch();
    }
}
