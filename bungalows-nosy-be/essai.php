<?php
require __DIR__ . '/vendor/autoload.php';

use Bungalows\Validation;

$jour = '2026-12-18';
$ylang = ['capacite' => 2];
$vanille = ['capacite' => 4];

// [nom du test, bungalow, arrivée, départ, adultes, enfants, nombre de refus attendu]
$cas = [
    ['Ylang 2/1 : capacité',            $ylang,   '2027-02-10', '2027-02-13', 2, 1, 1],
    ['Vanille 2/4 : accepté',           $vanille, '2027-02-10', '2027-02-13', 2, 4, 0],
    ['Vanille 2/5 : capacité',          $vanille, '2027-02-10', '2027-02-13', 2, 5, 1],
    ['Vanille 0/1 : un adulte',         $vanille, '2027-02-10', '2027-02-13', 0, 1, 1],
    ['30 février : date invalide',      $vanille, '2027-02-30', '2027-03-04', 2, 0, 1],
    ['Format 2027-2-5',                 $vanille, '2027-2-5',   '2027-02-08', 2, 0, 1],
    ['10 → 10 : départ pas après',      $vanille, '2027-02-10', '2027-02-10', 2, 0, 1],
    ['10 fév → 13 mars : 31 nuits',     $vanille, '2027-02-10', '2027-03-13', 2, 0, 1],
    ['30 nuits exactement : accepté',   $vanille, '2027-02-10', '2027-03-12', 2, 0, 0],
    ['Arrivée dans le passé',           $ylang,   '2026-12-10', '2026-12-12', 2, 0, 1],
    ['Arrivée le jour même : permis',   $ylang,   '2026-12-18', '2026-12-20', 2, 0, 0],
    ['Bungalow inexistant',             null,     '2027-02-10', '2027-02-13', 2, 0, 1],
    ['Cumul : durée + adulte + capacité', $ylang, '2027-02-10', '2027-03-20', 0, 9, 3],
    ['Date invalide + autres erreurs : seul le refus de date', $ylang, '2027-02-30', '2027-03-04', 0, 9, 1],
];

foreach ($cas as [$nom, $bungalow, $arrivee, $depart, $adultes, $enfants, $attendu]) {
    $erreurs = Validation::erreursDemande(
        ['arrivee' => $arrivee, 'depart' => $depart, 'adultes' => $adultes, 'enfants' => $enfants],
        $bungalow,
        $jour
    );
    echo count($erreurs) === $attendu ? 'OK    ' : 'ECHEC ';
    echo $nom, ' : ', implode(' | ', $erreurs) ?: 'aucun refus', "\n";
}