<?php

require_once __DIR__ . '/BDD.php';

class Autorisations extends BDD
{
    public static function utilisateur(): ?array
    {
        $id = $_SESSION['id_utilisateur'] ?? null;

        if (!is_int($id)) {
            return null;
        }

        new self();
        $requete = self::$pdo->prepare('SELECT p.*, u.id AS id_utilisateur, u.email
            FROM utilisateur u JOIN photographe p ON p.id = u.id_photographe
            WHERE u.id = :id AND u.actif = 1 AND p.actif = 1');
        $requete->execute(['id' => $id]);

        return $requete->fetch() ?: null;
    }

    public static function exiger(): array
    {
        $utilisateur = self::utilisateur();

        if ($utilisateur === null) {
            header('Location: index.php?module=utilisateur&route=connexion', true, 303);
            exit;
        }

        return $utilisateur;
    }
}
