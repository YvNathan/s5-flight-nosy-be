<?php
declare(strict_types=1);

namespace Bungalows\Services;

use Bungalows\Dates;

final class Annulation
{
    
    public static function pourcentage(string $arrivee, string $annulation): int
    {
        
        $jours = Dates::ecartJours($annulation, $arrivee);

        
        $k = (Tarif::saison($arrivee) === 150) ? 2 : 1;

        if ($jours >= 14 * $k) {
            return 0;
        }
        if ($jours >= 7 * $k) {
            return 30;
        }
        if ($jours >= 2 * $k) {
            return 70;
        }
        return 100;
    }

    
    public static function penalite(int $net, string $arrivee, string $annulation): int
    {
        $pct = self::pourcentage($arrivee, $annulation);
        return intdiv($net * $pct + 50, 100);
    }

   
    public static function solde(int $verse, int $penalite): array
    {
        return [max(0, $verse - $penalite), max(0, $penalite - $verse)];
    }
}