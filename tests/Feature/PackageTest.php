<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Package;

class PackageTest extends TestCase {

    use RefreshDatabase;

    public function test_return_packages_collection_successfully() {

        $packages = Package::factory()->count( 3 )->create();
        $response = $this->getJson( "/api/packages" );

        $response->assertOk();
        $this->assertDatabaseHas( "packages", [
            "id" => $packages[ 0 ]->id,
            "package" => $packages[ 0 ]->package,
        ]);

        $this->assertDatabaseCount( "packages", 3 );
        $response->assertJsonCount( 3, "data" );
        $response->assertJsonStructure([
            "success",
            "data" => [
                "*" => [
                    "id",
                    "package",
                ]
            ],
            "message",
        ]);
    }

    public function test_create_new_package_successfully() {

        $payload = [
            "package" => "Hordó",
        ];

        $response = $this->postJson( "/api/packages", $payload );

        $response->assertCreated();
        $this->assertDatabaseHas( "packages", [
            "package" => "Hordó",
        ]);
    }

    public function test_update_package_data_successfully() {

        $package = Package::factory()->create([
            "package" => "Üveg",
        ]);

        $response = $this->putJson( "/api/packages/{$package->id}", [
            "package" => "Visszaváltható üveg",
        ]);

        $response->assertOk();
        $this->assertDatabaseHas( "packages", [
            "id" => $package->id,
            "package" => "Visszaváltható üveg",
        ]);
    }

    public function test_delete_package_data_successfully() {

        $package = Package::factory()->create();

        $response = $this->deleteJson( "/api/packages/{$package->id}" );

        $response->assertOk();
        $this->assertDatabaseMissing( "packages", [
            "id" => $package->id,
        ]);
        $this->assertDatabaseCount( "packages", 0 );
    }
}
