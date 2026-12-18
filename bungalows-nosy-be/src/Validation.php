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

}