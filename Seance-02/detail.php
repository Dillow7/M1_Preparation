<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = $_GET['id'] ?? null;

$stmt = $pdo->prepare("SELECT * FROM equipements WHERE id = :id");
$stmt->execute(['id' => $id]);

$equipement = $stmt->fetch(PDO::FETCH_ASSOC);

$reference = $equipement['reference'] ?? '';
$designation = $equipement['designation'] ?? '';
$etat = $equipement['etat'] ?? '';

$stmt = $pdo->prepare(
    "SELECT *
     FROM prets 
     WHERE equipement_id = :equipement_id
     ORDER BY date_sortie ASC"
);
$stmt->execute(['equipement_id' => $id]);
$historiquePrets = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare(
    "SELECT date_retour_prevue
    FROM prets
    WHERE equipement_id = :equipement_id
    AND date_retour_effective IS NULL
    ORDER BY date_sortie DESC
    LIMIT 1"
);

$stmt->execute(['equipement_id' => $id]);
$dernierPret = $stmt->fetch(PDO::FETCH_ASSOC);

$titre = "Détail de l'équipement | Prêt de matériel";
$pageActive = 'equipements';
require __DIR__ . '/inc/header.php';
?>

    <main class="container py-5">
        <p class="mb-4"><a href="liste.php" class="link-primary">← Retour à la liste</a></p>
        <section class="card shadow-sm mb-4" aria-labelledby="equipementTitre">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between gap-2">
                <?php if ($equipement): ?>
                    <div>
                       <h1 class="h2" id="equipementTitre"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
                    </div>
                    <?php
                        $badgeClass = match ($equipement['etat']) {
                            'Disponible' => 'success',
                            'Prêté' => 'warning',
                            'En panne' => 'danger',
                            default => 'secondary',
                        };
                    ?>
                    <span class="badge text-bg-<?= $badgeClass ?> align-self-sm-start"><?= e($etat) ?></span>
                <?php else: ?>
                    <p>Équipement non trouvé.</p>
                <?php endif; ?>
                </div>
                <?php if ($etat === 'Disponible'): ?>
                    <a class="btn btn-primary mt-4"
                    href="formulaire.php?equipement=<?= e($equipement['id']) ?>">
                        Emprunter
                    </a>
                <?php else: ?>
                    <?php if (!empty($dernierPret['date_retour_effective'])): ?>
                        <p class="mt-4">
                            Dernier retour effectué le
                            <?= e($dernierPret['date_retour_effective']) ?>
                        </p>
                    <?php else: ?>
                        <p class="mt-4">Équipement actuellement indisponible.</p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </section>

        <section aria-labelledby="historiqueTitre">
            <h2 class="h4 mb-3" id="historiqueTitre">Historique des prêts</h2>
            
            <ul class="list-group">
                <?php foreach ($historiquePrets as $pret): ?>
                    <li class="list-group-item d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                        <span>
                            <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
                            <?php if ($pret['date_retour_effective'] !== null): ?>
                                <span class="text-body-secondary">(retourné le <?= e($pret['date_retour_effective']) ?>)</span>
                            <?php endif; ?>
                        </span>
                        <?php if ($pret['date_retour_effective'] === null): ?>
                            <form method="post" action="retour.php" class="m-0">
                                <input type="hidden" name="pret_id" value="<?= (int) $pret['id'] ?>">
                                <button class="btn btn-sm btn-success" type="submit">Enregistrer le retour</button>
                            </form>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
