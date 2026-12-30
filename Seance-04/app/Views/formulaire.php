<main class="container py-5">
    <div class="row justify-content-center">
        <section class="col-lg-8" aria-labelledby="formTitre">
            <h1 class="h2 mb-4" id="formTitre">Nouveau prêt</h1>

            <?php if ($erreurs !== []): ?>
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        <?php foreach ($erreurs as $message): ?>
                            <li><?= e($message) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= e(url('/prets/nouveau')) ?>" method="post">
                <div class="mb-3">
                    <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
                    <input class="form-control" type="text" id="emprunteur" name="emprunteur" value="<?= e($formulaire['emprunteur']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">E-mail</label>
                    <input class="form-control" type="email" id="email" name="email" value="<?= e($formulaire['email']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="equipement">Équipement</label>
                    <select class="form-select" id="equipement" name="equipement" required>
                        <option value="">Choisir un équipement</option>
                        <?php foreach ($equipements as $equipement): ?>
                            <option value="<?= (int) $equipement['id'] ?>" <?= (string) $equipement['id'] === (string) $formulaire['equipement'] ? 'selected' : '' ?>>
                                <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($equipements === []): ?><div class="form-text">Aucun équipement n'est actuellement disponible.</div><?php endif; ?>
                </div>
                <div class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label" for="date_sortie">Date de sortie</label>
                        <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($formulaire['date_sortie']) ?>" required>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label" for="date_retour">Retour prévu</label>
                        <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($formulaire['date_retour']) ?>" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="remarques">Remarques</label>
                    <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($formulaire['remarques']) ?></textarea>
                </div>
                <button class="btn btn-primary w-100" type="submit">Enregistrer le prêt</button>
            </form>
        </section>
    </div>
</main>
