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

