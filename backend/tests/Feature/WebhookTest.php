<?php

namespace Tests\Feature;

use App\Models\BotyConnectSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_signed_webhook_is_stored_once(): void
    {
        $user = User::factory()->create();
        $secret = 'whsec_testing';
        BotyConnectSetting::query()->create([
            'mode' => 'fake',
            'base_url' => 'https://api.botyconnect.com/api/v1/botyconnect',
            'webhook_secret' => $secret,
        ]);

        $payload = json_encode([
            'event' => 'message.inbound.created',
            'account_id' => 'wacc_demo',
            'from' => '573001112233',
            'body' => 'Hola',
        ], JSON_THROW_ON_ERROR);
        $timestamp = (string) now()->timestamp;
        $signature = hash_hmac('sha256', "{$timestamp}.{$payload}", $secret);
        $headers = [
            'Content-Type' => 'application/json',
            'X-Botyconnect-Event-Id' => 'evt_demo_1',
            'X-Botyconnect-Timestamp' => $timestamp,
            'X-Botyconnect-Signature' => $signature,
        ];

        $this->call('POST', '/api/webhooks/boty-connect', [], [], [], $this->transformHeadersToServerVars($headers), $payload)
            ->assertOk();

        $this->call('POST', '/api/webhooks/boty-connect', [], [], [], $this->transformHeadersToServerVars($headers), $payload)
            ->assertOk();

        $this->assertDatabaseCount('webhook_events', 1);
    }

    public function test_invalid_signed_webhook_is_rejected(): void
    {
        $user = User::factory()->create();
        BotyConnectSetting::query()->create([
            'mode' => 'fake',
            'base_url' => 'https://api.botyconnect.com/api/v1/botyconnect',
            'webhook_secret' => 'whsec_testing',
        ]);

        $this->postJson('/api/webhooks/boty-connect', [
            'event' => 'message.inbound.created',
        ], [
            'X-Botyconnect-Event-Id' => 'evt_demo_invalid',
            'X-Botyconnect-Timestamp' => (string) now()->timestamp,
            'X-Botyconnect-Signature' => 'invalid',
        ])->assertUnauthorized();
    }
}
