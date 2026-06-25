<?php

namespace App\Services\BotyConnect;

use App\Contracts\BotyConnect\BotyConnectClient;
use App\Models\BotyConnectSetting;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class LiveBotyConnectClient implements BotyConnectClient
{
    public function __construct(private readonly BotyConnectSetting $setting) {}

    public function get(string $path, array $query = []): array
    {
        return $this->request()->get($path, $query)->throw()->json();
    }

    public function post(string $path, array $payload = []): array
    {
        return $this->request()
            ->withHeader('Idempotency-Key', (string) Str::uuid())
            ->post($path, $payload)
            ->throw()
            ->json();
    }

    public function delete(string $path): array
    {
        return $this->request()
            ->withHeader('Idempotency-Key', (string) Str::uuid())
            ->delete($path)
            ->throw()
            ->json();
    }

    private function request(): PendingRequest
    {
        abort_unless(filled($this->setting->api_key), 422, 'Configura la API key de Boty Connect.');

        return Http::baseUrl(rtrim($this->setting->base_url, '/'))
            ->acceptJson()
            ->asJson()
            ->withToken($this->setting->api_key)
            ->timeout(config('services.boty_connect.timeout'))
            ->retry(2, 300);
    }
}
