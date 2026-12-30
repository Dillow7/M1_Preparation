<?php
return [
    ['GET',  '#^/$#',                          [\App\Controller\AccueilController::class, 'index']],
    ['GET',  '#^/equipements$#',               [\App\Controller\EquipementController::class, 'liste']],
    ['GET',  '#^/equipements/([0-9]+)$#',       [\App\Controller\EquipementController::class, 'detail']],
    ['GET',  '#^/api/equipements$#',            [\App\Controller\EquipementController::class, 'api']],
    ['GET',  '#^/prets/nouveau$#',              [\App\Controller\PretController::class, 'formulaire']],
    ['POST', '#^/prets/nouveau$#',              [\App\Controller\PretController::class, 'enregistrer']],
    ['GET',  '#^/prets/retards$#',              [\App\Controller\PretController::class, 'retards']],
    ['POST', '#^/prets/([0-9]+)/retour$#',      [\App\Controller\PretController::class, 'retour']],
    ['GET',  '#^/liste\.php$#',                [\App\Controller\EquipementController::class, 'ancienneListe']],
    ['GET',  '#^/detail\.php$#',               [\App\Controller\EquipementController::class, 'ancienneDetail']],
];
