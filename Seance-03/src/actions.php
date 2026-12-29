<?php
function action_accueil(): void
{
	$stmt = connecter()->query(
		'SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat'
	);
	$compteurs = [
		'Disponible' => 0,
		'Prêté' => 0,
		'En panne' => 0,
	];
	foreach ($stmt->fetchAll() as $ligne) {
		if (array_key_exists($ligne['etat'], $compteurs)) {
			$compteurs[$ligne['etat']] = (int) $ligne['nombre'];
		}
	}

	vue('accueil', [
		'compteurs' => $compteurs,
	], NOM_APPLICATION . ' | Accueil');
}

function action_liste(): void
{
	$pdo = connecter();
	$q = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
	$etats = ['Disponible', 'Prêté', 'En panne'];
	$etat = isset($_GET['etat']) && is_string($_GET['etat']) && in_array($_GET['etat'], $etats, true)
		? $_GET['etat']
		: '';

	$conditions = [];
	$params = [];
	if ($q !== '') {
		$conditions[] = 'designation LIKE :q';
		$params['q'] = '%' . $q . '%';
	}
	if ($etat !== '') {
		$conditions[] = 'etat = :etat';
		$params['etat'] = $etat;
	}
	$whereSql = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

	$colonnesTri = [
		'reference' => 'reference',
		'designation' => 'designation',
		'etat' => 'etat',
	];
	$triDemande = isset($_GET['sort']) && is_string($_GET['sort']) ? $_GET['sort'] : 'reference';
	$tri = array_key_exists($triDemande, $colonnesTri) ? $triDemande : 'reference';
	$direction = isset($_GET['dir']) && is_string($_GET['dir']) && strtolower($_GET['dir']) === 'desc'
		? 'DESC'
		: 'ASC';

	$parPage = 10;
	$stmt = $pdo->prepare('SELECT COUNT(*) FROM equipements' . $whereSql);
	$stmt->execute($params);
	$total = (int) $stmt->fetchColumn();
	$totalPages = max(1, (int) ceil($total / $parPage));
	$pageDemande = isset($_GET['page']) && is_string($_GET['page'])
		? filter_var($_GET['page'], FILTER_VALIDATE_INT)
		: 1;
	$page = min($totalPages, max(1, $pageDemande === false ? 1 : $pageDemande));
	$offset = ($page - 1) * $parPage;

	$stmt = $pdo->prepare(
		'SELECT * FROM equipements' . $whereSql
		. ' ORDER BY ' . $colonnesTri[$tri] . ' ' . $direction
		. ' LIMIT :limite OFFSET :decalage'
	);
	foreach ($params as $nom => $valeur) {
		$stmt->bindValue(':' . $nom, $valeur, PDO::PARAM_STR);
	}
	$stmt->bindValue(':limite', $parPage, PDO::PARAM_INT);
	$stmt->bindValue(':decalage', $offset, PDO::PARAM_INT);
	$stmt->execute();
	$equipements = $stmt->fetchAll();

	$filtres = array_filter(
		['q' => $q, 'etat' => $etat],
		static fn (string $valeur): bool => $valeur !== ''
	);
	$sortUrls = [];
	foreach ($colonnesTri as $colonne => $_) {
		$sensSuivant = $colonne === $tri && $direction === 'ASC' ? 'desc' : 'asc';
		$sortUrls[$colonne] = url('/equipements', $filtres + [
			'sort' => $colonne,
			'dir' => $sensSuivant,
			'page' => 1,
		]);
	}
	$pageUrls = [
		'precedent' => url('/equipements', $filtres + [
			'sort' => $tri,
			'dir' => strtolower($direction),
			'page' => max(1, $page - 1),
		]),
		'suivant' => url('/equipements', $filtres + [
			'sort' => $tri,
			'dir' => strtolower($direction),
			'page' => min($totalPages, $page + 1),
		]),
	];

	vue('liste', [
		'equipements' => $equipements,
		'q' => $q,
		'etat' => $etat,
		'etats' => $etats,
		'tri' => $tri,
		'direction' => $direction,
		'sortUrls' => $sortUrls,
		'page' => $page,
		'totalPages' => $totalPages,
		'total' => $total,
		'pageUrls' => $pageUrls,
	], 'Équipements | ' . NOM_APPLICATION);
}

function action_detail(int $id): void
{
	$pdo = connecter();
	$stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
	$stmt->execute(['id' => $id]);
	$equipement = $stmt->fetch();
	if (!$equipement) {
		erreur(404, 'Équipement introuvable.');
	}

	$stmt = $pdo->prepare(
		'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC'
	);
	$stmt->execute(['id' => $id]);

	vue('detail', [
		'equipement' => $equipement,
		'historiquePrets' => $stmt->fetchAll(),
	], $equipement['reference'] . ' | ' . NOM_APPLICATION);
}

function action_formulaire(): void
{
	$stmt = connecter()->query(
		"SELECT id, designation, reference FROM equipements
		 WHERE etat = 'Disponible' ORDER BY reference"
	);
	$formulaire = [
		'emprunteur' => '',
		'email' => '',
		'equipement' => isset($_GET['equipement']) && is_string($_GET['equipement'])
			? $_GET['equipement']
			: '',
		'date_sortie' => '',
		'date_retour' => '',
		'remarques' => '',
	];

	vue('formulaire', [
		'equipements' => $stmt->fetchAll(),
		'formulaire' => $formulaire,
		'erreurs' => [],
	], 'Nouveau prêt | ' . NOM_APPLICATION);
}

function action_enregistrer(): void
{
	$champs = ['emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour', 'remarques'];
	$formulaire = [];
	foreach ($champs as $champ) {
		$formulaire[$champ] = isset($_POST[$champ]) && is_string($_POST[$champ])
			? trim($_POST[$champ])
			: '';
	}

	$erreurs = [];
	if ($formulaire['emprunteur'] === '') {
		$erreurs[] = 'Le nom de l’emprunteur est obligatoire.';
	}
	if (filter_var($formulaire['email'], FILTER_VALIDATE_EMAIL) === false) {
		$erreurs[] = 'Veuillez saisir une adresse e-mail valide.';
	}

	$equipementId = filter_var($formulaire['equipement'], FILTER_VALIDATE_INT);
	if ($equipementId === false || $equipementId <= 0) {
		$erreurs[] = 'Veuillez sélectionner un équipement valide.';
	}

	$dateValide = static function (string $date): bool {
		$objet = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
		$diagnostic = DateTimeImmutable::getLastErrors();
		return $objet !== false
			&& $objet->format('Y-m-d') === $date
			&& ($diagnostic === false || ($diagnostic['warning_count'] === 0 && $diagnostic['error_count'] === 0));
	};
	if (!$dateValide($formulaire['date_sortie']) || !$dateValide($formulaire['date_retour'])) {
		$erreurs[] = 'Veuillez saisir des dates valides.';
	} elseif ($formulaire['date_retour'] < $formulaire['date_sortie']) {
		$erreurs[] = 'La date de retour prévue doit être postérieure ou égale à la date de sortie.';
	}

	$pdo = connecter();
	if ($erreurs === []) {
		$stmt = $pdo->prepare(
			"SELECT id FROM equipements WHERE id = :id AND etat = 'Disponible'"
		);
		$stmt->execute(['id' => $equipementId]);
		if (!$stmt->fetch()) {
			$erreurs[] = 'L’équipement sélectionné n’est pas disponible.';
		}
	}

	if ($erreurs !== []) {
		$stmt = $pdo->query(
			"SELECT id, designation, reference FROM equipements
			 WHERE etat = 'Disponible' ORDER BY reference"
		);
		http_response_code(422);
		vue('formulaire', [
			'equipements' => $stmt->fetchAll(),
			'formulaire' => $formulaire,
			'erreurs' => $erreurs,
		], 'Nouveau prêt | ' . NOM_APPLICATION);
		return;
	}

	try {
		$pdo->beginTransaction();
		$stmt = $pdo->prepare(
			"UPDATE equipements SET etat = 'Prêté'
			 WHERE id = :id AND etat = 'Disponible'"
		);
		$stmt->execute(['id' => $equipementId]);
		if ($stmt->rowCount() !== 1) {
			throw new RuntimeException('L’équipement n’est plus disponible.');
		}

		$stmt = $pdo->prepare(
			'INSERT INTO prets (
				equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques
			 ) VALUES (
				:equipement_id, :emprunteur, :email, :date_sortie, :date_retour, :remarques
			 )'
		);
		$stmt->execute([
			'equipement_id' => $equipementId,
			'emprunteur' => $formulaire['emprunteur'],
			'email' => $formulaire['email'],
			'date_sortie' => $formulaire['date_sortie'],
			'date_retour' => $formulaire['date_retour'],
			'remarques' => $formulaire['remarques'] !== '' ? $formulaire['remarques'] : null,
		]);
		$pdo->commit();
	} catch (Throwable $exception) {
		if ($pdo->inTransaction()) {
			$pdo->rollBack();
		}
		erreur(409, 'Le prêt n’a pas pu être enregistré. Vérifiez la disponibilité de l’équipement.');
	}

	deposer_flash('Prêt enregistré.');
	rediriger(url('/equipements/' . $equipementId));
}

function action_retour(int $id): void
{
	$pdo = connecter();
	try {
		$pdo->beginTransaction();
		$stmt = $pdo->prepare(
			'SELECT equipement_id, date_retour_effective FROM prets WHERE id = :id'
		);
		$stmt->execute(['id' => $id]);
		$pret = $stmt->fetch();
		if (!$pret) {
			$pdo->rollBack();
			erreur(404, 'Prêt introuvable.');
		}
		if ($pret['date_retour_effective'] !== null) {
			$pdo->rollBack();
			erreur(409, 'Ce prêt a déjà été retourné.');
		}

		$stmt = $pdo->prepare(
			'UPDATE prets SET date_retour_effective = :date_retour
			 WHERE id = :id AND date_retour_effective IS NULL'
		);
		$stmt->execute(['date_retour' => date('Y-m-d'), 'id' => $id]);
		if ($stmt->rowCount() !== 1) {
			throw new RuntimeException('Le prêt a déjà été retourné.');
		}

		$stmt = $pdo->prepare(
			"UPDATE equipements SET etat = 'Disponible'
			 WHERE id = :id AND etat = 'Prêté'"
		);
		$stmt->execute(['id' => $pret['equipement_id']]);
		if ($stmt->rowCount() !== 1) {
			throw new RuntimeException('L’état de l’équipement ne permet pas ce retour.');
		}

		$pdo->commit();
	} catch (Throwable $exception) {
		if ($pdo->inTransaction()) {
			$pdo->rollBack();
		}
		erreur(409, 'Le retour n’a pas pu être enregistré.');
	}

	deposer_flash('Retour enregistré.');
	rediriger(url('/equipements/' . (int) $pret['equipement_id']));
}

function action_ancienne_liste(): never
{
	$parametres = [];
	foreach (['q', 'etat', 'sort', 'dir', 'page'] as $nom) {
		if (isset($_GET[$nom]) && is_string($_GET[$nom])) {
			$parametres[$nom] = $_GET[$nom];
		}
	}

	rediriger(url('/equipements', $parametres), 301);
}

function action_ancienne_detail(): never
{
	$id = isset($_GET['id']) && is_string($_GET['id'])
		? filter_var($_GET['id'], FILTER_VALIDATE_INT)
		: false;
	if ($id === false || $id <= 0) {
		erreur(404, 'Équipement introuvable.');
	}

	rediriger(url('/equipements/' . $id), 301);
}
