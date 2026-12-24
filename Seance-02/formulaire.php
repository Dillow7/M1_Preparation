<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$equipements = $pdo->query(
    "SELECT * FROM equipements
     WHERE etat = 'Disponible'
     ORDER BY reference"
)->fetchAll(PDO::FETCH_ASSOC);

$equipementSelectionne = $_GET['equipement'] ?? '';
$equipementId = '';

$emprunteur = '';
$email = '';
$date_sortie = '';
$date_retour = '';
$remarques = '';

$erreurs = [];

//POST

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipementId = $_POST['equipement'] ?? '';
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $remarques = trim($_POST['remarques'] ?? '');

}

// Verifier l equipement
if (
    filter_var($equipementId, FILTER_VALIDATE_INT) === false
    || (int) $equipementId <= 0
) {
    $erreurs[] = "Veuillez sélectionner un équipement valide.";
} else {

    $stmt = $pdo->prepare(
        "SELECT id FROM equipements
         WHERE id = :id
         AND etat = 'Disponible'"
    );

    $stmt->execute([
        'id' => $equipementId
    ]);

    if (!$stmt->fetch()) {
        $erreurs[] = "L'équipement sélectionné n'est pas disponible.";
    }
}

if (empty($erreurs)) {

    try {

        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            "UPDATE equipements
             SET etat = 'Prêté'
             WHERE id = :id
             AND etat = 'Disponible'"
        );

        $stmt->execute([
            'id' => $equipementId
        ]);

        if ($stmt->rowCount() !== 1) {
            throw new Exception(
                "L'équipement n'est plus disponible."
            );
        }

        $stmt = $pdo->prepare(
            "INSERT INTO prets (
                emprunteur,
                email,
                equipement_id,
                date_sortie,
                date_retour_prevue,
                remarques
            )VALUES (
                :emprunteur,
                :email,
                :equipement_id,
                :date_sortie,
                :date_retour,
                :remarques
            )"
        );

        $stmt->execute([
            'emprunteur' => $emprunteur,
            'email' => $email,
            'equipement_id' => $equipementId,
            'date_sortie' => $date_sortie,
            'date_retour' => $date_retour,
            'remarques' => $remarques
        ]);

        $pdo->commit();

        header('Location: detail.php?id=' . $equipementId);
        exit;

        } catch (Exception $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erreurs[] = "Erreur technique : " . $e->getMessage();
        }
}

$titre = "Création d'un nouveau prêt";
$pageActive = 'pret';
require __DIR__ . '/inc/header.php';
?>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="h2 mb-4">Nouveau prêt</h1>
                <?php if (!empty($erreurs)) : ?>

                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($erreurs as $erreur) : ?>
                                <li><?= e($erreur) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                <?php endif; ?>
                <form action="" method="post">
                    <div class="mb-3">
                        <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
                        <input class="form-control" type="text" id="emprunteur" name="emprunteur" value="<?= e($emprunteur) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">E-mail</label>
                        <input class="form-control" type="email" id="email" name="email" value="<?= e($email) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="equipement">Équipement</label>
                               
                    <select
                        class="form-select"
                        id="equipement"
                        name="equipement"
                        required
                    >
                    <option value="">Choisir un équipement</option>
                    <?php foreach ($equipements as $eq) : ?>
                        <option
                            value="<?= (int) $eq['id'] ?>"
                            <?= (
                                (string) $eq['id'] === (string) $equipementSelectionne
                                || (
                                    isset($equipementId)
                                    && (string) $eq['id'] === (string) $equipementId
                                )
                            ) ? 'selected' : '' ?>
                        >
                            <?= e($eq['designation']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
         
                    </div>
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label" for="date_sortie">Date de sortie</label>
                            <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($date_sortie) ?>" required>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label" for="date_retour">Retour prévu</label>
                            <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($date_retour) ?>" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="remarques">Remarques</label>
                        <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Enregistrer le prêt</button>
                </form>
            </div>
        </div>
    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>