<?php

require_once __DIR__ . '/../../Commun/Controleur.php';
require_once __DIR__ . '/../Model/CatalogueRepository.php';
require_once __DIR__ . '/../View/CatalogueView.php';

class CatalogueController extends Controleur
{
    private CatalogueRepository $repository;
    private CatalogueView $vue;

    public function __construct()
    {
        $this->repository = new CatalogueRepository();
        $this->vue = new CatalogueView();
    }

    public function liste(): void
    {
        $specialite = $this->entier($_GET, 'specialite');

        if (isset($_GET['specialite']) && $_GET['specialite'] !== '' && $specialite === null) {
            $this->erreur(400, 'Spécialité invalide.');
        }

        $this->vue->liste($this->repository->findAll($specialite), $this->repository->specialites(), $specialite);
    }

    public function fiche(): void
    {
        $id = $this->entier($_GET, 'id');
        $photographe = $id === null ? null : $this->repository->findById($id);

        if ($photographe === null) {
            $this->erreur(404, 'Photographe introuvable.');
        }

        $this->vue->fiche($photographe, $this->repository->photos($id), $this->repository->packs($id));
    }

    public function profil(): void
    {
        $photographe = Autorisations::exiger();
        $this->vue->profil($photographe, $this->repository->specialites(), $this->repository->photos((int) $photographe['id']), [], []);
    }

    public function enregistrer(): void
    {
        $photographe = Autorisations::exiger();
        $this->verifierPost();
        $donnees = [
            'prenom' => $this->texte($_POST, 'prenom'),
            'nom' => $this->texte($_POST, 'nom'),
            'ville' => $this->texte($_POST, 'ville'),
            'presentation' => $this->texte($_POST, 'presentation'),
            'specialite' => $this->entier($_POST, 'specialite')
        ];
        $erreurs = [];

        foreach (['prenom', 'nom', 'ville'] as $champ) {
            if ($donnees[$champ] === '' || mb_strlen($donnees[$champ]) > 80) {
                $erreurs[] = 'Prénom, nom et ville doivent contenir entre 1 et 80 caractères.';
                break;
            }
        }

        if ($donnees['presentation'] === '' || mb_strlen($donnees['presentation']) > 2000) {
            $erreurs[] = 'La présentation doit contenir entre 1 et 2 000 caractères.';
        }

        $specialites = $this->repository->specialites();

        if (!in_array($donnees['specialite'], array_column($specialites, 'id'))) {
            $erreurs[] = 'Choisissez une spécialité proposée.';
        }

        if ($erreurs !== []) {
            http_response_code(422);
            $this->vue->profil($photographe, $specialites, $this->repository->photos((int) $photographe['id']), $_POST, $erreurs);
            return;
        }

        $this->repository->enregistrer((int) $photographe['id'], $donnees);
        $_SESSION['message'] = 'Votre présentation a été mise à jour.';
        $this->rediriger('index.php?module=catalogue&route=profil');
    }

    private function dossierPhotos(): string
    {
        return getenv('REMEMBER_UPLOADS') ?: __DIR__ . '/../../../data/uploads';
    }

    public function ajouterPhoto(): void
    {
        $photographe = Autorisations::exiger();
        $this->verifierPost();
        $fichier = $_FILES['photo'] ?? null;
        $legende = $this->texte($_POST, 'legende');
        $erreurs = [];
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

        if ($legende === '' || mb_strlen($legende) > 160) {
            $erreurs[] = 'La légende doit contenir entre 1 et 160 caractères.';
        }

        if (!is_array($fichier) || ($fichier['error'] ?? null) !== UPLOAD_ERR_OK || !is_string($fichier['tmp_name'] ?? null)) {
            $erreurs[] = 'Choisissez une image correctement transférée.';
        } elseif ((int) $fichier['size'] > 4 * 1024 * 1024 || !is_uploaded_file($fichier['tmp_name'])) {
            $erreurs[] = 'L’image doit peser au plus 4 Mo.';
        } else {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);
            $dimensions = @getimagesize($fichier['tmp_name']);

            if (!isset($extensions[$mime]) || !$dimensions || $dimensions['mime'] !== $mime || $dimensions[0] > 12000 || $dimensions[1] > 12000) {
                $erreurs[] = 'Choisissez une vraie image JPEG, PNG ou WebP, de dimensions raisonnables.';
            }
        }

        if ($erreurs !== []) {
            http_response_code(422);
            $this->vue->profil($photographe, $this->repository->specialites(), $this->repository->photos((int) $photographe['id']), [], $erreurs);
            return;
        }

        $nom = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
        $dossier = $this->dossierPhotos();

        if (!is_dir($dossier)) {
            mkdir($dossier, 0755, true);
        }

        if (!move_uploaded_file($fichier['tmp_name'], $dossier . '/' . $nom)) {
            throw new RuntimeException('Impossible de conserver cette image.');
        }

        try {
            $this->repository->ajouterPhoto((int) $photographe['id'], $nom, $legende);
        } catch (Throwable $erreur) {
            unlink($dossier . '/' . $nom);
            throw $erreur;
        }

        $_SESSION['message'] = 'Votre photo a été ajoutée au portfolio.';
        $this->rediriger('index.php?module=catalogue&route=profil');
    }

    public function supprimerPhoto(): void
    {
        $photographe = Autorisations::exiger();
        $this->verifierPost();
        $id = $this->entier($_POST, 'id');
        $photo = $id === null ? null : $this->repository->findPhoto($id);

        if (!$photo || (int) $photo['id_photographe'] !== (int) $photographe['id']) {
            $this->erreur(404, 'Photo introuvable dans votre portfolio.');
        }

        $this->repository->supprimerPhoto($id, (int) $photographe['id']);

        if (preg_match('/\A[a-z0-9_-]+\.(jpg|png|webp)\z/i', $photo['fichier'])) {
            $chemin = $this->dossierPhotos() . '/' . $photo['fichier'];

            if (is_file($chemin)) {
                unlink($chemin);
            }
        }

        $_SESSION['message'] = 'La photo a été retirée.';
        $this->rediriger('index.php?module=catalogue&route=profil');
    }

    public function photo(): void
    {
        $id = $this->entier($_GET, 'id');
        $photo = $id === null ? null : $this->repository->findPhoto($id);
        $utilisateur = Autorisations::utilisateur();

        if (!$photo || (!(bool) $photo['actif'] && (!$utilisateur || (int) $utilisateur['id'] !== (int) $photo['id_photographe']))) {
            $this->erreur(404, 'Image introuvable.');
        }

        if (!preg_match('/\A[a-z0-9_-]+\.(jpg|png|webp)\z/i', $photo['fichier'])) {
            $this->erreur(404, 'Image introuvable.');
        }

        $chemin = $this->dossierPhotos() . '/' . $photo['fichier'];

        if (!is_file($chemin)) {
            $this->erreur(404, 'Image introuvable.');
        }

        $types = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
        $extension = strtolower(pathinfo($chemin, PATHINFO_EXTENSION));
        header('Content-Type: ' . $types[$extension]);
        header('Content-Disposition: inline');
        readfile($chemin);
        exit;
    }
}
