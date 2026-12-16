<?php

require_once __DIR__ . '/../../Commun/Vue.php';

class CatalogueView extends Vue
{
    public function liste(array $photographes, array $specialites, ?int $selection): void
    {
        ob_start();
        ?>
        <p class="surtitre text-success">Plusieurs regards, un même collectif</p>
        <h1 class="display-5 fw-semibold">Trouvez votre photographe.</h1>
        <p class="lead text-body-secondary mb-4">Explorez les univers, puis choisissez la personne qui racontera votre événement.</p>

        <form class="row g-2 align-items-end mb-4" id="filtrePhotographes" method="get" action="index.php">
            <input type="hidden" name="module" value="catalogue">
            <div class="col-sm-8 col-md-5">
                <label class="form-label" for="specialite">Spécialité</label>
                <select class="form-select" name="specialite" id="specialite">
                    <option value="">Toutes les spécialités</option>
                    <?php foreach ($specialites as $specialite): ?>
                        <option value="<?= (int) $specialite['id'] ?>" <?= $selection === (int) $specialite['id'] ? 'selected' : '' ?>><?= e($specialite['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-sm-auto"><button class="btn btn-dark" type="submit">Filtrer</button></div>
        </form>
        <p class="small text-body-secondary" id="etatCatalogue" role="status"><?= count($photographes) ?> photographe(s)</p>
        <div class="row g-4" id="listePhotographes">
            <?php foreach ($photographes as $photographe): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="card h-100 border-0 shadow-sm">
                        <?php if ($photographe['id_photo']): ?>
                            <img class="photo-carte" src="index.php?module=catalogue&route=photo&id=<?= (int) $photographe['id_photo'] ?>" alt="Exemple du portfolio de <?= e($photographe['prenom']) ?>" loading="lazy">
                        <?php endif; ?>
                        <div class="card-body p-4 d-flex flex-column">
                            <p class="surtitre text-success"><?= e($photographe['specialite']) ?></p>
                            <h2 class="h4"><?= e($photographe['prenom'] . ' ' . $photographe['nom']) ?></h2>
                            <p class="text-body-secondary mb-4"><?= e($photographe['ville']) ?></p>
                            <a class="btn btn-outline-dark mt-auto" href="index.php?module=catalogue&route=fiche&id=<?= (int) $photographe['id'] ?>">Découvrir son univers</a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
            <?php if ($photographes === []): ?><p class="alert alert-secondary">Aucun photographe ne correspond à cette spécialité.</p><?php endif; ?>
        </div>
        <?php
        $this->afficherPage('Les photographes');
    }

    public function fiche(array $photographe, array $photos, array $packs): void
    {
        ob_start();
        ?>
        <a class="d-inline-block mb-4" href="index.php?module=catalogue">Tous les photographes</a>
        <section class="row g-4 align-items-center mb-5">
            <div class="col-lg-7">
                <p class="surtitre text-success"><?= e($photographe['specialite']) ?> · <?= e($photographe['ville']) ?></p>
                <h1 class="display-5 fw-semibold mb-4"><?= e($photographe['prenom'] . ' ' . $photographe['nom']) ?></h1>
                <p class="lead texte-multiligne"><?= e($photographe['presentation']) ?></p>
                <a class="btn btn-dark" href="#prestations">Voir ses prestations</a>
            </div>
            <?php if ($photos !== []): ?>
                <div class="col-lg-5"><img class="hero-photo" src="index.php?module=catalogue&route=photo&id=<?= (int) $photos[0]['id'] ?>" alt="<?= e($photos[0]['legende']) ?>"></div>
            <?php endif; ?>
        </section>

        <section class="mb-5">
            <h2 class="h2 mb-4">Son portfolio</h2>
            <div class="row g-4">
                <?php foreach ($photos as $photo): ?>
                    <figure class="col-sm-6 col-lg-4 mb-0">
                        <img class="photo-portfolio" src="index.php?module=catalogue&route=photo&id=<?= (int) $photo['id'] ?>" alt="<?= e($photo['legende']) ?>" loading="lazy">
                        <figcaption class="small text-body-secondary mt-2"><?= e($photo['legende']) ?><?= $photo['demonstration'] ? ' · Image de démonstration' : '' ?></figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
            <?php if ($photos === []): ?><p>Le portfolio sera bientôt disponible.</p><?php endif; ?>
        </section>

        <section id="prestations">
            <h2 class="h2 mb-4">Les prestations de <?= e($photographe['prenom']) ?></h2>
            <div class="row g-4">
                <?php foreach ($packs as $pack): ?>
                    <div class="col-md-6 col-lg-4"><article class="card border-0 shadow-sm h-100"><div class="card-body p-4 d-flex flex-column">
                        <h3 class="h4"><?= e($pack['nom']) ?></h3>
                        <p class="fs-3 fw-semibold"><?= prix((int) $pack['prix_centimes']) ?></p>
                        <p class="text-body-secondary"><?= e(duree((int) $pack['duree_minutes'])) ?> · <?= (int) $pack['nombre_photos'] ?> photos</p>
                        <?php if (moduleDisponible('DetailPack')): ?>
                            <a class="btn btn-outline-dark mt-auto" href="index.php?module=detail&route=afficher&id=<?= (int) $pack['id'] ?>">Voir ce pack</a>
                        <?php else: ?>
                            <p class="small text-body-secondary">Détail disponible après intégration du module DetailPack.</p>
                        <?php endif; ?>
                    </div></article></div>
                <?php endforeach; ?>
            </div>
            <?php if ($packs === []): ?><p>Aucune prestation n’est actuellement proposée.</p><?php endif; ?>
        </section>
        <?php
        $this->afficherPage($photographe['prenom'] . ' ' . $photographe['nom']);
    }

    public function profil(array $photographe, array $specialites, array $photos, array $donnees, array $erreurs): void
    {
        ob_start();
        require __DIR__ . '/../../Commun/templates/espace.php';
        ?>
        <h1 class="h2 mb-4">Mon profil et mon portfolio</h1>
        <?php require __DIR__ . '/../../Commun/templates/erreurs.php'; ?>
        <div class="row g-4">
            <div class="col-lg-6"><section class="card border-0 shadow-sm"><div class="card-body p-4">
                <h2 class="h4 mb-4">Ma présentation</h2>
                <form method="post" action="index.php?module=catalogue&route=enregistrer">
                    <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                    <?php foreach (['prenom' => 'Prénom', 'nom' => 'Nom', 'ville' => 'Ville'] as $champ => $libelle): ?>
                        <div class="mb-3"><label class="form-label" for="<?= e($champ) ?>"><?= e($libelle) ?></label><input class="form-control" id="<?= e($champ) ?>" name="<?= e($champ) ?>" maxlength="80" required value="<?= e($this->champ($donnees, $champ, $photographe[$champ])) ?>"></div>
                    <?php endforeach; ?>
                    <div class="mb-3"><label class="form-label" for="specialite">Spécialité</label><select class="form-select" id="specialite" name="specialite">
                        <?php foreach ($specialites as $specialite): ?>
                            <option value="<?= (int) $specialite['id'] ?>" <?= $this->champ($donnees, 'specialite', (string) $photographe['id_specialite']) === (string) $specialite['id'] ? 'selected' : '' ?>><?= e($specialite['libelle']) ?></option>
                        <?php endforeach; ?>
                    </select></div>
                    <div class="mb-4"><label class="form-label" for="presentation">Présentation</label><textarea class="form-control" id="presentation" name="presentation" rows="6" maxlength="2000" required><?= e($this->champ($donnees, 'presentation', $photographe['presentation'])) ?></textarea></div>
                    <button class="btn btn-dark" type="submit">Enregistrer ma présentation</button>
                </form>
            </div></section></div>

            <div class="col-lg-6"><section class="card border-0 shadow-sm"><div class="card-body p-4">
                <h2 class="h4 mb-3">Ajouter une photo</h2>
                <form method="post" enctype="multipart/form-data" action="index.php?module=catalogue&route=ajouter_photo">
                    <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                    <div class="mb-3"><label class="form-label" for="photo">Image JPEG, PNG ou WebP</label><input class="form-control" type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" required><p class="form-text">4 Mo maximum. Publiez uniquement les images que vous avez le droit d’utiliser.</p></div>
                    <div class="mb-3"><label class="form-label" for="legende">Légende</label><input class="form-control" id="legende" name="legende" maxlength="160" required></div>
                    <button class="btn btn-dark" type="submit">Ajouter au portfolio</button>
                </form>
            </div></section></div>
        </div>
        <section class="mt-5"><h2 class="h3 mb-4">Mes images</h2><div class="row g-4">
            <?php foreach ($photos as $photo): ?>
                <div class="col-sm-6 col-lg-4"><article class="card border-0 shadow-sm h-100"><img class="photo-carte" src="index.php?module=catalogue&route=photo&id=<?= (int) $photo['id'] ?>" alt="<?= e($photo['legende']) ?>"><div class="card-body">
                    <p><?= e($photo['legende']) ?></p>
                    <form method="post" action="index.php?module=catalogue&route=supprimer_photo">
                        <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>"><input type="hidden" name="id" value="<?= (int) $photo['id'] ?>">
                        <button class="btn btn-outline-danger btn-sm" type="submit">Retirer cette photo</button>
                    </form>
                </div></article></div>
            <?php endforeach; ?>
        </div></section>
        <?php
        $this->afficherPage('Mon profil');
    }
}
