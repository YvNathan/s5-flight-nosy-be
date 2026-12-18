<?php

declare(strict_types=1);

namespace Bungalows\Services;

use Bungalows\Dates;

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
        } else if ($pctDuree >= $pctFidelite) {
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

    public static function calculerTaxeSejour(int $nbAdultes, int $nbNuits): int
    {
        return 2000 * $nbAdultes * min($nbNuits, 7);
    }

    public static function calculerAcompte(int $net, string $arrivee, string $jour): int
    {
        if (Dates::ecartJours($jour, $arrivee) < 7) {
            return $net;
        }

        $acompte = intdiv($net * 30, 100);
        if (($net * 30) % 100 > 0) {
            $acompte++;
        }

        $reste = $acompte % 1000;
        if ($reste > 0) {
            $acompte += 1000 - $reste;
        }

        return min($net, $acompte);
    }
}
