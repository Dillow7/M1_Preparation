<?php
require_once __DIR__ . '/src/config.php';
require_once __DIR__ . '/src/db.php';

if (!is_dir(dirname(DB_FILE))) {
    mkdir(dirname(DB_FILE), 0777, true);
}

$pdo = connecter();
$schema = file_get_contents(RACINE . '/schema.sql');
if ($schema === false) {
    throw new RuntimeException('Impossible de lire schema.sql.');
}
$pdo->exec($schema);

$nb = $pdo->query('SELECT COUNT(*) FROM equipements')->fetchColumn();
$nb2 = $pdo->query('SELECT COUNT(*) FROM prets')->fetchColumn();

echo "Base créée : $nb équipements\n";
echo "Base créée : $nb2 prets\n";
?>