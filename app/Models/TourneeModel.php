<?php

namespace App\Models;

use PDO;

class TourneeModel
{
    public function __construct(private PDO $db) {}

    public function getFormOptions(): array
    {
        return [
            'livreurs' => $this->db
                ->query('SELECT id_livreur, nom_livreur FROM livreurs ORDER BY nom_livreur')
                ->fetchAll(),
            'motos' => $this->db
                ->query('SELECT id_moto, num_moto FROM motos ORDER BY num_moto')
                ->fetchAll(),
            'distances' => $this->db
                ->query(
                    'SELECT dt.id_distance_tournees, d.nom_depot AS depot_depart,
                        z.nom_zone_livraison AS zone_livraison, dt.distance
                    FROM distance_tournees dt
                    INNER JOIN depots d ON d.id_depot = dt.id_depot
                    INNER JOIN zones_livraison z ON z.id_zone_livraison = dt.id_zone_livraison
                    ORDER BY d.nom_depot, z.nom_zone_livraison'
                )
                ->fetchAll(),
        ];
    }

    public function getDailyReport(?string $date = null): array
    {
        $sql = 'SELECT DATE(t.debut_date) AS jour,
                    m.num_moto,
                    l.nom_livreur,
                    dt.distance * 2 AS kilometres_effectues,
                    t.recette_livraison,
                    t.montant_carburant
                FROM tournees t
                INNER JOIN motos m ON m.id_moto = t.id_moto
                INNER JOIN livreurs l ON l.id_livreur = t.id_livreur
                INNER JOIN distance_tournees dt
                    ON dt.id_distance_tournees = t.id_distance_tournees';

        if ($date !== null) {
            $sql .= ' WHERE DATE(t.debut_date) = ?';
        }

        $sql .= ' ORDER BY DATE(t.debut_date), m.num_moto, t.debut_date, t.id_tournees';
        $statement = $this->db->prepare($sql);
        $statement->execute($date === null ? [] : [$date]);

        return $statement->fetchAll();
    }

    public function getProfitByMoto(): array
    {
        return $this->db->query(
            'SELECT m.id_moto,
                m.num_moto,
                COALESCE(SUM(t.recette_livraison), 0) AS total_recettes,
                COALESCE(SUM(t.montant_carburant), 0) AS total_carburant,
                COALESCE(SUM(t.recette_livraison - t.montant_carburant), 0) AS benefice_total
            FROM motos m
            LEFT JOIN tournees t ON t.id_moto = m.id_moto
            GROUP BY m.id_moto, m.num_moto
            ORDER BY m.num_moto'
        )->fetchAll();
    }

    public function create(
        int $idLivreur,
        int $idMoto,
        int $idDistance,
        string $debutDate,
        string $finDate,
        string $recette,
        string $carburant
    ): void {
        $statement = $this->db->prepare(
            'INSERT INTO tournees (
                id_livreur,
                id_moto,
                id_distance_tournees,
                debut_date,
                fin_date,
                recette_livraison,
                montant_carburant
            ) VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $statement->execute([
            $idLivreur,
            $idMoto,
            $idDistance,
            $debutDate,
            $finDate,
            $recette,
            $carburant,
        ]);
    }
}
