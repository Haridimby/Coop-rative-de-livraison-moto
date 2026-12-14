<?php

namespace App\Controllers;

use Flight;

class TourneeController
{
    public function create(): void
    {
        $this->renderForm();
    }

    public function store(): void
    {
        $submitted = Flight::request()->data->getData();
        $values = [];
        foreach (['debut_date', 'fin_date', 'recette_livraison', 'montant_carburant'] as $field) {
            $value = $submitted[$field] ?? '';
            $values[$field] = is_scalar($value) ? (string) $value : '';
        }

        $errors = [];
        $start = $this->parseDateTime($values['debut_date']);
        $end = $this->parseDateTime($values['fin_date']);

        if ($start === null) {
            $errors['debut_date'] = 'Saisissez une date et une heure de début valides.';
        }
        if ($end === null) {
            $errors['fin_date'] = 'Saisissez une date et une heure de fin valides.';
        } elseif ($start !== null && $end <= $start) {
            $errors['fin_date'] = 'La fin de la tournée doit être postérieure à son début.';
        }

        if ($errors !== []) {
            $this->renderForm($values, $errors);
            return;
        }

        $this->renderForm($values, [], 'Contrôle réussi : la fin est postérieure au début. La tournée n’est pas encore enregistrée.');
    }

    private function renderForm(array $values = [], array $errors = [], ?string $success = null): void
    {
        Flight::render('tournee_form', [
            'values' => $values,
            'errors' => $errors,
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
}
