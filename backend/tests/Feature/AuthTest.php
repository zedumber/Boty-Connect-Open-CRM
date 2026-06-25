<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_user_can_configure_the_company(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Admin Demo',
            'email' => 'admin@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response
            ->assertCreated()
            ->assertJsonStructure(['data' => ['user', 'token']]);
    }

    public function test_public_registration_is_closed_after_company_setup(): void
    {
        User::factory()->create();

        $this->postJson('/api/auth/register', [
            'name' => 'Another User',
            'email' => 'another@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertConflict();
    }

    public function test_authenticated_user_can_close_the_session(): void
    {
        $register = $this->postJson('/api/auth/register', [
            'name' => 'Admin Demo',
            'email' => 'admin@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->withToken($register->json('data.token'))
            ->postJson('/api/auth/logout')
            ->assertOk();
    }
}
