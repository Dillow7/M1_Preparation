<main class="container py-5">
    <h1 class="h2 mb-4">Équipements</h1>
    <form class="mb-4" method="get" action="<?= e(url('/equipements')) ?>">
        <label class="form-label" for="q">Rechercher par désignation et/ou état</label>
        <div class="row g-2">
            <div class="col-md">
                <input class="form-control" type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Ex. caméra">
            </div>
            <div class="col-md">
                <select class="form-select" name="etat" aria-label="Filtrer par état">
                    <option value="">Tous les états</option>
                    <?php foreach ($etats as $optionEtat): ?>
                        <option value="<?= e($optionEtat) ?>" <?= $etat === $optionEtat ? 'selected' : '' ?>><?= e($optionEtat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-auto">
                <button class="btn btn-primary" type="submit">Rechercher</button>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <?php foreach (['reference' => 'Référence', 'designation' => 'Désignation', 'etat' => 'État'] as $colonne => $libelle): ?>
                        <th scope="col" aria-sort="<?= $tri === $colonne ? ($direction === 'ASC' ? 'ascending' : 'descending') : 'none' ?>">
                            <a class="link-body-emphasis" href="<?= e($sortUrls[$colonne]) ?>">
                                <?= e($libelle) ?><?= $tri === $colonne ? ($direction === 'ASC' ? ' ▲' : ' ▼') : '' ?>
                            </a>
                        </th>
                    <?php endforeach; ?>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($equipements === []): ?>
                    <tr><td colspan="4">Aucun équipement ne correspond à cette recherche.</td></tr>
                <?php endif; ?>
                <?php foreach ($equipements as $equipement): ?>
                    <tr>
                        <td><?= e($equipement['reference']) ?></td>
                        <td><?= e($equipement['designation']) ?></td>
                        <td><span class="badge text-bg-<?= e(classe_etat($equipement['etat'])) ?>"><?= e($equipement['etat']) ?></span></td>
                        <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . (int) $equipement['id'])) ?>">Voir</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mt-3">
        <p class="mb-0 text-body-secondary"><?= (int) $total ?> résultat<?= $total === 1 ? '' : 's' ?> · Page <?= (int) $page ?> sur <?= (int) $totalPages ?></p>
        <nav aria-label="Pagination des équipements">
            <ul class="pagination mb-0">
                <li class="page-item<?= $page <= 1 ? ' disabled' : '' ?>">
                    <?php if ($page <= 1): ?><span class="page-link">Précédent</span><?php else: ?><a class="page-link" href="<?= e($pageUrls['precedent']) ?>">Précédent</a><?php endif; ?>
                </li>
                <li class="page-item<?= $page >= $totalPages ? ' disabled' : '' ?>">
                    <?php if ($page >= $totalPages): ?><span class="page-link">Suivant</span><?php else: ?><a class="page-link" href="<?= e($pageUrls['suivant']) ?>">Suivant</a><?php endif; ?>
                </li>
            </ul>
        </nav>
    </div>
</main>
