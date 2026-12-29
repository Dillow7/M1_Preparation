<main class="container py-5">
    <p class="mb-4"><a href="<?= e(url('/equipements')) ?>" class="link-primary">← Retour à la liste</a></p>

    <section class="card shadow-sm mb-4" aria-labelledby="equipementTitre">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between gap-2">
                <h1 class="h2" id="equipementTitre"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
                <span class="badge text-bg-<?= e(classe_etat($equipement['etat'])) ?> align-self-sm-start"><?= e($equipement['etat']) ?></span>
            </div>
            <?php if ($equipement['etat'] === 'Disponible'): ?>
                <a class="btn btn-primary mt-4" href="<?= e(url('/prets/nouveau', ['equipement' => $equipement['id']])) ?>">Emprunter</a>
            <?php else: ?>
                <p class="mt-4 mb-0">Équipement actuellement indisponible.</p>
            <?php endif; ?>
        </div>
    </section>

    <section aria-labelledby="historiqueTitre">
        <h2 class="h4 mb-3" id="historiqueTitre">Historique des prêts</h2>
        <?php if ($historiquePrets === []): ?>
            <p class="text-body-secondary">Aucun prêt enregistré pour cet équipement.</p>
        <?php else: ?>
            <ul class="list-group">
                <?php foreach ($historiquePrets as $pret): ?>
                    <li class="list-group-item d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                        <span>
                            <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
                            <?php if ($pret['date_retour_effective'] !== null): ?>
                                <span class="text-body-secondary">(retourné le <?= e($pret['date_retour_effective']) ?>)</span>
                            <?php else: ?>
                                <span class="badge text-bg-warning">Prêt en cours</span>
                            <?php endif; ?>
                        </span>
                        <?php if ($pret['date_retour_effective'] === null): ?>
                            <form method="post" action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>" class="m-0">
                                <button class="btn btn-sm btn-success" type="submit">Enregistrer le retour</button>
                            </form>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</main>
