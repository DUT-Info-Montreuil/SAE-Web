<?php

require_once __DIR__ . '/../../Commun/Vue.php';

class DetailPackView extends Vue
{
   public function liste(array $packs): void
    {
        ob_start();
        ?>
        <p class="surtitre text-success">Les prestations du collectif</p>
        <h1 class="display-5 fw-semibold mb-4">Un pack pour votre événement.</h1>
        <div class="row g-4">
            <?php foreach ($packs as $pack): ?>
                <div class="col-md-6 col-lg-4"><article class="card h-100 border-0 shadow-sm"><div class="card-body p-4 d-flex flex-column">
                    <p class="surtitre text-success"><?= e($pack->getPhotographe()) ?></p>
                    <h2 class="h3"><?= e($pack->getNom()) ?></h2>
                    <p class="fs-2 fw-semibold"><?= prix($pack->getPrixCentimes()) ?></p>
                    <p class="text-body-secondary"><?= e($pack->getDescription()) ?></p>
                    <p><?= e(duree($pack->getDureeMinutes())) ?> · <?= $pack->getNombrePhotos() ?> photos</p>
                    <a class="btn btn-outline-dark mt-auto" href="index.php?module=detail&route=afficher&id=<?= $pack->getId() ?>">Voir ce pack</a>
                </div></article></div>
            <?php endforeach; ?>
        </div>
        <?php if ($packs === []): ?><p class="alert alert-secondary">Aucune prestation disponible.</p><?php endif; ?>
        <?php
        $this->afficherPage('Les prestations');
    }

    public function afficher(Pack $pack): void
    {
        ob_start();
        ?>
        <a class="d-inline-block mb-4" href="index.php?module=detail&route=liste">Toutes les prestations</a>
        <section class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-7">
                <p class="surtitre text-success">Par <?= e($pack->getPhotographe()) ?></p>
                <h1 class="display-5 fw-semibold mb-4"><?= e($pack->getNom()) ?></h1>
                <p class="lead texte-multiligne"><?= e($pack->getDescription()) ?></p>
                <ul class="list-group list-group-flush my-4">
                    <li class="list-group-item bg-transparent px-0 py-3"><?= e(duree($pack->getDureeMinutes())) ?> de présence</li>
                    <li class="list-group-item bg-transparent px-0 py-3"><?= $pack->getNombrePhotos() ?> photos retouchées</li>
                    <li class="list-group-item bg-transparent px-0 py-3">Livraison sous <?= $pack->getDelaiJours() ?> jours</li>
                </ul>
                <?php if (moduleDisponible('Catalogue')): ?>
                    <a href="index.php?module=catalogue&route=fiche&id=<?= $pack->getIdPhotographe() ?>">Voir le portfolio du photographe</a>
                <?php endif; ?>
            </div>
            <div class="col-lg-5"><aside class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5">
                <p class="surtitre text-body-secondary">Tarif de la prestation</p>
                <p class="display-6 fw-semibold mb-4"><?= prix($pack->getPrixCentimes()) ?></p>
                <p class="text-body-secondary">La durée de ce pack détermine les horaires qui peuvent vous être proposés.</p>
                <?php if (moduleDisponible('Reservation')): ?>
                    <a class="btn btn-dark w-100" href="index.php?module=reservation&route=formulaire&pack=<?= $pack->getId() ?>">Choisir une date</a>
                <?php else: ?>
                    <p class="alert alert-secondary">Réservation disponible après intégration du module Reservation.</p>
                <?php endif; ?>
                <p class="small text-body-secondary mt-3 mb-0">La demande sera examinée par ce photographe. Aucun paiement à cette étape.</p>
            </div></aside></div>
        </section>
        <?php
        $this->afficherPage($pack->getNom());
    }

    public function gerer(array $packs): void
    {
        ob_start();
        require __DIR__ . '/../../Commun/templates/espace.php';
        ?>
        <div class="d-flex flex-wrap justify-content-between gap-3 mb-4"><h1 class="h2 mb-0">Mes packs</h1><a class="btn btn-dark" href="index.php?module=detail&route=formulaire">Créer un pack</a></div>
        <div class="row g-4">
            <?php foreach ($packs as $pack): ?>
                <div class="col-md-6 col-lg-4"><article class="card h-100 border-0 shadow-sm"><div class="card-body p-4">
                    <p class="badge <?= $pack->estActif() ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= $pack->estActif() ? 'Visible' : 'Masqué' ?></p>
                    <h2 class="h4"><?= e($pack->getNom()) ?></h2><p><?= prix($pack->getPrixCentimes()) ?> · <?= e(duree($pack->getDureeMinutes())) ?></p>
                    <a class="btn btn-outline-dark btn-sm" href="index.php?module=detail&route=formulaire&id=<?= $pack->getId() ?>">Modifier</a>
                    <?php if ($pack->estActif()): ?>
                        <form class="d-inline" method="post" action="index.php?module=detail&route=desactiver"><input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>"><input type="hidden" name="id" value="<?= $pack->getId() ?>"><button class="btn btn-outline-secondary btn-sm" type="submit">Masquer</button></form>
                    <?php endif; ?>
                </div></article></div>
            <?php endforeach; ?>
        </div>
        <?php
        $this->afficherPage('Mes packs');
    }

    public function formulaire(?Pack $pack, array $donnees, array $erreurs): void
    {
        ob_start();
        require __DIR__ . '/../../Commun/templates/espace.php';
        ?>
        <section class="card border-0 shadow-sm panneau-etroit mx-auto"><div class="card-body p-4 p-md-5">
            <h1 class="h2 mb-4"><?= $pack ? 'Modifier le pack' : 'Créer un pack' ?></h1>
            <?php require __DIR__ . '/../../Commun/templates/erreurs.php'; ?>
            <form method="post" action="index.php?module=detail&route=enregistrer">
                <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                <?php if ($pack): ?><input type="hidden" name="id" value="<?= $pack->getId() ?>"><?php endif; ?>
                <div class="mb-3"><label class="form-label" for="nom">Nom du pack</label><input class="form-control" id="nom" name="nom" maxlength="80" required value="<?= e($this->champ($donnees, 'nom', $pack ? $pack->getNom() : '')) ?>"></div>
                <div class="mb-3"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="4" maxlength="2000" required><?= e($this->champ($donnees, 'description', $pack ? $pack->getDescription() : '')) ?></textarea></div>
                <div class="row g-3">
                    <div class="col-sm-6"><label class="form-label" for="prix">Tarif en euros</label><input class="form-control" type="number" id="prix" name="prix" min="0.01" max="99999.99" step="0.01" required value="<?= e($this->champ($donnees, 'prix', $pack ? number_format($pack->getPrixCentimes() / 100, 2, '.', '') : '')) ?>"></div>
                    <div class="col-sm-6"><label class="form-label" for="duree_minutes">Durée en minutes</label><input class="form-control" type="number" id="duree_minutes" name="duree_minutes" min="30" max="720" step="30" required value="<?= e($this->champ($donnees, 'duree_minutes', $pack ? (string) $pack->getDureeMinutes() : '120')) ?>"></div>
                    <div class="col-sm-6"><label class="form-label" for="nombre_photos">Nombre de photos</label><input class="form-control" type="number" id="nombre_photos" name="nombre_photos" min="1" max="2000" required value="<?= e($this->champ($donnees, 'nombre_photos', $pack ? (string) $pack->getNombrePhotos() : '40')) ?>"></div>
                    <div class="col-sm-6"><label class="form-label" for="delai_jours">Livraison sous (jours)</label><input class="form-control" type="number" id="delai_jours" name="delai_jours" min="1" max="365" required value="<?= e($this->champ($donnees, 'delai_jours', $pack ? (string) $pack->getDelaiJours() : '14')) ?>"></div>
                </div>
                <div class="form-check my-4"><input class="form-check-input" type="checkbox" id="actif" name="actif" value="1" <?= ($donnees !== [] ? $this->champ($donnees, 'actif') === '1' : (!$pack || $pack->estActif())) ? 'checked' : '' ?>><label class="form-check-label" for="actif">Proposer ce pack au public</label></div>
                <button class="btn btn-dark" type="submit">Enregistrer le pack</button>
            </form>
        </div></section>
        <?php
        $this->afficherPage($pack ? 'Modifier mon pack' : 'Créer mon pack');
    }
}
