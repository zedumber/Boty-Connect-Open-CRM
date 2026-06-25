<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateWebhookEndpointRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'url' => ['required', 'url', 'starts_with:https://', 'max:1000'],
            'events' => ['required', 'array', 'min:1'],
            'events.*' => ['required', 'string', 'in:account.connected,campaign.created,campaign.completed,message.sent,message.delivered,message.read,message.failed,message.inbound.created,message.echo.created'],
        ];
    }
}
