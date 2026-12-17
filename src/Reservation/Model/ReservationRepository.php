<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/../../Commun/Notifications.php';

class ReservationRepository extends BDD
{
    public function pack(int $id): ?array
    {
        $requete = self::$pdo->prepare('SELECT k.*, p.prenom, p.nom AS nom_photographe FROM pack k JOIN photographe p ON p.id = k.id_photographe WHERE k.id = :id AND k.actif = 1 AND p.actif = 1');
        $requete->execute(['id' => $id]);

        return $requete->fetch() ?: null;
    }

    public function estDisponible(int $photographe, DateTimeImmutable $debut, DateTimeImmutable $fin): bool
    {
        if ($debut <= new DateTimeImmutable() || $debut >= $fin) {
            return false;
        }

        $requete = self::$pdo->prepare('SELECT debut FROM disponibilite WHERE id_photographe = :photographe AND debut <= :debut AND fin >= :fin');
        $requete->execute(['photographe' => $photographe, 'debut' => $debut->format('Y-m-d H:i'), 'fin' => $fin->format('Y-m-d H:i')]);
        $disponibilite = $requete->fetch();

        if (!$disponibilite || ($debut->getTimestamp() - strtotime($disponibilite['debut'])) % 1800 !== 0) {
            return false;
        }

        foreach (['blocage', 'reservation'] as $table) {
            $condition = $table === 'reservation' ? " AND statut = 'acceptee'" : '';
            $requete = self::$pdo->prepare('SELECT id FROM ' . $table . ' WHERE id_photographe = :photographe AND debut < :fin AND fin > :debut' . $condition . ' LIMIT 1');
            $requete->execute(['photographe' => $photographe, 'debut' => $debut->format('Y-m-d H:i'), 'fin' => $fin->format('Y-m-d H:i')]);

            if ($requete->fetch()) {
                return false;
            }
        }

        return true;
    }

    public function creneaux(array $pack, string $date): array
    {
        $requete = self::$pdo->prepare('SELECT debut, fin FROM disponibilite WHERE id_photographe = :photographe AND debut >= :debut AND debut < :fin ORDER BY debut');
        $requete->execute(['photographe' => $pack['id_photographe'], 'debut' => $date . ' 00:00', 'fin' => $date . ' 23:59']);
        $creneaux = [];

        foreach ($requete->fetchAll() as $disponibilite) {
            $limite = new DateTimeImmutable($disponibilite['fin']);

            for ($debut = new DateTimeImmutable($disponibilite['debut']); $debut < $limite; $debut = $debut->modify('+30 minutes')) {
                $fin = $debut->modify('+' . (int) $pack['duree_minutes'] . ' minutes');

                if ($fin <= $limite && $this->estDisponible((int) $pack['id_photographe'], $debut, $fin)) {
                    $creneaux[] = ['debut' => $debut->format('Y-m-d H:i'), 'libelle' => $debut->format('H:i') . ' – ' . $fin->format('H:i')];
                }
            }
        }

        return $creneaux;
    }

    public function ajouter(int $idPack, DateTimeImmutable $debut, array $donnees, string $code, string $cle): int
    {
        self::$pdo->exec('BEGIN IMMEDIATE');

        try {
            $pack = $this->pack($idPack);

            if ($pack === null) {
                throw new DomainException('Ce pack ne peut plus être réservé.');
            }

            $fin = $debut->modify('+' . (int) $pack['duree_minutes'] . ' minutes');

            if (!$this->estDisponible((int) $pack['id_photographe'], $debut, $fin)) {
                throw new DomainException('Ce créneau n’est plus disponible. Choisissez un autre horaire.');
            }

            $requete = self::$pdo->prepare('INSERT INTO reservation (id_photographe, id_pack, nom, email, telephone, details, debut, fin, nom_pack_convenu, prix_convenu_centimes, duree_convenue_minutes, date_demande, suivi_hash, suivi_expiration, cle_envoi) VALUES (:photographe, :pack, :nom, :email, :telephone, :details, :debut, :fin, :nom_pack, :prix, :duree, :demande, :suivi, :expiration, :cle)');
            $requete->execute([
                'photographe' => $pack['id_photographe'], 'pack' => $idPack,
                'nom' => $donnees['nom'], 'email' => $donnees['email'], 'telephone' => $donnees['telephone'], 'details' => $donnees['details'],
                'debut' => $debut->format('Y-m-d H:i'), 'fin' => $fin->format('Y-m-d H:i'),
                'nom_pack' => $pack['nom'], 'prix' => $pack['prix_centimes'], 'duree' => $pack['duree_minutes'],
                'demande' => date('Y-m-d H:i'), 'suivi' => hash('sha256', $code),
                'expiration' => $fin->modify('+90 days')->format('Y-m-d H:i'), 'cle' => $cle
            ]);
            $id = (int) self::$pdo->lastInsertId();
            $reservation = $this->findById($id, (int) $pack['id_photographe']);
            Notifications::preparer(self::$pdo, $reservation, $code);
            self::$pdo->exec('COMMIT');

            return $id;
        } catch (Throwable $erreur) {
            self::$pdo->exec('ROLLBACK');
            throw $erreur;
        }
    }

    public function findById(int $id, int $photographe): ?array
    {
        $requete = self::$pdo->prepare('SELECT * FROM reservation WHERE id = :id AND id_photographe = :photographe');
        $requete->execute(['id' => $id, 'photographe' => $photographe]);

        return $requete->fetch() ?: null;
    }

    public function demandes(int $photographe, string $statut = ''): array
    {
        $sql = 'SELECT * FROM reservation WHERE id_photographe = :photographe';
        $parametres = ['photographe' => $photographe];

        if ($statut !== '') {
            $sql .= ' AND statut = :statut';
            $parametres['statut'] = $statut;
        }

        $requete = self::$pdo->prepare($sql . ' ORDER BY debut, id');
        $requete->execute($parametres);

        return $requete->fetchAll();
    }

    public function decider(int $id, int $photographe, string $decision): void
    {
        self::$pdo->exec('BEGIN IMMEDIATE');

        try {
            $reservation = $this->findById($id, $photographe);

            if ($reservation === null || $reservation['statut'] !== 'en_attente') {
                throw new DomainException('Cette demande a déjà été traitée ou ne vous appartient pas.');
            }

            if ($decision === 'acceptee' && !$this->estDisponible($photographe, new DateTimeImmutable($reservation['debut']), new DateTimeImmutable($reservation['fin']))) {
                throw new DomainException('Impossible d’accepter : ce créneau est passé, bloqué ou déjà réservé.');
            }

            $requete = self::$pdo->prepare('UPDATE reservation SET statut = :statut, date_decision = :date WHERE id = :id AND id_photographe = :photographe');
            $requete->execute(['statut' => $decision, 'date' => date('Y-m-d H:i'), 'id' => $id, 'photographe' => $photographe]);
            $reservation['statut'] = $decision;
            Notifications::preparer(self::$pdo, $reservation);
            self::$pdo->exec('COMMIT');
        } catch (Throwable $erreur) {
            self::$pdo->exec('ROLLBACK');
            throw $erreur;
        }
    }

    public function planning(int $photographe, string $table): array
    {
        if (!in_array($table, ['disponibilite', 'blocage'], true)) {
            throw new InvalidArgumentException('Type de créneau invalide.');
        }

        $requete = self::$pdo->prepare('SELECT * FROM ' . $table . ' WHERE id_photographe = :photographe AND fin > :date ORDER BY debut');
        $requete->execute(['photographe' => $photographe, 'date' => date('Y-m-d H:i')]);

        return $requete->fetchAll();
    }

    public function ajouterIntervalle(int $photographe, string $table, string $debut, string $fin, string $motif = ''): void
    {
        if (!in_array($table, ['disponibilite', 'blocage'], true)) {
            throw new InvalidArgumentException('Type de créneau invalide.');
        }

        self::$pdo->exec('BEGIN IMMEDIATE');

        try {
            $verification = $table === 'disponibilite' ? 'disponibilite' : 'reservation';
            $condition = $table === 'blocage' ? " AND statut = 'acceptee'" : '';
            $requete = self::$pdo->prepare('SELECT id FROM ' . $verification . ' WHERE id_photographe = :photographe AND debut < :fin AND fin > :debut' . $condition . ' LIMIT 1');
            $requete->execute(['photographe' => $photographe, 'debut' => $debut, 'fin' => $fin]);

            if ($requete->fetch()) {
                throw new DomainException($table === 'disponibilite' ? 'Cette disponibilité chevauche une plage déjà ouverte.' : 'Une réservation acceptée occupe déjà cette période.');
            }

            $colonnes = $table === 'blocage' ? ', motif' : '';
            $valeurs = $table === 'blocage' ? ', :motif' : '';
            $requete = self::$pdo->prepare('INSERT INTO ' . $table . ' (id_photographe, debut, fin' . $colonnes . ') VALUES (:photographe, :debut, :fin' . $valeurs . ')');
            $parametres = ['photographe' => $photographe, 'debut' => $debut, 'fin' => $fin];

            if ($table === 'blocage') {
                $parametres['motif'] = $motif;
            }

            $requete->execute($parametres);
            self::$pdo->exec('COMMIT');
        } catch (Throwable $erreur) {
            self::$pdo->exec('ROLLBACK');
            throw $erreur;
        }
    }

    public function supprimerIntervalle(int $id, int $photographe, string $table): void
    {
        if (!in_array($table, ['disponibilite', 'blocage'], true)) {
            throw new InvalidArgumentException('Type de créneau invalide.');
        }

        self::$pdo->exec('BEGIN IMMEDIATE');

        try {
            $requete = self::$pdo->prepare('SELECT * FROM ' . $table . ' WHERE id = :id AND id_photographe = :photographe');
            $requete->execute(['id' => $id, 'photographe' => $photographe]);
            $intervalle = $requete->fetch();

            if (!$intervalle) {
                throw new DomainException('Cette période ne figure pas dans votre planning.');
            }

            if ($table === 'disponibilite') {
                $requete = self::$pdo->prepare("SELECT id FROM reservation WHERE id_photographe = :photographe AND statut = 'acceptee' AND debut < :fin AND fin > :debut LIMIT 1");
                $requete->execute(['photographe' => $photographe, 'debut' => $intervalle['debut'], 'fin' => $intervalle['fin']]);

                if ($requete->fetch()) {
                    throw new DomainException('Cette disponibilité contient une réservation acceptée. Elle doit être conservée.');
                }
            }

            $requete = self::$pdo->prepare('DELETE FROM ' . $table . ' WHERE id = :id AND id_photographe = :photographe');
            $requete->execute(['id' => $id, 'photographe' => $photographe]);
            self::$pdo->exec('COMMIT');
        } catch (Throwable $erreur) {
            self::$pdo->exec('ROLLBACK');
            throw $erreur;
        }
    }
}
