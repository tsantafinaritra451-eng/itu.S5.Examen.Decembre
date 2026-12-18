<?php

namespace Bungalows;

use DateTimeImmutable;

final class Acompte
{
    public function calculer(
        int $net,
        string $arrivee,
        string $dateDuJour
    ): int {

        $dateArrivee = new DateTimeImmutable($arrivee);
        $aujourdHui = new DateTimeImmutable($dateDuJour);

        // Calculer le nombre de jours avant l'arrivée
        $joursAvantArrivee = (int) $aujourdHui->diff($dateArrivee)->format('%r%a');

        if ($joursAvantArrivee < 7) {
            return $net;
        }

        // Calculer 30 % du net
        $acompte = $net * 30 / 100;

        $acompte = (int) (ceil($acompte / 1000) * 1000);

        return min($acompte, $net);
    }
}