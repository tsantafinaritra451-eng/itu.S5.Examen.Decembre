<?php

namespace Bungalows;

final class Remise
{
    public function remise(int $nombreNuit, int $sousTotal): int
    {
        $pourcentage = 0;

        if ($nombreNuit >= 14) {
            $pourcentage = 15;
        } elseif ($nombreNuit >= 7) {
            $pourcentage = 10;
        }

        $remise = ($sousTotal * $pourcentage) / 100;

        return (int) round($remise, 0, PHP_ROUND_HALF_UP);
    }
}