<?php

declare(strict_types=1);

namespace Twilio\DTOs;

final readonly class GenerateTotpData
{
    public function __construct(
        public readonly string $phone,
        public readonly bool $send = false,
        public readonly string $channel = 'sms',
    ) {}
}
