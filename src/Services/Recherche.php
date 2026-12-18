<?php
declare(strict_types=1);

namespace Bungalows\Services;

use Bungalows\Dates;
use Bungalows\Models\ReservationModel;

final class Recherche
{
   
    public static function prochaineArrivee(
        ReservationModel $modele,
        int $idBungalow,
        int $nuits,
        string $debut,
        int $horizon = 365
    ): ?string {
        for ($i = 0; $i < $horizon; $i++) {
            $arrivee = Dates::ajouter($debut, $i);
            $depart  = Dates::ajouter($arrivee, $nuits);
            if ($modele->estLibre($idBungalow, $arrivee, $depart)) {
                return $arrivee;
            }
        }
        return null;
    }
}