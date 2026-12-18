<?php
require __DIR__ . '/vendor/autoload.php';

use Bungalows\Tarif;

function verifier(string $nom, bool $ok, string $info = ''): void
{
    echo ($ok ? 'OK    ' : 'ECHEC '), $nom, $info !== '' ? " : $info" : '', "\n";
}

// R6 : prix d'une nuit (Vanille, 180 000 Ar)
verifier('jeudi 4 février 2027 = 180 000',     Tarif::prixNuit(180000, '2027-02-04') === 180000);
verifier('vendredi 5 février 2027 = 216 000',  Tarif::prixNuit(180000, '2027-02-05') === 216000);
verifier('vendredi 16 juillet 2027 = 324 000', Tarif::prixNuit(180000, '2027-07-16') === 324000);

// R5 + R6 : sous-totaux des exemples du sujet [prix de base, arrivée, départ, nuits, sous-total]
$exemples = [
    'A' => [180000, '2027-02-04', '2027-02-07', 3, 612000],
    'B' => [180000, '2027-02-08', '2027-02-15', 7, 1332000],
    'D' => [180000, '2027-02-08', '2027-02-13', 5, 936000],
    'E' => [180000, '2027-07-13', '2027-07-18', 5, 1350000],
    'F' => [250000, '2027-03-01', '2027-03-15', 14, 3700000],
    'G' => [250000, '2027-03-01', '2027-03-11', 10, 2600000],
    'H' => [180000, '2027-12-28', '2028-01-03', 6, 1728000],
];
foreach ($exemples as $nom => [$base, $arrivee, $depart, $nuits, $attendu]) {
    $detail = Tarif::detailNuits($base, $arrivee, $depart);
    $total = Tarif::sousTotal($detail);
    verifier("exemple $nom : $nuits nuits, $attendu", count($detail) === $nuits && $total === $attendu, "$total");
}

// R5 : bornes des saisons (nuit => coefficient attendu)
$saisons = [
    '2027-04-30' => 100, '2027-05-01' => 120, '2027-07-14' => 120, '2027-07-15' => 150,
    '2027-09-15' => 150, '2027-09-16' => 120, '2027-11-30' => 120, '2027-12-01' => 100,
    '2027-12-14' => 100, '2027-12-15' => 150, '2028-01-05' => 150, '2028-01-06' => 100,
];
foreach ($saisons as $nuit => $attendu) {
    verifier("saison du $nuit = $attendu", Tarif::coefficientSaison($nuit) === $attendu);
}

// R7 : séjour minimal [arrivée, départ, minimum attendu]
$minimums = [
    ['2027-12-24', '2027-12-27', 5],  // Noël : 5 nuits
    ['2027-07-14', '2027-07-16', 3],  // une nuit de haute saison : 3 nuits
    ['2027-12-20', '2027-12-23', 3],  // 20 au 22 décembre : haute saison
    ['2027-12-14', '2027-12-15', 1],  // saison basse : 1 nuit
    ['2028-01-01', '2028-01-02', 5],  // nuit du 1er janvier : 5 nuits
];
foreach ($minimums as [$arrivee, $depart, $attendu]) {
    verifier("séjour minimal $arrivee → $depart = $attendu",
        Tarif::sejourMinimal($arrivee, $depart) === $attendu);
}

// R7 : refus ou accepté
verifier('24 → 27 déc 2027 : refus',      count(Tarif::erreursSejourMinimal('2027-12-24', '2027-12-27')) === 1);
verifier('14 → 16 juil 2027 : refus',     count(Tarif::erreursSejourMinimal('2027-07-14', '2027-07-16')) === 1);
verifier('20 → 23 déc 2027 : accepté',    Tarif::erreursSejourMinimal('2027-12-20', '2027-12-23') === []);
