<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$q = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$etats = ['Disponible', 'Prêté', 'En panne'];
$etat = isset($_GET['etat']) && is_string($_GET['etat']) && in_array($_GET['etat'], $etats, true)
  ? $_GET['etat']
  : '';

$conditions = [];
$params = [];
if ($q !== '') {
  $conditions[] = 'designation LIKE :q';
  $params['q'] = '%' . $q . '%';
}
if ($etat !== '') {
  $conditions[] = 'etat = :etat';
  $params['etat'] = $etat;
}

$whereSql = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);
$sortColumns = [
  'reference' => 'reference',
  'designation' => 'designation',
  'etat' => 'etat',
];
$requestedSort = isset($_GET['sort']) && is_string($_GET['sort']) ? $_GET['sort'] : 'reference';
$sort = array_key_exists($requestedSort, $sortColumns) ? $requestedSort : 'reference';
$direction = isset($_GET['dir']) && is_string($_GET['dir']) && strtolower($_GET['dir']) === 'desc'
  ? 'DESC'
  : 'ASC';

$perPage = 10;
$countStmt = $pdo->prepare('SELECT COUNT(*) FROM equipements' . $whereSql);
$countStmt->execute($params);
$totalRows = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRows / $perPage));
$requestedPage = isset($_GET['page']) && is_scalar($_GET['page'])
  ? filter_var($_GET['page'], FILTER_VALIDATE_INT)
  : 1;
$page = min($totalPages, max(1, $requestedPage === false ? 1 : $requestedPage));
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare(
  'SELECT * FROM equipements' . $whereSql
  . ' ORDER BY ' . $sortColumns[$sort] . ' ' . $direction
  . ' LIMIT :limit OFFSET :offset'
);
foreach ($params as $name => $value) {
  $stmt->bindValue(':' . $name, $value, PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$equipements = $stmt->fetchAll(PDO::FETCH_ASSOC);

$urlParams = array_filter(
  ['q' => $q, 'etat' => $etat],
  static fn (string $value): bool => $value !== ''
);
$sortUrl = static function (string $column) use ($urlParams, $sort, $direction): string {
  $nextDirection = $column === $sort && $direction === 'ASC' ? 'desc' : 'asc';
  return 'liste.php?' . http_build_query($urlParams + [
    'sort' => $column,
    'dir' => $nextDirection,
    'page' => 1,
  ]);
};
$pageUrl = static fn (int $targetPage): string => 'liste.php?' . http_build_query($urlParams + [
  'sort' => $sort,
  'dir' => strtolower($direction),
  'page' => $targetPage,
]);

$titre = 'Équipements | Prêt de matériel';
$pageActive = 'equipements';
require __DIR__ . '/inc/header.php';
?>

  <main class="container py-5">
    <h1 class="h2 mb-4">Équipements</h1>
    <form class="mb-4" method="get" action="liste.php">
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
          <th scope="col" aria-sort="<?= $sort === 'reference' ? strtolower($direction) . 'ending' : 'none' ?>">
            <a class="link-body-emphasis" href="<?= e($sortUrl('reference')) ?>">Référence<?= $sort === 'reference' ? ($direction === 'ASC' ? ' ▲' : ' ▼') : '' ?></a>
          </th>
          <th scope="col" aria-sort="<?= $sort === 'designation' ? strtolower($direction) . 'ending' : 'none' ?>">
            <a class="link-body-emphasis" href="<?= e($sortUrl('designation')) ?>">Désignation<?= $sort === 'designation' ? ($direction === 'ASC' ? ' ▲' : ' ▼') : '' ?></a>
          </th>
          <th scope="col" aria-sort="<?= $sort === 'etat' ? strtolower($direction) . 'ending' : 'none' ?>">
            <a class="link-body-emphasis" href="<?= e($sortUrl('etat')) ?>">État<?= $sort === 'etat' ? ($direction === 'ASC' ? ' ▲' : ' ▼') : '' ?></a>
          </th>
          <th scope="col">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($equipements === []): ?>
          <tr>
            <td colspan="4">Aucun équipement ne correspond à cette recherche.</td>
          </tr>
        <?php endif; ?>
        <?php foreach ($equipements as $eq): ?>
          <?php
            $badgeClass = match ($eq['etat']) {
                'Disponible' => 'success',
                'Prêté' => 'warning',
                'En panne' => 'danger',
                default => 'secondary',
            };
          ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td><span class="badge text-bg-<?= $badgeClass ?>"><?= e($eq['etat']) ?></span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>

      </table>
    </div>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mt-3">
      <p class="mb-0 text-body-secondary">
        <?= $totalRows ?> résultat<?= $totalRows === 1 ? '' : 's' ?> · Page <?= $page ?> sur <?= $totalPages ?>
      </p>
      <nav aria-label="Pagination des équipements">
        <ul class="pagination mb-0">
          <li class="page-item<?= $page <= 1 ? ' disabled' : '' ?>">
            <?php if ($page <= 1): ?>
              <span class="page-link">Précédent</span>
            <?php else: ?>
              <a class="page-link" href="<?= e($pageUrl($page - 1)) ?>">Précédent</a>
            <?php endif; ?>
          </li>
          <li class="page-item<?= $page >= $totalPages ? ' disabled' : '' ?>">
            <?php if ($page >= $totalPages): ?>
              <span class="page-link">Suivant</span>
            <?php else: ?>
              <a class="page-link" href="<?= e($pageUrl($page + 1)) ?>">Suivant</a>
            <?php endif; ?>
          </li>
        </ul>
      </nav>
    </div>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
