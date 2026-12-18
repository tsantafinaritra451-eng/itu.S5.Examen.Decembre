<?php

declare(strict_types=1);
namespace Bungalows;
class Validation {
    private const NUITS_MAX = 30;

    public static function datesValides(string $arrivee , string $depart): bool {
        return Dates::lire($arrivee) !== null && Dates::lire($depart) !== null;
    }
    public static function erreurDates(string $arrivee, string $depart , string $now): array {
       $erreur = [];
       if($arrivee < $now) {
          $erreur[] = "L'arrivee ne peut pas etre dans le passe";
       }    
       if ($depart < $arrivee) {
        $erreur[] = "Le depart doit etre strictement apres l'arrivee";
       }
       return $erreur;
    }

    public static function erreursDuree(string $arrivee, string $depart, int $adultes) {
        $erreur = [];
        if ($depart > $arrivee && Dates::ecartJours($arrivee, $depart) > self::NUITS_MAX) {
            $erreur[] = "Un sejour dure " .self::NUITS_MAX . " nuits au plus";
        }
        if ($adultes < 1) {
            $erreur[] = "il faut au moins un adulte";
        }
        return $erreur;
    }

    public static function erreurCapacite(int $adultes, int $enfants, int $capacite) {
        $places = $adultes + intdiv($enfants + 1, 2);
        if($places > $capacite) {
            return ["Capacite depasse : $places places necessaires pour un bungalow de $capacite"];        
        }
        return [];
    }
    
    public static function erreursDemande(array $demande, ?array $bungalow, string $aujourdhui): array {
        $arrivee = $demande['arrivee'];
        $depart = $demande['depart'];
        if (!self::datesValides($arrivee, $depart)) {
            return ["Les dates doivent être de vraies dates au format AAAA-MM-JJ."];
        }
        $erreurs = array_merge(
            self::erreurDates($arrivee, $depart, $aujourdhui),
            self::erreursDuree($arrivee, $depart, $demande['adultes'])
        );

        if ($demande['enfants'] < 0) {
            $erreurs[] = "Le nombre d'enfants ne peut pas être négatif.";
        }
        if ($bungalow === null) {
            $erreurs[] = "Ce bungalow n'existe pas.";
        } else {
            $erreurs = array_merge($erreurs, self::erreurCapacite($demande['adultes'], $demande['enfants'], (int) $bungalow['capacite']));
        }
        return $erreurs;
    }

}