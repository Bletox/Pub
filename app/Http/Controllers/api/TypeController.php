<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Type;
use App\services\TypeService;
use App\traits\ResponseHandler;

class TypeController extends Controller {

    use ResponseHandler;

    public function __construct( protected TypeService $typeService ) {}

    public function getTypes() {

        $types = $this->typeService->getTypes();

        return $this->sendResponse( $types );
    }

    public function getType( Type $type ) {

        return $this->sendResponse( $type );
    }

    public function createType( Request $request ) {

        $validated = $request->validate([
            "type" => "required|string|max:255"
        ]);

        $type = $this->typeService->create( $validated );

        return $this->sendResponse( $type, "Típus létrehozva", 201 );
    }

    public function updateType( Request $request, Type $type ) {

        $validated = $request->validate([
            "type" => "required|string|max:255"
        ]);

        $updatedType = $this->typeService->update( $type, $validated );

        return $this->sendResponse( $updatedType, "Típus módosítva", 200 );
    }

    public function deleteType( Type $type ) {

        $this->typeService->destroy( $type );

        return $this->sendResponse( [], "Típus törölve", 200 );
    }
}
