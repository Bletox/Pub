<?php

namespace App\services;

use App\Models\City;

class CityService {

    public function __construct() {}

    public function getId( string $cityName ) {

        $city = City::where( "name", $cityName )->first();

        return $city->id;
    }
}