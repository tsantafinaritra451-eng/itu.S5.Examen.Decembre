<?php

namespace Bungalows;

use PDO;

final class Fidelite
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function pourcentageFidelite(
        string $email,
        string $arrivee,
        string $depart,
        string $dateDuJour
    ): int {

        // 1. Vérifier si une nuit du séjour est en haute saison
        $nuits = Dates::nuits($arrivee, $depart);

        foreach ($nuits as $nuit) {

            if (Tarif::coefficientSaison($nuit) == 150) {
                return 0;
            }
            // if ((
            //     ($moisJour >= '07-15' && $moisJour <= '09-15') ||
            //     ($moisJour >= '12-15' || $moisJour <= '01-05')
            // ) {
            //     return 0;
            // }
        }

        $sql = "
            SELECT COUNT(*)
            FROM reservation
            WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email))
            AND statut = 'CONFIRMEE'
            AND depart <= :date_du_jour
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':email' => $email,
            ':date_du_jour' => $dateDuJour
        ]);

        $nombreSejours = (int) $stmt->fetchColumn();

        // 3. Déterminer le pourcentage de fidélité
        if ($nombreSejours >= 5) {
            return 8;
        } elseif ($nombreSejours >= 2) {
            return 5;
        }

        return 0;
    }
}