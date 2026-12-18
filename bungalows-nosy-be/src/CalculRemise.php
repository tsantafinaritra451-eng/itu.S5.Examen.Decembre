<?php

namespace Bungalows;

final class CalculRemise
{
    public function calculer(
        int $sousTotal,
        int $pourcentageLongueDuree,
        int $pourcentageFidelite
    ): array {

        if ($pourcentageLongueDuree >= $pourcentageFidelite ) {
            $pourcentage = $pourcentageLongueDuree;
        } else {
            $pourcentage = $pourcentageFidelite;
        }

        $montantRemise = (int) round(
            $sousTotal * $pourcentage / 100,
            0,
            PHP_ROUND_HALF_UP
        );

        $net = $sousTotal - $montantRemise;

        return [
            'pourcentage' => $pourcentage,
            'montantRemise' => $montantRemise,
            'net' => $net
        ];
    }
}