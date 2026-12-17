<?php

require_once __DIR__ . '/../../Commun/Vue.php';

class ReservationView extends Vue
{
    public function formulaire(array $pack, string $date, array $creneaux, string $cle, array $donnees, array $erreurs): void
    {
        ob_start();
        ?>
        <div class="panneau-etroit mx-auto">
            <p class="surtitre">Votre séance avec <?= e($pack['prenom'] . ' ' . $pack['nom_photographe']) ?></p>
            <h1 class="mb-3">Réserver <?= e($pack['nom']) ?></h1>
            <p><?= e(duree((int) $pack['duree_minutes'])) ?> · <?= e(prix((int) $pack['prix_centimes'])) ?> · <?= (int) $pack['nombre_photos'] ?> photos</p>
            <div class="alert alert-info">Votre demande devra être acceptée par le photographe. Aucun paiement n’est effectué sur cette version.</div>
            <?php require __DIR__ . '/../../Commun/templates/erreurs.php'; ?>

            <section class="card p-4 mb-4">
                <h2 class="h4">1. Choisir une date</h2>
                <form method="get" id="choixDate" class="row g-3 align-items-end">
                    <input type="hidden" name="module" value="reservation">
                    <input type="hidden" name="pack" id="packReservation" value="<?= (int) $pack['id'] ?>">
                    <div class="col-sm-8">
                        <label for="dateReservation" class="form-label">Date de la séance</label>
                        <input type="date" class="form-control" id="dateReservation" name="date" value="<?= e($date) ?>" min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d', strtotime('+180 days')) ?>" required>
                    </div>
                    <div class="col-sm-4" id="chargementHorairesManuel">
                        <button class="btn btn-outline-primary w-100" type="submit">Voir les horaires</button>
                    </div>
                </form>
                <p id="etatCreneaux" role="status" class="small mt-3 mb-0"><?= count($creneaux) ?> horaire(s) disponible(s).</p>
            </section>

            <form method="post" action="index.php?module=reservation&amp;route=ajouter" class="card p-4" id="formulaireReservation">
                <h2 class="h4">2. Envoyer une demande</h2>
                <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                <input type="hidden" name="cle_envoi" value="<?= e($cle) ?>">
                <input type="hidden" name="id_pack" value="<?= (int) $pack['id'] ?>">
                <input type="hidden" name="date" id="dateDemande" value="<?= e($date) ?>">
                <label for="debut" class="form-label">Horaire disponible</label>
                <select id="debut" name="debut" class="form-select mb-3" required>
                    <option value="">Choisir un horaire</option>
                    <?php foreach ($creneaux as $creneau): ?>
                        <option value="<?= e($creneau['debut']) ?>" <?= $this->champ($donnees, 'debut') === $creneau['debut'] ? 'selected' : '' ?>><?= e($creneau['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="nom" class="form-label">Nom et prénom</label>
                <input class="form-control mb-3" id="nom" name="nom" maxlength="120" autocomplete="name" value="<?= e($this->champ($donnees, 'nom')) ?>" required>
                <label for="email" class="form-label">E-mail</label>
                <input class="form-control mb-3" id="email" name="email" type="email" maxlength="254" autocomplete="email" value="<?= e($this->champ($donnees, 'email')) ?>" required>
                <label for="telephone" class="form-label">Téléphone</label>
                <input class="form-control mb-3" id="telephone" name="telephone" type="tel" maxlength="30" autocomplete="tel" value="<?= e($this->champ($donnees, 'telephone')) ?>" required>
                <label for="details" class="form-label">Votre projet (facultatif)</label>
                <textarea class="form-control mb-3" id="details" name="details" rows="4" maxlength="2000"><?= e($this->champ($donnees, 'details')) ?></textarea>
                <button class="btn btn-primary" id="envoyerReservation" <?= $creneaux === [] ? 'disabled' : '' ?>>Envoyer ma demande</button>
                <p class="small text-body-secondary mt-3 mb-0">Un lien personnel vous permettra de suivre la réponse, sans créer de compte.</p>
            </form>
        </div>
        <?php
        $this->afficherPage('Réserver une séance');
    }

    public function planning(array $disponibilites, array $blocages, array $reservations, array $erreurs): void
    {
        ob_start();
        require __DIR__ . '/../../Commun/templates/espace.php';
        ?>
        <p class="surtitre">Espace photographe</p>
        <h1 class="mb-3">Mon planning</h1>
        <p>Ouvrez vos horaires, puis bloquez vos absences. Une réservation acceptée occupe toute la durée du pack.</p>
        <?php require __DIR__ . '/../../Commun/templates/erreurs.php'; ?>
        <div class="row g-4 mb-4">
            <?php foreach (['ajouter_disponibilite' => 'Ouvrir une disponibilité', 'bloquer' => 'Bloquer une période'] as $route => $titre): ?>
                <div class="col-lg-6">
                    <form method="post" action="index.php?module=reservation&amp;route=<?= e($route) ?>" class="card p-4 h-100">
                        <h2 class="h4"><?= e($titre) ?></h2>
                        <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                        <label for="date-<?= e($route) ?>" class="form-label">Date</label>
                        <input class="form-control mb-3" id="date-<?= e($route) ?>" type="date" name="date" min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d', strtotime('+180 days')) ?>" required>
                        <div class="row g-3 mb-3">
                            <div class="col-6"><label class="form-label" for="debut-<?= e($route) ?>">Début</label><input class="form-control" id="debut-<?= e($route) ?>" type="time" name="debut" step="1800" value="09:00" required></div>
                            <div class="col-6"><label class="form-label" for="fin-<?= e($route) ?>">Fin</label><input class="form-control" id="fin-<?= e($route) ?>" type="time" name="fin" step="1800" value="18:00" required></div>
                        </div>
                        <?php if ($route === 'bloquer'): ?>
                            <label for="motif" class="form-label">Motif privé (facultatif)</label>
                            <input class="form-control mb-3" id="motif" name="motif" maxlength="160">
                        <?php endif; ?>
                        <button class="btn btn-primary mt-auto">Enregistrer</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="row g-4">
            <?php foreach (['disponibilite' => $disponibilites, 'blocage' => $blocages] as $type => $periodes): ?>
                <section class="col-lg-6">
                    <h2 class="h4"><?= $type === 'disponibilite' ? 'Plages ouvertes à venir' : 'Périodes bloquées à venir' ?></h2>
                    <?php if ($periodes === []): ?><p>Aucune période enregistrée.</p><?php endif; ?>
                    <ul class="list-group mb-4">
                        <?php foreach ($periodes as $periode): ?>
                            <li class="list-group-item p-3">
                                <p class="mb-1"><?= e(dateFr($periode['debut'])) ?> → <?= e(dateFr($periode['fin'])) ?></p>
                                <?php if (!empty($periode['motif'])): ?><p class="small texte-multiligne"><?= e($periode['motif']) ?></p><?php endif; ?>
                                <form method="post" action="index.php?module=reservation&amp;route=<?= $type === 'disponibilite' ? 'supprimer_disponibilite' : 'debloquer' ?>">
                                    <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $periode['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger">Supprimer cette période</button>
                                </form>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endforeach; ?>
        </div>
        <h2 class="h4">Séances acceptées</h2>
        <?php $this->tableDemandes($reservations); ?>
        <?php
        $this->afficherPage('Mon planning');
    }

    private function tableDemandes(array $reservations): void
    {
        if ($reservations === []) {
            echo '<p>Aucune réservation pour le moment.</p>';
            return;
        }
        ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Client</th><th>Séance</th><th>Début</th><th>Statut</th><th>Détail</th></tr></thead>
                <tbody>
                    <?php foreach ($reservations as $reservation): ?>
                        <tr>
                            <td><?= e($reservation['nom']) ?></td>
                            <td><?= e($reservation['nom_pack_convenu']) ?></td>
                            <td><?= e(dateFr($reservation['debut'])) ?></td>
                            <td><?= e(statut($reservation['statut'])) ?></td>
                            <td><a class="btn btn-sm btn-outline-primary" href="index.php?module=reservation&amp;route=detail&amp;id=<?= (int) $reservation['id'] ?>">Ouvrir<span class="visually-hidden"> la demande de <?= e($reservation['nom']) ?></span></a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    public function gerer(array $reservations, string $filtre): void
    {
        ob_start();
        require __DIR__ . '/../../Commun/templates/espace.php';
        ?>
        <h1 class="mb-4">Mes demandes</h1>
        <form method="get" class="row g-3 align-items-end mb-4">
            <input type="hidden" name="module" value="reservation">
            <input type="hidden" name="route" value="gerer">
            <div class="col-sm-6"><label class="form-label" for="statut">Statut</label><select class="form-select" name="statut" id="statut">
                <?php foreach (['' => 'Toutes les demandes', 'en_attente' => 'En attente', 'acceptee' => 'Acceptées', 'refusee' => 'Refusées'] as $valeur => $libelle): ?>
                    <option value="<?= e($valeur) ?>" <?= $filtre === $valeur ? 'selected' : '' ?>><?= e($libelle) ?></option>
                <?php endforeach; ?>
            </select></div>
            <div class="col-sm-3"><button class="btn btn-outline-primary">Filtrer</button></div>
        </form>
        <?php
        $this->tableDemandes($reservations);
        $this->afficherPage('Mes demandes');
    }

    public function detail(array $reservation, array $erreurs = []): void
    {
        ob_start();
        require __DIR__ . '/../../Commun/templates/espace.php';
        ?>
        <div class="panneau-etroit">
            <h1>Demande n°<?= (int) $reservation['id'] ?></h1>
            <?php require __DIR__ . '/../../Commun/templates/erreurs.php'; ?>
            <div class="card p-4 my-4">
                <p class="surtitre"><?= e(statut($reservation['statut'])) ?></p>
                <h2 class="h4"><?= e($reservation['nom_pack_convenu']) ?></h2>
                <p><?= e(dateFr($reservation['debut'])) ?> → <?= e(dateFr($reservation['fin'])) ?></p>
                <p><?= e(prix((int) $reservation['prix_convenu_centimes'])) ?> · <?= e(duree((int) $reservation['duree_convenue_minutes'])) ?> convenus lors de la demande</p>
                <hr>
                <h3 class="h5">Coordonnées du client</h3>
                <p class="texte-multiligne"><?= e($reservation['nom']) ?><br><?= e($reservation['email']) ?><br><?= e($reservation['telephone']) ?></p>
                <p class="texte-multiligne"><?= e($reservation['details']) ?></p>
                <?php if ($reservation['statut'] === 'en_attente'): ?>
                    <form method="post" action="index.php?module=reservation&amp;route=decider" class="d-flex gap-3 flex-wrap">
                        <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                        <input type="hidden" name="id" value="<?= (int) $reservation['id'] ?>">
                        <button class="btn btn-primary" name="decision" value="acceptee">Accepter la demande</button>
                        <button class="btn btn-outline-danger" name="decision" value="refusee">Refuser la demande</button>
                    </form>
                    <p class="small text-body-secondary mt-3 mb-0">Le planning sera vérifié à nouveau au moment de l’acceptation.</p>
                <?php endif; ?>
            </div>
            <a href="index.php?module=reservation&amp;route=gerer">Retour aux demandes</a>
        </div>
        <?php
        $this->afficherPage('Détail de la demande');
    }
}
