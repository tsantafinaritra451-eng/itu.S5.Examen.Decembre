<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

class Devis
{
    public static function bungalow(PDO $db, int $id): ?array
    {
        $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public static function controler(
        PDO $db,
        array $demande,
        string $aujourdhui
    ): array {

        $bungalow = self::bungalow($db, $demande['id_bungalow']);

        $erreurs = Validation::erreursDemande(
            $demande,
            $bungalow,
            $aujourdhui
        );

        if ($erreurs === []) {

            $erreurs = Tarif::erreursSejourMinimal(
                $demande['arrivee'],
                $demande['depart']
            );

            $disponibilites = new Disponibilites($db);

            if (!$disponibilites->estDisponible(
                $demande['id_bungalow'],
                $demande['arrivee'],
                $demande['depart']
            )) {
                $erreurs[] = "Bungalow indisponible : occupé ou fermé sur au moins une nuit de ce séjour.";
            }
        }

        return $erreurs;
    }

    public static function devis(
        PDO $db,
        array $demande,
        string $aujourdhui
    ): array {

        // 1. Vérifier la demande
        $erreurs = self::controler($db, $demande, $aujourdhui);

        $resultat = [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => false
        ];

        if ($erreurs !== []) {
            return $resultat;
        }

        // 2. Récupérer le bungalow
        $bungalow = self::bungalow(
            $db,
            (int) $demande['id_bungalow']
        );

        // 3. Calculer les prix des nuits (R5)
        $detail = Tarif::detailNuits(
            (int) $bungalow['prix_base'],
            $demande['arrivee'],
            $demande['depart']
        );

        $nombreNuits = count($detail);

        $sousTotal = Tarif::sousTotal($detail);

        // 4. Calculer la remise longue durée (R8)
        $remise = new Remise();

        $pourcentageLongueDuree =
            $remise->pourcentageLongueDuree($nombreNuits);

        // 5. Calculer la remise fidélité (R9)
        $fidelite = new Fidelite($db);

        $pourcentageFidelite = $fidelite->pourcentageFidelite(
            $demande['email'],
            $demande['arrivee'],
            $demande['depart'],
            $aujourdhui
        );

        // 6. Appliquer une seule remise (R10)
        $calculRemise = new CalculRemise();

        $resultatRemise = $calculRemise->calculer(
            $sousTotal,
            $pourcentageLongueDuree,
            $pourcentageFidelite
        );

        $pourcentage = $resultatRemise['pourcentage'];
        $montantRemise = $resultatRemise['montantRemise'];
        $net = $resultatRemise['net'];

        // 7. Calculer la taxe touristique (R11)
        $taxeCalcul = new Taxe();

        $taxe = $taxeCalcul->calculer(
            (int) $demande['adultes'],
            $nombreNuits
        );

        // 8. Calculer l'acompte (R12)
        $acompteCalcul = new Acompte();

        $acompte = $acompteCalcul->calculer(
            $net,
            $demande['arrivee'],
            $aujourdhui
        );

        // 9. Préparer les informations à afficher
        $resultat['detail'] = $detail;

        $resultat['lignes'] = [
            ['Nombre de nuits', $nombreNuits],
            ['Sous-total', $sousTotal],
            ['Remise appliquée (' . $pourcentage . '%)', $montantRemise],
            ['Net après remise', $net],
            ['Taxe touristique (à payer sur place)', $taxe],
            ['Acompte à payer en ligne', $acompte]
        ];

        // Informations utiles pour la réservation
        $resultat['sousTotal'] = $sousTotal;
        $resultat['pourcentageRemise'] = $pourcentage;
        $resultat['montantRemise'] = $montantRemise;
        $resultat['net'] = $net;
        $resultat['taxe'] = $taxe;
        $resultat['verse'] = $acompte;
        $resultat['reservable'] = true;
        return $resultat;
    }
}