<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Package;
use App\services\PackageService;
use App\traits\ResponseHandler;

class PackageController extends Controller {

    use ResponseHandler;

    public function __construct( protected PackageService $packageService ) {}

    public function getPackages() {

        $packages = $this->packageService->getPackages();

        return $this->sendResponse( $packages );
    }

    public function getPackage( Package $package ) {

        return $this->sendResponse( $package );
    }

    public function createPackage( Request $request ) {

        $validated = $request->validate([
            "package" => "required|string|max:255"
        ]);

        $package = $this->packageService->create( $validated );

        return $this->sendResponse( $package, "Kiszerelés létrehozva", 201 );
    }

    public function updatePackage( Request $request, Package $package ) {

        $validated = $request->validate([
            "package" => "required|string|max:255"
        ]);

        $updatedPackage = $this->packageService->update( $package, $validated );

        return $this->sendResponse( $updatedPackage, "Kiszerelés módosítva", 200 );
    }

    public function deletePackage( Package $package ) {

        $this->packageService->destroy( $package );

        return $this->sendResponse( [], "Kiszerelés törölve", 200 );
    }
}
