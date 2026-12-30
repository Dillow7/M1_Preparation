<?php
namespace App\Core;

use DateTimeImmutable;

class Validateur
{
    /**
     * @param array<string, mixed> $valeurs
     * @param array<string, array<string, string>> $regles Règles et messages par champ
     * @return list<string>
     */
    public static function valider(array $valeurs, array $regles): array
    {
        $erreurs = [];

        foreach ($regles as $champ => $reglesChamp) {
            $valeur = $valeurs[$champ] ?? '';
            $texte = is_scalar($valeur) ? trim((string) $valeur) : '';

            foreach ($reglesChamp as $regle => $message) {
                $valide = match ($regle) {
                    'obligatoire' => $texte !== '',
                    'email' => $texte === '' || filter_var($texte, FILTER_VALIDATE_EMAIL) !== false,
                    'date' => $texte === '' || self::dateValide($texte),
                    default => throw new \InvalidArgumentException('Règle de validation inconnue : ' . $regle),
                };

                if (!$valide) {
                    $erreurs[] = $message;
                }
            }
        }

        return $erreurs;
    }

    public static function dateValide(string $valeur): bool
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $valeur);
        $diagnostic = DateTimeImmutable::getLastErrors();

        return $date !== false
            && $date->format('Y-m-d') === $valeur
            && ($diagnostic === false || ($diagnostic['warning_count'] === 0 && $diagnostic['error_count'] === 0));
    }
}
