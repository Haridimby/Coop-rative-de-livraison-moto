<?php

namespace App\Controllers;

use App\Models\TourneeModel;
use Flight;
use PDOException;

class TourneeController
{
    public function create(): void
    {
        $success = $_SESSION['tournee_success'] ?? null;
        unset($_SESSION['tournee_success']);

        $options = $this->loadOptions();
        $this->renderForm(
            options: $options,
            databaseError: $options === null
                ? 'Connexion à la base des tournées impossible. Vérifiez la configuration MySQL et l’import de create_tables.sql.'
                : null,
            success: is_string($success) ? $success : null
        );
    }

    public function dailyReport(): void
    {
        $query = Flight::request()->query->getData();
        $date = $query['date'] ?? '';
        $date = is_scalar($date) ? (string) $date : '';
        $errors = [];

        if ($date !== '' && !$this->isValidDate($date)) {
            $errors[] = 'Saisissez une date valide.';
            $date = '';
        }

        try {
            $report = (new TourneeModel(Flight::tourneeDb()))
                ->getDailyReport($date === '' ? null : $date);
            Flight::render('tournee_rapport_journalier', [
                'date' => $date,
                'report' => $report,
                'errors' => $errors,
                'databaseError' => null,
            ]);
        } catch (PDOException $exception) {
            error_log('Daily tour report failed: ' . $exception->getMessage());
            Flight::render('tournee_rapport_journalier', [
                'date' => $date,
                'report' => [],
                'errors' => $errors,
                'databaseError' => 'Impossible de charger le rapport journalier. Vérifiez la connexion MySQL et les tables.',
            ]);
        }
    }

    public function profitByMoto(): void
    {
        try {
            $report = (new TourneeModel(Flight::tourneeDb()))->getProfitByMoto();
            Flight::render('benefice_par_moto', [
                'report' => $report,
                'databaseError' => null,
            ]);
        } catch (PDOException $exception) {
            error_log('Profit by motorcycle report failed: ' . $exception->getMessage());
            Flight::render('benefice_par_moto', [
                'report' => [],
                'databaseError' => 'Impossible de charger le bénéfice par moto. Vérifiez la connexion MySQL et les tables.',
            ]);
        }
    }

    public function store(): void
    {
        $submitted = Flight::request()->data->getData();
        $values = [];
        foreach ([
            'id_livreur',
            'id_moto',
            'id_distance_tournees',
            'debut_date',
            'fin_date',
            'recette_livraison',
            'montant_carburant',
        ] as $field) {
            $value = $submitted[$field] ?? '';
            $values[$field] = is_scalar($value) ? (string) $value : '';
        }

        $options = $this->loadOptions();
        if ($options === null) {
            $this->renderForm(
                $values,
                databaseError: 'Connexion à la base des tournées impossible. Vérifiez la configuration MySQL et l’import de create_tables.sql.'
            );
            return;
        }

        $errors = [];
        $idLivreur = $this->parseReferenceId($values['id_livreur'], $options['livreurs'], 'id_livreur');
        $idMoto = $this->parseReferenceId($values['id_moto'], $options['motos'], 'id_moto');
        $idDistance = $this->parseReferenceId(
            $values['id_distance_tournees'],
            $options['distances'],
            'id_distance_tournees'
        );
        $start = $this->parseDateTime($values['debut_date']);
        $end = $this->parseDateTime($values['fin_date']);

        if ($idLivreur === null) {
            $errors['id_livreur'] = 'Choisissez un livreur valide.';
        }
        if ($idMoto === null) {
            $errors['id_moto'] = 'Choisissez une moto valide.';
        }
        if ($idDistance === null) {
            $errors['id_distance_tournees'] = 'Choisissez un dépôt et une zone valides.';
        }
        if ($start === null) {
            $errors['debut_date'] = 'Saisissez une date et une heure de début valides.';
        }
        if ($end === null) {
            $errors['fin_date'] = 'Saisissez une date et une heure de fin valides.';
        } elseif ($start !== null && $end <= $start) {
            $errors['fin_date'] = 'La fin de la tournée doit être postérieure à son début.';
        }
        if (!$this->isValidAmount($values['recette_livraison'])) {
            $errors['recette_livraison'] = 'Saisissez une recette positive ou nulle, avec au plus deux décimales.';
        }
        if (!$this->isValidAmount($values['montant_carburant'])) {
            $errors['montant_carburant'] = 'Saisissez un montant de carburant positif ou nul, avec au plus deux décimales.';
        }

        if ($errors !== []) {
            $this->renderForm($values, $errors, $options);
            return;
        }

        if ($idLivreur === null || $idMoto === null || $idDistance === null || $start === null || $end === null) {
            return;
        }

        try {
            (new TourneeModel(Flight::tourneeDb()))->create(
                $idLivreur,
                $idMoto,
                $idDistance,
                $start->format('Y-m-d H:i:s'),
                $end->format('Y-m-d H:i:s'),
                $values['recette_livraison'],
                $values['montant_carburant']
            );
        } catch (PDOException $exception) {
            error_log('Tournee insert failed: ' . $exception->getMessage());
            $this->renderForm(
                $values,
                ['general' => 'La tournée n’a pas pu être enregistrée. Vérifiez les références et les contraintes de la base.'],
                $options
            );
            return;
        }

        $_SESSION['tournee_success'] = 'Tournée enregistrée avec succès.';
        Flight::redirect('/tournee/nouvelle');
    }

    private function loadOptions(): ?array
    {
        try {
            return (new TourneeModel(Flight::tourneeDb()))->getFormOptions();
        } catch (PDOException $exception) {
            error_log('Tournee database unavailable: ' . $exception->getMessage());
            return null;
        }
    }

    private function parseReferenceId(string $value, array $rows, string $column): ?int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            return null;
        }

        $validIds = array_map('intval', array_column($rows, $column));
        return in_array($id, $validIds, true) ? $id : null;
    }

    private function isValidAmount(string $value): bool
    {
        return preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $value) === 1;
    }

    private function renderForm(
        array $values = [],
        array $errors = [],
        ?array $options = null,
        ?string $databaseError = null,
        ?string $success = null
    ): void {
        Flight::render('tournee_form', [
            'values' => $values,
            'errors' => $errors,
            'livreurs' => $options['livreurs'] ?? [],
            'motos' => $options['motos'] ?? [],
            'distances' => $options['distances'] ?? [],
            'databaseError' => $databaseError,
            'success' => $success,
        ]);
    }

    private function parseDateTime(string $value): ?\DateTimeImmutable
    {
        if ($value === '') {
            return null;
        }

        $dateTime = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value);
        if ($dateTime === false || $dateTime->format('Y-m-d\TH:i') !== $value) {
            return null;
        }

        return $dateTime;
    }

    private function isValidDate(string $value): bool
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }
}
