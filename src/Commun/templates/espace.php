<nav class="d-flex flex-wrap gap-2 mb-4" aria-label="Espace photographe">
    <a class="btn btn-outline-dark btn-sm" href="index.php?module=utilisateur&route=espace">Vue d’ensemble</a>
    <?php if (is_file(__DIR__ . '/../../Catalogue/CatalogueAjaxRouter.php')): ?>
        <a class="btn btn-outline-dark btn-sm" href="index.php?module=catalogue&route=profil">Mon profil et mes photos</a>
    <?php endif; ?>
    <?php if (is_file(__DIR__ . '/../../DetailPack/Model/Pack.php')): ?>
        <a class="btn btn-outline-dark btn-sm" href="index.php?module=detail&route=gerer">Mes packs</a>
    <?php endif; ?>
    <?php if (is_file(__DIR__ . '/../../Reservation/ReservationAjaxRouter.php')): ?>
        <a class="btn btn-outline-dark btn-sm" href="index.php?module=reservation&route=planning">Mon planning</a>
        <a class="btn btn-outline-dark btn-sm" href="index.php?module=reservation&route=gerer">Mes demandes</a>
    <?php endif; ?>
    <a class="btn btn-outline-dark btn-sm" href="index.php?module=utilisateur&route=courriers">E-mails de démonstration</a>
    <form method="post" action="index.php?module=utilisateur&route=deconnecter" class="ms-sm-auto">
        <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
        <button class="btn btn-outline-secondary btn-sm" type="submit">Se déconnecter</button>
    </form>
</nav>
