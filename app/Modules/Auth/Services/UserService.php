<?php

namespace App\Modules\Auth\Services;

use App\Modules\Auth\Dtos\CreateUserDto;
use App\Modules\Auth\Dtos\UpdateProfileDto;
use App\Modules\Auth\Enums\UserRole;
use App\Modules\Auth\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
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
            $this->failForUsedEmail();
        }
    }

    /**
     * @throws ValidationException
     */
    public function updateProfile(User $user, UpdateProfileDto $data): void
    {
        $previous = clone $user;

        $user->fill([
            'first_name' => $data->firstName,
            'last_name' => $data->lastName,
            'email' => $data->email,
        ]);

        try {
            DB::transaction(function () use ($user, $previous): void {
                if ($user->isDirty('email')) {
                    // Password links are stored by email: this one would work for the next owner of the address.
                    Password::deleteToken($previous);
                }

                $user->save();
            });
        } catch (UniqueConstraintViolationException) {
            $this->failForUsedEmail();
        }
    }

    public function changeRole(User $user, UserRole $role): User
    {
        return DB::transaction(fn (): User => $user->syncRoles($role));
    }

    /**
     * Relying on the database, not on a query before, also covers two changes at the same time.
     *
     * @throws ValidationException
     */
    private function failForUsedEmail(): never
    {
        throw ValidationException::withMessages([
            'email' => __('validation.unique', ['attribute' => __('validation.attributes.email')]),
        ]);
    }
}
