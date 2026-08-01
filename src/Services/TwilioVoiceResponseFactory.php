<?php

declare(strict_types=1);

namespace Twilio\Services;

use Twilio\TwiML\VoiceResponse;

final class TwilioVoiceResponseFactory
{
    public function __construct(
        private readonly TwilioConfigResolver $config,
    ) {}

    public function say(string $message, string $locale): VoiceResponse
    {
        $response = new VoiceResponse;
        $response->say($message, [
            'language' => $this->normalizeLocale($locale),
            'voice' => 'alice',
        ]);

        return $response;
    }

    public function inboundPrompt(string $locale): VoiceResponse
    {
        $message = $this->config->inboundVoiceMessage($locale);

        return $this->say($message, $locale);
    }

    private function normalizeLocale(string $locale): string
    {
        return match ($locale) {
            'en', 'en_CA', 'en-CA' => 'en-CA',
            default => 'fr-CA',
        };
    }
}
