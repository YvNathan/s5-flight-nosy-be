<?php
declare(strict_types=1);

namespace Bungalows\Services;
use Bungalows\Dates;

final class Tarif
{
   
    public static function saison(string $nuit): int
{
    $md = substr($nuit, 5);  

    
    if (
        ($md >= '07-15' && $md <= '09-15')
        || $md >= '12-15'
        || $md <= '01-05'
        ) {
            return 150;
        }

        
        if (
            ($md >= '05-01' && $md <= '07-14')
            || ($md >= '09-16' && $md <= '11-30')
        ) {
            return 120;
        }

        
        return 100;
    }

   public static function prixNuit(int $base, string $nuit): int
    {
        
        $saison = self::saison($nuit);
        
        $jour = (int) Dates::lire($nuit)->format('N');
        $weekend = ($jour === 5 || $jour === 6) ? 120 : 100;

        return intdiv($base * $saison * $weekend + 5000, 10000);
    }

    public static function sejourMinimal(string $arrivee, string $depart): int
    {
        $min = 1;

        
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $md = substr($nuit, 5);   
            
            if ($md >= '12-24' || $md <= '01-01') {
                return 5;   
            }

            
            if (self::saison($nuit) === 150) {
                $min = 3;
            }
        }

        return $min;
    }
}