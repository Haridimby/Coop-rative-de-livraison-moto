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
