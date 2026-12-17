<?php

require_once __DIR__ . '/../../Commun/Vue.php';

class SuiviView extends Vue
{
    public function rechercher(): void
    {
        ob_start();
        ?>
        <section class="card border-0 shadow-sm mx-auto panneau-etroit"><div class="card-body p-4 p-md-5">
            <p class="surtitre text-success">Gardons le lien</p>
            <h1 class="h2 mb-3">Suivre ma demande</h1>
            <p>Collez le lien personnel obtenu après votre demande ou le code complet qu’il contient.</p>
            <form method="get" action="index.php">
                <input type="hidden" name="module" value="suivi">
                <label class="form-label" for="code">Lien ou code de suivi</label>
                <input class="form-control mb-3" id="code" name="code" maxlength="2048" required autocomplete="off" spellcheck="false">
                <button class="btn btn-dark" type="submit">Consulter ma demande</button>
            </form>
            <p class="small text-body-secondary mt-3 mb-0">Ce code est personnel. Une référence de réservation seule ne permet pas de consulter les coordonnées d’un client.</p>
        </div></section>
        <?php
        $this->afficherPage('Suivre ma demande');
    }

    public function afficher(array $reservation): void
    {
        ob_start();
        ?>
        <section class="card border-0 shadow-sm mx-auto panneau-etroit"><div class="card-body p-4 p-md-5">
            <p class="surtitre text-success">Demande n° <?= (int) $reservation['id'] ?></p>
            <h1 class="h2 mb-3">Votre demande est <?= mb_strtolower(statut($reservation['statut'])) ?>.</h1>
            <p class="text-body-secondary">Bonjour <?= e($reservation['nom']) ?>. Vous retrouvez ici les informations et la décision du photographe.</p>
            <dl class="row my-4">
                <dt class="col-sm-4">Photographe</dt><dd class="col-sm-8"><?= e($reservation['prenom_photographe'] . ' ' . $reservation['nom_photographe']) ?></dd>
                <dt class="col-sm-4">Prestation</dt><dd class="col-sm-8"><?= e($reservation['nom_pack_convenu']) ?></dd>
                <dt class="col-sm-4">Début</dt><dd class="col-sm-8"><?= e(dateFr($reservation['debut'])) ?></dd>
                <dt class="col-sm-4">Fin</dt><dd class="col-sm-8"><?= e(dateFr($reservation['fin'])) ?></dd>
                <dt class="col-sm-4">Prix convenu</dt><dd class="col-sm-8 fw-semibold"><?= prix((int) $reservation['prix_convenu_centimes']) ?></dd>
                <dt class="col-sm-4">Statut</dt><dd class="col-sm-8"><?= e(statut($reservation['statut'])) ?></dd>
            </dl>
            <?php if ($reservation['statut'] === 'en_attente'): ?>
                <p class="alert alert-secondary">Votre demande est enregistrée. Le créneau sera retenu après acceptation par le photographe.</p>
            <?php elseif ($reservation['statut'] === 'acceptee'): ?>
                <p class="alert alert-success">Le photographe a accepté votre demande. Le créneau est réservé.</p>
            <?php else: ?>
                <p class="alert alert-warning">Le photographe n’a pas pu accepter cette demande. Vous pouvez choisir une autre prestation ou une autre date.</p>
            <?php endif; ?>
            <div class="mb-3" id="copieLienSuivi" hidden>
                <button class="btn btn-outline-dark btn-sm" type="button" id="copierLienSuivi">Copier le lien de suivi</button>
                <span class="small ms-2" id="etatCopieLienSuivi" role="status"></span>
            </div>
            <p class="small mb-2">Conservez votre lien personnel de suivi. Il reste valable jusqu’au <?= e((new DateTimeImmutable($reservation['suivi_expiration']))->format('d/m/Y')) ?>.</p>
            <p class="small text-body-secondary mb-0">Aucun paiement n’est réalisé dans cette version. Les e-mails sont préparés dans une boîte de démonstration, sans envoi automatique.</p>
        </div></section>
        <script src="js/suivi.js" defer></script>
        <?php
        $this->afficherPage('Ma demande');
    }
}
