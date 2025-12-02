<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssistantTest extends TestCase
{
    use RefreshDatabase;

    public function test_assistant_parses_and_recommends(): void
    {
        $this->artisan('migrate');
        $this->seed(\Database\Seeders\PackageSeeder::class);

        $payload = [
            'message' => 'Cari paket ke Bali 4 hari budget 5jt fokus pantai dan kuliner',
        ];
        $response = $this->post('/api/assistant', $payload);

        $response->assertStatus(200);
        $json = $response->json();

        $this->assertArrayHasKey('preferences', $json);
        $this->assertEquals('Bali', $json['preferences']['destination']);
        $this->assertEquals(4, $json['preferences']['duration_days']);
        $this->assertNotEmpty($json['preferences']['tags']);

        $this->assertArrayHasKey('recommendations', $json);
        $this->assertArrayHasKey('data', $json['recommendations']);
        $this->assertNotEmpty($json['recommendations']['data']);
        $first = $json['recommendations']['data'][0];
        $this->assertEquals('Bali', $first['destination']);
    }
}

