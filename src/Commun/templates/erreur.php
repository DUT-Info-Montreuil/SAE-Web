<section class="card border-0 shadow-sm mx-auto panneau-etroit">
    <div class="card-body p-4 p-md-5">
        <p class="surtitre text-body-secondary">Erreur <?= $statut ?></p>
        <h1 class="h2 mb-3">Impossible de continuer</h1>
        <p class="mb-4"><?= e($message) ?></p>
        <a class="btn btn-dark" href="index.php">Revenir à l’accueil</a>
    </div>
</section>
