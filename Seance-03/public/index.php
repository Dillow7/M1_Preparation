<?php
require_once __DIR__ . '/../src/config.php';
require_once RACINE . '/src/db.php';
require_once RACINE . '/src/helpers.php';
require_once RACINE . '/src/actions.php';
require_once RACINE . '/src/router.php';

session_start();

$cheminJournalise = chemin_courant();
register_shutdown_function(static function () use ($cheminJournalise): void {
	$entree = [
		'date' => date(DATE_ATOM),
		'methode' => $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN',
		'chemin' => $cheminJournalise,
		'code' => http_response_code() ?: 200,
	];
	$ligne = json_encode($entree, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
	if ($ligne !== false) {
		@file_put_contents(RACINE . '/data/acces.log', $ligne . PHP_EOL, FILE_APPEND | LOCK_EX);
	}
});

$routes = require RACINE . '/src/routes.php';

repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);
