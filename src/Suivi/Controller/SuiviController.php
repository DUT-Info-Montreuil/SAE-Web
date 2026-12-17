<?php

require_once __DIR__ . '/../../Commun/Controleur.php';
require_once __DIR__ . '/../Model/SuiviRepository.php';
require_once __DIR__ . '/../View/SuiviView.php';

class SuiviController extends Controleur
{
    public function afficher(): void
    {
        $saisie = $this->texte($_GET, 'code');
        $vue = new SuiviView();

        if (!isset($_GET['code'])) {
            $vue->rechercher();
            return;
        }

        $code = $saisie;
        if (preg_match('/\Ahttps?:\/\//i', $saisie)) {
            $lien = parse_url($saisie);
            $parametres = [];
            parse_str($lien['query'] ?? '', $parametres);
            $code = ($parametres['module'] ?? '') === 'suivi'
                ? $this->texte($parametres, 'code') : '';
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
        if ($saisie !== $code) {
            $this->rediriger('index.php?module=suivi&code=' . $code);
        }
        $vue->afficher($reservation);
    }
}
