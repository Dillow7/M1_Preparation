<?php
namespace App\Controller;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;
use App\Repositories\SqliteEquipementRepository;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $q = $this->request->get('q');
        $etats = ['Disponible', 'Prêté', 'En panne'];
        $etat = in_array($this->request->get('etat'), $etats, true)
            ? $this->request->get('etat')
            : '';
        $colonnes = ['reference', 'designation', 'etat'];
        $triDemande = $this->request->get('sort');
        $tri = in_array($triDemande, $colonnes, true) ? $triDemande : 'reference';
        $direction = strtolower($this->request->get('dir')) === 'desc' ? 'DESC' : 'ASC';
        $pageDemandee = filter_var($this->request->get('page'), FILTER_VALIDATE_INT);
        $resultat = $this->modeleEquipement()->page(
            $q,
            $etat,
            $tri,
            $direction,
            $pageDemandee === false ? 1 : $pageDemandee
        );
        $equipements = $resultat['equipements'];
        $page = $resultat['page'];
        $total = $resultat['total'];
        $totalPages = $resultat['totalPages'];

        $filtres = array_filter(
            ['q' => $q, 'etat' => $etat],
            static fn (string $valeur): bool => $valeur !== ''
        );
        $sortUrls = [];
        foreach ($colonnes as $colonne) {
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

        $this->vue('liste', compact(
            'equipements', 'q', 'etat', 'etats', 'tri', 'direction',
            'sortUrls', 'page', 'totalPages', 'total', 'pageUrls'
        ), 'Équipements | ' . NOM_APPLICATION);
    }

    public function detail(int $id): void
    {
        $equipement = $this->modeleEquipement()->trouver($id);
        if ($equipement === false) {
            $this->erreur(404, 'Équipement introuvable.');
        }

        $this->vue('detail', [
            'equipement' => $equipement,
            'historiquePrets' => Pret::deEquipement($id),
        ], $equipement['reference'] . ' | ' . NOM_APPLICATION);
    }

    public function ancienneListe(): never
    {
        $parametres = [];
        foreach (['q', 'etat', 'sort', 'dir', 'page'] as $cle) {
            $valeur = $this->request->get($cle);
            if ($valeur !== '') {
                $parametres[$cle] = $valeur;
            }
        }
        $this->rediriger(url('/equipements', $parametres), 301);
    }

    public function ancienneDetail(): never
    {
        $id = filter_var($this->request->get('id'), FILTER_VALIDATE_INT);
        if ($id === false || $id <= 0) {
            $this->erreur(404, 'Équipement introuvable.');
        }
        $this->rediriger(url('/equipements/' . $id), 301);
    }

    public function api(): never
    {
        $this->json($this->modeleEquipement()->tous());
    }

    private function modeleEquipement(): Equipement
    {
        return new Equipement(new SqliteEquipementRepository());
    }
}
