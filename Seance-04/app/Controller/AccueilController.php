<?php
namespace App\Controller;

use App\Core\Controller;
use App\Models\Equipement;
use App\Repositories\SqliteEquipementRepository;

class AccueilController extends Controller
{
    public function index(): void
    {
        $this->vue('accueil', [
            'compteurs' => (new Equipement(new SqliteEquipementRepository()))->decompte(),
        ], NOM_APPLICATION . ' | Accueil');
    }
}
