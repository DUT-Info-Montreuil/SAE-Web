<?php

require_once __DIR__ . '/../../Commun/Controleur.php';
require_once __DIR__ . '/../Model/SuiviRepository.php';
require_once __DIR__ . '/../View/SuiviView.php';

class SuiviController extends Controleur
{
    public function afficher(): void
    {
        $code = $this->texte($_GET, 'code');
        $vue = new SuiviView();

        if ($code === '' && !isset($_GET['code'])) {
            $vue->rechercher();
            return;
        }

        if (!preg_match('/\A[a-f0-9]{64}\z/', $code)) {
            $this->erreur(404, 'Lien de suivi invalide ou expiré.');
        }

        $repository = new SuiviRepository();
        $reservation = $repository->findByCode($code);

        if ($reservation === null) {
            $this->erreur(404, 'Lien de suivi invalide ou expiré.');
        }

        header('Referrer-Policy: no-referrer');
        $vue->afficher($reservation);
    }
}
