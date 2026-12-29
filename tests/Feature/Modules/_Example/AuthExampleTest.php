<?php

use Inertia\Testing\AssertableInertia;

test('displays the authentication example to a guest', function () {
    $this->get('/auth/example')
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('modules/_example/Pages/AuthExample')
            ->where('page.title', 'Connexion')
            ->where('page.subtitle', 'Exemple de page d’authentification'));
});

test('is hidden in production', function () {
    // Checked first, otherwise a missing route would make the test pass.
    $this->get('/auth/example')->assertOk();

    app()->detectEnvironment(fn () => 'production');

    $this->get('/auth/example')->assertNotFound();
});
