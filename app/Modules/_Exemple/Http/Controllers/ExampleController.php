<?php

namespace App\Modules\_Exemple\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class ExampleController
{
    public function index(): Response
    {
        return Inertia::render('modules/_exemple/Pages/Index', []);
    }
}
