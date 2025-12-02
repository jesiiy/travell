<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecommendationTest extends TestCase
{
    use RefreshDatabase;

    public function test_recommendations_endpoint_returns_results(): void
    {
        $this->artisan('migrate');
        $this->seed(\Database\Seeders\PackageSeeder::class);

        $response = $this->get('/api/recommendations?destination=Bali&budget_min=3000000&budget_max=6000000&duration_days=4&tags=pantai,kuliner');

        $response->assertStatus(200);
        $json = $response->json();

        $this->assertArrayHasKey('data', $json);
        $this->assertNotEmpty($json['data']);

        $first = $json['data'][0];
        $this->assertArrayHasKey('name', $first);
        $this->assertArrayHasKey('score', $first);
        $this->assertEquals('Bali', $first['destination']);
    }
}

