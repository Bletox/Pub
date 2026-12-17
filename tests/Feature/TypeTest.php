<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Type;

class TypeTest extends TestCase {

    use RefreshDatabase;

    public function test_return_types_collection_successfully() {

        $types = Type::factory()->count( 3 )->create();
        $response = $this->getJson( "/api/types" );

        $response->assertOk();
        $this->assertDatabaseHas( "types", [
            "id" => $types[ 0 ]->id,
            "type" => $types[ 0 ]->type,
        ]);

        $this->assertDatabaseCount( "types", 3 );
        $response->assertJsonCount( 3, "data" );
        $response->assertJsonStructure([
            "success",
            "data" => [
                "*" => [
                    "id",
                    "type",
                ]
            ],
            "message",
        ]);
    }

    public function test_create_new_type_successfully() {

        $payload = [
            "type" => "Koktél",
        ];

        $response = $this->postJson( "/api/types", $payload );

        $response->assertCreated();
        $this->assertDatabaseHas( "types", [
            "type" => "Koktél",
        ]);
    }

    public function test_update_type_data_successfully() {

        $type = Type::factory()->create([
            "type" => "Üdítő",
        ]);

        $response = $this->putJson( "/api/types/{$type->id}", [
            "type" => "Szénsavas üdítő",
        ]);

        $response->assertOk();
        $this->assertDatabaseHas( "types", [
            "id" => $type->id,
            "type" => "Szénsavas üdítő",
        ]);
    }

    public function test_delete_type_data_successfully() {

        $type = Type::factory()->create();

        $response = $this->deleteJson( "/api/types/{$type->id}" );

        $response->assertOk();
        $this->assertDatabaseMissing( "types", [
            "id" => $type->id,
        ]);
        $this->assertDatabaseCount( "types", 0 );
    }
}
