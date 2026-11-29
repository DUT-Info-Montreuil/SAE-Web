<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> — Karl Photographie</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <p><strong>Karl Photographie</strong></p>
        <nav aria-label="Navigation principale">
            <a href="index.php">Accueil</a>
            <a href="index.php?module=catalogue&route=liste">Les packs</a>
        </nav>
    </header>

    <main>
        <?= $contenu ?>
    </main>

    <footer>Projet SAÉ - Sprint 1</footer>
</body>
</html>
