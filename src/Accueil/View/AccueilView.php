<?php

require_once __DIR__ . '/../../Commun/Vue.php';

class AccueilView extends Vue
{
    public function afficher(): void
    {
        ob_start();
        ?>
        <section class="row align-items-center g-4 g-lg-5 py-3 py-lg-4">
            <div class="col-lg-7">
                <p class="surtitre text-success fw-semibold mb-3">Photographie événementielle</p>
                <h1 class="display-4 fw-semibold titre-accueil mb-4">Photographe pour vos événements</h1>
                <p class="lead mb-3">Remember vous accompagne pour vos mariages, anniversaires et autres événements.</p>
                <p class="text-body-secondary mb-4">Découvrez les packs proposés et préparez votre demande de réservation.</p>
                <a class="btn btn-dark btn-lg" href="index.php?module=catalogue&amp;route=liste">Consulter les packs</a>
            </div>

            <div class="col-lg-5">
                <aside class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="h4 mb-4">Un parcours simple</h2>
                        <ol class="list-group list-group-numbered list-group-flush">
                            <li class="list-group-item px-0 py-3">Découvrez les prestations.</li>
                            <li class="list-group-item px-0 py-3">Consultez le détail d’un pack.</li>
                            <li class="list-group-item px-0 py-3">Préparez votre demande.</li>
                        </ol>
                    </div>
                </aside>
            </div>
        </section>
        <?php
        $this->afficherPage('Accueil');
    }
}
