<?php
declare(strict_types=1);

namespace Bungalows;

class Tarif {
    private const MAJORATION_WEEKEND = 120;

    public static function coefficientSaison(string $nuit): int {
        $md = substr($nuit, 5);
        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return 150;
        }
        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return 120;
        }
        return 100;
    }
    public static function estHauteSaison(string $nuit): bool
    {
        return self::coefficientSaison($nuit) === 150;
    }

    public static function estWeekEnd(string $nuit): bool {
        $jourSemaine = (int) Dates::lire($nuit)->format('N'); // 1 = lundi ... 7 = dimanche
        return $jourSemaine === 5 || $jourSemaine === 6;
    }

    public static function prixNuit(int $prixBase, string $nuit): int {
        $weekend = self::estWeekEnd($nuit) ? self::MAJORATION_WEEKEND : 100;
        return intdiv($prixBase * self::coefficientSaison($nuit) * $weekend + 5000, 10000);
    }

    public static function detailNuits(int $prixBase, string $arrivee, string $depart): array {
        $detail = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $detail[] = [$nuit, self::prixNuit($prixBase, $nuit)];
        }
        return $detail;
    }

    public static function sousTotal(array $detail): int
    {
        $total = 0;
        foreach ($detail as [, $prix]) {
            $total += $prix;
        }
        return $total;
    }
    public static function sejourMinimal(string $arrivee, string $depart): int
    {
        $minimum = 1;
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $md = substr($nuit, 5);
            if ($md >= '12-24' || $md <= '01-01') {
                return 5;
            }
            if (self::estHauteSaison($nuit)) {
                $minimum = 3;
            }
        }
        return $minimum;
    }
    
    public static function erreursSejourMinimal(string $arrivee, string $depart): array
    {
        $minimum = self::sejourMinimal($arrivee, $depart);
        $nuits = Dates::ecartJours($arrivee, $depart);
        if ($nuits >= $minimum) {
            return [];
        }
        $periode = $minimum === 5 ? 'Noël et Nouvel An' : 'la haute saison';
        return ["Séjour minimal de $minimum nuits pour $periode (ce séjour en compte $nuits)."];
    }
}