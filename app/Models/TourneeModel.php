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
                ->query('SELECT id_distance_tournees, depot_depart, zone_livraison, distance FROM distance_tournees ORDER BY depot_depart, zone_livraison')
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
