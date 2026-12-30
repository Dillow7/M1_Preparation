<?php
namespace App\Repositories;

class MemoryEquipementRepository implements EquipementRepository
{
    /** @param list<array<string, mixed>> $equipements */
    public function __construct(private array $equipements)
    {
    }

    public function trouver(int $id): array|false
    {
        foreach ($this->equipements as $equipement) {
            if ((int) $equipement['id'] === $id) {
                return $equipement;
            }
        }
        return false;
    }

    public function tous(string $recherche = ''): array
    {
        $recherche = trim($recherche);
        $equipements = array_filter($this->equipements, static function (array $equipement) use ($recherche): bool {
            return $recherche === '' || stripos((string) $equipement['designation'], $recherche) !== false;
        });
        usort($equipements, static fn (array $a, array $b): int => strnatcasecmp((string) $a['reference'], (string) $b['reference']));
        return array_values($equipements);
    }

    public function page(
        string $recherche = '',
        string $etat = '',
        string $tri = 'reference',
        string $direction = 'ASC',
        int $page = 1
    ): array {
        $lignes = $this->tous($recherche);
        if (in_array($etat, ['Disponible', 'Prêté', 'En panne'], true)) {
            $lignes = array_values(array_filter($lignes, static fn (array $item): bool => $item['etat'] === $etat));
        }
        if (!in_array($tri, ['reference', 'designation', 'etat'], true)) {
            $tri = 'reference';
        }
        $sens = strtoupper($direction) === 'DESC' ? -1 : 1;
        usort($lignes, static fn (array $a, array $b): int => $sens * strnatcasecmp((string) $a[$tri], (string) $b[$tri]));

        $total = count($lignes);
        $parPage = 10;
        $totalPages = max(1, (int) ceil($total / $parPage));
        $page = min($totalPages, max(1, $page));
        return [
            'equipements' => array_slice($lignes, ($page - 1) * $parPage, $parPage),
            'page' => $page,
            'total' => $total,
            'totalPages' => $totalPages,
        ];
    }

    public function disponibles(): array
    {
        return array_values(array_filter(
            $this->equipements,
            static fn (array $equipement): bool => $equipement['etat'] === 'Disponible'
        ));
    }

    public function estDisponible(int $id): bool
    {
        $equipement = $this->trouver($id);
        return $equipement !== false && $equipement['etat'] === 'Disponible';
    }

    public function decompte(): array
    {
        $compteurs = ['Disponible' => 0, 'Prêté' => 0, 'En panne' => 0];
        foreach ($this->equipements as $equipement) {
            if (array_key_exists($equipement['etat'], $compteurs)) {
                $compteurs[$equipement['etat']]++;
            }
        }
        return $compteurs;
    }
}
