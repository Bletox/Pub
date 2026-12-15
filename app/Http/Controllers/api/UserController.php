<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Profile;
use App\services\UserService;
use App\traits\ResponseHandler;

class UserController extends Controller {
    
    use ResponseHandler;
    
    public function __construct( protected UserService $userService ) {}

    public function getUsers() {

        $users = $this->userService->index();

        return $this->sendResponse( $users );
    }
}
