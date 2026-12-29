<?php

use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator;

// Required for every page, even if the authentication layout does not display them.
Breadcrumbs::for('auth.login', fn (Generator $trail) => $trail
    ->push('Connexion', route('auth.login')));

Breadcrumbs::for('auth.password.reset', fn (Generator $trail, string $token) => $trail
    ->push('Nouveau mot de passe', route('auth.password.reset', $token)));
