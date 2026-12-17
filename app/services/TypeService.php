<?php

namespace App\services;

use App\Models\Type;
use Illuminate\Support\Facades\Log;

class TypeService {

    public function __construct() {}

    public function getTypes() {

        $types = Type::all();

        return $types;
    }

    public function getId( string $name ): int {

        $type = Type::where( "type", $name )->first();

        return $type->id;
    }

    public function create( array $validated ): Type {

        $type = new Type();
        $type->type = $validated[ "type" ];
        $type->save();

        Log::channel( "type_create" )->notice( "Új típus felvétele:", $type->toArray() );

        return $type;
    }

    public function update( Type $type, array $validated ): Type {

        $type->type = $validated[ "type" ];
        $type->save();

        Log::channel( "type_update" )->notice( "Típus módosítása:", $type->toArray() );

        return $type;
    }

    public function destroy( Type $type ): bool {

        $data = $type->toArray();
        $success = $type->delete();

        if ( $success ) {
            Log::channel( "type_delete" )->notice( "Típus törlése:", $data );
        }

        return $success;
    }
}
