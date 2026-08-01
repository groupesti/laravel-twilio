<?php

declare(strict_types=1);

namespace Twilio\Exceptions;

final class TwilioConfigurationException extends TwilioModuleException
{
    public static function missingCredentials(): self
    {
        return new self('Twilio credentials are not configured.', 'twilio.errors.missing_credentials', 422);
    }

    public static function missingSender(): self
    {
        return new self('Twilio sender number is not configured.', 'twilio.errors.missing_sender', 422);
    }
}
