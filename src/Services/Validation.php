<?php
declare(strict_types=1);

namespace Bungalows\Services;

use Bungalows\Dates;

final class Validation
{
    public static function controler(
        string $arrivee,
        string $depart,
        int $adultes,
        int $enfants,
        int $capacite,
        string $aujourdhui
    ): array {
       
        if (Dates::lire($arrivee) === null || Dates::lire($depart) === null || Dates::lire($aujourdhui) === null) {
            return ['Date invalide : utilisez le format AAAA-MM-JJ.'];
        }

        $erreurs = [];

   
        if ($arrivee < $aujourdhui) {
            $erreurs[] = 'Refus : arrivée dans le passé.';
        }

        
        if ($depart <= $arrivee) {
            $erreurs[] = "Refus : le départ doit être après l'arrivée.";
        } elseif (Dates::ecartJours($arrivee, $depart) > 30) {
            $erreurs[] = 'Refus : un séjour dure 30 nuits au plus.';
        }

        
        if ($adultes < 1) {
            $erreurs[] = 'Refus : il faut au moins un adulte.';
        }

        if ($enfants < 0) {
            $erreurs[] = 'Refus : le nombre d\'enfants ne peut pas être négatif.';
        }

        
        $places = $adultes + intdiv($enfants + 1, 2);
        if ($places > $capacite) {
            $erreurs[] = "Refus : capacité dépassée ($places places pour $capacite).";
        }

        return $erreurs;
    }
}