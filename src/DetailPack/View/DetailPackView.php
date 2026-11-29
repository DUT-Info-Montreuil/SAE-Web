<?php

require_once __DIR__ . '/../../Commun/Vue.php';

class DetailPackView extends Vue
{
    public function afficher(Pack $pack): void
    {
        ob_start();
        ?>
        <h1><?= e($pack->getNom()) ?></h1>
        <p><?= e($pack->getDescription()) ?></p>
        <ul>
            <li>Deux heures de présence</li>
            <li><?= $pack->getNombrePhotos() ?> photos retouchées</li>
            <li>Livraison sous <?= $pack->getDelaiJours() ?> jours</li>
        </ul>
        <p>Tarif : <strong><?= prix($pack->getPrixCentimes()) ?></strong></p>
        <a href="index.php?module=reservation&route=formulaire&pack=<?= $pack->getId() ?>">Préparer une demande</a>
        <?php
        $this->afficherPage($pack->getNom());
    }
}
