<?php

namespace App\services;

use App\Models\Package;
use Illuminate\Support\Facades\Log;

class PackageService {

    public function __construct() {}

    public function getPackages() {

        $packages = Package::all();

        return $packages;
    }

    public function getId( string $name ): int {

        $package = Package::where( "package", $name )->first();

        return $package->id;
    }

    public function create( array $validated ): Package {

        $package = new Package();
        $package->package = $validated[ "package" ];
        $package->save();

        Log::channel( "package_create" )->notice( "Új kiszerelés felvétele:", $package->toArray() );

        return $package;
    }

    public function update( Package $package, array $validated ): Package {

        $package->package = $validated[ "package" ];
        $package->save();

        Log::channel( "package_update" )->notice( "Kiszerelés módosítása:", $package->toArray() );

        return $package;
    }

    public function destroy( Package $package ): bool {

        $data = $package->toArray();
        $success = $package->delete();

        if ( $success ) {
            Log::channel( "package_delete" )->notice( "Kiszerelés törlése:", $data );
        }

        return $success;
    }
}
