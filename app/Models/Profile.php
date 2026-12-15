<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model {
    
    protected $fillable = [ "full_name", "phone_number", "address", "city_id" ];

    public function user() {

        return $this->belongsTo( User::class );
    }

    public function city() {

        return $this->belongsTo( City::class );
    }
}
