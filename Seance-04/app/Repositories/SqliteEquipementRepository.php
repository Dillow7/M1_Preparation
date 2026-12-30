<?php
namespace App\Repositories;

use App\Core\Database;
use PDO;

class SqliteEquipementRepository implements EquipementRepository
{
    public function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function tous(string $recherche = ''): array
    {
        $recherche = trim($recherche);
        if ($recherche === '') {
            return Database::connexion()->query(
                'SELECT * FROM equipements ORDER BY reference'
            )->fetchAll();
        }

        $stmt = Database::connexion()->prepare(
            'SELECT * FROM equipements
             WHERE designation LIKE :recherche
             ORDER BY reference'
        );
        $stmt->execute([':recherche' => '%' . $recherche . '%']);
        return $stmt->fetchAll();
    }

    public function page(
        string $recherche = '',
        string $etat = '',
        string $tri = 'reference',
        string $direction = 'ASC',
        int $page = 1
    ): array {
        $colonnes = ['reference' => 'reference', 'designation' => 'designation', 'etat' => 'etat'];
        $etats = ['Disponible', 'Prêté', 'En panne'];
        $tri = array_key_exists($tri, $colonnes) ? $tri : 'reference';
        $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';
        $etat = in_array($etat, $etats, true) ? $etat : '';
        $recherche = trim($recherche);

        $conditions = [];
        $params = [];
        if ($recherche !== '') {
            $conditions[] = 'designation LIKE :recherche';
            $params[':recherche'] = '%' . $recherche . '%';
        }
        if ($etat !== '') {
            $conditions[] = 'etat = :etat';
            $params[':etat'] = $etat;
        }
        $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

        $pdo = Database::connexion();
        $compte = $pdo->prepare('SELECT COUNT(*) FROM equipements' . $where);
        $compte->execute($params);
        $total = (int) $compte->fetchColumn();
        $parPage = 10;
        $totalPages = max(1, (int) ceil($total / $parPage));
        $page = min($totalPages, max(1, $page));

        $stmt = $pdo->prepare(
            'SELECT * FROM equipements' . $where
            . ' ORDER BY ' . $colonnes[$tri] . ' ' . $direction
            . ' LIMIT :limite OFFSET :decalage'
        );
        foreach ($params as $nom => $valeur) {
            $stmt->bindValue($nom, $valeur, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limite', $parPage, PDO::PARAM_INT);
        $stmt->bindValue(':decalage', ($page - 1) * $parPage, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'equipements' => $stmt->fetchAll(),
            'page' => $page,
            'total' => $total,
            'totalPages' => $totalPages,
        ];
    }

    public function disponibles(): array
    {
        $stmt = Database::connexion()->prepare(
            "SELECT * FROM equipements WHERE etat = :etat ORDER BY reference"
        );
        $stmt->execute([':etat' => 'Disponible']);
        return $stmt->fetchAll();
    }

    public function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare(
            "SELECT 1 FROM equipements WHERE id = :id AND etat = :etat"
        );
        $stmt->execute([':id' => $id, ':etat' => 'Disponible']);
        return $stmt->fetchColumn() !== false;
    }

    public function decompte(): array
    {
        $decomptes = ['Disponible' => 0, 'Prêté' => 0, 'En panne' => 0];
        $stmt = Database::connexion()->query(
            'SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat'
        );
        foreach ($stmt->fetchAll() as $ligne) {
            $decomptes[$ligne['etat']] = (int) $ligne['nombre'];
        }
        return $decomptes;
    }
}
