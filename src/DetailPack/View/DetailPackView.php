<?php

require_once __DIR__ . '/../../Commun/Vue.php';

class DetailPackView extends Vue
{
    public function afficher(Pack $pack): void
    {
        ob_start();
        ?>
        <nav class="mb-4" aria-label="Fil d’Ariane">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php?module=catalogue&amp;route=liste">Les packs</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e($pack->getNom()) ?></li>
            </ol>
        </nav>

        <section class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-7">
                <p class="surtitre text-success fw-semibold">Votre reportage</p>
                <h1 class="display-5 fw-semibold mb-4"><?= e($pack->getNom()) ?></h1>
                <p class="lead mb-4"><?= e($pack->getDescription()) ?></p>
                <h2 class="h4 mb-3">Ce qui est compris</h2>
                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item bg-transparent px-0 py-3">Deux heures de présence</li>
                    <li class="list-group-item bg-transparent px-0 py-3"><?= $pack->getNombrePhotos() ?> photos retouchées</li>
                    <li class="list-group-item bg-transparent px-0 py-3">Livraison sous <?= $pack->getDelaiJours() ?> jours</li>
                </ul>
            </div>

            <div class="col-lg-5">
                <aside class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <p class="surtitre text-body-secondary">Tarif de la prestation</p>
                        <p class="display-6 fw-semibold mb-4"><?= prix($pack->getPrixCentimes()) ?></p>
                        <p class="text-body-secondary">Indiquez vos coordonnées et la date souhaitée pour préparer votre demande.</p>
                        <a class="btn btn-dark w-100" href="index.php?module=reservation&amp;route=formulaire&amp;pack=<?= $pack->getId() ?>">Préparer une demande</a>
                        <p class="small text-body-secondary mt-3 mb-0">Aucun paiement n’est demandé à cette étape.</p>
                    </div>
                </aside>
            </div>
        </section>
        <?php
        $this->afficherPage($pack->getNom());
    }
}
