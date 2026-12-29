<?php

use App\Modules\Core\Dtos\PageDto;
use App\Modules\Core\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use Inertia\Response;
use Inertia\Testing\AssertableInertia;

/**
 * Registers a route whose controller renders the given page.
 */
function routeRendering(PageDto $page): void
{
    $controller = new class($page) extends PageController
    {
        public function __construct(private readonly PageDto $page) {}

        public function show(): Response
        {
            return $this->renderPage($this->page);
        }
    };

    Route::middleware('web')->get('/test-page', fn () => $controller->show());
}

test('sends the title, the subtitle and the free props', function () {
    routeRendering(new PageDto(
        component: 'modules/core/Pages/Welcome',
        title: 'Titre',
        subtitle: 'Sous-titre',
        props: ['title' => 'Article', 'count' => 3],
    ));

    $this->get('/test-page')
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('modules/core/Pages/Welcome')
            ->where('page', ['title' => 'Titre', 'subtitle' => 'Sous-titre'])
            ->where('title', 'Article')
            ->where('count', 3));
});

test('sends a null subtitle when there is none', function () {
    routeRendering(new PageDto(component: 'modules/core/Pages/Welcome', title: 'Titre'));

    $this->get('/test-page')
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->where('page', ['title' => 'Titre', 'subtitle' => null]));
});

test('keeps the title on a partial reload', function () {
    routeRendering(new PageDto(
        component: 'modules/core/Pages/Welcome',
        title: 'Titre',
        props: ['count' => 3, 'other' => 4],
    ));

    $this->get('/test-page')
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->reloadOnly('count', fn (AssertableInertia $reload) => $reload
                ->where('page.title', 'Titre')
                ->where('count', 3)
                ->missing('other')));
});
