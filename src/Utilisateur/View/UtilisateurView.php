<?php

require_once __DIR__ . '/../../Commun/Vue.php';

class UtilisateurView extends Vue
{
    public function connexion(array $erreurs, string $email): void
    {
        ob_start();
        ?>
        <section class="card border-0 shadow-sm mx-auto panneau-etroit">
            <div class="card-body p-4 p-md-5">
                <p class="surtitre text-success">Espace photographe</p>
                <h1 class="h2 mb-3">Bienvenue chez vous.</h1>
                <p class="text-body-secondary mb-4">Connectez-vous pour gérer votre profil, vos prestations et votre planning.</p>
                <?php require __DIR__ . '/../../Commun/templates/erreurs.php'; ?>
                <form method="post" action="index.php?module=utilisateur&route=connecter">
                    <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                    <div class="mb-3"><label class="form-label" for="email">Adresse e-mail</label><input class="form-control" type="email" id="email" name="email" maxlength="254" autocomplete="username" required value="<?= e($email) ?>"></div>
                    <div class="mb-4"><label class="form-label" for="mot_de_passe">Mot de passe</label><input class="form-control" type="password" id="mot_de_passe" name="mot_de_passe" maxlength="512" autocomplete="current-password" required></div>
                    <button class="btn btn-dark w-100" type="submit">Se connecter</button>
                </form>
                <p class="small text-body-secondary mt-4 mb-0">Les comptes du collectif sont créés à l’avance. Les clients réservent sans compte.</p>
            </div>
        </section>
        <?php
        $this->afficherPage('Connexion');
    }

    public function espace(array $photographe, array $chiffres): void
    {
        ob_start();
        require __DIR__ . '/../../Commun/templates/espace.php';
        ?>
        <p class="surtitre text-success">Votre activité</p>
        <h1 class="display-6 fw-semibold mb-4">Bonjour <?= e($photographe['prenom']) ?>.</h1>
        <div class="row g-4 mb-4">
            <div class="col-md-4"><div class="card border-0"><div class="card-body p-4"><p class="text-body-secondary">Demandes à traiter</p><p class="display-6 mb-0"><?= (int) $chiffres['attente'] ?></p></div></div></div>
            <div class="col-md-4"><div class="card border-0"><div class="card-body p-4"><p class="text-body-secondary">Prestations à venir</p><p class="display-6 mb-0"><?= (int) $chiffres['a_venir'] ?></p></div></div></div>
            <div class="col-md-4"><div class="card border-0"><div class="card-body p-4"><p class="text-body-secondary">Demandes au total</p><p class="display-6 mb-0"><?= (int) $chiffres['total'] ?></p></div></div></div>
        </div>
        <p class="text-body-secondary">Vous gérez uniquement vos offres, vos images et vos réservations. Utilisez le menu de votre espace pour commencer.</p>
        <?php
        $this->afficherPage('Mon espace');
    }
}
