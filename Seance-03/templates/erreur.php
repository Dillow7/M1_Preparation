<main class="container py-5">
    <section class="mx-auto" style="max-width: 42rem" aria-labelledby="erreurTitre">
        <div class="alert alert-warning" role="alert">
            <h1 class="h3" id="erreurTitre"><?= e($titre) ?> <span class="text-body-secondary">(<?= (int) $code ?>)</span></h1>
            <p class="mb-0"><?= e($message) ?></p>
        </div>
        <a class="btn btn-outline-primary" href="<?= e(url('/')) ?>">Retour à l'accueil</a>
    </section>
</main>
