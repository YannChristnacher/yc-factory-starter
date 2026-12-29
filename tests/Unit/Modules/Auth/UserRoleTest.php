<?php

use App\Modules\Auth\Enums\UserRole;

test('has a French label', function (UserRole $role, string $label) {
    expect($role->label())->toBe($label);
})->with([
    'user' => [UserRole::User, 'Utilisateur'],
    'admin' => [UserRole::Admin, 'Administrateur'],
]);
