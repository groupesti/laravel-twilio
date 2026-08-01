<?php

declare(strict_types=1);

namespace Twilio\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendTwilioMessageRequest extends FormRequest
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
            'body' => ['required', 'string', 'max:1600'],
            'media_urls' => ['nullable', 'string', 'max:4000'],
        ];
    }

    /**
     * @return array<int, string>
     */
    public function mediaUrls(): array
    {
        $value = (string) $this->validated('media_urls', '');

        return collect(preg_split('/\r\n|\r|\n/', $value) ?: [])
            ->map(fn (string $url): string => trim($url))
            ->filter()
            ->values()
            ->all();
    }
}
