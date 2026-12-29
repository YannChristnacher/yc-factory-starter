<?php

use App\Modules\Core\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Hash;

test('creates one account per role, even when run twice', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    $users = User::query()->get()->keyBy('email');

    expect($users)->toHaveCount(2)
        ->and($users['user@example.com']->getRoleNames()->all())->toBe(['user'])
        ->and($users['admin@example.com']->getRoleNames()->all())->toBe(['admin'])
        ->and(Hash::check('password', $users['admin@example.com']->password))->toBeTrue();
});

test('creates no account in production', function () {
    app()->detectEnvironment(fn () => 'production');

    $this->artisan('db:seed', ['--force' => true])->assertSuccessful()->run();

    expect(User::query()->count())->toBe(0);
});
