<?php

namespace Bungalows;

final class Taxe
{
    public function calculer(int $nombreAdultes, int $nombreNuits): int
    {
        $nuitsTaxables = min($nombreNuits, 7);

        $taxe = 2000 * $nombreAdultes * $nuitsTaxables;

        return $taxe;
    }
}