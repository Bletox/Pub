<?php

namespace App\services;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterService {

    public function __construct( protected CityService $cityService ) {}

    public function register( array $data ) {

        $user = DB::transaction( function() use ( $data ){

            $user = User::create([

                "name" => $data[ "name" ],
                "email" => $data[ "email" ],
                "password" => Hash::make( $data[ "password" ]),
            ]);

            $user->profile()->create([

                "full_name" => $data[ "full_name" ],
                "phone_number" => $data[ "phone_number" ],
                "address" => $data[ "address" ],
                "city_id" => $this->cityService->getId( $data[ "city" ]),
            ]);

            return $user;
        }); 

        return $user->name;




        // $user = new User();
        // $user->name = $data[ "name" ];
        // $user->email = $data[ "email" ];
        // $user->password = bcrypt( $data[ "password" ]);

        // $user->save();

        // $profile = new Profile();
        // $profile->full_name = $data[ "full_name" ];
        // $profile->phone_number = $data[ "phone_number" ];
        // $profile->address = $data[ "address" ];
        // $profile->user_id = $user->id;

        // $profile->save();

        // return $user->name;
    }
}