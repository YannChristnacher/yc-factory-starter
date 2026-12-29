<?php

use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator;

// The section has no page of its own, so no link.
Breadcrumbs::for('administration', fn (Generator $trail) => $trail
    ->parent('home')
    ->push('Administration'));

Breadcrumbs::for('administration.users.index', fn (Generator $trail) => $trail
    ->parent('administration')
    ->push('Utilisateurs', route('administration.users.index')));

Breadcrumbs::for('administration.users.create', fn (Generator $trail) => $trail
    ->parent('administration.users.index')
    ->push('Nouvel utilisateur', route('administration.users.create')));
