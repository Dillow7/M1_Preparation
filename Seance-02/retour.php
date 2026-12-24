<?php
require __DIR__ . '/inc/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Allow: POST');
	http_response_code(405);
	exit('Méthode non autorisée.');
}

$pretId = filter_input(INPUT_POST, 'pret_id', FILTER_VALIDATE_INT);
if ($pretId === false || $pretId === null || $pretId <= 0) {
	http_response_code(400);
	exit('Identifiant de prêt invalide.');
}

$pdo = connecter();

try {
	$pdo->beginTransaction();

	$stmt = $pdo->prepare(
		'SELECT equipement_id
		 FROM prets
		 WHERE id = :id AND date_retour_effective IS NULL'
	);
	$stmt->execute(['id' => $pretId]);
	$pret = $stmt->fetch(PDO::FETCH_ASSOC);

	if (!$pret) {
		$pdo->rollBack();
		http_response_code(404);
		exit('Prêt en cours introuvable.');
	}

	$stmt = $pdo->prepare(
		'UPDATE prets
		 SET date_retour_effective = :date_retour
		 WHERE id = :id AND date_retour_effective IS NULL'
	);
	$stmt->execute([
		'date_retour' => date('Y-m-d'),
		'id' => $pretId,
	]);

	if ($stmt->rowCount() !== 1) {
		throw new RuntimeException('Le prêt a déjà été clôturé.');
	}

	$stmt = $pdo->prepare(
		"UPDATE equipements
		 SET etat = 'Disponible'
		 WHERE id = :id AND etat = 'Prêté'"
	);
	$stmt->execute(['id' => $pret['equipement_id']]);

	if ($stmt->rowCount() !== 1) {
		throw new RuntimeException('L’état de l’équipement ne permet pas ce retour.');
	}

	$pdo->commit();
	header('Location: detail.php?id=' . (int) $pret['equipement_id'], true, 303);
	exit;
} catch (Throwable $e) {
	if ($pdo->inTransaction()) {
		$pdo->rollBack();
	}

	http_response_code(409);
	exit('Le retour n’a pas pu être enregistré.');
}
