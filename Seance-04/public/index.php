<?php
use App\Core\Request;
use App\Core\Router;

require __DIR__ . '/../config/config.php';
require RACINE . '/app/autoload.php';
require RACINE . '/app/helpers.php';

session_start();

$cheminJournalise = (new Request())->chemin();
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

$routeur = new Router(require RACINE . '/config/routes.php');
$routeur->repartir(new Request());
