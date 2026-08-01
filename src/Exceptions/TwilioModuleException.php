<?php

declare(strict_types=1);

namespace Twilio\Exceptions;

use RuntimeException;
use Throwable;

class TwilioModuleException extends RuntimeException
{
    public function __construct(
        string $message,
        private readonly string $translationKey = 'twilio.errors.module_error',
        private readonly int $httpStatus = 500,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }

    public function translationKey(): string
    {
        return $this->translationKey;
    }

    public function httpStatus(): int
    {
        return $this->httpStatus;
    }
}
