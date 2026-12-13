<?php if ($erreurs !== []): ?>
    <div class="alert alert-danger" role="alert">
        <p class="fw-semibold mb-2">Vérifiez les informations suivantes :</p>
        <ul class="mb-0">
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
