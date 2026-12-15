<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Profile;
use App\services\UserService;
use App\traits\ResponseHandler;
use App\Http\Resources\UserResource;

class UserController extends Controller {
    
    use ResponseHandler;

    public function __construct( protected UserService $userService ) {}

    public function getUsers() {

        $users = $this->userService->index();

        return $this->sendResponse( UserResource::collection( $users ));
    }

    public function deleteUsers() {

        User::truncate();
        Profile::truncate();
    }
}
