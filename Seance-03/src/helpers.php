<?php
function e(string|int|float|null $texte): string
{
    return htmlspecialchars((string) ($texte ?? ''), ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'success',
        'Prêté' => 'warning',
        'En panne' => 'danger',
        default => 'secondary',
    };
}

function url(string $chemin, array $parametres = []): string
{
    return $chemin . ($parametres === [] ? '' : '?' . http_build_query($parametres));
}

function vue(string $gabarit, array $donnees, string $titre): void
{
    $fichierVue = RACINE . '/templates/' . $gabarit . '.php';
    if (!is_file($fichierVue)) {
        throw new RuntimeException('Gabarit introuvable.');
    }

    extract($donnees, EXTR_SKIP);
    ob_start();
    try {
        require $fichierVue;
        $contenu = ob_get_clean();
    } catch (Throwable $exception) {
        ob_end_clean();
        throw $exception;
    }

    require RACINE . '/templates/layout.php';
}

function deposer_flash(string $message): void
{
    $_SESSION['message_flash'] = $message;
}

function prendre_flash(): ?string
{
    $message = $_SESSION['message_flash'] ?? null;
    unset($_SESSION['message_flash']);
    return is_string($message) ? $message : null;
}

function rediriger(string $destination, int $code = 303): never
{
    header('Location: ' . $destination, true, $code);
    exit;
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    $titre = match ($code) {
        404 => 'Page introuvable',
        405 => 'Méthode non autorisée',
        default => 'Erreur',
    };
    vue('erreur', compact('code', 'message'), $titre);
    exit;
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}
