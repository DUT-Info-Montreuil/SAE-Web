<?php

require_once __DIR__ . '/../../Commun/Vue.php';

class ReservationView extends Vue
{
    public function formulaire(Pack $pack, array $donnees = [], array $erreurs = []): void
    {
        ob_start();
        ?>
        <h1>Préparer une demande</h1>
        <p>Pack choisi : <strong><?= e($pack->getNom()) ?></strong> — <?= prix($pack->getPrixCentimes()) ?></p>
        <p>Ce formulaire est une démonstration. Aucune réservation n’est enregistrée ou envoyée.</p>

        <?php if ($erreurs !== []): ?>
            <ul class="erreurs" role="alert">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" action="index.php?module=reservation&route=verifier">
            <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
            <input type="hidden" name="id_pack" value="<?= $pack->getId() ?>">

            <label for="nom">Votre nom</label>
            <input id="nom" name="nom" autocomplete="name" maxlength="80" required value="<?= e($this->champ($donnees, 'nom')) ?>">

            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" autocomplete="email" maxlength="254" required value="<?= e($this->champ($donnees, 'email')) ?>">

            <label for="date">Date souhaitée</label>
            <input id="date" name="date" type="date" min="<?= date('Y-m-d', strtotime('tomorrow')) ?>" required value="<?= e($this->champ($donnees, 'date')) ?>">

            <p>Les disponibilités ne sont pas encore vérifiées.</p>
            <button type="submit">Afficher le récapitulatif</button>
        </form>
        <?php
        $this->afficherPage('Préparer une demande');
    }

    public function recapitulatif(Pack $pack, array $donnees): void
    {
        ob_start();
        ?>
        <h1>Récapitulatif de démonstration</h1>
        <p>Nom : <?= e($donnees['nom']) ?></p>
        <p>E-mail : <?= e($donnees['email']) ?></p>
        <p>Pack : <?= e($pack->getNom()) ?></p>
        <p>Date souhaitée : <?= e((new DateTimeImmutable($donnees['date']))->format('d/m/Y')) ?></p>
        <p>Tarif : <?= prix($pack->getPrixCentimes()) ?></p>
        <p><strong>Aucune réservation n’a été enregistrée. Aucun e-mail n’a été envoyé.</strong></p>
        <a href="index.php?module=reservation&route=formulaire&pack=<?= $pack->getId() ?>">Revenir au formulaire</a>
        <?php
        $this->afficherPage('Récapitulatif');
    }
}
