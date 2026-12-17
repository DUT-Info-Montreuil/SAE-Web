<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

date_default_timezone_set('Europe/Paris');
$base = getenv('REMEMBER_BASE') ?: __DIR__ . '/../data/remember.sqlite';
$uploads = getenv('REMEMBER_UPLOADS') ?: __DIR__ . '/../data/uploads';
$images = __DIR__ . '/../public/images';
$pdo = new PDO('sqlite:' . $base);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec(file_get_contents(__DIR__ . '/../data/schema.sql'));

if ((int) $pdo->query('SELECT COUNT(*) FROM photographe')->fetchColumn() > 0) {
    echo "La base contient déjà des photographes. Aucune donnée n’a été remplacée.\n";
    exit;
}

$photosDemo = [
    1 => [
        ['mariage.jpg', 'Reportage de mariage'],
        ['bouquet.jpg', 'Bouquet de la mariée'],
        ['alliances.jpg', 'Détail des alliances']
    ],
    2 => [
        ['famille.jpg', 'Séance en famille'],
        ['portrait-foret.jpg', 'Portrait en forêt'],
        ['portrait-soir.jpg', 'Portrait à la tombée du jour']
    ],
    3 => [
        ['conference.jpg', 'Public d’une conférence'],
        ['rencontres.jpg', 'Rencontre professionnelle'],
        ['public-evenement.jpg', 'Ambiance d’un événement']
    ]
];

foreach ($photosDemo as $galerie) {
    foreach ($galerie as [$source, $legende]) {
        $chemin = $images . '/' . $source;
        $info = @getimagesize($chemin);

        if (!$info || $info['mime'] !== 'image/jpeg') {
            fwrite(STDERR, "Photo de démonstration manquante ou illisible : public/images/$source\n");
            exit(1);
        }
    }
}

$creations = [];
if (!is_dir($uploads) && !@mkdir($uploads, 0775, true)) {
    fwrite(STDERR, "Impossible de créer le dossier des photos : $uploads\n");
    exit(1);
}
$pdo->beginTransaction();

try {
    foreach (['Mariage', 'Portrait et famille', 'Événement'] as $specialite) {
        $requete = $pdo->prepare('INSERT INTO specialite (libelle) VALUES (?)');
        $requete->execute([$specialite]);
    }

    $photographes = [
        ['Karl', 'Martin', 'Paris', 'Je photographie les moments spontanés de votre mariage, des préparatifs aux retrouvailles en famille.', 1, 'karl@example.test'],
        ['Lina', 'Moreau', 'Montreuil', 'Des portraits naturels et des séances en famille, en extérieur ou dans un lieu qui compte pour vous.', 2, 'lina@example.test'],
        ['Samir', 'Benali', 'Vincennes', 'Je couvre vos événements associatifs et professionnels pour en garder les rencontres et les temps forts.', 3, 'samir@example.test']
    ];
    foreach ($photographes as $index => $photographe) {
        $id = $index + 1;
        $requete = $pdo->prepare('INSERT INTO photographe (prenom, nom, ville, presentation, id_specialite) VALUES (?, ?, ?, ?, ?)');
        $requete->execute(array_slice($photographe, 0, 5));
        $requete = $pdo->prepare('INSERT INTO utilisateur (id_photographe, email, mot_de_passe_hash) VALUES (?, ?, ?)');
        $motDePasse = strtolower($photographe[0]) . '123!';
        $requete->execute([$id, $photographe[5], password_hash($motDePasse, PASSWORD_DEFAULT)]);

        for ($jour = 2; $jour <= 16; $jour += 2) {
            $date = date('Y-m-d', strtotime('+' . $jour . ' days'));
            $requete = $pdo->prepare('INSERT INTO disponibilite (id_photographe, debut, fin) VALUES (?, ?, ?)');
            $requete->execute([$id, $date . ' 09:00', $date . ' 18:00']);
        }

        foreach ($photosDemo[$id] as $ordre => [$source, $legende]) {
            $fichier = 'demo-v2-' . $id . '-' . $ordre . '.jpg';

            $destination = $uploads . '/' . $fichier;
            if (!file_exists($destination)) {
                $creations[] = $destination;
            }
            if (!@copy($images . '/' . $source, $destination)) {
                throw new RuntimeException('Impossible de copier la photo de démonstration : ' . $source);
            }

            $requete = $pdo->prepare('INSERT INTO photo (id_photographe, fichier, legende, ordre, demonstration) VALUES (?, ?, ?, ?, 1)');
            $requete->execute([$id, $fichier, $legende, $ordre]);
        }
    }

    $packs = [
        [1, 'Cérémonie', 'La cérémonie et les photos de groupe, pour garder les instants essentiels de votre journée.', 35000, 120, 60, 14],
        [1, 'Mariage essentiel', 'La cérémonie, les photos de couple et le début de votre réception.', 65000, 240, 150, 21],
        [2, 'Portrait naturel', 'Une séance individuelle en extérieur et une sélection de portraits retouchés.', 9000, 60, 12, 7],
        [2, 'Souvenirs de famille', 'Une promenade photographiée en famille, dans le lieu de votre choix.', 16000, 90, 30, 10],
        [3, 'Événement découverte', 'Les temps forts de votre rencontre, de votre lancement ou de votre événement associatif.', 22000, 120, 50, 10],
        [3, 'Reportage événement', 'Une couverture plus complète pour raconter l’ambiance et les rencontres de votre événement.', 40000, 180, 90, 14]
    ];

    foreach ($packs as $pack) {
        $requete = $pdo->prepare('INSERT INTO pack (id_photographe, nom, description, prix_centimes, duree_minutes, nombre_photos, delai_jours) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $requete->execute($pack);
    }

    $pdo->commit();
    echo "Base de démonstration créée : 3 photographes, 6 packs, 24 disponibilités.\n";
    echo "Comptes de démonstration :\n";
    echo "karl@example.test / karl123!\n";
    echo "lina@example.test / lina123!\n";
    echo "samir@example.test / samir123!\n";
} catch (Throwable $erreur) {
    $pdo->rollBack();
    foreach ($creations as $chemin) {
        if (is_file($chemin)) {
            unlink($chemin);
        }
    }
    fwrite(STDERR, $erreur->getMessage() . PHP_EOL);
    exit(1);
}
