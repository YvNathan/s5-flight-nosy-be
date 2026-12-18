<?php

declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Base;
use Bungalows\Models\BungalowModel;
use Bungalows\Models\ReservationModel;
use Bungalows\Services\Validation;
use PDO;
use Flight;

class BungallowController
{
    public function accueil(): void {
        $this->page();
    }

    private function page(array $extra = []): void
    {
        $db = Base::ouvrir();
        Flight::render('accueil', $extra + [
            'bungalows' => (new BungalowModel($db))->tous(),
            'reservations' => (new ReservationModel($db))->toutes(),
            'jour' => $this->jourDuFormulaire(),
            'saisie' => [],
            'resultat' => null,
            'message' => null,
        ]);
    }

    private function demande(): array
    {
        $d = Flight::request()->data;
        return [
            'id_bungalow' => (int) $d->id_bungalow,
            'nom_client' => trim((string) $d->nom_client),
            'email' => trim((string) $d->email),
            'arrivee' => (string) $d->arrivee,
            'depart' => (string) $d->depart,
            'adultes' => (int) $d->adultes,
            'enfants' => (int) $d->enfants,
        ];
    }

    private function jourDuFormulaire(): string
    {
        $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
        return $jour !== '' ? $jour : date('Y-m-d');
    }

   
    public function devis(): void
    {
        $saisie = $this->demande();
        $jour   = $this->jourDuFormulaire();
        $db     = Base::ouvrir();

        $bungalow = (new BungalowModel($db))->trouver($saisie['id_bungalow']);
        if ($bungalow === null) {
            $this->page(['saisie' => $saisie, 'resultat' => $this->refus(['Bungalow inexistant.'])]);
            return;
        }

        $erreurs = Validation::controler(
            $saisie['arrivee'],
            $saisie['depart'],
            $saisie['adultes'],
            $saisie['enfants'],
            (int) $bungalow['capacite'],
            $jour
        );

        if ($erreurs === []) {
            $libre = (new ReservationModel($db))->estLibre(
                $saisie['id_bungalow'],
                $saisie['arrivee'],
                $saisie['depart']
            );
            if (!$libre) {
                $erreurs[] = 'Refus : bungalow occupé sur cette période.';
            }
        }

        if ($erreurs !== []) {
            $this->page(['saisie' => $saisie, 'resultat' => $this->refus($erreurs)]);
            return;
        }

        $this->page([
            'saisie'   => $saisie,
            'resultat' => ['erreurs' => [], 'lignes' => [], 'detail' => [], 'reservable' => true],
            'message'  => ['type' => 'ok', 'texte' => 'Demande acceptable.'],
        ]);
    }

    private function refus(array $erreurs): array
    {
        return ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false];
    }
}
