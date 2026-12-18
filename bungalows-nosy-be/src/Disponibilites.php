<?php

namespace Bungalows;

use PDO;

final class Disponibilites
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function estDisponible(
        int $id_bungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerReservationId = null
    ): bool {

        $sql = "
            SELECT COUNT(*)
            FROM (
                SELECT id
                FROM reservation
                WHERE id_bungalow = :id_bungalow
                AND statut = 'CONFIRMEE'
                AND arrivee < :depart
                AND depart > :arrivee
                AND (:ignorer_id IS NULL OR id != :ignorer_id)

                UNION ALL

                SELECT id
                FROM fermeture
                WHERE id_bungalow = :id_bungalow
                AND debut < :depart
                AND fin > :arrivee
            ) AS conflits
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id_bungalow' => $id_bungalow,
            ':arrivee' => $arrivee,
            ':depart' => $depart,
            ':ignorer_id' => $ignorerReservationId
        ]);

        $conflits = (int) $stmt->fetchColumn();

        return $conflits === 0;
    }
}