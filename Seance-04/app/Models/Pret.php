<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Validateur;
use App\Repositories\EquipementRepository;
use App\Repositories\SqliteEquipementRepository;
use DateTimeImmutable;
use DomainException;
use OutOfBoundsException;
use RuntimeException;
use Throwable;

class Pret
{
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets
             WHERE equipement_id = :equipement_id
             ORDER BY date_sortie DESC, id DESC'
        );
        $stmt->execute([':equipement_id' => $id]);

        return $stmt->fetchAll();
    }

    public static function enRetard(): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT prets.*, equipements.reference, equipements.designation
             FROM prets
             INNER JOIN equipements ON equipements.id = prets.equipement_id
             WHERE prets.date_retour_effective IS NULL
               AND prets.date_retour_prevue < :aujourdhui
             ORDER BY prets.date_retour_prevue, equipements.reference'
        );
        $stmt->execute([':aujourdhui' => date('Y-m-d')]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs, ?EquipementRepository $equipements = null): array
    {
        $erreurs = Validateur::valider($valeurs, [
            'emprunteur' => [
                'obligatoire' => 'Le nom de l’emprunteur est obligatoire.',
            ],
            'email' => [
                'obligatoire' => 'L’adresse e-mail est obligatoire.',
                'email' => 'Veuillez saisir une adresse e-mail valide.',
            ],
            'date_sortie' => [
                'obligatoire' => 'La date de sortie est obligatoire.',
                'date' => 'Veuillez saisir une date de sortie valide.',
            ],
            'date_retour' => [
                'obligatoire' => 'La date de retour prévue est obligatoire.',
                'date' => 'Veuillez saisir une date de retour valide.',
            ],
        ]);

        $equipementId = filter_var($valeurs['equipement'] ?? null, FILTER_VALIDATE_INT);
        $dateSortie = trim((string) ($valeurs['date_sortie'] ?? ''));
        $dateRetour = trim((string) ($valeurs['date_retour'] ?? ''));

        if ($equipementId === false || $equipementId <= 0) {
            $erreurs[] = 'Veuillez sélectionner un équipement valide.';
        } else {
            $equipements ??= new SqliteEquipementRepository();
            if (!$equipements->estDisponible($equipementId)) {
                $erreurs[] = 'L’équipement sélectionné n’est pas disponible.';
            }
        }

        $datesValides = Validateur::dateValide($dateSortie)
            && Validateur::dateValide($dateRetour);
        if ($datesValides && $dateRetour < $dateSortie) {
            $erreurs[] = 'La date de retour prévue doit être postérieure ou égale à la date de sortie.';
        } elseif ($datesValides) {
            $debut = DateTimeImmutable::createFromFormat('!Y-m-d', $dateSortie);
            $fin = DateTimeImmutable::createFromFormat('!Y-m-d', $dateRetour);
            if ($debut !== false && $fin !== false && $debut->diff($fin)->days > 14) {
                $erreurs[] = 'La durée du prêt ne peut pas dépasser 14 jours.';
            }
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): int
    {
        $pdo = Database::connexion();
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté'
                 WHERE id = :id AND etat = 'Disponible'"
            );
            $stmt->execute([':id' => (int) $valeurs['equipement']]);
            if ($stmt->rowCount() !== 1) {
                throw new DomainException('L’équipement n’est plus disponible.');
            }

            $stmt = $pdo->prepare(
                'INSERT INTO prets (
                    equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques
                 ) VALUES (
                    :equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques
                 )'
            );
            $stmt->execute([
                ':equipement_id' => (int) $valeurs['equipement'],
                ':emprunteur' => trim((string) $valeurs['emprunteur']),
                ':email' => trim((string) $valeurs['email']),
                ':date_sortie' => trim((string) $valeurs['date_sortie']),
                ':date_retour_prevue' => trim((string) $valeurs['date_retour']),
                ':remarques' => trim((string) ($valeurs['remarques'] ?? '')) ?: null,
            ]);
            $pretId = (int) $pdo->lastInsertId();
            $pdo->commit();

            return $pretId;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function rendre(int $id): int
    {
        $pdo = Database::connexion();
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare(
                'SELECT equipement_id, date_retour_effective
                 FROM prets WHERE id = :id'
            );
            $stmt->execute([':id' => $id]);
            $pret = $stmt->fetch();

            if (!$pret) {
                throw new OutOfBoundsException('Prêt introuvable.');
            }
            if ($pret['date_retour_effective'] !== null) {
                throw new DomainException('Ce prêt a déjà été retourné.');
            }

            $stmt = $pdo->prepare(
                'UPDATE prets SET date_retour_effective = :date_retour
                 WHERE id = :id AND date_retour_effective IS NULL'
            );
            $stmt->execute([':date_retour' => date('Y-m-d'), ':id' => $id]);
            if ($stmt->rowCount() !== 1) {
                throw new DomainException('Ce prêt a déjà été retourné.');
            }

            $stmt = $pdo->prepare(
                "UPDATE equipements SET etat = 'Disponible'
                 WHERE id = :id AND etat = 'Prêté'"
            );
            $stmt->execute([':id' => (int) $pret['equipement_id']]);
            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException('L’état de l’équipement ne permet pas ce retour.');
            }

            $pdo->commit();
            return (int) $pret['equipement_id'];
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }
}
