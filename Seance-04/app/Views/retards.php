<main class="container py-5">
    <h1 class="h2 mb-4">Prêts en retard</h1>
    <?php if ($prets === []): ?>
        <p class="alert alert-success">Aucun prêt en retard.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Équipement</th>
                        <th scope="col">Emprunteur</th>
                        <th scope="col">Date de sortie</th>
                        <th scope="col">Retour prévu</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prets as $pret): ?>
                        <tr>
                            <td><?= e($pret['reference']) ?> · <?= e($pret['designation']) ?></td>
                            <td><?= e($pret['emprunteur']) ?></td>
                            <td><?= e($pret['date_sortie']) ?></td>
                            <td><span class="text-danger fw-semibold"><?= e($pret['date_retour_prevue']) ?></span></td>
                            <td>
                                <a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . (int) $pret['equipement_id'])) ?>">Voir la fiche</a>
                                <form class="d-inline" method="post" action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>">
                                    <button class="btn btn-sm btn-success" type="submit">Enregistrer le retour</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
