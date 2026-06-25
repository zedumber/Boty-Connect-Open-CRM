<?php

namespace App\Services\BotyConnect;

use App\Contracts\BotyConnect\BotyConnectClient;
use App\Models\BotyConnectSetting;

class BotyConnectClientFactory
{
    public function make(): BotyConnectClient
    {
        $setting = BotyConnectSetting::query()->firstOrCreate([], [
            'mode' => 'fake',
            'base_url' => config('services.boty_connect.base_url'),
        ]);

        return $setting->mode === 'live'
            ? new LiveBotyConnectClient($setting)
            : new FakeBotyConnectClient;
    }
}
