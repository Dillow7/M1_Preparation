<?php
namespace App\Repositories;

interface EquipementRepository
{
    public function trouver(int $id): array|false;

    public function tous(string $recherche = ''): array;

    public function page(
        string $recherche = '',
        string $etat = '',
        string $tri = 'reference',
        string $direction = 'ASC',
        int $page = 1
    ): array;

    public function disponibles(): array;

    public function estDisponible(int $id): bool;

    public function decompte(): array;
}
