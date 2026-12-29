<?php

namespace App\Modules\_Example\Http\Controllers;

use App\Modules\Core\Dtos\PageDto;
use App\Modules\Core\Http\Controllers\PageController;
use Inertia\Response;

/**
 * Shows the authentication layout until the real login exists.
 */
class AuthExampleController extends PageController
{
    public function __invoke(): Response
    {
        return $this->renderPage(new PageDto(
            component: 'modules/_example/Pages/AuthExample',
            title: 'Connexion',
            subtitle: 'Exemple de page d’authentification',
        ));
    }
}
