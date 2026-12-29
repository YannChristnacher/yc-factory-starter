<?php

namespace App\Modules\Core\Dtos;

use App\Modules\Core\Enums\UserRole;
use SensitiveParameter;

final readonly class CreateUserDto
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $email,
        #[SensitiveParameter] public string $password,
        public UserRole $role = UserRole::User,
    ) {}
}
