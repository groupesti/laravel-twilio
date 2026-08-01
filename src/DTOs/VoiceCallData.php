<?php

declare(strict_types=1);

namespace Twilio\DTOs;

final readonly class VoiceCallData
{
    public function __construct(
        public readonly string $to,
        public readonly string $message,
        public readonly string $locale = 'fr-CA',
        public readonly ?string $from = null,
        public readonly string $mode = 'message',
        public readonly ?string $agentPhone = null,
    ) {}
}
