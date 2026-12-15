<?php

namespace App\services;

use App\Models\User;
use App\Models\Profile;

class RegisterService {

    public function __construct() {}

    public function register( array $data ): string {

        $user = new User();
        $user->name = $data[ "name" ];
        $user->email = $data[ "email" ];
        $user->password = bcrypt( $data[ "password" ]);

        $user->save();

        $profile = new Profile();
        $profile->full_name = $data[ "full_name" ];
        $profile->phone_number = $data[ "phone_number" ];
        $profile->address = $data[ "address" ];
        $profile->user_id = $user->id;

        $profile->save();

        return $user->name;
    }
}