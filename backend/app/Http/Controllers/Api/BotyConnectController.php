<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateCampaignRequest;
use App\Http\Requests\CreateCoexistenceLinkRequest;
use App\Http\Requests\CreateWebhookEndpointRequest;
use App\Http\Requests\SendMessageRequest;
use App\Models\BotyConnectSetting;
use App\Services\BotyConnect\BotyConnectClientFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BotyConnectController extends Controller
{
    public function __construct(private readonly BotyConnectClientFactory $factory) {}

    public function health(Request $request): JsonResponse
    {
        return response()->json($this->client($request)->get('/health'));
    }

    public function accounts(Request $request): JsonResponse
    {
        return response()->json($this->client($request)->get('/accounts', $request->only('page', 'per_page')));
    }

    public function account(Request $request, string $accountId): JsonResponse
    {
        return response()->json($this->client($request)->get("/accounts/{$accountId}"));
    }

    public function templates(Request $request, string $accountId): JsonResponse
    {
        return response()->json($this->client($request)->get(
            "/accounts/{$accountId}/templates",
            $request->only('page', 'per_page')
        ));
    }

    public function coexistenceLink(CreateCoexistenceLinkRequest $request): JsonResponse
    {
        return response()->json(
            $this->client($request)->post('/accounts/coexistence-link', $request->validated()),
            201
        );
    }

    public function campaigns(Request $request): JsonResponse
    {
        return response()->json($this->client($request)->get('/campaigns', $request->only('status', 'page', 'per_page')));
    }

    public function createCampaign(CreateCampaignRequest $request): JsonResponse
    {
        return response()->json(
            $this->client($request)->post('/campaigns', $request->validated()),
            201
        );
    }

    public function campaign(Request $request, string $campaignId): JsonResponse
    {
        return response()->json($this->client($request)->get("/campaigns/{$campaignId}"));
    }

    public function recipients(Request $request, string $campaignId): JsonResponse
    {
        return response()->json($this->client($request)->get(
            "/campaigns/{$campaignId}/recipients",
            $request->only('page', 'per_page')
        ));
    }

    public function cancelCampaign(Request $request, string $campaignId): JsonResponse
    {
        return response()->json($this->client($request)->post("/campaigns/{$campaignId}/cancel"));
    }

    public function sendMessage(SendMessageRequest $request): JsonResponse
    {
        return response()->json(
            $this->client($request)->post('/messages', $request->validated()),
            202
        );
    }

    public function balance(Request $request): JsonResponse
    {
        return response()->json($this->client($request)->get('/credits/balance'));
    }

    public function ledger(Request $request): JsonResponse
    {
        return response()->json($this->client($request)->get('/credits/ledger', $request->only('page', 'per_page')));
    }

    public function webhookEndpoints(Request $request): JsonResponse
    {
        return response()->json($this->client($request)->get(
            '/webhooks/endpoints',
            $request->only('page', 'per_page')
        ));
    }

    public function createWebhookEndpoint(CreateWebhookEndpointRequest $request): JsonResponse
    {
        $response = $this->client($request)->post('/webhooks/endpoints', $request->validated());

        if (filled(data_get($response, 'data.signing_secret'))) {
            BotyConnectSetting::query()->firstOrCreate([], [
                'mode' => 'fake',
                'base_url' => config('services.boty_connect.base_url'),
            ])->update([
                'webhook_secret' => data_get($response, 'data.signing_secret'),
            ]);
        }

        return response()->json($response, 201);
    }

    public function deleteWebhookEndpoint(Request $request, string $endpointId): JsonResponse
    {
        return response()->json(
            $this->client($request)->delete("/webhooks/endpoints/{$endpointId}")
        );
    }

    private function client(Request $request)
    {
        return $this->factory->make();
    }
}
