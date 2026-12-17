<?php

require_once __DIR__ . '/BDD.php';
require_once __DIR__ . '/Liens.php';

class Notifications extends BDD
{
    public static function preparer(PDO $pdo, array $reservation, ?string $code = null): void
    {
        if ($code !== null) {
            $lien = Liens::suivi($code);
        } else {
            $requete = $pdo->prepare('SELECT lien_suivi FROM notification WHERE id_reservation = :id ORDER BY id LIMIT 1');
            $requete->execute(['id' => $reservation['id']]);
            $lien = $requete->fetchColumn();

            if (!$lien) {
                throw new RuntimeException('Le lien de suivi de cette réservation manque.');
            }
        }

        $libelles = ['en_attente' => 'en attente', 'acceptee' => 'acceptée', 'refusee' => 'refusée'];
        $etat = $libelles[$reservation['statut']];
        $objet = 'Remember : demande ' . $etat;
        $contenu = "Bonjour " . $reservation['nom'] . ",\n\nVotre demande n°" . $reservation['id']
            . " est " . $etat . ".\nPack : " . $reservation['nom_pack_convenu']
            . "\nDébut : " . $reservation['debut'] . "\nFin : " . $reservation['fin']
            . "\n\nSuivre votre demande :\n" . $lien
            . "\n\nCe lien est personnel. Aucun paiement n’a été effectué sur le site.\nRemember";

        $requete = $pdo->prepare('INSERT INTO notification
            (id_reservation, id_photographe, destinataire, objet, contenu, lien_suivi, date_creation)
            VALUES (:reservation, :photographe, :destinataire, :objet, :contenu, :lien, :date)');
        $requete->execute([
            'reservation' => $reservation['id'],
            'photographe' => $reservation['id_photographe'],
            'destinataire' => $reservation['email'],
            'objet' => $objet,
            'contenu' => $contenu,
            'lien' => $lien,
            'date' => date('Y-m-d H:i:s')
        ]);
    }

    public function liste(int $photographe): array
    {
        $requete = self::$pdo->prepare('SELECT * FROM notification WHERE id_photographe = :id ORDER BY id DESC');
        $requete->execute(['id' => $photographe]);

        return $requete->fetchAll();
    }

    public function envoyer(int $id, int $photographe): bool
    {
        if (getenv('REMEMBER_ENVOI_MAIL') !== '1') {
            throw new DomainException('L’envoi réel n’est pas configuré. Le message reste consultable dans la boîte de démonstration.');
        }

        $expediteur = getenv('REMEMBER_MAIL_FROM');

        if (!filter_var($expediteur, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $expediteur)) {
            throw new DomainException('Configurez une adresse REMEMBER_MAIL_FROM valide sur le serveur.');
        }

        self::$pdo->exec('BEGIN IMMEDIATE');

        try {
            $requete = self::$pdo->prepare('SELECT * FROM notification WHERE id = :id AND id_photographe = :photographe');
            $requete->execute(['id' => $id, 'photographe' => $photographe]);
            $mail = $requete->fetch();

            if (!$mail || $mail['statut'] === 'envoye') {
                throw new DomainException('Message absent ou déjà envoyé.');
            }

            $entetes = ['From' => $expediteur, 'Content-Type' => 'text/plain; charset=UTF-8'];
            $envoye = @mail($mail['destinataire'], mb_encode_mimeheader($mail['objet'], 'UTF-8'), $mail['contenu'], $entetes);
            $requete = self::$pdo->prepare('UPDATE notification SET statut = :statut, date_envoi = :date, erreur = :erreur WHERE id = :id');
            $requete->execute([
                'statut' => $envoye ? 'envoye' : 'echec',
                'date' => $envoye ? date('Y-m-d H:i:s') : null,
                'erreur' => $envoye ? '' : 'Le serveur mail a refusé la remise du message.',
                'id' => $id
            ]);
            self::$pdo->exec('COMMIT');

            return $envoye;
        } catch (Throwable $erreur) {
            self::$pdo->exec('ROLLBACK');
            throw $erreur;
        }
    }
}
