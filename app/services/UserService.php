<?php

namespace App\services;

use App\Models\User;

class UserService {

    public function __construct() {}

    public function index() {

        $users = User::with( "profile.city" )->get();

        return $users;
    }
}