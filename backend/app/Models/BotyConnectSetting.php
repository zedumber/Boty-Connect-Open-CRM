<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['mode', 'base_url', 'api_key', 'webhook_secret'])]
class BotyConnectSetting extends Model
{
    protected $hidden = ['api_key', 'webhook_secret'];

    protected function casts(): array
    {
        return [
            'api_key' => 'encrypted',
            'webhook_secret' => 'encrypted',
        ];
    }
}
