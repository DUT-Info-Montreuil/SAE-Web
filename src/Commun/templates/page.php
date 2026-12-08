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
        <nav class="navbar navbar-expand-md py-3" aria-label="Navigation principale">
            <div class="container">
                <a class="navbar-brand fw-bold fs-3" href="index.php">Remember<span class="text-success">.</span></a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Afficher le menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menuPrincipal">
                    <ul class="navbar-nav ms-auto gap-md-3 pt-3 pt-md-0">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?module=catalogue&amp;route=liste">Les packs</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main id="contenu" class="container flex-grow-1 py-4 py-md-5">
        <?= $contenu ?>
    </main>

    <footer class="border-top mt-4 bg-white">
        <div class="container py-4 d-flex flex-column flex-sm-row justify-content-between gap-2 small text-body-secondary">
            <span>Remember — Photographie événementielle</span>
            <span>Projet SAÉ</span>
        </div>
    </footer>

    <script src="bootstrap/bootstrap.bundle.min.js"></script>
</body>
</html>
