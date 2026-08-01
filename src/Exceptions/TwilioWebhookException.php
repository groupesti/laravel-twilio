<?php

declare(strict_types=1);

namespace Twilio\Exceptions;

final class TwilioWebhookException extends TwilioModuleException
{
    public static function invalidSignature(): self
    {
        return new self('Invalid Twilio signature.', 'twilio.errors.invalid_signature', 403);
    }
}
