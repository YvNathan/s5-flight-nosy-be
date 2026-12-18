<?php
declare(strict_types=1);

namespace Bungalows\Services;

class Devis
{
    public static function pctRemiseLongueDuree(int $nbNuits): int
    {
        if ($nbNuits >= 14) {
            return 15;
        }
        if ($nbNuits >= 7) {
            return 10;
        }
        return 0;
    }

    public static function pctRemiseFidelite(int $sejoursTermines, bool $hauteSaison): int
    {
        if ($hauteSaison) {
            return 0;
        }
        if ($sejoursTermines >= 5) {
            return 8;
        }
        if ($sejoursTermines >= 2) {
            return 5;
        }

        return 0;
    }
    
    public static function calculerRemise(int $sousTotal, int $nbNuits, int $sejoursTermines, bool $hauteSaison): array
    {
        $pctDuree = self::pctRemiseLongueDuree($nbNuits);
        $pctFidelite = self::pctRemiseFidelite($sejoursTermines, $hauteSaison);

        if ($pctDuree === 0 && $pctFidelite === 0) {
            $type = null;
            $pct = 0;
        } else if ($pctDuree >= $pctFidelite){
            $type = 'Remise de longue durée';
            $pct = $pctDuree;
        } else {
            $type = 'Remise de fidélité';
            $pct = $pctFidelite;
        }

        $montant = intdiv($sousTotal * $pct + 50, 100);

        return [
            'type' => $type,
            'pourcentage' => $pct,
            'montant' => $montant,
            'net' => $sousTotal - $montant
        ];
    }
}