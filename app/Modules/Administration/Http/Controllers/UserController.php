<?php

namespace App\Modules\Administration\Http\Controllers;

use App\Modules\Administration\Services\UserListService;
use App\Modules\Core\Dtos\PageDto;
use App\Modules\Core\Http\Controllers\PageController;
use Illuminate\Http\Request;
use Inertia\Response;

class UserController extends PageController
{
    public function __construct(private readonly UserListService $list) {}

    public function index(Request $request): Response
    {
        return $this->renderPage(new PageDto(
            component: 'modules/administration/Pages/Users/Index',
            title: 'Utilisateurs',
            props: ['users' => $this->list->list($request)],
        ));
    }
}
