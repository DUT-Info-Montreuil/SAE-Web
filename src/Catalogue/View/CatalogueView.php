<?php

require_once __DIR__ . '/../../Commun/Vue.php';

class CatalogueView extends Vue
{
    public function liste(array $packs): void
    {
        ob_start();
        ?>
        <section>
            <div class="mb-4 mb-md-5">
                <p class="surtitre text-success fw-semibold">Les prestations</p>
                <h1 class="display-5 fw-semibold">Les packs photo</h1>
                <p class="lead text-body-secondary mb-0">Une formule pour les moments que vous souhaitez garder.</p>
            </div>

            <div class="row g-4">
                <?php foreach ($packs as $pack): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="card h-100 shadow-sm border-0">
                            <div class="card-body p-4 d-flex flex-column">
                                <p class="surtitre text-body-secondary">Reportage photo</p>
                                <h2 class="h3 mb-3"><?= e($pack->getNom()) ?></h2>
                                <p class="fs-2 fw-semibold mb-3"><?= prix($pack->getPrixCentimes()) ?></p>
                                <p class="text-body-secondary"><?= e($pack->getDescription()) ?></p>
                                <ul class="list-unstyled border-top pt-3 mb-4">
                                    <li class="mb-2">Deux heures de présence</li>
                                    <li class="mb-2"><?= $pack->getNombrePhotos() ?> photos retouchées</li>
                                    <li>Livraison sous <?= $pack->getDelaiJours() ?> jours</li>
                                </ul>
                                <a class="btn btn-outline-dark mt-auto" href="index.php?module=detail&amp;route=afficher&amp;id=<?= $pack->getId() ?>">Voir le détail</a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($packs === []): ?>
                <p class="alert alert-secondary" role="status">Aucun pack n’est disponible pour le moment.</p>
            <?php endif; ?>
        </section>
        <?php
        $this->afficherPage('Les packs');
    }
}
