<?php
$titre = $titre ?? 'Prêt de matériel';
$pageActive = $pageActive ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="index.php">Prêt de matériel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigationPrincipale" aria-controls="navigationPrincipale" aria-expanded="false" aria-label="Afficher ou masquer la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navigationPrincipale">
                <ul class="navbar-nav ms-auto align-items-md-center gap-md-2">
                    <li class="nav-item"><a class="nav-link<?= $pageActive === 'accueil' ? ' active' : '' ?>" href="index.php"<?= $pageActive === 'accueil' ? ' aria-current="page"' : '' ?>>Accueil</a></li>
                    <li class="nav-item"><a class="nav-link<?= $pageActive === 'equipements' ? ' active' : '' ?>" href="liste.php"<?= $pageActive === 'equipements' ? ' aria-current="page"' : '' ?>>Équipements</a></li>
                    <li class="nav-item"><a class="btn btn-light text-primary mt-2 mt-md-0<?= $pageActive === 'pret' ? ' active' : '' ?>" href="formulaire.php"<?= $pageActive === 'pret' ? ' aria-current="page"' : '' ?>>Nouveau prêt</a></li>
                </ul>
            </div>
        </div>
    </nav>
