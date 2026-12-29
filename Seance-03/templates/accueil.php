<main class="container py-5">
    <div class="row justify-content-center">
        <section class="col-lg-9 text-center py-4">
            <p class="text-primary fw-semibold text-uppercase mb-2">ITUniversity</p>
            <h1 class="display-5 fw-bold">Bienvenue au prêt de matériel</h1>
            <p class="lead text-body-secondary mt-3">Consultez les équipements disponibles ou enregistrez une nouvelle demande de prêt.</p>
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-2 mt-4">
                <a class="btn btn-primary btn-lg" href="<?= e(url('/equipements')) ?>">Consulter les équipements</a>
                <a class="btn btn-outline-primary btn-lg" href="<?= e(url('/prets/nouveau')) ?>">Faire une demande de prêt</a>
            </div>
        </section>
    </div>

    <section aria-labelledby="etatEquipementsTitre" class="mt-4">
        <h2 class="h4 text-center mb-3" id="etatEquipementsTitre">État du parc</h2>
        <div class="row g-3 justify-content-center">
            <?php foreach ($compteurs as $libelle => $nombre): ?>
                <div class="col-12 col-sm-6 col-lg-4">
                    <article class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <span class="badge text-bg-<?= e(classe_etat($libelle)) ?> mb-2"><?= e($libelle) ?></span>
                            <p class="display-6 fw-semibold mb-0"><?= (int) $nombre ?></p>
                            <p class="text-body-secondary mb-0">équipement<?= $nombre === 1 ? '' : 's' ?></p>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>
