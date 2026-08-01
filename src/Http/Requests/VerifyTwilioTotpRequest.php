<?php

declare(strict_types=1);

namespace Twilio\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerifyTwilioTotpRequest extends FormRequest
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
            'phone' => ['required', 'string', 'max:32'],
            'code' => ['required', 'string', 'max:10'],
        ];
    }
}
