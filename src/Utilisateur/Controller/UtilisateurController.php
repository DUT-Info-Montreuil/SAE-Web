<?php

require_once __DIR__ . '/../../Commun/Controleur.php';
require_once __DIR__ . '/../../Commun/Notifications.php';
require_once __DIR__ . '/../Model/UtilisateurRepository.php';
require_once __DIR__ . '/../View/UtilisateurView.php';

class UtilisateurController extends Controleur
{
    public function connexion(): void
    {
        if (Autorisations::utilisateur()) {
            $this->rediriger('index.php?module=utilisateur&route=espace');
        }

        $vue = new UtilisateurView();
        $vue->connexion([], '');
    }

    public function connecter(): void
    {
        $this->verifierPost();
        $email = mb_strtolower($this->texte($_POST, 'email'));
        $motDePasse = $_POST['mot_de_passe'] ?? null;
        $essais = $_SESSION['essais'] ?? ['nombre' => 0, 'debut' => time()];

        if (time() - $essais['debut'] > 300) {
            $essais = ['nombre' => 0, 'debut' => time()];
        }

        $vue = new UtilisateurView();

        if ($essais['nombre'] >= 5) {
            http_response_code(429);
            $vue->connexion(['Trop de tentatives dans cette session. Réessayez dans quelques minutes.'], $email);
            return;
        }

        $repository = new UtilisateurRepository();
        $compte = $repository->findByEmail($email);
        $valide = is_string($motDePasse)
            && strlen($motDePasse) <= 512
            && $compte !== null
            && password_verify($motDePasse, $compte['mot_de_passe_hash']);

        if (!$valide) {
            $essais['nombre']++;
            $_SESSION['essais'] = $essais;
            http_response_code(401);
            $vue->connexion(['Adresse ou mot de passe incorrect.'], $email);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['id_utilisateur'] = (int) $compte['id'];
        $_SESSION['jeton'] = bin2hex(random_bytes(32));
        unset($_SESSION['essais']);
        $this->rediriger('index.php?module=utilisateur&route=espace');
    }

    public function deconnecter(): void
    {
        $this->verifierPost();
        $_SESSION = [];
        $parametres = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $parametres['path'],
            'secure' => $parametres['secure'],
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        session_destroy();
        $this->rediriger('index.php?module=utilisateur&route=connexion');
    }

    public function espace(): void
    {
        $photographe = Autorisations::exiger();
        $repository = new UtilisateurRepository();
        $vue = new UtilisateurView();
        $vue->espace($photographe, $repository->chiffres((int) $photographe['id']));
    }

    public function courriers(): void
    {
        $photographe = Autorisations::exiger();
        $repository = new Notifications();
        $vue = new UtilisateurView();
        $vue->courriers($repository->liste((int) $photographe['id']), []);
    }

    public function envoyer(): void
    {
        $photographe = Autorisations::exiger();
        $this->verifierPost();
        $id = $this->entier($_POST, 'id');
        $repository = new Notifications();

        if ($id === null) {
            $this->erreur(400, 'Message invalide.');
        }

        try {
            $envoye = $repository->envoyer($id, (int) $photographe['id']);
            $_SESSION['message'] = $envoye ? 'Message remis au serveur mail. La réception finale dépend de ce serveur.' : 'Le serveur mail a refusé la remise du message.';
            $this->rediriger('index.php?module=utilisateur&route=courriers');
        } catch (DomainException $erreur) {
            http_response_code(422);
            $vue = new UtilisateurView();
            $vue->courriers($repository->liste((int) $photographe['id']), [$erreur->getMessage()]);
        }
    }
}
