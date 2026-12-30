<?php
namespace App\Core;

use Throwable;

abstract class Controller
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    protected function vue(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
    {
        $fichierVue = RACINE . '/app/Views/' . $gabarit . '.php';
        if (!is_file($fichierVue)) {
            throw new \RuntimeException('Vue introuvable.');
        }

        $cheminActuel = $this->request->chemin();
        $pageActive = match (true) {
            $cheminActuel === '/' => 'accueil',
            $cheminActuel === '/equipements' || str_starts_with($cheminActuel, '/equipements/') => 'equipements',
            $cheminActuel === '/prets/nouveau' => 'pret',
            default => '',
        };

        extract($donnees, EXTR_SKIP);
        ob_start();
        try {
            require $fichierVue;
            $contenu = ob_get_clean();
        } catch (Throwable $exception) {
            ob_end_clean();
            throw $exception;
        }

        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $destination, int $code = 302): never
    {
        header('Location: ' . $destination, true, $code);
        exit;
    }

    protected function json(mixed $donnees, int $code = 200): never
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        exit;
    }

    public function erreur(int $code, string $message): never
    {
        http_response_code($code);
        $titre = match ($code) {
            404 => 'Page introuvable',
            405 => 'Méthode non autorisée',
            default => 'Erreur',
        };
        $this->vue('erreur', compact('code', 'message'), $titre);
        exit;
    }

}
