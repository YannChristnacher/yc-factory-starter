<?php

use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator;

Breadcrumbs::for('example.tasks.index', fn (Generator $trail) => $trail
    ->parent('home')
    ->push('Tâches', route('example.tasks.index')));

Breadcrumbs::for('example.auth', fn (Generator $trail) => $trail
    ->push('Connexion', route('example.auth')));
