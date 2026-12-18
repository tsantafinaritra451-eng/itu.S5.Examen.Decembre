<?php 
declare(strict_types=1);
namespace Bungalows;
use PDO;

class Devis {

    public static function bungalow(PDO $db, int $id): ?array
    {
        $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function controler(PDO $db, array $demande, string $aujourdhui): array {
        $bungalow = self::bungalow($db, $demande['id_bungalow']);
        $erreurs = Validation::erreursDemande($demande, $bungalow, $aujourdhui);

        if ($erreurs === []) {
            $erreurs = Tarif::erreursSejourMinimal($demande['arrivee'], $demande['depart']);
            $disponibilites = new Disponibilites($db);
            if (!$disponibilites->estDisponible($demande['id_bungalow'], $demande['arrivee'], $demande['depart'])) {
                $erreurs[] = "Bungalow indisponible : occupé ou fermé sur au moins une nuit de ce séjour.";
            }
        }
        return $erreurs;
    }
    public static function devis(PDO $db, array $demande, string $aujourdhui): array {
        $erreurs = self::controler($db, $demande, $aujourdhui);

        $resultat = ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false];
        if ($erreurs !== []) {
            return $resultat;
        }

        $bungalow = self::bungalow($db, $demande['id_bungalow']);
        $detail = Tarif::detailNuits((int) $bungalow['prix_base'], $demande['arrivee'], $demande['depart']);
        $resultat['detail'] = $detail;
        $resultat['lignes'] = [
            ['Nombre de nuits', (string) count($detail)],
            ['Sous-total', Tarif::sousTotal($detail)],
        ];
        return $resultat;
    }
}