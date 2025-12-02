<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_update_delete_package(): void
    {
        $this->artisan('migrate');
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'secret123',
        ]);
        $this->actingAs($user);

        $respCreate = $this->post('/dashboard/packages', [
            'name' => 'Jakarta City Tour',
            'destination' => 'Jakarta',
            'price' => 2000000,
            'duration_days' => 2,
            'rating' => 4.2,
            'tags' => 'kota,belanja',
            'description' => 'Tour kota Jakarta selama 2 hari.',
        ]);
        $respCreate->assertRedirect('/dashboard/packages');

        $pkg = Package::where('name', 'Jakarta City Tour')->first();
        $this->assertNotNull($pkg);
        $this->assertEquals(['kota','belanja'], $pkg->tags);

        $respUpdate = $this->put('/dashboard/packages/'.$pkg->id, [
            'name' => 'Jakarta City Tour+',
            'destination' => 'Jakarta',
            'price' => 2500000,
            'duration_days' => 3,
            'rating' => 4.4,
            'tags' => 'kota,belanja,culinary',
            'description' => 'Tour kota Jakarta selama 3 hari.',
        ]);
        $respUpdate->assertRedirect('/dashboard/packages');

        $pkg->refresh();
        $this->assertEquals('Jakarta City Tour+', $pkg->name);
        $this->assertEquals(2500000.0, (float)$pkg->price);
        $this->assertEquals(3, $pkg->duration_days);

        $respDelete = $this->delete('/dashboard/packages/'.$pkg->id);
        $respDelete->assertRedirect('/dashboard/packages');
        $this->assertNull(Package::find($pkg->id));
    }
}

