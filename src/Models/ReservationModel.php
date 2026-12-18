<?php

declare(strict_types=1);

namespace Bungalows\Models;

use PDO;

final class ReservationModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function toutes(): array
    {
        return $this->db->query(
            'SELECT r.*, b.nom AS bungalow
                 FROM reservation r
                 JOIN bungalow b ON b.id = r.id_bungalow
                 ORDER BY r.arrivee, r.id'
        )->fetchAll();
    }

    public function estLibre(int $idBungalow, string $arrivee, string $depart, ?int $ignorer = null): bool
    {
        $sql = "SELECT (SELECT COUNT(*) FROM reservation
                    WHERE id_bungalow = :id AND statut = 'CONFIRMEE'
                    AND arrivee < :depart AND depart > :arrivee
                    AND (:ignorer IS NULL OR id != :ignorer))
              + (SELECT COUNT(*) FROM fermeture
                    WHERE id_bungalow = :id
                    AND debut < :depart
                    AND fin > :arrivee)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id'      => $idBungalow,
            ':arrivee' => $arrivee,
            ':depart'  => $depart,
            ':ignorer' => $ignorer,
        ]);

        return (int) $stmt->fetchColumn() === 0;
    }

    public function compterSejoursTermines(string $email, string $jour): int
    {
        $email = strtolower(trim($email));
        if ($email === '') {
            return 0;
        }

        $sql = "SELECT COUNT(*) FROM reservation
                    WHERE LOWER(TRIM(email)) = :email
                    AND statut = 'CONFIRMEE'
                    AND depart <= :jour";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':email' => $email,
            ':jour' => $jour,
        ]);

        return (int) $stmt->fetchColumn();
    }

    public function inserer(
        int $idBungalow,
        string $client,
        string $email,
        string $arrivee,
        string $depart,
        int $adultes,
        int $enfants,
        int $net,
        int $taxe,
        int $verse,
        string $jour
    ): int {
        $sql = "INSERT INTO reservation
                    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le) 
                VALUES
                    (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants, 'CONFIRMEE', :net, :taxe, :verse, :cree_le)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_bungalow' => $idBungalow,
            ':nom_client'  => $client,
            ':email'       => $email,
            ':arrivee'     => $arrivee,
            ':depart'      => $depart,
            ':adultes'     => $adultes,
            ':enfants'     => $enfants,
            ':net'         => $net,
            ':taxe'        => $taxe,
            ':verse'       => $verse,
            ':cree_le'     => $jour,
        ]);

        return (int) $this->db->lastInsertId();
    }

        public function trouver(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM reservation WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function annuler(int $id, int $penalite, int $remboursement, string $dateAnnulation): void
    {
        $stmt = $this->db->prepare(
            "UPDATE reservation
                SET statut = 'ANNULEE',
                    penalite = :penalite,
                    remboursement = :remboursement,
                    annulee_le = :date
              WHERE id = :id AND statut = 'CONFIRMEE'"
        );
        $stmt->execute([
            ':penalite'      => $penalite,
            ':remboursement' => $remboursement,
            ':date'          => $dateAnnulation,
            ':id'            => $id,
        ]);
    }
}
