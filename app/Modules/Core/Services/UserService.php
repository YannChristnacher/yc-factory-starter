<?php

namespace App\Modules\Core\Services;

use App\Modules\Core\Dtos\CreateUserDto;
use App\Modules\Core\Enums\UserRole;
use App\Modules\Core\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * The only place that gives roles: the package allows several per user, the application only one.
 */
class UserService
{
    /**
     * @throws ValidationException
     */
    public function create(CreateUserDto $data): User
    {
        try {
            return DB::transaction(function () use ($data): User {
                $user = User::query()->create([
                    'first_name' => $data->firstName,
                    'last_name' => $data->lastName,
                    'email' => $data->email,
                    'password' => $data->password,
                ]);

                return $user->assignRole($data->role);
            });
        } catch (UniqueConstraintViolationException) {
            // Relying on the database also covers two creations at the same time.
            throw ValidationException::withMessages([
                'email' => __('validation.unique', ['attribute' => __('validation.attributes.email')]),
            ]);
        }
    }

    public function changeRole(User $user, UserRole $role): User
    {
        return DB::transaction(fn (): User => $user->syncRoles($role));
    }
}
