<?php

require_once __DIR__ . '/../../Commun/Controleur.php';
require_once __DIR__ . '/../Model/ReservationRepository.php';
require_once __DIR__ . '/../View/ReservationView.php';

class ReservationController extends Controleur
{
    private ReservationRepository $repository;
    private ReservationView $vue;

    public function __construct()
    {
        $this->repository = new ReservationRepository();
        $this->vue = new ReservationView();
    }

    public static function dateValide(string $date): bool
    {
        if (!preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $date)) {
            return false;
        }

        $jour = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        return $jour && $jour->format('Y-m-d') === $date && $jour >= new DateTimeImmutable('today') && $jour <= new DateTimeImmutable('today +180 days');
    }

    private function packDuFormulaire(array $donnees, string $champ): array
    {
        $id = $this->entier($donnees, $champ);
        $pack = $id === null ? null : $this->repository->pack($id);

        if ($pack === null) {
            $this->erreur(404, 'Pack indisponible. Choisissez une prestation dans le catalogue.');
        }

        return $pack;
    }

    private function afficherFormulaire(array $pack, string $date, string $cle, array $donnees = [], array $erreurs = []): void
    {
        $creneaux = self::dateValide($date) ? $this->repository->creneaux($pack, $date) : [];
        $this->vue->formulaire($pack, $date, $creneaux, $cle, $donnees, $erreurs);
    }

    public function formulaire(): void
    {
        $pack = $this->packDuFormulaire($_GET, 'pack');
        $date = $this->texte($_GET, 'date');

        if ($date === '') {
            $date = date('Y-m-d', strtotime('+2 days'));
        }

        if (!self::dateValide($date)) {
            $this->erreur(400, 'Choisissez une date entre aujourd’hui et dans six mois.');
        }

        $cle = bin2hex(random_bytes(32));
        $cles = array_filter($_SESSION['formulaires_reservation'] ?? [], function ($creation) {
            return is_int($creation) && $creation > time() - 7200;
        });
        $cles = array_slice($cles, -19, null, true);
        $cles[$cle] = time();
        $_SESSION['formulaires_reservation'] = $cles;
        $this->afficherFormulaire($pack, $date, $cle);
    }

    public function ajouter(): void
    {
        $this->verifierPost();
        $pack = $this->packDuFormulaire($_POST, 'id_pack');
        $cle = $this->texte($_POST, 'cle_envoi');
        $creation = $_SESSION['formulaires_reservation'][$cle] ?? 0;

        if (!is_int($creation) || $creation < time() - 7200) {
            $this->erreur(409, 'Ce formulaire a expiré ou a déjà été envoyé. Ouvrez un nouveau formulaire.');
        }

        $donnees = [];

        foreach (['nom', 'email', 'telephone', 'details', 'debut', 'date'] as $champ) {
            $donnees[$champ] = $this->texte($_POST, $champ);
        }

        $donnees['email'] = mb_strtolower($donnees['email']);
        $erreurs = [];

        if ($donnees['nom'] === '' || mb_strlen($donnees['nom']) > 120) {
            $erreurs[] = 'Indiquez votre nom (120 caractères au maximum).';
        }

        if (!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL) || strlen($donnees['email']) > 254) {
            $erreurs[] = 'Indiquez une adresse e-mail valide.';
        }

        if (!preg_match('/\A[0-9+(). \-]{6,30}\z/', $donnees['telephone'])) {
            $erreurs[] = 'Indiquez un numéro de téléphone valide.';
        }

        if (mb_strlen($donnees['details']) > 2000) {
            $erreurs[] = 'Votre message ne doit pas dépasser 2 000 caractères.';
        }

        $debut = preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2} [0-9]{2}:[0-9]{2}\z/', $donnees['debut'])
            ? DateTimeImmutable::createFromFormat('!Y-m-d H:i', $donnees['debut']) : false;

        if (!$debut || $debut->format('Y-m-d H:i') !== $donnees['debut'] || !self::dateValide(substr($donnees['debut'], 0, 10)) || substr($donnees['debut'], 0, 10) !== $donnees['date']) {
            $erreurs[] = 'Choisissez un horaire proposé pour cette date.';
        }

        if ($erreurs === []) {
            try {
                $code = bin2hex(random_bytes(32));
                $this->repository->ajouter((int) $pack['id'], $debut, $donnees, $code, $cle);
                unset($_SESSION['formulaires_reservation'][$cle]);
                $this->rediriger('index.php?module=suivi&code=' . $code);
            } catch (DomainException $erreur) {
                $erreurs[] = $erreur->getMessage();
            }
        }

        http_response_code(422);
        $this->afficherFormulaire($pack, $donnees['date'], $cle, $donnees, $erreurs);
    }

    private function afficherPlanning(array $erreurs = []): void
    {
        $photographe = Autorisations::exiger();
        $id = (int) $photographe['id'];
        $this->vue->planning($this->repository->planning($id, 'disponibilite'), $this->repository->planning($id, 'blocage'), $this->repository->demandes($id, 'acceptee'), $erreurs);
    }

    public function planning(): void
    {
        $this->afficherPlanning();
    }

    private function ajouterIntervalle(string $table): void
    {
        $photographe = Autorisations::exiger();
        $this->verifierPost();
        $date = $this->texte($_POST, 'date');
        $heureDebut = $this->texte($_POST, 'debut');
        $heureFin = $this->texte($_POST, 'fin');
        $motif = $this->texte($_POST, 'motif');
        $erreurs = [];
        $heureValide = '/\A(?:[01][0-9]|2[0-3]):(?:00|30)\z/';

        if (!self::dateValide($date) || !preg_match($heureValide, $heureDebut) || !preg_match($heureValide, $heureFin)) {
            $erreurs[] = 'Vérifiez la date et les heures, par pas de 30 minutes.';
        } else {
            $debut = new DateTimeImmutable($date . ' ' . $heureDebut);
            $fin = new DateTimeImmutable($date . ' ' . $heureFin);

            if ($debut <= new DateTimeImmutable() || $debut >= $fin || $fin->getTimestamp() - $debut->getTimestamp() > 43200) {
                $erreurs[] = 'La période doit être à venir, sur une même journée, et durer au maximum 12 heures.';
            }
        }

        if (mb_strlen($motif) > 160) {
            $erreurs[] = 'Le motif ne doit pas dépasser 160 caractères.';
        }

        if ($erreurs === []) {
            try {
                $this->repository->ajouterIntervalle((int) $photographe['id'], $table, $date . ' ' . $heureDebut, $date . ' ' . $heureFin, $motif);
                $_SESSION['message'] = 'Votre planning a été mis à jour.';
                $this->rediriger('index.php?module=reservation&route=planning');
            } catch (DomainException $erreur) {
                $erreurs[] = $erreur->getMessage();
            }
        }

        http_response_code(422);
        $this->afficherPlanning($erreurs);
    }

    public function ajouter_disponibilite(): void
    {
        $this->ajouterIntervalle('disponibilite');
    }

    public function bloquer(): void
    {
        $this->ajouterIntervalle('blocage');
    }

    private function supprimerIntervalle(string $table): void
    {
        $photographe = Autorisations::exiger();
        $this->verifierPost();
        $id = $this->entier($_POST, 'id');

        if ($id === null) {
            $this->erreur(400, 'Période invalide.');
        }

        try {
            $this->repository->supprimerIntervalle($id, (int) $photographe['id'], $table);
            $_SESSION['message'] = 'La période a été supprimée.';
            $this->rediriger('index.php?module=reservation&route=planning');
        } catch (DomainException $erreur) {
            http_response_code(422);
            $this->afficherPlanning([$erreur->getMessage()]);
        }
    }

    public function supprimer_disponibilite(): void
    {
        $this->supprimerIntervalle('disponibilite');
    }

    public function debloquer(): void
    {
        $this->supprimerIntervalle('blocage');
    }

    public function gerer(): void
    {
        $photographe = Autorisations::exiger();
        $statut = $this->texte($_GET, 'statut');

        if (!in_array($statut, ['', 'en_attente', 'acceptee', 'refusee'], true)) {
            $this->erreur(400, 'Statut invalide.');
        }

        $this->vue->gerer($this->repository->demandes((int) $photographe['id'], $statut), $statut);
    }

    private function demandeDuPhotographe(array $donnees): array
    {
        $photographe = Autorisations::exiger();
        $id = $this->entier($donnees, 'id');
        $reservation = $id === null ? null : $this->repository->findById($id, (int) $photographe['id']);

        if ($reservation === null) {
            $this->erreur(404, 'Demande introuvable dans vos réservations.');
        }

        return $reservation;
    }

    public function detail(): void
    {
        $this->vue->detail($this->demandeDuPhotographe($_GET));
    }

    public function decider(): void
    {
        $photographe = Autorisations::exiger();
        $this->verifierPost();
        $reservation = $this->demandeDuPhotographe($_POST);
        $decision = $this->texte($_POST, 'decision');

        if (!in_array($decision, ['acceptee', 'refusee'], true)) {
            $this->erreur(400, 'Décision invalide.');
        }

        try {
            $this->repository->decider((int) $reservation['id'], (int) $photographe['id'], $decision);
            $_SESSION['message'] = 'La demande a été traitée. Le suivi client est à jour et un e-mail a été préparé.';
            $this->rediriger('index.php?module=reservation&route=detail&id=' . $reservation['id']);
        } catch (DomainException $erreur) {
            http_response_code(409);
            $this->vue->detail($reservation, [$erreur->getMessage()]);
        }
    }
}
