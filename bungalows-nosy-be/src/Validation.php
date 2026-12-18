<?php

declare(strict_types=1);
namespace Bungalows;
class Validation {
    private const NUITS_MAX = 30;

    public static function datesValides($arrivee , $depart): bool {
        return Dates::lire($arrivee) !== null && Dates::lire($depart) !== null;
    }
    public static function erreurDates($arrivee, $depart , $now): array {
       $erreur = [];
       if($arrivee < $now) {
          $erreur[] = "L'arrivee ne peut pas etre dans le passe";
       }    
       if ($depart < $arrivee) {
        $erreur[] = "Le depart doit etre strictement apres l'arrivee";
       }
       return $erreur;
    }
}