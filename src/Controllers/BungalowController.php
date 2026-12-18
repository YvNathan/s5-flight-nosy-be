<?php

declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Models\BungalowModel;
use Bungalows\Models\ReservationModel;
use Bungalows\Services\Devis;
use Bungalows\Services\ReservationService;
use Bungalows\Services\Tarif;
use Bungalows\Services\Validation;
use Bungalows\Services\Annulation;
use Bungalows\Services\Recherche;
use PDO;
use Flight;

class BungalowController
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

        $reservationModel = new ReservationModel($db);

        if ($erreurs === []) {
            $nbNuits = Dates::ecartJours($saisie['arrivee'], $saisie['depart']);
            $minNuits = Tarif::sejourMinimal($saisie['arrivee'], $saisie['depart']);
            if ($nbNuits < $minNuits) {
                $erreurs[] = "Refus : séjour minimal de $minNuits sur cette période.";
            }
            
            if (!$reservationModel->estLibre($saisie['id_bungalow'], $saisie['arrivee'], $saisie['depart'])) {
                $erreurs[] = 'Refus : bungalow occupé sur cette période.';
            }
        }

        if ($erreurs !== []) {
            $this->page(['saisie' => $saisie, 'resultat' => $this->refus($erreurs)]);
            return;
        }

        $sejoursTermines = $reservationModel->compterSejoursTermines($saisie['email'], $jour);
        $devis = Devis::calculer((int) $bungalow['prix_base'], $saisie['arrivee'], $saisie['depart'], $saisie['adultes'], $sejoursTermines, $jour);

        $remise = $devis['remise'];
        $libelleRemise = $remise['type'] !== null ? "{$remise['type']} ({$remise['pourcentage']} %)": 'Remise';

        $lignes = [
            ['Nombre de nuits', (string) $devis['nb_nuits']], 
            ['Sous-total', $devis['sous_total']], 
            [$libelleRemise, $remise['montant'] > 0 ? $remise['montant'] : 'Aucune'], 
            ['Net', $devis['net']],
            ['Taxe de séjour (sur place)', $devis['taxe']], 
            ['Total', $devis['total']], 
            ['Acompte à verser en ligne', $devis['acompte']], 
        ];

        $this->page([
            'saisie'   => $saisie,
            'resultat' => ['erreurs' => [], 'lignes' => $lignes, 'detail' => $devis['detail'], 'reservable' => true],
            'message'  => ['type' => 'ok', 'texte' => 'Demande acceptable.'],
        ]);
    }

    public function reserver(): void
    {
        $saisie = $this->demande();
        $jour = $this->jourDuFormulaire();
        $db = Base::ouvrir();

        $reservation = ReservationService::reserver($db, $saisie, $jour);

        if (!$reservation['ok']) {
            $this->page([
                'saisie' => $saisie,
                'resultat' => $this->refus($reservation['erreurs']),
                'message' => ['type' => 'erreur', 'texte' => 'Réservation impossible.'],
            ]);
            return;
        }

        $acompte = number_format($reservation['devis']['acompte'], 0, ',', ' ');
        $this->page([
            'saisie' => $saisie,
            'message' => ['type' => 'ok', 'texte' => "Réservation n°{$reservation['id']} confirmée (acompte versé : {$acompte} Ar)."],
        ]);
    }

    private function refus(array $erreurs): array
    {
        return ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false];
    }

    public function annuler(string $id): void
    {
        $jour = $this->jourDuFormulaire();
        $db = Base::ouvrir();
        $modele = new ReservationModel($db);

        $r = $modele->trouver((int) $id);

        if ($r === null) {
            $message = ['type' => 'erreur', 'texte' => 'Réservation inconnue.'];
        } elseif ($r['statut'] === 'ANNULEE') {
            $message = ['type' => 'erreur', 'texte' => 'Réservation déjà annulée.'];
        } elseif ($jour >= $r['depart']) {
            $message = ['type' => 'erreur', 'texte' => 'Séjour terminé : annulation impossible.'];
        } else {
            $penalite = Annulation::penalite((int) $r['net'], $r['arrivee'], $jour);
            [$remb, $reste] = Annulation::solde((int) $r['verse'], $penalite);
            $modele->annuler((int) $r['id'], $penalite, $remb, $jour);
            $message = ['type' => 'ok', 'texte' => "Annulée. Pénalité : $penalite Ar, remboursement : $remb Ar, reste dû : $reste Ar."];
        }

        $this->page(['message' => $message]);
    }

    public function prochaine(): void
    {
        $d      = Flight::request()->data;
        $id     = (int) $d->id_bungalow;
        $nuits  = (int) $d->nuits;
        $debut  = $this->jourDuFormulaire();
        $db     = Base::ouvrir();

        if ((new BungalowModel($db))->trouver($id) === null) {
            $message = ['type' => 'erreur', 'texte' => 'Bungalow inexistant.'];
        } elseif (Dates::lire($debut) === null || $nuits < 1 || $nuits > 30) {
            $message = ['type' => 'erreur', 'texte' => 'Date invalide ou nombre de nuits hors de 1 à 30.'];
        } else {
            $date = Recherche::prochaineArrivee(new ReservationModel($db), $id, $nuits, $debut);
            $message = $date === null
                ? ['type' => 'erreur', 'texte' => 'Aucune arrivée libre dans l\'année.']
                : ['type' => 'ok', 'texte' => "Première arrivée libre : $date pour $nuits nuit(s)."];
        }

        $this->page(['message' => $message]);
    }
}
