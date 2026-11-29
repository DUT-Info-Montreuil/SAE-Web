<?php

require_once __DIR__ . '/../../Commun/Vue.php';

class CatalogueView extends Vue
{
    public function liste(array $packs): void
    {
        ob_start();
        ?>
        <h1>Les packs photo</h1>
        <?php foreach ($packs as $pack): ?>
            <article>
                <h2><?= e($pack->getNom()) ?></h2>
                <p><?= e($pack->getDescription()) ?></p>
                <p><strong><?= prix($pack->getPrixCentimes()) ?></strong></p>
                <a href="index.php?module=detail&route=afficher&id=<?= $pack->getId() ?>">Voir le détail</a>
            </article>
        <?php endforeach; ?>
        <?php
        $this->afficherPage('Les packs');
    }

}
