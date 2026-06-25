<?php

namespace Tests\Feature;

use App\Models\BotyConnectSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BotyConnectFakeTest extends TestCase
{
    use RefreshDatabase;

    public function test_fake_mode_returns_accounts_without_external_requests(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/boty-connect/accounts');

        $response
            ->assertOk()
            ->assertJsonPath('data.0.connection_mode', 'coexistence');
    }

    public function test_api_key_is_not_returned_by_settings_endpoint(): void
    {
        $user = User::factory()->create();
        BotyConnectSetting::query()->create([
            'mode' => 'fake',
            'base_url' => 'https://api.botyconnect.com/api/v1/botyconnect',
            'api_key' => 'bc_live_demo.secret',
            'webhook_secret' => 'whsec_demo',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/settings/boty-connect');

        $response
            ->assertOk()
            ->assertJsonMissing(['api_key' => 'bc_live_demo.secret'])
            ->assertJsonPath('data.has_api_key', true)
            ->assertJsonPath('data.has_webhook_secret', true);
    }
}
