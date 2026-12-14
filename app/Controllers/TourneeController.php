<?php

namespace App\Controllers;

use Flight;

class TourneeController
{
    public function create(): void
    {
        Flight::render('tournee_form');
    }
}
