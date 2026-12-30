<?php
namespace App\Controller;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;
use App\Repositories\SqliteEquipementRepository;
use DomainException;
use OutOfBoundsException;
use Throwable;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $formulaire = [
            'emprunteur' => '',
            'email' => '',
            'equipement' => $this->request->get('equipement'),
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
        ];
        $this->afficherFormulaire($formulaire, []);
    }

    public function enregistrer(): void
    {
        $formulaire = [
            'emprunteur' => $this->request->post('emprunteur'),
            'email' => $this->request->post('email'),
            'equipement' => $this->request->post('equipement'),
            'date_sortie' => $this->request->post('date_sortie'),
            'date_retour' => $this->request->post('date_retour'),
            'remarques' => $this->request->post('remarques'),
        ];
        $erreurs = Pret::valider($formulaire, new SqliteEquipementRepository());
        if ($erreurs !== []) {
            http_response_code(422);
            $this->afficherFormulaire($formulaire, $erreurs);
            return;
        }

        try {
            Pret::enregistrer($formulaire);
        } catch (DomainException $exception) {
            http_response_code(422);
            $this->afficherFormulaire($formulaire, [$exception->getMessage()]);
            return;
        } catch (Throwable) {
            $this->erreur(409, 'Le prêt n’a pas pu être enregistré.');
        }

        deposer_flash('Prêt enregistré.');
        $this->rediriger(url('/equipements/' . (int) $formulaire['equipement']));
    }

    public function retour(int $id): void
    {
        try {
            $equipementId = Pret::rendre($id);
        } catch (OutOfBoundsException $exception) {
            $this->erreur(404, $exception->getMessage());
        } catch (DomainException $exception) {
            $this->erreur(409, $exception->getMessage());
        } catch (Throwable) {
            $this->erreur(409, 'Le retour n’a pas pu être enregistré.');
        }

        deposer_flash('Retour enregistré.');
        $this->rediriger(url('/equipements/' . $equipementId));
    }

    public function retards(): void
    {
        $prets = Pret::enRetard();
        $this->vue('retards', ['prets' => $prets], 'Prêts en retard | ' . NOM_APPLICATION);
    }

    private function afficherFormulaire(array $formulaire, array $erreurs): void
    {
        $this->vue('formulaire', [
            'equipements' => (new Equipement(new SqliteEquipementRepository()))->disponibles(),
            'formulaire' => $formulaire,
            'erreurs' => $erreurs,
        ], 'Nouveau prêt | ' . NOM_APPLICATION);
    }
}
