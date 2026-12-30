<?php
namespace App\Models;

use App\Repositories\EquipementRepository;

class Equipement
{
    public function __construct(private EquipementRepository $repository)
    {
    }

    public function trouver(int $id): array|false
    {
        return $this->repository->trouver($id);
    }

    public function tous(string $recherche = ''): array
    {
        return $this->repository->tous($recherche);
    }

    public function page(
        string $recherche = '',
        string $etat = '',
        string $tri = 'reference',
        string $direction = 'ASC',
        int $page = 1
    ): array {
        return $this->repository->page($recherche, $etat, $tri, $direction, $page);
    }

    public function disponibles(): array
    {
        return $this->repository->disponibles();
    }

    public function estDisponible(int $id): bool
    {
        return $this->repository->estDisponible($id);
    }

    public function decompte(): array
    {
        return $this->repository->decompte();
    }
}
