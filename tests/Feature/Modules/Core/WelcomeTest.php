<?php

use Inertia\Testing\AssertableInertia;

test('displays the home page with its title', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('modules/core/Pages/Welcome')
            ->where('page', [
                'title' => 'Accueil',
                'subtitle' => null,
                'breadcrumbs' => [['label' => 'Accueil']],
            ]));
});
