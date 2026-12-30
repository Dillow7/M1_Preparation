<?php
use App\Models\Equipement;
use App\Models\Pret;
use App\Repositories\MemoryEquipementRepository;
use App\Repositories\SqliteEquipementRepository;

$fichierTemporaire = sys_get_temp_dir() . '/pret-modeles-' . bin2hex(random_bytes(8)) . '.sqlite';
define('DB_FILE', $fichierTemporaire);

$verifications = 0;
$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $verifications, $echecs;
    $verifications++;
    if ($condition) {
        echo "OK - $message\n";
        return;
    }

    $echecs++;
    echo "ÉCHEC - $message\n";
}

try {
    require_once __DIR__ . '/../config/config.php';
    require_once RACINE . '/app/autoload.php';

    $schema = file_get_contents(RACINE . '/schema.sql');
    if ($schema === false) {
        throw new RuntimeException('Impossible de lire schema.sql.');
    }
    $pdo = new PDO('sqlite:' . DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec($schema);
    unset($pdo);

    $equipementRepository = new SqliteEquipementRepository();
    $equipement = new Equipement($equipementRepository);
    $tous = $equipement->tous();
    verifier(count($tous) === 4, 'tous() renvoie les quatre équipements sans filtre');
    verifier(array_column($tous, 'reference') === ['CA-007', 'PC-014', 'RP-003', 'VP-001'], 'tous() trie les équipements par référence');

    $recherche = $equipement->tous('cam');
    verifier(count($recherche) === 1 && $recherche[0]['designation'] === 'Caméra', 'tous() filtre par désignation');

    verifier(is_array($equipement->trouver(1)), 'trouver() renvoie un équipement existant');
    verifier($equipement->trouver(999) === false, 'trouver() renvoie false pour un identifiant absent');

    $disponibles = $equipement->disponibles();
    verifier(count($disponibles) === 2, 'disponibles() renvoie uniquement les deux équipements disponibles');
    verifier(array_reduce($disponibles, static fn (bool $ok, array $item): bool => $ok && $item['etat'] === 'Disponible', true), 'chaque élément de disponibles() est à l’état Disponible');

    $memoryRepository = new MemoryEquipementRepository([
        ['id' => 1, 'reference' => 'MEM-001', 'designation' => 'Caméra de test', 'etat' => 'Disponible'],
        ['id' => 2, 'reference' => 'MEM-002', 'designation' => 'PC de test', 'etat' => 'Prêté'],
    ]);
    $equipementMemoire = new Equipement($memoryRepository);
    verifier($equipementMemoire->estDisponible(1) && !$equipementMemoire->estDisponible(2), 'Equipement accepte le dépôt mémoire substituable à SQLite');
    verifier($equipementMemoire->decompte() === ['Disponible' => 1, 'Prêté' => 1, 'En panne' => 0], 'le dépôt mémoire fournit les mêmes compteurs que SQLite');

    $valeurs = [
        'emprunteur' => 'Test modèle',
        'email' => 'modele@example.test',
        'equipement' => '1',
        'date_sortie' => '2026-12-30',
        'date_retour' => '2027-01-05',
        'remarques' => 'Test automatisé',
    ];
    verifier(Pret::valider($valeurs, $equipementRepository) === [], 'valider() accepte un prêt valide');
    verifier(Pret::valider($valeurs, $memoryRepository) === [], 'Pret::valider() accepte le dépôt mémoire pour tester la disponibilité');

    $limite14Jours = $valeurs;
    $limite14Jours['date_sortie'] = '2026-12-01';
    $limite14Jours['date_retour'] = '2026-12-15';
    verifier(Pret::valider($limite14Jours, $equipementRepository) === [], 'valider() accepte une durée de 14 jours exactement');

    $dureeExcessive = $valeurs;
    $dureeExcessive['date_sortie'] = '2026-12-01';
    $dureeExcessive['date_retour'] = '2026-12-16';
    $erreursDuree = Pret::valider($dureeExcessive, $equipementRepository);
    verifier(count($erreursDuree) === 1 && str_contains($erreursDuree[0], '14 jours'), 'valider() rejette une durée supérieure à 14 jours');

    $emailInvalide = $valeurs;
    $emailInvalide['email'] = 'adresse-invalide';
    $erreursEmail = Pret::valider($emailInvalide, $equipementRepository);
    verifier(count($erreursEmail) === 1 && str_contains($erreursEmail[0], 'e-mail'), 'valider() rejette un e-mail invalide');

    $dateInvalide = $valeurs;
    $dateInvalide['date_sortie'] = '2026-02-30';
    $erreursDate = Pret::valider($dateInvalide, $equipementRepository);
    verifier(count(array_filter($erreursDate, static fn (string $erreur): bool => str_contains($erreur, 'date de sortie valide'))) === 1, 'Validateur rejette une date calendaire inexistante');

    $equipementPrete = $valeurs;
    $equipementPrete['equipement'] = '2';
    $erreursEquipement = Pret::valider($equipementPrete, $equipementRepository);
    verifier(count($erreursEquipement) === 1 && str_contains($erreursEquipement[0], 'pas disponible'), 'valider() rejette un équipement déjà prêté');

    $pretsEnRetard = Pret::enRetard();
    verifier(count($pretsEnRetard) > 0, 'enRetard() trouve les prêts échus de la fixture SQL');
    verifier(array_reduce($pretsEnRetard, static fn (bool $ok, array $pret): bool => $ok && $pret['date_retour_effective'] === null && $pret['date_retour_prevue'] < date('Y-m-d'), true), 'enRetard() exclut les prêts rendus et ceux non échus');

    $pretId = Pret::enregistrer($valeurs);
    verifier($pretId > 0 && $equipement->trouver(1)['etat'] === 'Prêté', 'enregistrer() crée le prêt et passe l’équipement à Prêté');

    $equipementId = Pret::rendre($pretId);
    $historique = Pret::deEquipement($equipementId);
    $pretRendu = array_values(array_filter(
        $historique,
        static fn (array $ligne): bool => (int) $ligne['id'] === $pretId
    ));
    verifier($equipementId === 1 && $equipement->trouver(1)['etat'] === 'Disponible', 'rendre() clôt le prêt et rend l’équipement disponible');
    verifier(count($pretRendu) === 1 && $pretRendu[0]['date_retour_effective'] !== null, 'le prêt rendu possède une date de retour effective');
} catch (Throwable $exception) {
    $echecs++;
    echo 'ÉCHEC - erreur pendant les tests : ' . $exception->getMessage() . "\n";
} finally {
    if (is_file($fichierTemporaire) && !@unlink($fichierTemporaire)) {
        $echecs++;
        echo "ÉCHEC - impossible de supprimer la base temporaire\n";
    }
}

echo "$verifications vérifications, $echecs échec(s).\n";
exit($echecs === 0 ? 0 : 1);
