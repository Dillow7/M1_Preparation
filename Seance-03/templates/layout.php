<?php
$cheminActuel = chemin_courant();
$pageActive = match (true) {
    $cheminActuel === '/' => 'accueil',
    $cheminActuel === '/equipements' || str_starts_with($cheminActuel, '/equipements/') => 'equipements',
    $cheminActuel === '/prets/nouveau' => 'pret',
    default => '',
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre ?? NOM_APPLICATION) ?></title>
    <link href="<?= e(url('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css')) ?>" rel="stylesheet">
    <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="<?= e(url('/')) ?>"><?= e(NOM_APPLICATION) ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigationPrincipale" aria-controls="navigationPrincipale" aria-expanded="false" aria-label="Afficher ou masquer la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navigationPrincipale">
                <ul class="navbar-nav ms-auto align-items-md-center gap-md-2">
                    <li class="nav-item"><a class="nav-link<?= ($pageActive ?? '') === 'accueil' ? ' active' : '' ?>" href="<?= e(url('/')) ?>"<?= ($pageActive ?? '') === 'accueil' ? ' aria-current="page"' : '' ?>>Accueil</a></li>
                    <li class="nav-item"><a class="nav-link<?= ($pageActive ?? '') === 'equipements' ? ' active' : '' ?>" href="<?= e(url('/equipements')) ?>"<?= ($pageActive ?? '') === 'equipements' ? ' aria-current="page"' : '' ?>>Équipements</a></li>
                    <li class="nav-item"><a class="btn btn-light text-primary mt-2 mt-md-0<?= ($pageActive ?? '') === 'pret' ? ' active' : '' ?>" href="<?= e(url('/prets/nouveau')) ?>"<?= ($pageActive ?? '') === 'pret' ? ' aria-current="page"' : '' ?>>Nouveau prêt</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <?php if (($messageFlash = prendre_flash()) !== null): ?>
        <div class="container mt-3">
            <div class="alert alert-success" role="status"><?= e($messageFlash) ?></div>
        </div>
    <?php endif; ?>

    <?= $contenu ?>

    <footer class="border-top py-3 mt-4">
        <div class="container text-center"><p class="small text-body-secondary mb-0">© <?= date('Y') ?> ITUniversity</p></div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
