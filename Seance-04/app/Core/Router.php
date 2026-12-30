<?php
namespace App\Core;

class Router
{
    public function __construct(private array $routes)
    {
    }

    public function repartir(Request $request): void
    {
        $cheminConnu = false;

        foreach ($this->routes as [$methodeRoute, $motif, $destination]) {
            if (preg_match($motif, $request->chemin(), $captures) !== 1) {
                continue;
            }
            $cheminConnu = true;
            if ($methodeRoute !== $request->methode()) {
                continue;
            }

            [$classe, $methode] = $destination;
            $controleur = new $classe($request);
            array_shift($captures);
            $parametres = array_map('intval', $captures);
            $controleur->{$methode}(...$parametres);
            return;
        }

        $controleur = new \App\Controller\AccueilController($request);
        if ($cheminConnu) {
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        $controleur->erreur(404, 'Page introuvable.');
    }
}
