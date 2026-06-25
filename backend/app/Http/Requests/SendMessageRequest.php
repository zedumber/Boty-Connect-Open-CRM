<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SendMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'account_id' => ['required', 'string', 'max:64'],
            'to' => ['required', 'string', 'max:32'],
            'type' => ['required', Rule::in(['text', 'image', 'document', 'audio', 'video', 'interactive'])],
            'external_reference' => ['nullable', 'string', 'max:160'],
            'text.body' => ['required_if:type,text', 'string', 'max:4096'],
            'image' => ['required_if:type,image', 'array'],
            'video' => ['required_if:type,video', 'array'],
            'audio' => ['required_if:type,audio', 'array'],
            'document' => ['required_if:type,document', 'array'],
            'interactive' => ['required_if:type,interactive', 'array'],
        ];
    }
}
