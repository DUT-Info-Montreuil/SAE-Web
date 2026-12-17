<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> — Remember</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
    <a class="visually-hidden-focusable p-3 bg-white" href="#contenu">Aller au contenu</a>
    <header class="bg-white border-bottom">
        <nav class="navbar navbar-expand-lg py-3" aria-label="Navigation principale">
            <div class="container">
                <a class="navbar-brand fw-bold fs-3" href="index.php">Remember<span class="text-success">.</span></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Afficher le menu"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav ms-auto gap-lg-3 align-items-lg-center pt-3 pt-lg-0">
                        <?php if (moduleDisponible('Catalogue')): ?>
                            <li class="nav-item"><a class="nav-link" href="index.php?module=catalogue">Les <?= is_file(__DIR__ . '/../../Catalogue/CatalogueAjaxRouter.php') ? 'photographes' : 'packs' ?></a></li>
                        <?php endif; ?>
                        <?php if (is_file(__DIR__ . '/../../DetailPack/Model/Pack.php')): ?>
                            <li class="nav-item"><a class="nav-link" href="index.php?module=detail&route=liste">Les prestations</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="index.php?module=suivi">Suivre ma demande</a></li>
                        <?php if ($utilisateur): ?>
                            <li class="nav-item"><a class="btn btn-dark btn-sm" href="index.php?module=utilisateur&route=espace">Mon espace</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link" href="index.php?module=utilisateur&route=connexion">Espace photographe</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container flex-grow-1 py-4 py-md-5" id="contenu">
        <?php if (is_string($message)): ?>
            <p class="alert alert-success" role="status"><?= e($message) ?></p>
        <?php endif; ?>
        <?= $contenu ?>
    </main>

    <footer class="border-top bg-white mt-4">
        <div class="container py-4 d-flex flex-column flex-sm-row justify-content-between gap-2 small text-body-secondary">
            <span>Remember — Un collectif, plusieurs regards.</span>
            <span>Projet étudiant · Données et photos de démonstration</span>
        </div>
    </footer>
    <script src="bootstrap/bootstrap.bundle.min.js"></script>
    <script src="jquery/jquery-4.0.0.min.js"></script>
    <?php if (is_file(__DIR__ . '/../../../public/js/catalogue.js')): ?>
        <script src="js/catalogue.js"></script>
    <?php endif; ?>
    <?php if (is_file(__DIR__ . '/../../../public/js/reservation.js')): ?>
        <script src="js/reservation.js"></script>
    <?php endif; ?>
</body>
</html>
