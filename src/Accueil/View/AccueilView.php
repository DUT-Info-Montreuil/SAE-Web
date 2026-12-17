<?php

require_once __DIR__ . '/../../Commun/Vue.php';

class AccueilView extends Vue
{
    public function afficher(array $photographes): void
    {
        $catalogueDisponible = moduleDisponible('Catalogue');
        $fichesDisponibles = $catalogueDisponible && is_file(__DIR__ . '/../../Catalogue/CatalogueAjaxRouter.php');

        ob_start();
        ?>
        <section class="row g-4 g-lg-5 align-items-center mb-5">
            <div class="col-lg-6">
                <p class="surtitre text-success fw-semibold">Un collectif, plusieurs regards</p>
                <h1 class="display-4 fw-semibold mb-4">Vos moments.<br>Le regard qui vous ressemble.</h1>
                <p class="lead fw-normal text-body mb-4">Découvrez les photographes de Remember, explorez leurs univers et choisissez la prestation adaptée à votre événement.</p>
                <?php if ($catalogueDisponible): ?>
                    <a class="btn btn-dark btn-lg" href="index.php?module=catalogue">
                        <?= $fichesDisponibles ? 'Trouver mon photographe' : 'Consulter les packs' ?>
                    </a>
                <?php else: ?>
                    <p class="alert alert-secondary">Le catalogue sera disponible après intégration du module Catalogue.</p>
                <?php endif; ?>
            </div>
            <div class="col-lg-6">
                <img class="hero-photo" src="images/evenement.jpg" alt="Décoration d’un événement, image de démonstration" width="900" height="600">
            </div>
        </section>

        <section class="py-4">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div><p class="surtitre text-success fw-semibold">Les personnes derrière les images</p><h2 class="h1 mb-0">Rencontrez le collectif.</h2></div>
            </div>
            <?php if ($catalogueDisponible && !$fichesDisponibles): ?>
                <p class="text-body mb-4">Les fiches individuelles seront disponibles avec le nouveau catalogue.</p>
            <?php endif; ?>
            <div class="row g-4">
                <?php foreach ($photographes as $photographe): ?>
                    <div class="col-md-4">
                        <article class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <p class="surtitre text-success fw-semibold"><?= e($photographe['specialite']) ?></p>
                                <h3 class="h4"><?= e($photographe['prenom'] . ' ' . $photographe['nom']) ?></h3>
                                <p class="text-body mb-3"><?= e($photographe['ville']) ?></p>
                                <?php if ($fichesDisponibles): ?>
                                    <a class="btn btn-outline-dark" href="index.php?module=catalogue&amp;route=fiche&amp;id=<?= (int) $photographe['id'] ?>">Découvrir son univers</a>
                                <?php endif; ?>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <?php
        $this->afficherPage('Le collectif');
    }
}
