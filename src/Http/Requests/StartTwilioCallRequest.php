<?php

declare(strict_types=1);

namespace Twilio\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StartTwilioCallRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'to' => ['required', 'string', 'max:32'],
            'message' => ['nullable', 'string', 'max:4000'],
            'locale' => ['required', Rule::in(['fr-CA', 'en-CA'])],
            'mode' => ['required', Rule::in(['message', 'dial', 'conference', 'voicemail'])],
            'agent_phone' => ['nullable', 'string', 'max:32'],
        ];
    }
}
