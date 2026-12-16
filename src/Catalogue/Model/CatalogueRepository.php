<?php

require_once __DIR__ . '/../../Commun/BDD.php';

class CatalogueRepository extends BDD
{
    public function specialites(): array
    {
        return self::$pdo->query('SELECT * FROM specialite ORDER BY libelle')->fetchAll();
    }

    public function findAll(?int $specialite = null): array
    {
        $sql = 'SELECT p.*, s.libelle AS specialite,
            (SELECT id FROM photo WHERE id_photographe = p.id ORDER BY ordre, id LIMIT 1) AS id_photo
            FROM photographe p JOIN specialite s ON s.id = p.id_specialite WHERE p.actif = 1';
        $parametres = [];

        if ($specialite !== null) {
            $sql .= ' AND p.id_specialite = :specialite';
            $parametres['specialite'] = $specialite;
        }

        $requete = self::$pdo->prepare($sql . ' ORDER BY p.prenom, p.id');
        $requete->execute($parametres);

        return $requete->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $requete = self::$pdo->prepare('SELECT p.*, s.libelle AS specialite FROM photographe p
            JOIN specialite s ON s.id = p.id_specialite WHERE p.id = :id AND p.actif = 1');
        $requete->execute(['id' => $id]);

        return $requete->fetch() ?: null;
    }

    public function photos(int $photographe): array
    {
        $requete = self::$pdo->prepare('SELECT * FROM photo WHERE id_photographe = :id ORDER BY ordre, id');
        $requete->execute(['id' => $photographe]);

        return $requete->fetchAll();
    }

    public function packs(int $photographe): array
    {
        $requete = self::$pdo->prepare('SELECT * FROM pack WHERE id_photographe = :id AND actif = 1 ORDER BY prix_centimes, id');
        $requete->execute(['id' => $photographe]);

        return $requete->fetchAll();
    }

    public function enregistrer(int $photographe, array $donnees): void
    {
        $requete = self::$pdo->prepare('UPDATE photographe SET prenom = :prenom, nom = :nom,
            ville = :ville, presentation = :presentation, id_specialite = :specialite WHERE id = :id');
        $requete->execute($donnees + ['id' => $photographe]);
    }

    public function ajouterPhoto(int $photographe, string $fichier, string $legende): void
    {
        $requete = self::$pdo->prepare('INSERT INTO photo(id_photographe, fichier, legende) VALUES (:id, :fichier, :legende)');
        $requete->execute(['id' => $photographe, 'fichier' => $fichier, 'legende' => $legende]);
    }

    public function findPhoto(int $id): ?array
    {
        $requete = self::$pdo->prepare('SELECT ph.*, p.actif FROM photo ph
            JOIN photographe p ON p.id = ph.id_photographe WHERE ph.id = :id');
        $requete->execute(['id' => $id]);

        return $requete->fetch() ?: null;
    }

    public function supprimerPhoto(int $id, int $photographe): void
    {
        $requete = self::$pdo->prepare('DELETE FROM photo WHERE id = :id AND id_photographe = :photographe');
        $requete->execute(['id' => $id, 'photographe' => $photographe]);
    }
}
