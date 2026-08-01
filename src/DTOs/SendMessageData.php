<?php

declare(strict_types=1);

namespace Twilio\DTOs;

final readonly class SendMessageData
{
    /**
     * @param  array<int, string>  $mediaUrls
     */
    public function __construct(
        public readonly string $to,
        public readonly string $body,
        public readonly array $mediaUrls = [],
        public readonly ?string $from = null,
    ) {}

    public function channel(): string
    {
        return $this->mediaUrls === [] ? 'sms' : 'mms';
    }
}
