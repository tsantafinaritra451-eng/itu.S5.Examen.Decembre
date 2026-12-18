<?php
declare(strict_types=1);
namespace Bungalows;
use PDO;


class Annulation {

    public static function pourcentage(int $jours, bool $hauteSaison): int {
        $facteur = $hauteSaison ? 2 : 1;
        if ($jours >= 14 * $facteur) {
            return 0;
        }
        if ($jours >= 7 * $facteur) {
            return 30;
        }
        if ($jours >= 2 * $facteur) {
            return 70;
        }
        return 100;
    }
    /**
        *@return array{jours:int, haute_saison:bool, pourcentage:int, penalite:int, remboursement:int, reste_du:int}
    */
    public static function calculer(array $reservation, string $dateAnnulation): array{

        $net = (int) $reservation['net'];
        $verse = (int) $reservation['verse'];

        $jours = Dates::ecartJours($dateAnnulation, $reservation['arrivee']); // négatif si l'arrivée est dépassée
        $hauteSaison = Tarif::estHauteSaison($reservation['arrivee']);          // R14 : seule la nuit d'arrivée compte
        $pourcentage = self::pourcentage($jours, $hauteSaison);

        $penalite = intdiv($net * $pourcentage + 50, 100); // arrondi à l'ariary le plus proche, sans float

        return [
            'jours' => $jours,
            'haute_saison' => $hauteSaison,
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }
    public static function erreurs(?array $reservation, string $dateAnnulation): array
    {
        if (Dates::lire($dateAnnulation) === null) {
            return ["La date du jour doit être une vraie date au format AAAA-MM-JJ."];
        }
        if ($reservation === null) {
            return ["Réservation inconnue."];
        }
        if ($reservation['statut'] === 'ANNULEE') {
            return ["Cette réservation est déjà annulée."];
        }
        if ($dateAnnulation >= $reservation['depart']) {
            return ["Séjour terminé : une réservation ne peut plus être annulée à partir de la date de départ."];
        }
        return [];
    }

    /** 
     * @return array{erreurs:array, calcul:?array, message:array{type:string, texte:string}}
    */
     public static function annuler(PDO $db, int $id, string $dateAnnulation): array
    {
        $stmt = $db->prepare('SELECT * FROM reservation WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $reservation = $stmt->fetch() ?: null;

        $erreurs = self::erreurs($reservation, $dateAnnulation);
        if ($erreurs === []) {
            
            $calcul = self::calculer($reservation, $dateAnnulation);            
            $maj = $db->prepare(
                "UPDATE reservation
                    SET statut = 'ANNULEE', penalite = :penalite, remboursement = :remboursement, annulee_le = :date
                  WHERE id = :id AND statut = 'CONFIRMEE'"
            );
            $maj->execute([
                'penalite' => $calcul['penalite'],
                'remboursement' => $calcul['remboursement'],
                'date' => $dateAnnulation,
                'id' => $id,
            ]);
            if ($maj->rowCount() === 1) {
                return ['erreurs' => [], 'calcul' => $calcul, 'message' => [
                    'type' => 'ok',
                    'texte' => "Réservation n° $id annulée ({$calcul['jours']} jours avant l'arrivée, pénalité {$calcul['pourcentage']} %). "
                        . 'Pénalité : ' . self::ar($calcul['penalite']) . ', remboursement : ' . self::ar($calcul['remboursement'])
                        . ', reste dû : ' . self::ar($calcul['reste_du']) . '.',
                ]];
            }
            $erreurs = ["Cette réservation est déjà annulée."];
        }
        return ['erreurs' => $erreurs, 'calcul' => null, 'message' => ['type' => 'erreur', 'texte' => implode(' ', $erreurs)]];
    }

    private static function ar(int $montant): string
    {
        return number_format($montant, 0, ',', ' ') . ' Ar';
    }


}