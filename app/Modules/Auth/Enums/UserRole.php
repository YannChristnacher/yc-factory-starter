<?php

namespace App\Modules\Auth\Enums;

/**
 * Each case must exist in the roles table: add a migration with every new role.
 */
enum UserRole: string
{
    case User = 'user';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::User => 'Utilisateur',
            self::Admin => 'Administrateur',
        };
    }
}
