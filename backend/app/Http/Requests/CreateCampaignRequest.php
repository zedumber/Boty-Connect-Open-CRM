<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'account_id' => ['required', 'string', 'max:64'],
            'external_reference' => ['nullable', 'string', 'max:160'],
            'template_name' => ['required', 'string', 'max:255'],
            'language' => ['nullable', 'string', 'max:20'],
            'header_type' => ['nullable', 'in:none,image,video,document'],
            'header_url' => ['nullable', 'url', 'max:1000'],
            'body_placeholders' => ['nullable', 'array'],
            'body_placeholders.*' => ['nullable', 'string', 'max:1000'],
            'dedupe' => ['boolean'],
            'recipients' => ['required', 'array', 'min:1', 'max:5000'],
            'recipients.*.wa_id' => ['required', 'string', 'max:32'],
            'recipients.*.external_contact_id' => ['nullable', 'string', 'max:160'],
            'recipients.*.vars' => ['nullable', 'array'],
            'recipients.*.vars.*' => ['nullable', 'string', 'max:1000'],
            'recipients.*.payload' => ['nullable', 'array'],
        ];
    }
}
