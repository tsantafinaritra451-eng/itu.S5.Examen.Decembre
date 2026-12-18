<?php

namespace Bungalows;

final class Remise
{
    public function pourcentageLongueDuree(int $nombreNuit, int $sousTotal): int
    {

        if ($nombreNuit >= 14) {
            return 15;
        } elseif ($nombreNuit >= 7) {
            return 10;
        }

        return 0;
    }
}