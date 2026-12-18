<?php

declare(strict_types=1);

namespace Bungalows\Services;

use Bungalows\Dates;
use Bungalows\Models\BungalowModel;
use Bungalows\Models\ReservationModel;
use PDO;

final class ReservationService
{
    public static function reserver(PDO $db, array $saisie, string $jour): array
    {
        $bungalow = (new BungalowModel($db))->trouver($saisie['id_bungalow']);
        if ($bungalow === null) {
            return ['ok' => false, 'erreurs' => ['Bungalow inexistant']];
        }

        $erreurs = Validation::controler(
            $saisie['arrivee'],
            $saisie['depart'],
            $saisie['adultes'],
            $saisie['enfants'],
            (int) $bungalow['capacite'],
            $jour
        );

        if ($erreurs !== []) {
            return ['ok' => false, 'erreurs' => $erreurs];
        }

        $reservationModel = new ReservationModel($db);

        $db->exec('BEGIN IMMEDIATE');
        try {
            $nbNuits = Dates::ecartJours($saisie['arrivee'], $saisie['depart']);
            $minNuits = Tarif::sejourMinimal($saisie['arrivee'], $saisie['depart']);
            if ($nbNuits < $minNuits) {
                $erreurs[] = "Refus : séjour minimal de $minNuits nuits sur cette période.";
            }

            if (!$reservationModel->estLibre($saisie['id_bungalow'], $saisie['arrivee'], $saisie['depart'])) {
                $erreurs[] = 'Refus : bungalow occupé sur cette période.';
            }

            if ($erreurs !== []) {
                $db->exec('ROLLBACK');
                return ['ok' => false, 'erreurs' => $erreurs];
            }

            $sejoursTermines = $reservationModel->compterSejoursTermines($saisie['email'], $jour);
            $devis = Devis::calculer(
                (int) $bungalow['prix_base'],
                $saisie['arrivee'],
                $saisie['depart'],
                $saisie['adultes'],
                $sejoursTermines,
                $jour
            );

            $id = $reservationModel->inserer(
                $saisie['id_bungalow'],
                $saisie['nom_client'],
                $saisie['email'],
                $saisie['arrivee'],
                $saisie['depart'],
                $saisie['adultes'],
                $saisie['enfants'],
                $devis['net'],
                $devis['taxe'],
                $devis['acompte'],
                $jour
            );

            $db->exec('COMMIT');

            return ['ok' => true, 'id' => $id, 'devis' => $devis];
        } catch (\Throwable $th) {
            if ($db->inTransaction()) {
                $db->exec('ROLLBACK');
            }
            throw $th;
        }
    }
}
