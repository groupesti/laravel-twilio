<?php

declare(strict_types=1);

namespace Twilio\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTwilioConfigRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'account_sid' => ['required', 'string', 'max:128'],
            'auth_token' => ['nullable', 'string', 'max:255'],
            'from_number' => ['required', 'string', 'max:32'],
            'messaging_service_sid' => ['nullable', 'string', 'max:64'],
            'webhook_base_url' => ['nullable', 'url', 'max:255'],
            'validate_signature' => ['nullable', 'boolean'],
            'default_voice_locale' => ['required', Rule::in(['fr-CA', 'en-CA'])],
            'default_voice_message' => ['nullable', 'string', 'max:2000'],
            'inbound_voice_message' => ['nullable', 'string', 'max:2000'],
            'enable_recording' => ['nullable', 'boolean'],
            'recording_mode' => ['required', Rule::in([
                'record-from-answer',
                'record-from-answer-dual',
                'record-from-ringing',
                'record-from-ringing-dual',
            ])],
            'enable_conference' => ['nullable', 'boolean'],
            'default_agent_phone' => ['nullable', 'string', 'max:32'],
            'totp_length' => ['required', 'integer', 'min:4', 'max:10'],
            'totp_expires_in_minutes' => ['required', 'integer', 'min:1', 'max:60'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
