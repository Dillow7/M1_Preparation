<?php
function repartir(string $methode, string $chemin, array $routes): void
{
    $chemin_connu = false;

    foreach ($routes as [$methode_route, $chemin_route, $nomAction]) {
        $nomsParametres = [];
        $segments = preg_split('/(\{[a-zA-Z_][a-zA-Z0-9_]*\})/', $chemin_route, -1, PREG_SPLIT_DELIM_CAPTURE);
        $motif = '';
        foreach ($segments as $segment) {
            if (preg_match('/^\{([a-zA-Z_][a-zA-Z0-9_]*)\}$/', $segment, $parametre) === 1) {
                $nomsParametres[] = $parametre[1];
                $motif .= '([0-9]+)';
            } else {
                $motif .= preg_quote($segment, '#');
            }
        }

        if (preg_match('#^' . $motif . '$#', $chemin, $trouve) !== 1) {
            continue;
        }
        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        array_shift($trouve);
        $arguments = [];
        foreach ($nomsParametres as $index => $nomParametre) {
            $arguments[$nomParametre] = (int) $trouve[$index];
        }

        $nomAction(...$arguments);
        return;
    }

    if ($chemin_connu) {
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(404, 'Page introuvable.');
}
