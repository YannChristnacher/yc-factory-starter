<?php

namespace Database\Seeders;

use App\Modules\Core\Dtos\CreateUserDto;
use App\Modules\Core\Enums\UserRole;
use App\Modules\Core\Models\User;
use App\Modules\Core\Services\UserService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(UserService $users): void
    {
        // The password of these accounts is public.
        if (app()->isProduction()) {
            return;
        }

        foreach (UserRole::cases() as $role) {
            $email = "{$role->value}@example.com";

            if (User::query()->where('email', $email)->doesntExist()) {
                $users->create(new CreateUserDto(
                    firstName: 'Test',
                    lastName: $role->label(),
                    email: $email,
                    password: 'password',
                    role: $role,
                ));
            }
        }
    }
}
