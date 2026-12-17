<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Pack.php';

class DetailPackRepository extends BDD
{
    public function findById(int $id, bool $public = true): ?Pack
    {
        $sql = "SELECT pa.*, p.prenom || ' ' || p.nom AS photographe
            FROM pack pa JOIN photographe p ON p.id = pa.id_photographe
            WHERE pa.id = :id AND p.actif = 1";

        if ($public) {
            $sql .= ' AND pa.actif = 1';
        }

        $requete = self::$pdo->prepare($sql);
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();

        return $ligne ? Pack::fromLigne($ligne) : null;
    }

    public function findAll(?int $photographe = null, bool $public = true): array
    {
        $sql = "SELECT pa.*, p.prenom || ' ' || p.nom AS photographe
            FROM pack pa JOIN photographe p ON p.id = pa.id_photographe WHERE p.actif = 1";
        $parametres = [];

        if ($public) {
            $sql .= ' AND pa.actif = 1';
        }

        if ($photographe !== null) {
            $sql .= ' AND pa.id_photographe = :photographe';
            $parametres['photographe'] = $photographe;
        }

        $requete = self::$pdo->prepare($sql . ' ORDER BY pa.prix_centimes, pa.id');
        $requete->execute($parametres);
        $packs = [];

        foreach ($requete->fetchAll() as $ligne) {
            $packs[] = Pack::fromLigne($ligne);
        }

        return $packs;
    }

    public function enregistrer(?int $id, int $photographe, array $donnees): void
    {
        if ($id === null) {
            $sql = 'INSERT INTO pack(id_photographe, nom, description, prix_centimes, duree_minutes, nombre_photos, delai_jours, actif)
                VALUES (:photographe, :nom, :description, :prix, :duree, :photos, :delai, :actif)';
        } else {
            $sql = 'UPDATE pack SET nom = :nom, description = :description, prix_centimes = :prix,
                duree_minutes = :duree, nombre_photos = :photos, delai_jours = :delai, actif = :actif
                WHERE id = :id AND id_photographe = :photographe';
            $donnees['id'] = $id;
        }

        $requete = self::$pdo->prepare($sql);
        $requete->execute($donnees + ['photographe' => $photographe]);
    }

    public function desactiver(int $id, int $photographe): void
    {
        $requete = self::$pdo->prepare('UPDATE pack SET actif = 0 WHERE id = :id AND id_photographe = :photographe');
        $requete->execute(['id' => $id, 'photographe' => $photographe]);
    }


}
