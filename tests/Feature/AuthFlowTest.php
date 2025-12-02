<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_redirects_to_dashboard(): void
    {
        $this->artisan('migrate');

        $response = $this->post('/register', [
            'name' => 'User Demo',
            'email' => 'demo@example.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect('/dashboard');

        $dash = $this->get('/dashboard');
        $dash->assertStatus(200);
        $dash->assertSee('User Demo');
    }

    public function test_login_redirects_to_dashboard(): void
    {
        $this->artisan('migrate');

        $user = User::create([
            'name' => 'User Demo',
            'email' => 'demo@example.com',
            'password' => 'secret123',
        ]);

        $response = $this->post('/login', [
            'email' => 'demo@example.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect('/dashboard');
        $dash = $this->get('/dashboard');
        $dash->assertStatus(200);
        $dash->assertSee('User Demo');
    }
}

