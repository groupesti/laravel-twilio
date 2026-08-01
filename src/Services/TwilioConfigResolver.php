<?php

declare(strict_types=1);

namespace Twilio\Services;

use Twilio\Models\TwilioConfig;

/**
 * Resolves Twilio configuration values with DB-first, env fallback strategy.
 */
final class TwilioConfigResolver
{
    public function active(): ?TwilioConfig
    {
        return TwilioConfig::active();
    }

    public function accountSid(): ?string
    {
        return $this->value('account_sid', 'twilio.account_sid');
    }

    public function authToken(): ?string
    {
        return $this->value('auth_token', 'twilio.auth_token');
    }

    public function fromNumber(): ?string
    {
        return $this->value('from_number', 'twilio.from_number');
    }

    public function messagingServiceSid(): ?string
    {
        return $this->value('messaging_service_sid', 'twilio.messaging_service_sid');
    }

    public function webhookBaseUrl(): ?string
    {
        return $this->value('webhook_base_url', 'app.url');
    }

    public function validateSignature(): bool
    {
        $config = $this->active();

        return $config?->validate_signature ?? (bool) config('twilio.validate_signature', true);
    }

    public function defaultVoiceLocale(): string
    {
        return $this->value('default_voice_locale', 'twilio.voice.default_locale') ?? 'fr-CA';
    }

    public function defaultVoiceMessage(): string
    {
        $message = $this->active()?->default_voice_message;

        if (is_string($message) && $message !== '') {
            return $message;
        }

        return (string) config('twilio.voice.default_message', 'Votre appel est en cours de traitement.');
    }

    public function inboundVoiceMessage(string $locale): string
    {
        $message = $this->active()?->inbound_voice_message;

        if (is_string($message) && $message !== '') {
            return $message;
        }

        return (string) config('twilio.voice.inbound_message', 'Bienvenue. Un agent va vous répondre.');
    }

    public function recordingEnabled(): bool
    {
        return $this->active()?->enable_recording ?? (bool) config('twilio.voice.recording_enabled', false);
    }

    public function recordingMode(): string
    {
        return $this->active()?->recording_mode ?: 'record-from-answer-dual';
    }

    public function conferenceEnabled(): bool
    {
        return $this->active()?->enable_conference ?? (bool) config('twilio.conference.enabled', false);
    }

    public function defaultAgentPhone(): ?string
    {
        return $this->value('default_agent_phone', 'twilio.voice.default_agent_phone');
    }

    public function totpLength(): int
    {
        $length = $this->active()?->totp_length ?? (int) config('twilio.totp.length', 6);

        return max(4, min(10, $length));
    }

    public function totpExpiresInMinutes(): int
    {
        $configMinutes = $this->active()?->totp_expires_in_minutes;

        if ($configMinutes !== null) {
            return max(1, min(60, $configMinutes));
        }

        // Config stores TTL in seconds; convert to minutes
        $ttlSeconds = (int) config('twilio.totp.ttl', 300);
        $minutes = (int) ceil($ttlSeconds / 60);

        return max(1, min(60, $minutes));
    }

    private function value(string $attribute, string $configKey): ?string
    {
        $value = $this->active()?->{$attribute};

        if (is_string($value) && $value !== '') {
            return $value;
        }

        $fallback = config($configKey);

        return is_string($fallback) && $fallback !== '' ? $fallback : null;
    }
}
