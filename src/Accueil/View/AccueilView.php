<?php

require_once __DIR__ . '/../../Commun/Vue.php';

class AccueilView extends Vue
{
    public function afficher(): void
    {
        ob_start();
        ?>
        <h1>Photographe pour vos événements</h1>
        <p>Remember vous accompagne pour vos mariages, anniversaires et autres événements.</p>
        <p>Découvrez les packs proposés et préparez votre demande de réservation.</p>
        <a href="index.php?module=catalogue&route=liste">Consulter les packs</a>
        <?php
        $this->afficherPage('Accueil');
    }

}
