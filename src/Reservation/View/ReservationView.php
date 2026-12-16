<?php

require_once __DIR__ . '/../../Commun/Vue.php';

class ReservationView extends Vue
{
    public function formulaire(Pack $pack, array $donnees = [], array $erreurs = []): void
    {
        ob_start();
        ?>
        <a class="d-inline-block mb-4" href="index.php?module=detail&amp;route=afficher&amp;id=<?= $pack->getId() ?>">Retour au pack</a>

        <section>
            <div class="mb-4">
                <p class="surtitre text-success fw-semibold">Votre événement</p>
                <h1 class="display-5 fw-semibold">Préparer une demande</h1>
                <p class="lead text-body-secondary">Renseignez vos coordonnées et la date souhaitée.</p>
            </div>

            <div class="row g-4 align-items-start">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-md-5">
                            <?php if ($erreurs !== []): ?>
                                <div class="alert alert-danger" role="alert">
                                    <h2 class="h6">Vérifiez les informations suivantes :</h2>
                                    <ul class="mb-0">
                                        <?php foreach ($erreurs as $erreur): ?>
                                            <li><?= e($erreur) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <form method="post" action="index.php?module=reservation&amp;route=verifier">
                                <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                                <input type="hidden" name="id_pack" value="<?= $pack->getId() ?>">

                                <div class="mb-4">
                                    <label class="form-label" for="nom">Votre nom</label>
                                    <input class="form-control" id="nom" name="nom" autocomplete="name" maxlength="80" required value="<?= e($this->champ($donnees, 'nom')) ?>">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label" for="email">Adresse e-mail</label>
                                    <input class="form-control" id="email" name="email" type="email" autocomplete="email" maxlength="254" required value="<?= e($this->champ($donnees, 'email')) ?>">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label" for="date">Date souhaitée</label>
                                    <input class="form-control" id="date" name="date" type="date" min="<?= date('Y-m-d', strtotime('tomorrow')) ?>" required aria-describedby="aideDate" value="<?= e($this->champ($donnees, 'date')) ?>">
                                    <p class="form-text" id="aideDate">Choisissez une date à partir de demain. Les disponibilités ne sont pas encore vérifiées.</p>
                                </div>

                                <button class="btn btn-dark w-100" type="submit">Afficher le récapitulatif</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <aside class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <p class="surtitre text-body-secondary">Votre formule</p>
                            <h2 class="h3"><?= e($pack->getNom()) ?></h2>
                            <p class="fs-2 fw-semibold mb-4"><?= prix($pack->getPrixCentimes()) ?></p>
                            <p class="small mb-0">Ce formulaire est une démonstration. Aucune réservation n’est enregistrée ou envoyée.</p>
                        </div>
                    </aside>
                </div>
            </div>
        </section>
        <?php
        $this->afficherPage('Préparer une demande');
    }

    public function recapitulatif(Pack $pack, array $donnees): void
    {
        ob_start();
        ?>
        <section class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <p class="surtitre text-success fw-semibold">Votre demande</p>
                        <h1 class="h2 mb-4">Récapitulatif de démonstration</h1>

                        <dl class="row mb-4">
                            <dt class="col-sm-4">Nom</dt>
                            <dd class="col-sm-8 text-break"><?= e($donnees['nom']) ?></dd>
                            <dt class="col-sm-4">E-mail</dt>
                            <dd class="col-sm-8 text-break"><?= e($donnees['email']) ?></dd>
                            <dt class="col-sm-4">Pack</dt>
                            <dd class="col-sm-8"><?= e($pack->getNom()) ?></dd>
                            <dt class="col-sm-4">Date souhaitée</dt>
                            <dd class="col-sm-8"><?= e((new DateTimeImmutable($donnees['date']))->format('d/m/Y')) ?></dd>
                            <dt class="col-sm-4">Tarif</dt>
                            <dd class="col-sm-8 fw-semibold"><?= prix($pack->getPrixCentimes()) ?></dd>
                        </dl>

                        <p class="alert alert-secondary mb-4">Aucune réservation n’a été enregistrée. Aucun e-mail n’a été envoyé.</p>
                        <a class="btn btn-outline-dark" href="index.php?module=reservation&amp;route=formulaire&amp;pack=<?= $pack->getId() ?>">Revenir au formulaire</a>
                    </div>
                </div>
            </div>
        </section>
        <?php
        $this->afficherPage('Récapitulatif');
    }
}
