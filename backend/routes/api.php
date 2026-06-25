<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BotyConnectController;
use App\Http\Controllers\Api\BotyConnectSettingController;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\WebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class);
Route::get('/setup/status', [AuthController::class, 'setupStatus']);

Route::prefix('auth')->group(function (): void {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/webhooks/boty-connect', [WebhookController::class, 'receive']);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::get('/settings/boty-connect', [BotyConnectSettingController::class, 'show']);
    Route::put('/settings/boty-connect', [BotyConnectSettingController::class, 'update']);
    Route::get('/webhooks/events', [WebhookController::class, 'index']);

    Route::prefix('boty-connect')->group(function (): void {
        Route::get('/health', [BotyConnectController::class, 'health']);
        Route::get('/accounts', [BotyConnectController::class, 'accounts']);
        Route::post('/accounts/coexistence-link', [BotyConnectController::class, 'coexistenceLink']);
        Route::get('/accounts/{accountId}', [BotyConnectController::class, 'account']);
        Route::get('/accounts/{accountId}/templates', [BotyConnectController::class, 'templates']);

        Route::get('/campaigns', [BotyConnectController::class, 'campaigns']);
        Route::post('/campaigns', [BotyConnectController::class, 'createCampaign']);
        Route::get('/campaigns/{campaignId}', [BotyConnectController::class, 'campaign']);
        Route::get('/campaigns/{campaignId}/recipients', [BotyConnectController::class, 'recipients']);
        Route::post('/campaigns/{campaignId}/cancel', [BotyConnectController::class, 'cancelCampaign']);

        Route::post('/messages', [BotyConnectController::class, 'sendMessage']);
        Route::get('/credits/balance', [BotyConnectController::class, 'balance']);
        Route::get('/credits/ledger', [BotyConnectController::class, 'ledger']);
        Route::get('/webhooks/endpoints', [BotyConnectController::class, 'webhookEndpoints']);
        Route::post('/webhooks/endpoints', [BotyConnectController::class, 'createWebhookEndpoint']);
        Route::delete('/webhooks/endpoints/{endpointId}', [BotyConnectController::class, 'deleteWebhookEndpoint']);
    });
});
