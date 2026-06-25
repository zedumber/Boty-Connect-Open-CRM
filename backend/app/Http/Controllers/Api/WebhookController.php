<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BotyConnectSetting;
use App\Models\WebhookEvent;
use App\Services\BotyConnect\WebhookSignatureVerifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function receive(
        Request $request,
        WebhookSignatureVerifier $verifier,
    ): JsonResponse {
        $setting = BotyConnectSetting::query()->first();
        abort_unless($setting && filled($setting->webhook_secret), 404);

        $eventId = (string) $request->header('X-Botyconnect-Event-Id');
        $timestamp = (string) $request->header('X-Botyconnect-Timestamp');
        $signature = (string) $request->header('X-Botyconnect-Signature');

        abort_unless(
            filled($eventId) && $verifier->verify(
                $request->getContent(),
                $timestamp,
                $signature,
                $setting->webhook_secret,
            ),
            401,
            'Firma de webhook inválida.'
        );

        WebhookEvent::query()->firstOrCreate(
            ['event_id' => $eventId],
            [
                'event_name' => $request->string('event')->toString(),
                'payload' => $request->all(),
                'received_at' => now(),
            ]
        );

        return response()->json(['received' => true]);
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json(
            WebhookEvent::query()->latest('received_at')->paginate(50)
        );
    }
}
