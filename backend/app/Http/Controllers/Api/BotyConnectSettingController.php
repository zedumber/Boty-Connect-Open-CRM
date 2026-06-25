<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBotyConnectSettingRequest;
use App\Models\BotyConnectSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BotyConnectSettingController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $this->serialize($this->setting()),
        ]);
    }

    public function update(UpdateBotyConnectSettingRequest $request): JsonResponse
    {
        $setting = $this->setting();
        $values = $request->safe()->only(['mode', 'base_url']);

        foreach (['api_key', 'webhook_secret'] as $secret) {
            if ($request->filled($secret)) {
                $values[$secret] = $request->string($secret)->toString();
            }
        }

        $setting->update($values);

        return response()->json(['data' => $this->serialize($setting->refresh())]);
    }

    private function setting(): BotyConnectSetting
    {
        return BotyConnectSetting::query()->firstOrCreate([], [
            'mode' => 'fake',
            'base_url' => config('services.boty_connect.base_url'),
        ]);
    }

    private function serialize(BotyConnectSetting $setting): array
    {
        return [
            'mode' => $setting->mode,
            'base_url' => $setting->base_url,
            'has_api_key' => filled($setting->api_key),
            'has_webhook_secret' => filled($setting->webhook_secret),
            'webhook_url' => url('/api/webhooks/boty-connect'),
        ];
    }
}
